<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Models\UserTrustedDevice;
use App\Models\UserTwoFactorSetting;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use PragmaRX\Google2FA\Google2FA;
use Symfony\Component\HttpFoundation\Cookie;

class TwoFactorAuthService
{
    public const TRUST_COOKIE_NAME = 'webpkl_tfa_trust';

    public const TRUST_TTL_DAYS = 30;

    public const RECOVERY_CODE_COUNT = 8;

    private const ISSUER = 'WEBPKL';

    private const TOTP_WINDOW = 1;

    private const RECOVERY_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private readonly Google2FA $google2fa;

    public function __construct(?Google2FA $google2fa = null)
    {
        $this->google2fa = $google2fa ?? new Google2FA();
    }

    public function isEnabled(User $user): bool
    {
        if (! Schema::hasTable('user_two_factor_settings')) {
            return false;
        }

        return UserTwoFactorSetting::query()
            ->where('user_id', $user->id)
            ->where('is_enabled', true)
            ->whereNotNull('secret_encrypted')
            ->exists();
    }

    public function getSetting(User $user): ?UserTwoFactorSetting
    {
        if (! Schema::hasTable('user_two_factor_settings')) {
            return null;
        }

        return UserTwoFactorSetting::query()->where('user_id', $user->id)->first();
    }

    public function remainingRecoveryCodesCount(User $user): int
    {
        $setting = $this->getSetting($user);
        if (! $setting || ! $setting->is_enabled) {
            return 0;
        }

        $entries = $this->decodeRecoveryEntries($setting->recovery_codes);
        $unused = 0;
        foreach ($entries as $entry) {
            if (empty($entry['used_at']) && ! empty($entry['h'])) {
                $unused++;
            }
        }

        return $unused;
    }

    /**
     * Membuat secret TOTP sementara (belum aktif) yang disimpan terenkripsi di database.
     *
     * @return array{qr_svg: string, manual_key: string}
     */
    public function beginSetup(User $user): array
    {
        $secret = $this->google2fa->generateSecretKey(32);

        DB::transaction(function () use ($user, $secret): void {
            $existing = UserTwoFactorSetting::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($existing instanceof UserTwoFactorSetting) {
                $existing->pending_secret_encrypted = Crypt::encryptString($secret);
                $existing->save();
            } else {
                UserTwoFactorSetting::query()->create([
                    'user_id' => $user->id,
                    'pending_secret_encrypted' => Crypt::encryptString($secret),
                    'is_enabled' => false,
                ]);
            }
        });

        return [
            'qr_svg' => $this->renderQrSvg($user, $secret),
            'manual_key' => $this->formatManualKey($secret),
        ];
    }

    /**
     * Mengembalikan QR code dari pending secret yang belum dikonfirmasi (jika proses setup sedang berlangsung).
     *
     * @return array{qr_svg: string, manual_key: string}|null
     */
    public function getPendingSetupData(User $user): ?array
    {
        $setting = $this->getSetting($user);
        if (! $setting || $setting->is_enabled || empty($setting->pending_secret_encrypted)) {
            return null;
        }

        try {
            $secret = Crypt::decryptString((string) $setting->pending_secret_encrypted);
        } catch (\Throwable) {
            return null;
        }

        return [
            'qr_svg' => $this->renderQrSvg($user, $secret),
            'manual_key' => $this->formatManualKey($secret),
        ];
    }

    public function cancelPendingSetup(User $user): void
    {
        $setting = $this->getSetting($user);
        if (! $setting || $setting->is_enabled) {
            return;
        }

        $setting->pending_secret_encrypted = null;
        $setting->save();
    }

