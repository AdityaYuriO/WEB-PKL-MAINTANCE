<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Models\UserWebauthnCredential;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use lbuchs\WebAuthn\WebAuthn;
use lbuchs\WebAuthn\WebAuthnException;
use RuntimeException;

class WebAuthnPasskeyService
{
    public const REG_CHALLENGE_SESSION_KEY = 'webauthn_reg_challenge';

    public const AUTH_CHALLENGE_SESSION_KEY = 'webauthn_auth_challenge';

    public const CHALLENGE_TTL_SECONDS = 300;

    private const DEFAULT_RP_NAME = 'WEBPKL - TATA RIKSA K-ONE';

    /**
     * @return array<string, mixed>
     */
    public function buildRegistrationOptions(User $user, Request $request): array
    {
        $context = $this->resolveRelyingPartyContext($request);
        $rpId = $context['rp_id'];
        $origin = $context['origin'];
        $webAuthn = $this->makeWebAuthn($rpId);

        $existingRows = UserWebauthnCredential::query()
            ->where('user_id', $user->id)
            ->get(['credential_id', 'transports']);

        $excludeIds = [];
        $excludeTransportsById = [];
        foreach ($existingRows as $row) {
            $binary = $this->base64UrlDecode((string) $row->credential_id);
            if ($binary !== '') {
                $excludeIds[] = $binary;
                $excludeTransportsById[$this->base64UrlEncode($binary)] = $this->sanitizeTransports($row->transports);
            }
        }

        $userHandle = $this->encodeUserHandle((int) $user->id);
        $userName = trim((string) ($user->nip ?: $user->email ?: ('user-'.$user->id)));
        $displayName = trim((string) $user->name);
        if ($displayName === '') {
            $displayName = $userName;
        }

        // Platform authenticator + userVerification=required + residentKey=preferred
        $args = $webAuthn->getCreateArgs(
            $userHandle,
            $userName,
            $displayName,
            60,
            'preferred',
            'required',
            false,
            $excludeIds
        );

        $challengeBinary = $webAuthn->getChallenge()->getBinaryString();
        $challengeB64 = $this->base64UrlEncode($challengeBinary);

        $request->session()->put(self::REG_CHALLENGE_SESSION_KEY, [
            'challenge' => $challengeB64,
            'user_id' => (int) $user->id,
            'rp_id' => $rpId,
            'origin' => $origin,
            'expires_at' => now()->addSeconds(self::CHALLENGE_TTL_SECONDS)->timestamp,
        ]);

        return $this->serializeCreateOptions($args, $excludeTransportsById);
    }

    /**
     * Memverifikasi attestation WebAuthn dan menyimpan credential ID + public key + counter tanpa data biometrik mentah.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyAndStoreRegistration(User $user, Request $request, array $payload): UserWebauthnCredential
    {
        $sessionData = $request->session()->pull(self::REG_CHALLENGE_SESSION_KEY);
        if (! is_array($sessionData)) {
            throw new RuntimeException('Sesi pendaftaran passkey tidak ditemukan atau sudah kedaluwarsa.');
        }

        if ((int) ($sessionData['expires_at'] ?? 0) < now()->timestamp) {
            throw new RuntimeException('Challenge pendaftaran sudah kedaluwarsa. Silakan ulangi proses aktivasi.');
        }

        if ((int) ($sessionData['user_id'] ?? 0) !== (int) $user->id) {
            throw new RuntimeException('Sesi pendaftaran tidak sesuai dengan akun yang sedang login.');
        }

        $rpId = (string) ($sessionData['rp_id'] ?? '');
        $expectedOrigin = (string) ($sessionData['origin'] ?? '');
        $challengeBinary = $this->base64UrlDecode((string) ($sessionData['challenge'] ?? ''));

        if ($rpId === '' || $expectedOrigin === '' || $challengeBinary === '') {
            throw new RuntimeException('Data sesi pendaftaran passkey tidak valid.');
        }

        $clientDataJSON = $this->base64UrlDecode((string) ($payload['clientDataJSON'] ?? ''));
        $attestationObject = $this->base64UrlDecode((string) ($payload['attestationObject'] ?? ''));

        if ($clientDataJSON === '' || $attestationObject === '') {
            throw new RuntimeException('Respons autentikasi perangkat tidak lengkap.');
        }

        $this->assertStrictOrigin($clientDataJSON, $expectedOrigin, $rpId);

        $webAuthn = $this->makeWebAuthn($rpId);

        try {
            $data = $webAuthn->processCreate(
                $clientDataJSON,
                $attestationObject,
                $challengeBinary,
                true,   // requireUserVerification (biometrik/PIN perangkat wajib)
                true,   // requireUserPresent
                false,  // failIfRootMismatch (allow platform none/self attestation)
                true    // requireCtsProfileMatch
            );
        } catch (WebAuthnException $e) {
            throw new RuntimeException($this->translateWebAuthnError($e), 0, $e);
        }

        $credentialIdBinary = (string) $data->credentialId;
        if ($credentialIdBinary === '' || empty($data->credentialPublicKey)) {
            throw new RuntimeException('Kredensial perangkat tidak dapat diverifikasi.');
        }

        $credentialIdB64 = $this->base64UrlEncode($credentialIdBinary);
        $credentialIdHash = hash('sha256', $credentialIdBinary);
        $aaguid = isset($data->AAGUID) && is_string($data->AAGUID) && $data->AAGUID !== ''
            ? bin2hex($data->AAGUID)
            : null;

        $transports = $this->sanitizeTransports($payload['transports'] ?? []);
        $label = $this->sanitizeDeviceLabel($payload['device_label'] ?? null, (string) $request->userAgent());
        $signCount = max(0, (int) ($data->signatureCounter ?? 0));

        return DB::transaction(function () use (
            $user,
            $credentialIdHash,
            $credentialIdB64,
            $data,
            $signCount,
            $aaguid,
            $transports,
            $label
        ): UserWebauthnCredential {
            if (UserWebauthnCredential::query()->where('credential_id_hash', $credentialIdHash)->exists()) {
                throw new RuntimeException('Perangkat/passkey ini sudah terdaftar pada sistem.');
            }

            return UserWebauthnCredential::query()->create([
                'user_id' => $user->id,
                'credential_id_hash' => $credentialIdHash,
                'credential_id' => $credentialIdB64,
                'public_key' => (string) $data->credentialPublicKey,
                'sign_count' => $signCount,
                'aaguid' => $aaguid,
                'transports' => $transports,
                'device_label' => $label,
                'last_used_at' => null,
            ]);
        });
    }

    /**
     * @param  array<int, string>  $hintCredentialIdsB64
     * @return array<string, mixed>
     */
    public function buildAuthenticationOptions(Request $request, array $hintCredentialIdsB64 = []): array
    {
        $context = $this->resolveRelyingPartyContext($request);
        $rpId = $context['rp_id'];
        $origin = $context['origin'];
        $webAuthn = $this->makeWebAuthn($rpId);

        $allowedHashes = [];
        $allowedBinaryIds = [];

        if ($hintCredentialIdsB64 !== [] && Schema::hasTable('user_webauthn_credentials')) {
            $candidateHashes = [];
            foreach (array_slice($hintCredentialIdsB64, 0, 10) as $b64) {
                if (! is_string($b64) || strlen($b64) > 512) {
                    continue;
                }
                $bin = $this->base64UrlDecode($b64);
                if ($bin !== '') {
                    $candidateHashes[] = hash('sha256', $bin);
                }
            }

            if ($candidateHashes !== []) {
                $matched = UserWebauthnCredential::query()
                    ->whereIn('credential_id_hash', array_unique($candidateHashes))
                    ->get(['credential_id', 'credential_id_hash']);

                foreach ($matched as $cred) {
                    $bin = $this->base64UrlDecode((string) $cred->credential_id);
                    if ($bin !== '') {
                        $allowedBinaryIds[] = $bin;
                        $allowedHashes[] = (string) $cred->credential_id_hash;
                    }
                }
            }
        }

        $args = $webAuthn->getGetArgs(
            $allowedBinaryIds,
            60,
            false,
            false,
            false,
            false,
            true,
            'required'
        );

        $challengeBinary = $webAuthn->getChallenge()->getBinaryString();
        $challengeB64 = $this->base64UrlEncode($challengeBinary);

        $request->session()->put(self::AUTH_CHALLENGE_SESSION_KEY, [
            'challenge' => $challengeB64,
            'rp_id' => $rpId,
            'origin' => $origin,
            'allowed_hashes' => $allowedHashes,
            'expires_at' => now()->addSeconds(self::CHALLENGE_TTL_SECONDS)->timestamp,
        ]);

        return $this->serializeGetOptions($args);
    }