    /**
     * Mengaktifkan 2FA setelah kode TOTP 6 digit dari Google Authenticator terverifikasi valid.
     * Mengembalikan daftar recovery codes plaintext HANYA SEKALI.
     *
     * @return array{ok: bool, recovery_codes?: array<int, string>}
     */
    public function confirmSetup(User $user, string $otpCode): array
    {
        $normalized = preg_replace('/\D+/', '', $otpCode) ?? '';
        if (strlen($normalized) !== 6) {
            return ['ok' => false];
        }

        return DB::transaction(function () use ($user, $normalized): array {
            $setting = UserTwoFactorSetting::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $setting instanceof UserTwoFactorSetting || $setting->is_enabled || empty($setting->pending_secret_encrypted)) {
                return ['ok' => false];
            }

            try {
                $secret = Crypt::decryptString((string) $setting->pending_secret_encrypted);
            } catch (\Throwable) {
                return ['ok' => false];
            }

            $timestamp = $this->google2fa->verifyKeyNewer($secret, $normalized, 0, self::TOTP_WINDOW);
            if (! is_int($timestamp)) {
                return ['ok' => false];
            }

            $plainCodes = $this->generateRecoveryCodes();
            $hashedEntries = array_map(
                static fn (string $code): array => [
                    'h' => Hash::make(self::normalizeRecoveryCode($code)),
                    'used_at' => null,
                ],
                $plainCodes
            );

            $setting->secret_encrypted = Crypt::encryptString($secret);
            $setting->pending_secret_encrypted = null;
            $setting->recovery_codes = json_encode($hashedEntries, JSON_THROW_ON_ERROR);
            $setting->is_enabled = true;
            $setting->enabled_at = now();
            $setting->last_totp_timestamp = $timestamp;
            $setting->save();

            return [
                'ok' => true,
                'recovery_codes' => $plainCodes,
            ];
        });
    }

    /**
     * Memverifikasi kode TOTP 6 digit (dengan pencegahan replay) atau recovery code sekali pakai.
     *
     * @return array{ok: bool, method: string|null}
     */
    public function verifyChallengeCode(User $user, string $rawCode): array
    {
        $trimmed = trim($rawCode);
        if ($trimmed === '') {
            return ['ok' => false, 'method' => null];
        }

        return DB::transaction(function () use ($user, $trimmed): array {
            $setting = UserTwoFactorSetting::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $setting instanceof UserTwoFactorSetting || ! $setting->is_enabled || empty($setting->secret_encrypted)) {
                return ['ok' => false, 'method' => null];
            }

            // 1. Cek kode TOTP 6 digit (anti-replay via last_totp_timestamp)
            if (preg_match('/^\d{6}$/', preg_replace('/\s+/', '', $trimmed) ?? '') === 1) {
                $digits = preg_replace('/\s+/', '', $trimmed) ?? '';

                try {
                    $secret = Crypt::decryptString((string) $setting->secret_encrypted);
                } catch (\Throwable) {
                    return ['ok' => false, 'method' => null];
                }

                $verifiedTimestamp = $this->google2fa->verifyKeyNewer(
                    $secret,
                    $digits,
                    (int) ($setting->last_totp_timestamp ?? 0),
                    self::TOTP_WINDOW
                );

                if (is_int($verifiedTimestamp)) {
                    $setting->last_totp_timestamp = $verifiedTimestamp;
                    $setting->save();

                    return ['ok' => true, 'method' => 'totp'];
                }

                return ['ok' => false, 'method' => null];
            }

            // 2. Cek recovery code sekali pakai
            $normalizedRecovery = self::normalizeRecoveryCode($trimmed);
            if (strlen($normalizedRecovery) !== 8) {
                return ['ok' => false, 'method' => null];
            }

            $entries = $this->decodeRecoveryEntries($setting->recovery_codes);
            $matchedIndex = null;

            foreach ($entries as $idx => $entry) {
                if (! empty($entry['used_at']) || empty($entry['h'])) {
                    continue;
                }

                if (Hash::check($normalizedRecovery, (string) $entry['h'])) {
                    $matchedIndex = $idx;
                    break;
                }
            }

            if ($matchedIndex === null) {
                return ['ok' => false, 'method' => null];
            }

            $entries[$matchedIndex]['used_at'] = now()->toIso8601String();
            $setting->recovery_codes = json_encode($entries, JSON_THROW_ON_ERROR);
            $setting->save();

            return ['ok' => true, 'method' => 'recovery'];
        });
    }

    /**
     * Menonaktifkan 2FA (memerlukan kode TOTP/recovery valid; verifikasi password wajib dilakukan di controller).
     * Seluruh perangkat terpercaya ikut dicabut secara otomatis.
     */
    public function disable(User $user, string $verificationCode): bool
    {
        $verification = $this->verifyChallengeCode($user, $verificationCode);
        if (! $verification['ok']) {
            return false;
        }

        DB::transaction(function () use ($user): void {
            UserTwoFactorSetting::query()
                ->where('user_id', $user->id)
                ->update([
                    'secret_encrypted' => null,
                    'pending_secret_encrypted' => null,
                    'recovery_codes' => null,
                    'is_enabled' => false,
                    'enabled_at' => null,
                    'last_totp_timestamp' => null,
                    'updated_at' => now(),
                ]);

            if (Schema::hasTable('user_trusted_devices')) {
                UserTrustedDevice::query()->where('user_id', $user->id)->delete();
            }
        });

        return true;
    }

    /**
     * Memeriksa token perangkat terpercaya pada cookie HttpOnly (bukan hanya IP/User-Agent).
     */
    public function hasValidTrustedDevice(User $user, Request $request): bool
    {
        if (! Schema::hasTable('user_trusted_devices')) {
            return false;
        }

        $plainToken = (string) $request->cookie(self::TRUST_COOKIE_NAME, '');
        if (! $this->isValidRawTrustToken($plainToken)) {
            return false;
        }

        $tokenHash = $this->hashTrustToken((int) $user->id, $plainToken);

        $device = UserTrustedDevice::query()
            ->where('user_id', $user->id)
            ->where('token_hash', $tokenHash)
            ->where('expires_at', '>', now())
            ->first();

        if (! $device instanceof UserTrustedDevice) {
            return false;
        }

        $device->last_used_at = now();
        $device->save();

        return true;
    }

    /**
     * Menerbitkan token perangkat terpercaya acak 30 hari (hanya hash HMAC-SHA256 disimpan di DB).
     */
    public function issueTrustedDeviceCookie(User $user, Request $request): Cookie
    {
        $plainToken = bin2hex(random_bytes(32));
        $tokenHash = $this->hashTrustToken((int) $user->id, $plainToken);
        $expiresAt = now()->addDays(self::TRUST_TTL_DAYS);

        UserTrustedDevice::query()->create([
            'user_id' => $user->id,
            'token_hash' => $tokenHash,
            'device_label' => $this->buildFriendlyDeviceLabel((string) $request->userAgent()),
            'last_used_at' => now(),
            'expires_at' => $expiresAt,
            'created_at' => now(),
        ]);

        return cookie(
            name: self::TRUST_COOKIE_NAME,
            value: $plainToken,
            minutes: self::TRUST_TTL_DAYS * 24 * 60,
            path: '/',
            domain: null,
            secure: $request->isSecure(),
            httpOnly: true,
            raw: false,
            sameSite: 'lax'
        );
    }

    /**
     * @return Collection<int, UserTrustedDevice>
     */
    public function getActiveTrustedDevices(User $user): Collection
    {
        if (! Schema::hasTable('user_trusted_devices')) {
            return collect();
        }

        return UserTrustedDevice::query()
            ->where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->orderByDesc('last_used_at')
            ->orderByDesc('created_at')
            ->get(['id', 'device_label', 'last_used_at', 'expires_at', 'created_at']);
    }

    public function resolveCurrentTrustedDeviceId(User $user, Request $request): ?int
    {
        if (! Schema::hasTable('user_trusted_devices')) {
            return null;
        }

        $plainToken = (string) $request->cookie(self::TRUST_COOKIE_NAME, '');
        if (! $this->isValidRawTrustToken($plainToken)) {
            return null;
        }

        $tokenHash = $this->hashTrustToken((int) $user->id, $plainToken);
        $id = UserTrustedDevice::query()
            ->where('user_id', $user->id)
            ->where('token_hash', $tokenHash)
            ->where('expires_at', '>', now())
            ->value('id');

        return $id ? (int) $id : null;
    }

    public function revokeTrustedDevice(User $user, int $deviceId): bool
    {
        if (! Schema::hasTable('user_trusted_devices')) {
            return false;
        }

        return UserTrustedDevice::query()
            ->where('user_id', $user->id)
            ->whereKey($deviceId)
            ->delete() > 0;
    }

    public function revokeAllTrustedDevices(User $user): int
    {
        if (! Schema::hasTable('user_trusted_devices')) {
            return 0;
        }

        return (int) UserTrustedDevice::query()
            ->where('user_id', $user->id)
            ->delete();
    }

    public function hashTrustToken(int $userId, string $plainToken): string
    {
        return hash_hmac('sha256', "tfa-trust|{$userId}|{$plainToken}", (string) config('app.key'));
    }

    public static function normalizeRecoveryCode(string $code): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code) ?? '');
    }

    /**
     * @return array<int, string>
     */
    private function generateRecoveryCodes(): array
    {
        $codes = [];
        $len = strlen(self::RECOVERY_ALPHABET);

        for ($i = 0; $i < self::RECOVERY_CODE_COUNT; $i++) {
            $raw = '';
            for ($j = 0; $j < 8; $j++) {
                $raw .= self::RECOVERY_ALPHABET[random_int(0, $len - 1)];
            }
            $codes[] = substr($raw, 0, 4).'-'.substr($raw, 4, 4);
        }

        return $codes;
    }

    /**
     * @return array<int, array{h?: string, used_at?: string|null}>
     */
    private function decodeRecoveryEntries(?string $raw): array
    {
        if (! is_string($raw) || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function renderQrSvg(User $user, string $secret): string
    {
        $label = (string) ($user->email ?: $user->nip ?: ('user-'.$user->id));
        $otpauthUrl = $this->google2fa->getQRCodeUrl(self::ISSUER, $label, $secret);

        $renderer = new ImageRenderer(
            new RendererStyle(220, 1),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);

        return $writer->writeString($otpauthUrl);
    }

    private function formatManualKey(string $secret): string
    {
        return trim(chunk_split($secret, 4, ' '));
    }

    private function isValidRawTrustToken(string $token): bool
    {
        return strlen($token) === 64 && ctype_xdigit($token);
    }

    private function buildFriendlyDeviceLabel(string $userAgent): string
    {
        $ua = strtolower($userAgent);

        $browser = match (true) {
            str_contains($ua, 'edg/') || str_contains($ua, 'edga/') => 'Edge',
            str_contains($ua, 'opr/') || str_contains($ua, 'opera') => 'Opera',
            str_contains($ua, 'firefox') || str_contains($ua, 'fxios') => 'Firefox',
            str_contains($ua, 'chrome') || str_contains($ua, 'crios') => 'Chrome',
            str_contains($ua, 'safari') => 'Safari',
            default => 'Browser',
        };

        $os = match (true) {
            str_contains($ua, 'iphone') => 'iPhone',
            str_contains($ua, 'ipad') => 'iPad',
            str_contains($ua, 'android') => 'Android',
            str_contains($ua, 'windows') => 'Windows',
            str_contains($ua, 'mac os') || str_contains($ua, 'macintosh') => 'macOS',
            str_contains($ua, 'linux') => 'Linux',
            default => 'Perangkat',
        };

        return "{$browser} di {$os}";
    }
}