    /**
     * Memverifikasi signature, challenge, origin, RP ID, UV, userHandle, dan counter secara ketat.
     *
     * @param  array<string, mixed>  $payload
     * @return array{user: User, credential: UserWebauthnCredential}
     */
    public function verifyAuthentication(Request $request, array $payload): array
    {
        $sessionData = $request->session()->pull(self::AUTH_CHALLENGE_SESSION_KEY);
        if (! is_array($sessionData)) {
            throw new RuntimeException('Sesi autentikasi biometrik tidak ditemukan atau sudah kedaluwarsa.');
        }

        if ((int) ($sessionData['expires_at'] ?? 0) < now()->timestamp) {
            throw new RuntimeException('Challenge autentikasi sudah kedaluwarsa. Silakan coba lagi.');
        }

        $rpId = (string) ($sessionData['rp_id'] ?? '');
        $expectedOrigin = (string) ($sessionData['origin'] ?? '');
        $challengeBinary = $this->base64UrlDecode((string) ($sessionData['challenge'] ?? ''));
        $allowedHashes = is_array($sessionData['allowed_hashes'] ?? null) ? $sessionData['allowed_hashes'] : [];

        if ($rpId === '' || $expectedOrigin === '' || $challengeBinary === '') {
            throw new RuntimeException('Data sesi autentikasi biometrik tidak valid.');
        }

        $credentialIdBinary = $this->base64UrlDecode((string) ($payload['id'] ?? ''));
        $clientDataJSON = $this->base64UrlDecode((string) ($payload['clientDataJSON'] ?? ''));
        $authenticatorData = $this->base64UrlDecode((string) ($payload['authenticatorData'] ?? ''));
        $signature = $this->base64UrlDecode((string) ($payload['signature'] ?? ''));
        $userHandleB64 = (string) ($payload['userHandle'] ?? '');

        if ($credentialIdBinary === '' || $clientDataJSON === '' || $authenticatorData === '' || $signature === '') {
            throw new RuntimeException('Respons autentikasi biometrik tidak lengkap.');
        }

        $this->assertStrictOrigin($clientDataJSON, $expectedOrigin, $rpId);

        $credentialIdHash = hash('sha256', $credentialIdBinary);
        if ($allowedHashes !== [] && ! in_array($credentialIdHash, $allowedHashes, true)) {
            throw new RuntimeException('Kredensial biometrik tidak sesuai dengan permintaan.');
        }

        $webAuthn = $this->makeWebAuthn($rpId);

        return DB::transaction(function () use (
            $webAuthn,
            $credentialIdHash,
            $clientDataJSON,
            $authenticatorData,
            $signature,
            $challengeBinary,
            $userHandleB64
        ): array {
            $credential = UserWebauthnCredential::query()
                ->where('credential_id_hash', $credentialIdHash)
                ->lockForUpdate()
                ->first();

            if (! $credential instanceof UserWebauthnCredential) {
                throw new RuntimeException('Passkey tidak terdaftar atau sudah dicabut.');
            }

            if ($userHandleB64 !== '') {
                $userHandleBinary = $this->base64UrlDecode($userHandleB64);
                $expectedHandle = $this->encodeUserHandle((int) $credential->user_id);
                if (! hash_equals($expectedHandle, $userHandleBinary)) {
                    throw new RuntimeException('Identitas pemilik passkey tidak cocok.');
                }
            }

            $user = User::query()->find((int) $credential->user_id);
            if (! $user instanceof User) {
                throw new RuntimeException('Akun pemilik passkey tidak ditemukan.');
            }

            try {
                $webAuthn->processGet(
                    $clientDataJSON,
                    $authenticatorData,
                    $signature,
                    (string) $credential->public_key,
                    $challengeBinary,
                    (int) $credential->sign_count,
                    true,   // requireUserVerification
                    true    // requireUserPresent
                );
            } catch (WebAuthnException $e) {
                throw new RuntimeException($this->translateWebAuthnError($e), 0, $e);
            }

            $newCounter = $webAuthn->getSignatureCounter();
            if (is_int($newCounter) && $newCounter > (int) $credential->sign_count) {
                $credential->sign_count = $newCounter;
            }
            $credential->last_used_at = now();
            $credential->save();

            return [
                'user' => $user,
                'credential' => $credential,
            ];
        });
    }

    /**
     * @return Collection<int, UserWebauthnCredential>
     */
    public function getUserPasskeys(User $user): Collection
    {
        if (! Schema::hasTable('user_webauthn_credentials')) {
            return collect();
        }

        return UserWebauthnCredential::query()
            ->where('user_id', $user->id)
            ->orderByDesc('last_used_at')
            ->orderByDesc('created_at')
            ->get(['id', 'credential_id', 'device_label', 'last_used_at', 'created_at']);
    }

    public function hasPasskey(User $user): bool
    {
        if (! Schema::hasTable('user_webauthn_credentials')) {
            return false;
        }

        return UserWebauthnCredential::query()
            ->where('user_id', $user->id)
            ->exists();
    }

    public function revokePasskey(User $user, int $credentialRowId): ?string
    {
        if (! Schema::hasTable('user_webauthn_credentials')) {
            return null;
        }

        $credential = UserWebauthnCredential::query()
            ->where('user_id', $user->id)
            ->whereKey($credentialRowId)
            ->first();

        if (! $credential instanceof UserWebauthnCredential) {
            return null;
        }

        $credentialIdB64 = (string) $credential->credential_id;
        $credential->delete();

        return $credentialIdB64;
    }

    public function encodeUserHandle(int $userId): string
    {
        return pack('J', $userId);
    }

    public function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }

    public function base64UrlDecode(string $encoded): string
    {
        $trimmed = trim($encoded);
        if ($trimmed === '') {
            return '';
        }

        $padded = strtr($trimmed, '-_', '+/');
        $remainder = strlen($padded) % 4;
        if ($remainder > 0) {
            $padded .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode($padded, true);

        return is_string($decoded) ? $decoded : '';
    }

    private function makeWebAuthn(string $rpId): WebAuthn
    {
        $rpName = trim((string) config('webauthn.rp_name', self::DEFAULT_RP_NAME));
        if ($rpName === '') {
            $rpName = self::DEFAULT_RP_NAME;
        }

        return new WebAuthn($rpName, $rpId, null, false);
    }

    /**
     * Menentukan RP ID dan Origin WebAuthn secara dinamis berdasarkan host request yang tervalidasi
     * terhadap environment dan konfigurasi aplikasi, tanpa hardcode domain production.
     *
     * @return array{rp_id: string, origin: string}
     */
    public function resolveRelyingPartyContext(Request $request): array
    {
        $isLocalEnv = app()->environment(['local', 'testing']);
        $requestHost = $this->normalizeHost((string) $request->getHost());
        $requestScheme = strtolower((string) $request->getScheme());
        $requestOrigin = $this->normalizeOrigin($request->getSchemeAndHttpHost());

        if ($requestHost === '') {
            throw new RuntimeException('Host aplikasi tidak valid untuk WebAuthn.');
        }

        if ($this->isIpAddress($requestHost)) {
            if ($isLocalEnv && in_array($requestHost, ['127.0.0.1', '::1'], true)) {
                $port = $request->getPort();
                $suggestedUrl = 'http://localhost'.($port && $port !== 80 ? ':'.$port : '');
                throw new RuntimeException(
                    "WebAuthn tidak mendukung alamat IP ({$requestHost}). Buka aplikasi melalui {$suggestedUrl} untuk menggunakan passkey."
                );
            }

            throw new RuntimeException('WebAuthn membutuhkan nama domain valid, bukan alamat IP.');
        }

        // Validasi override eksplisit dari config/webauthn.php jika diisi
        $configuredRpId = $this->normalizeHost((string) config('webauthn.rp_id', ''));
        $configuredOrigin = $this->normalizeOrigin((string) config('webauthn.origin', ''));
        $appUrlOrigin = $this->normalizeOrigin((string) config('app.url', ''));
        $appUrlHost = $appUrlOrigin !== '' ? $this->normalizeHost((string) parse_url($appUrlOrigin, PHP_URL_HOST)) : '';

        $allowedOrigins = [];
        if ($configuredOrigin !== '') {
            $allowedOrigins[] = $configuredOrigin;
        }
        if ($appUrlOrigin !== '') {
            $allowedOrigins[] = $appUrlOrigin;
        }
        foreach ((array) config('webauthn.allowed_origins', []) as $candidate) {
            $normalized = $this->normalizeOrigin((string) $candidate);
            if ($normalized !== '') {
                $allowedOrigins[] = $normalized;
            }
        }
        $allowedOrigins = array_values(array_unique($allowedOrigins));

        // Lingkungan local/testing: izinkan localhost dengan port aktual, tanpa mengadopsi domain production
        if ($requestHost === 'localhost') {
            if (! $isLocalEnv && ! $this->originMatchesHost($appUrlOrigin, 'localhost') && ! $this->listContainsHost($allowedOrigins, 'localhost')) {
                throw new RuntimeException('Origin localhost tidak diizinkan pada environment production.');
            }

            if ($configuredRpId !== '' && $configuredRpId !== 'localhost') {
                throw new RuntimeException(
                    'Konfigurasi WEBAUTHN_RP_ID tidak cocok dengan localhost. Kosongkan WEBAUTHN_RP_ID atau sesuaikan environment.'
                );
            }

            $port = $request->getPort();
            $scheme = $requestScheme === 'https' ? 'https' : 'http';
            $defaultPort = $scheme === 'https' ? 443 : 80;
            $effectiveOrigin = $scheme.'://localhost'.($port && $port !== $defaultPort ? ':'.$port : '');

            if ($configuredOrigin !== '' && $configuredOrigin !== $effectiveOrigin) {
                throw new RuntimeException(
                    'Konfigurasi WEBAUTHN_ORIGIN tidak cocok dengan origin localhost saat ini.'
                );
            }

            return [
                'rp_id' => 'localhost',
                'origin' => $effectiveOrigin,
            ];
        }

        // Non-localhost wajib HTTPS (baik local tunnel maupun production)
        $isHttpsRequest = $requestScheme === 'https' || $request->isSecure();
        $matchingHttpsOrigin = $this->findMatchingAllowedOrigin($allowedOrigins, $requestHost, 'https');

        // Jika di belakang reverse proxy HTTPS tetapi request internal terlihat HTTP, izinkan hanya bila APP_URL/config cocok exact host & HTTPS
        if (! $isHttpsRequest && $matchingHttpsOrigin !== null) {
            $expectedOrigin = $matchingHttpsOrigin;
        } elseif ($isHttpsRequest) {
            if (! in_array($requestOrigin, $allowedOrigins, true)) {
                throw new RuntimeException('Domain saat ini tidak terdaftar pada origin aplikasi yang diizinkan untuk WebAuthn.');
            }
            $expectedOrigin = $requestOrigin;
        } else {
            throw new RuntimeException('WebAuthn membutuhkan koneksi HTTPS untuk domain selain localhost.');
        }

        $rpId = $configuredRpId !== '' ? $configuredRpId : ($appUrlHost !== '' && $this->hostMatchesRpId($requestHost, $appUrlHost) ? $appUrlHost : $requestHost);

        if ($this->isIpAddress($rpId) || ! $this->hostMatchesRpId($requestHost, $rpId)) {
            throw new RuntimeException('Konfigurasi RP ID WebAuthn tidak valid untuk domain saat ini.');
        }

        if ($rpId === 'localhost') {
            throw new RuntimeException('RP ID localhost tidak dapat digunakan untuk domain non-localhost.');
        }

        return [
            'rp_id' => $rpId,
            'origin' => $expectedOrigin,
        ];
    }

    private function normalizeHost(string $raw): string
    {
        $trimmed = strtolower(trim($raw));
        if ($trimmed === '') {
            return '';
        }

        // Bersihkan kurung IPv6 seperti [::1]
        if (str_starts_with($trimmed, '[') && str_ends_with($trimmed, ']')) {
            $trimmed = substr($trimmed, 1, -1);
        }

        // Tolak nilai yang menyisipkan skema, path, atau port pada host/RP ID
        if (str_contains($trimmed, '://') || str_contains($trimmed, '/') || str_contains($trimmed, '?')) {
            return '';
        }

        // Pisahkan port bila bukan alamat IPv6 murni
        if (substr_count($trimmed, ':') === 1) {
            [$trimmed] = explode(':', $trimmed, 2);
        }

        return rtrim($trimmed, '.');
    }

    private function normalizeOrigin(string $raw): string
    {
        $trimmed = strtolower(rtrim(trim($raw), '/'));
        if ($trimmed === '') {
            return '';
        }

        $parts = parse_url($trimmed);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return '';
        }

        $scheme = strtolower((string) $parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            return '';
        }

        $host = $this->normalizeHost((string) $parts['host']);
        if ($host === '') {
            return '';
        }

        $port = isset($parts['port']) ? (int) $parts['port'] : null;
        $defaultPort = $scheme === 'https' ? 443 : 80;
        $formattedHost = str_contains($host, ':') ? '['.$host.']' : $host;

        return $scheme.'://'.$formattedHost.($port && $port !== $defaultPort ? ':'.$port : '');
    }

    private function isIpAddress(string $host): bool
    {
        return filter_var($host, FILTER_VALIDATE_IP) !== false;
    }

    private function hostMatchesRpId(string $host, string $rpId): bool
    {
        return $host === $rpId || str_ends_with($host, '.'.$rpId);
    }

    private function originMatchesHost(string $origin, string $host): bool
    {
        if ($origin === '') {
            return false;
        }

        return $this->normalizeHost((string) parse_url($origin, PHP_URL_HOST)) === $host;
    }

    /**
     * @param  array<int, string>  $origins
     */
    private function listContainsHost(array $origins, string $host): bool
    {
        foreach ($origins as $origin) {
            if ($this->originMatchesHost($origin, $host)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, string>  $origins
     */
    private function findMatchingAllowedOrigin(array $origins, string $host, string $requiredScheme): ?string
    {
        foreach ($origins as $origin) {
            $scheme = strtolower((string) parse_url($origin, PHP_URL_SCHEME));
            if ($scheme === $requiredScheme && $this->originMatchesHost($origin, $host)) {
                return $origin;
            }
        }

        return null;
    }

    private function assertStrictOrigin(string $clientDataJSON, string $expectedOrigin, string $rpId): void
    {
        $decoded = json_decode($clientDataJSON, true);
        if (! is_array($decoded) || ! is_string($decoded['origin'] ?? null)) {
            throw new RuntimeException('Origin autentikasi tidak valid.');
        }

        $origin = $this->normalizeOrigin($decoded['origin']);
        $expected = $this->normalizeOrigin($expectedOrigin);

        if ($origin === '' || $expected === '' || ! hash_equals($expected, $origin)) {
            throw new RuntimeException('Origin autentikasi tidak sesuai dengan domain aplikasi.');
        }

        $originScheme = strtolower((string) parse_url($origin, PHP_URL_SCHEME));
        if ($rpId !== 'localhost' && $originScheme !== 'https') {
            throw new RuntimeException('Origin WebAuthn wajib menggunakan HTTPS.');
        }

        $originHost = $this->normalizeHost((string) parse_url($origin, PHP_URL_HOST));
        if ($originHost === '' || ! $this->hostMatchesRpId($originHost, $rpId)) {
            throw new RuntimeException('RP ID autentikasi tidak sesuai.');
        }
    }

    /**
     * @param  array<string, array<int, string>>  $excludeTransportsById
     * @return array<string, mixed>
     */
    private function serializeCreateOptions(\stdClass $args, array $excludeTransportsById = []): array
    {
        $pk = $args->publicKey;
        $exclude = [];
        foreach (($pk->excludeCredentials ?? []) as $item) {
            $credIdB64 = $this->base64UrlEncode($item->id->getBinaryString());
            $exclude[] = [
                'type' => (string) $item->type,
                'id' => $credIdB64,
                'transports' => $excludeTransportsById[$credIdB64] ?? ['internal'],
            ];
        }

        // Konsisten lintas environment (Windows/Linux): prioritaskan ES256 (-7) lalu RS256 (-257)
        // agar ext-sodium/Ed25519 di Linux tidak menyisipkan alg -8 di depan ES256 yang dapat
        // memicu kegagalan Credential Manager pada sebagian perangkat Android/platform.
        $pubKeyCredParams = [
            ['type' => 'public-key', 'alg' => -7],
            ['type' => 'public-key', 'alg' => -257],
        ];

        // Gunakan attestation "none" karena verifikasi CA root tidak diaktifkan; "indirect"
        // memicu pemrosesan attestation tambahan di Android Credential Manager / Play Services
        // yang dikenal menyebabkan NotReadableError pada sebagian perangkat HTTPS production.
        return [
            'rp' => [
                'name' => (string) $pk->rp->name,
                'id' => (string) $pk->rp->id,
            ],
            'user' => [
                'id' => $this->base64UrlEncode($pk->user->id->getBinaryString()),
                'name' => (string) $pk->user->name,
                'displayName' => (string) $pk->user->displayName,
            ],
            'challenge' => $this->base64UrlEncode($pk->challenge->getBinaryString()),
            'pubKeyCredParams' => $pubKeyCredParams,
            'timeout' => (int) ($pk->timeout ?? 60000),
            'attestation' => 'none',
            'authenticatorSelection' => [
                'authenticatorAttachment' => (string) ($pk->authenticatorSelection->authenticatorAttachment ?? 'platform'),
                'userVerification' => (string) ($pk->authenticatorSelection->userVerification ?? 'required'),
                'residentKey' => (string) ($pk->authenticatorSelection->residentKey ?? 'preferred'),
                'requireResidentKey' => (bool) ($pk->authenticatorSelection->requireResidentKey ?? false),
            ],
            'excludeCredentials' => $exclude,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeGetOptions(\stdClass $args): array
    {
        $pk = $args->publicKey;
        $result = [
            'challenge' => $this->base64UrlEncode($pk->challenge->getBinaryString()),
            'timeout' => (int) ($pk->timeout ?? 60000),
            'rpId' => (string) $pk->rpId,
            'userVerification' => (string) ($pk->userVerification ?? 'required'),
        ];

        if (! empty($pk->allowCredentials)) {
            $allow = [];
            foreach ($pk->allowCredentials as $item) {
                $allow[] = [
                    'type' => (string) $item->type,
                    'id' => $this->base64UrlEncode($item->id->getBinaryString()),
                    'transports' => ['internal'],
                ];
            }
            $result['allowCredentials'] = $allow;
        }

        return $result;
    }

    /**
     * @param  mixed  $raw
     * @return array<int, string>
     */
    private function sanitizeTransports(mixed $raw): array
    {
        if (! is_array($raw)) {
            return ['internal'];
        }

        $allowed = ['internal', 'hybrid', 'usb', 'nfc', 'ble'];
        $clean = [];
        foreach ($raw as $item) {
            $v = strtolower(trim((string) $item));
            if (in_array($v, $allowed, true) && ! in_array($v, $clean, true)) {
                $clean[] = $v;
            }
        }

        return $clean !== [] ? $clean : ['internal'];
    }

    private function sanitizeDeviceLabel(mixed $customLabel, string $userAgent): string
    {
        if (is_string($customLabel)) {
            $trimmed = trim(preg_replace('/\s+/', ' ', $customLabel) ?? '');
            if ($trimmed !== '') {
                return mb_substr($trimmed, 0, 120);
            }
        }

        $ua = strtolower($userAgent);
        $browser = match (true) {
            str_contains($ua, 'edg/') || str_contains($ua, 'edga/') => 'Edge',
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

        return "Passkey {$browser} di {$os}";
    }

    private function translateWebAuthnError(WebAuthnException $e): string
    {
        return match ($e->getCode()) {
            WebAuthnException::INVALID_CHALLENGE => 'Challenge autentikasi tidak valid atau telah dipakai.',
            WebAuthnException::INVALID_ORIGIN => 'Origin perangkat tidak sesuai dengan domain WEBPKL.',
            WebAuthnException::INVALID_RELYING_PARTY => 'Domain RP ID tidak cocok.',
            WebAuthnException::INVALID_SIGNATURE => 'Tanda tangan kriptografi passkey tidak valid.',
            WebAuthnException::SIGNATURE_COUNTER => 'Verifikasi keamanan counter perangkat gagal (kemungkinan replay atau duplikasi).',
            WebAuthnException::USER_VERIFICATED => 'Verifikasi pengguna (sidik jari/wajah/PIN perangkat) wajib dilakukan.',
            WebAuthnException::USER_PRESENT => 'Kehadiran pengguna pada perangkat tidak terdeteksi.',
            default => 'Verifikasi WebAuthn gagal. Silakan coba kembali.',
        };
    }
}
