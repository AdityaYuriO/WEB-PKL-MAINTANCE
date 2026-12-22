<?php

namespace App\Services\Auth;

use App\Mail\ForgotPasswordOtpMail;
use App\Models\DataPribadi;
use App\Models\DataPribadiPersuratan;
use App\Models\Guru;
use App\Models\Iduka;
use App\Models\User;
use App\Services\Admin\AdminSessionManagementService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Timebox;

class ForgotPasswordOtpService
{
    public const TOKEN_PREFIX = 'pwd_otp_uid:';
    public const OTP_LENGTH = 6;
    public const OTP_TTL_SECONDS = 300;
    public const RESEND_COOLDOWN_SECONDS = 60;
    public const RESEND_WINDOW_SECONDS = 900;
    public const MAX_RESENDS_PER_WINDOW = 3;
    public const MAX_OTP_ATTEMPTS = 5;
    public const RESET_TOKEN_TTL_SECONDS = 600;

    private const MIN_RESPONSE_US = 200000;
    private const DUMMY_HASH_SECRET = 'webpkl-fpw-dummy-timing-shield';
    private const DISABLED_STATUSES = ['nonaktif', 'disabled', 'banned', 'inactive'];

    public function __construct(
        private readonly AdminSessionManagementService $sessionManagementService,
    ) {
    }

    /**
     * Memulai permintaan OTP dari input NIP tanpa membocorkan status registrasi akun/email.
     *
     * @return array{
     *     cid: string,
     *     uid: int|null,
     *     masked_email: string|null,
     *     sent_at: int,
     *     expires_at: int,
     *     resends: int,
     *     attempts: int,
     *     verified: bool,
     *     reset_token: string|null,
     *     verified_at: int|null
     * }
     */
    public function requestOtpForNip(string $nip): array
    {
        $normalizedNip = trim($nip);
        $now = now()->timestamp;

        return (new Timebox())->call(function () use ($normalizedNip, $now): array {
            $challengeId = $this->generateChallengeId();
            $baseSession = [
                'cid' => $challengeId,
                'uid' => null,
                'masked_email' => null,
                'sent_at' => $now,
                'expires_at' => $now + self::OTP_TTL_SECONDS,
                'resends' => 0,
                'attempts' => 0,
                'verified' => false,
                'reset_token' => null,
                'verified_at' => null,
            ];

            if ($normalizedNip === '') {
                $this->runDummyHashOperation($challengeId);

                return $baseSession;
            }

            $user = $this->findUniqueEligibleUserByNip($normalizedNip);
            if (! $user instanceof User) {
                $this->runDummyHashOperation($challengeId);

                return $baseSession;
            }

            $email = $this->resolveValidRecoveryEmail($user);
            if ($email === null) {
                $this->runDummyHashOperation($challengeId);

                return $baseSession;
            }

            $dispatch = $this->issueAndSendOtp($user, $email, $challengeId, $now, false);
            if ($dispatch['sent'] !== true) {
                $this->runDummyHashOperation($challengeId);

                return $baseSession;
            }

            return [
                'cid' => $challengeId,
                'uid' => (int) $user->id,
                'masked_email' => $this->maskEmail($email),
                'sent_at' => $now,
                'expires_at' => $now + self::OTP_TTL_SECONDS,
                'resends' => (int) $dispatch['resend_count'],
                'attempts' => 0,
                'verified' => false,
                'reset_token' => null,
                'verified_at' => null,
            ];
        }, self::MIN_RESPONSE_US);
    }

    /**
     * Mengirim ulang OTP dalam konteks sesi pemulihan aktif, dengan cooldown dan batas kirim ulang.
     *
     * @param  array<string, mixed>  $sessionState
     * @return array{ok: bool, reason?: string, retry_after?: int, session_state?: array<string, mixed>}
     */
    public function resendOtp(array $sessionState): array
    {
        $now = now()->timestamp;

        return (new Timebox())->call(function () use ($sessionState, $now): array {
            $sentAt = (int) ($sessionState['sent_at'] ?? 0);
            $elapsed = $now - $sentAt;
            if ($sentAt > 0 && $elapsed < self::RESEND_COOLDOWN_SECONDS) {
                return [
                    'ok' => false,
                    'reason' => 'cooldown',
                    'retry_after' => self::RESEND_COOLDOWN_SECONDS - max(0, $elapsed),
                ];
            }

            $currentResends = (int) ($sessionState['resends'] ?? 0);
            if ($currentResends >= self::MAX_RESENDS_PER_WINDOW) {
                return [
                    'ok' => false,
                    'reason' => 'limit_reached',
                ];
            }

            $newChallengeId = $this->generateChallengeId();
            $uid = isset($sessionState['uid']) && is_int($sessionState['uid']) && $sessionState['uid'] > 0
                ? $sessionState['uid']
                : null;

            if ($uid === null) {
                $this->runDummyHashOperation($newChallengeId);

                return [
                    'ok' => true,
                    'session_state' => [
                        'cid' => $newChallengeId,
                        'uid' => null,
                        'masked_email' => null,
                        'sent_at' => $now,
                        'expires_at' => $now + self::OTP_TTL_SECONDS,
                        'resends' => $currentResends + 1,
                        'attempts' => 0,
                        'verified' => false,
                        'reset_token' => null,
                        'verified_at' => null,
                    ],
                ];
            }

            $user = User::query()->find($uid);
            if (! $user instanceof User || ! $this->isUserStatusEligible($user)) {
                $this->runDummyHashOperation($newChallengeId);

                return [
                    'ok' => true,
                    'session_state' => [
                        'cid' => $newChallengeId,
                        'uid' => null,
                        'masked_email' => null,
                        'sent_at' => $now,
                        'expires_at' => $now + self::OTP_TTL_SECONDS,
                        'resends' => $currentResends + 1,
                        'attempts' => 0,
                        'verified' => false,
                        'reset_token' => null,
                        'verified_at' => null,
                    ],
                ];
            }

            $email = $this->resolveValidRecoveryEmail($user);
            if ($email === null) {
                $this->runDummyHashOperation($newChallengeId);

                return [
                    'ok' => true,
                    'session_state' => [
                        'cid' => $newChallengeId,
                        'uid' => null,
                        'masked_email' => null,
                        'sent_at' => $now,
                        'expires_at' => $now + self::OTP_TTL_SECONDS,
                        'resends' => $currentResends + 1,
                        'attempts' => 0,
                        'verified' => false,
                        'reset_token' => null,
                        'verified_at' => null,
                    ],
                ];
            }

            $dispatch = $this->issueAndSendOtp($user, $email, $newChallengeId, $now, true);
            if ($dispatch['reason'] === 'cooldown') {
                return [
                    'ok' => false,
                    'reason' => 'cooldown',
                    'retry_after' => (int) ($dispatch['retry_after'] ?? self::RESEND_COOLDOWN_SECONDS),
                ];
            }

            if ($dispatch['reason'] === 'limit_reached') {
                return [
                    'ok' => false,
                    'reason' => 'limit_reached',
                ];
            }

            if ($dispatch['sent'] !== true) {
                return [
                    'ok' => false,
                    'reason' => 'mail_failed',
                ];
            }

            return [
                'ok' => true,
                'session_state' => [
                    'cid' => $newChallengeId,
                    'uid' => (int) $user->id,
                    'masked_email' => $this->maskEmail($email),
                    'sent_at' => $now,
                    'expires_at' => $now + self::OTP_TTL_SECONDS,
                    'resends' => max($currentResends + 1, (int) $dispatch['resend_count']),
                    'attempts' => 0,
                    'verified' => false,
                    'reset_token' => null,
                    'verified_at' => null,
                ],
            ];
        }, self::MIN_RESPONSE_US);
    }

    /**
     * Memverifikasi OTP 6 digit terhadap hash terikat akun + challenge dan menerbitkan token reset sekali pakai.
     *
     * @param  array<string, mixed>  $sessionState
     * @return array{ok: bool, reason?: string, remaining?: int, session_state?: array<string, mixed>}
     */
    public function verifyOtp(array $sessionState, string $otp): array
    {
        $normalizedOtp = preg_replace('/\D+/', '', $otp) ?? '';
        $now = now()->timestamp;

        return (new Timebox())->call(function () use ($sessionState, $normalizedOtp, $now): array {
            $challengeId = (string) ($sessionState['cid'] ?? '');
            $uid = isset($sessionState['uid']) && is_int($sessionState['uid']) && $sessionState['uid'] > 0
                ? $sessionState['uid']
                : null;

            if ($challengeId === '' || strlen($normalizedOtp) !== self::OTP_LENGTH) {
                $this->runDummyVerifyOperation($challengeId, $normalizedOtp);

                return ['ok' => false, 'reason' => 'invalid'];
            }

            if ($uid === null) {
                $this->runDummyVerifyOperation($challengeId, $normalizedOtp);
                $attempts = (int) ($sessionState['attempts'] ?? 0) + 1;
                if ($attempts >= self::MAX_OTP_ATTEMPTS) {
                    return ['ok' => false, 'reason' => 'too_many_attempts'];
                }

                $sessionState['attempts'] = $attempts;

                return [
                    'ok' => false,
                    'reason' => 'invalid',
                    'remaining' => self::MAX_OTP_ATTEMPTS - $attempts,
                    'session_state' => $sessionState,
                ];
            }

            $tokenKey = $this->tokenKey($uid);

            return DB::transaction(function () use ($tokenKey, $uid, $challengeId, $normalizedOtp, $now, $sessionState): array {
                $row = DB::table('password_reset_tokens')
                    ->where('email', $tokenKey)
                    ->lockForUpdate()
                    ->first();

                if (! $row || ! is_string($row->token ?? null)) {
                    $this->runDummyVerifyOperation($challengeId, $normalizedOtp);

                    return ['ok' => false, 'reason' => 'invalid_or_expired'];
                }

                $payload = $this->decodePayload($row->token);
                if (
                    $payload === null
                    || ! hash_equals((string) ($payload['c'] ?? ''), $challengeId)
                    || (string) ($payload['oh'] ?? '') === ''
                ) {
                    $this->runDummyVerifyOperation($challengeId, $normalizedOtp);

                    return ['ok' => false, 'reason' => 'invalid_or_expired'];
                }

                $sentAt = (int) ($payload['st'] ?? 0);
                if ($sentAt <= 0 || $now > ($sentAt + self::OTP_TTL_SECONDS)) {
                    DB::table('password_reset_tokens')->where('email', $tokenKey)->delete();
                    $this->runDummyVerifyOperation($challengeId, $normalizedOtp);

                    return ['ok' => false, 'reason' => 'expired'];
                }

                $attempts = (int) ($payload['a'] ?? 0);
                if ($attempts >= self::MAX_OTP_ATTEMPTS) {
                    DB::table('password_reset_tokens')->where('email', $tokenKey)->delete();
                    $this->runDummyVerifyOperation($challengeId, $normalizedOtp);

                    return ['ok' => false, 'reason' => 'too_many_attempts'];
                }

                $isMatch = Hash::check(
                    $this->otpHashInput($uid, $challengeId, $normalizedOtp),
                    (string) $payload['oh']
                );

                if (! $isMatch) {
                    $attempts++;
                    if ($attempts >= self::MAX_OTP_ATTEMPTS) {
                        DB::table('password_reset_tokens')->where('email', $tokenKey)->delete();

                        return ['ok' => false, 'reason' => 'too_many_attempts'];
                    }

                    $payload['a'] = $attempts;
                    DB::table('password_reset_tokens')
                        ->where('email', $tokenKey)
                        ->update([
                            'token' => $this->encodePayload($payload),
                        ]);

                    $sessionState['attempts'] = $attempts;

                    return [
                        'ok' => false,
                        'reason' => 'invalid',
                        'remaining' => self::MAX_OTP_ATTEMPTS - $attempts,
                        'session_state' => $sessionState,
                    ];
                }

                $plainResetToken = bin2hex(random_bytes(32));
                $payload['oh'] = '';
                $payload['rh'] = Hash::make($this->resetTokenHashInput($uid, $challengeId, $plainResetToken));
                $payload['a'] = 0;
                $payload['vt'] = $now;

                DB::table('password_reset_tokens')
                    ->where('email', $tokenKey)
                    ->update([
                        'token' => $this->encodePayload($payload),
                        'created_at' => now(),
                    ]);

                $sessionState['verified'] = true;
                $sessionState['reset_token'] = $plainResetToken;
                $sessionState['verified_at'] = $now;
                $sessionState['attempts'] = 0;

                return [
                    'ok' => true,
                    'session_state' => $sessionState,
                ];
            });
        }, self::MIN_RESPONSE_US);
    }

    /**
     * Memastikan token pemulihan terverifikasi masih sah dan terikat pada akun & challenge yang sama.
     *
     * @param  array<string, mixed>  $sessionState
     */
    public function validateResetSessionState(array $sessionState): bool
    {
        if (($sessionState['verified'] ?? false) !== true) {
            return false;
        }

        $uid = isset($sessionState['uid']) && is_int($sessionState['uid']) && $sessionState['uid'] > 0
            ? $sessionState['uid']
            : null;
        $challengeId = (string) ($sessionState['cid'] ?? '');
        $plainResetToken = (string) ($sessionState['reset_token'] ?? '');

        if ($uid === null || $challengeId === '' || strlen($plainResetToken) !== 64) {
            return false;
        }

        $row = DB::table('password_reset_tokens')
            ->where('email', $this->tokenKey($uid))
            ->first();

        if (! $row || ! is_string($row->token ?? null)) {
            return false;
        }

        $payload = $this->decodePayload($row->token);
        if (
            $payload === null
            || ! hash_equals((string) ($payload['c'] ?? ''), $challengeId)
            || (string) ($payload['oh'] ?? '') !== ''
            || (string) ($payload['rh'] ?? '') === ''
        ) {
            return false;
        }

        $verifiedAt = (int) ($payload['vt'] ?? 0);
        if ($verifiedAt <= 0 || now()->timestamp > ($verifiedAt + self::RESET_TOKEN_TTL_SECONDS)) {
            return false;
        }

        return Hash::check(
            $this->resetTokenHashInput($uid, $challengeId, $plainResetToken),
            (string) $payload['rh']
        );
    }

    /**
     * Mengganti password secara atomik dan sekali pakai tanpa mengubah role, status, atau data akun lain.
     *
     * @param  array<string, mixed>  $sessionState
     */
    public function completePasswordReset(array $sessionState, string $newPassword): bool
    {
        if (($sessionState['verified'] ?? false) !== true) {
            return false;
        }

        $uid = isset($sessionState['uid']) && is_int($sessionState['uid']) && $sessionState['uid'] > 0
            ? $sessionState['uid']
            : null;
        $challengeId = (string) ($sessionState['cid'] ?? '');
        $plainResetToken = (string) ($sessionState['reset_token'] ?? '');

        if ($uid === null || $challengeId === '' || strlen($plainResetToken) !== 64) {
            return false;
        }

        $tokenKey = $this->tokenKey($uid);
        $now = now()->timestamp;

        $updated = DB::transaction(function () use ($uid, $tokenKey, $challengeId, $plainResetToken, $newPassword, $now): bool {
            $user = User::query()->whereKey($uid)->lockForUpdate()->first();
            if (! $user instanceof User) {
                return false;
            }

            $row = DB::table('password_reset_tokens')
                ->where('email', $tokenKey)
                ->lockForUpdate()
                ->first();

            if (! $row || ! is_string($row->token ?? null)) {
                return false;
            }

            $payload = $this->decodePayload($row->token);
            if (
                $payload === null
                || ! hash_equals((string) ($payload['c'] ?? ''), $challengeId)
                || (string) ($payload['oh'] ?? '') !== ''
                || (string) ($payload['rh'] ?? '') === ''
            ) {
                return false;
            }

            $verifiedAt = (int) ($payload['vt'] ?? 0);
            if ($verifiedAt <= 0 || $now > ($verifiedAt + self::RESET_TOKEN_TTL_SECONDS)) {
                DB::table('password_reset_tokens')->where('email', $tokenKey)->delete();

                return false;
            }

            if (! Hash::check($this->resetTokenHashInput($uid, $challengeId, $plainResetToken), (string) $payload['rh'])) {
                return false;
            }

            DB::table('password_reset_tokens')->where('email', $tokenKey)->delete();

            $updateData = [
                'password' => Hash::make($newPassword),
                'remember_token' => Str::random(60),
            ];
            if (Schema::hasColumn('users', 'updated_at')) {
                $updateData['updated_at'] = now();
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update($updateData);

            return true;
        });

        if (! $updated) {
            return false;
        }

        $this->sessionManagementService->revokeAllSessionsForUser($uid);

        return true;
    }

    /**
     * Menyelesaikan email pemulihan valid untuk seluruh role WebPKL tanpa mencampur email perusahaan siswa.
     */
    public function resolveValidRecoveryEmail(User $user): ?string
    {
        $primary = $this->normalizeEmailCandidate($user->email);
        if ($primary !== null) {
            return $primary;
        }

        $role = strtolower(trim((string) $user->role));

        if ($role === 'siswa' && Schema::hasTable('data_pribadis') && Schema::hasColumn('data_pribadis', 'email')) {
            $email = DataPribadi::query()
                ->where('user_id', $user->id)
                ->value('email');

            return $this->normalizeEmailCandidate($email);
        }

        if ($role === 'guru' && Schema::hasTable('gurus') && Schema::hasColumn('gurus', 'email')) {
            $email = Guru::query()
                ->where('user_id', $user->id)
                ->value('email');

            return $this->normalizeEmailCandidate($email);
        }

        if ($role === 'iduka' && Schema::hasTable('idukas') && Schema::hasColumn('idukas', 'email')) {
            $email = Iduka::query()
                ->where('user_id', $user->id)
                ->value('email');

            $normalized = $this->normalizeEmailCandidate($email);
            if ($normalized !== null) {
                return $normalized;
            }

            if ($user->iduka_id) {
                $linkedEmail = Iduka::query()
                    ->whereKey($user->iduka_id)
                    ->value('email');

                return $this->normalizeEmailCandidate($linkedEmail);
            }
        }

        if ($role === 'persuratan' && Schema::hasTable('data_pribadi_persuratans') && Schema::hasColumn('data_pribadi_persuratans', 'email')) {
            $email = DataPribadiPersuratan::query()
                ->where('user_id', $user->id)
                ->value('email');

            return $this->normalizeEmailCandidate($email);
        }

        return null;
    }

    /**
     * Menyamarkan alamat email untuk ditampilkan ke pengguna (contoh: yu***@gmail.com).
     */
    public function maskEmail(string $email): string
    {
        $trimmed = trim($email);
        $atPos = strrpos($trimmed, '@');
        if ($atPos === false || $atPos === 0) {
            return '***';
        }

        $local = substr($trimmed, 0, $atPos);
        $domain = substr($trimmed, $atPos + 1);
        $length = mb_strlen($local);

        if ($length <= 1) {
            return '***@'.$domain;
        }

        if ($length === 2) {
            return mb_substr($local, 0, 1).'***@'.$domain;
        }

        return mb_substr($local, 0, 2).'***@'.$domain;
    }

    public function isValidEmail(?string $email): bool
    {
        return $this->normalizeEmailCandidate($email) !== null;
    }

    public function tokenKey(int $userId): string
    {
        return self::TOKEN_PREFIX.$userId;
    }

    /**
     * @return array{sent: bool, reason: string|null, retry_after?: int, resend_count: int}
     */
    private function issueAndSendOtp(User $user, string $email, string $challengeId, int $now, bool $isResend): array
    {
        $tokenKey = $this->tokenKey((int) $user->id);
        $otp = $this->generateOtpCode();
        $otpHash = Hash::make($this->otpHashInput((int) $user->id, $challengeId, $otp));

        $previousSnapshot = null;
        $resendCount = 0;

        $reservation = DB::transaction(function () use ($user, $tokenKey, $challengeId, $otpHash, $now, $isResend, &$previousSnapshot, &$resendCount): array {
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->first();
            if (! $lockedUser instanceof User) {
                return ['ok' => false, 'reason' => 'user_missing'];
            }

            $existingRow = DB::table('password_reset_tokens')
                ->where('email', $tokenKey)
                ->lockForUpdate()
                ->first();

            if ($existingRow && is_string($existingRow->token ?? null)) {
                $previousSnapshot = [
                    'token' => $existingRow->token,
                    'created_at' => $existingRow->created_at ?? now(),
                ];

                $existing = $this->decodePayload($existingRow->token);
                if ($existing !== null) {
                    $lastSentAt = (int) ($existing['st'] ?? 0);
                    $elapsed = $now - $lastSentAt;

                    if ($lastSentAt > 0 && $elapsed < self::RESEND_COOLDOWN_SECONDS) {
                        return [
                            'ok' => false,
                            'reason' => 'cooldown',
                            'retry_after' => self::RESEND_COOLDOWN_SECONDS - max(0, $elapsed),
                        ];
                    }

                    $windowStart = (int) ($existing['ws'] ?? 0);
                    if ($windowStart > 0 && ($now - $windowStart) < self::RESEND_WINDOW_SECONDS) {
                        $nextResend = (int) ($existing['r'] ?? 0) + 1;
                        if ($nextResend > self::MAX_RESENDS_PER_WINDOW) {
                            return ['ok' => false, 'reason' => 'limit_reached'];
                        }
                        $resendCount = $nextResend;
                    } else {
                        $windowStart = $now;
                        $resendCount = $isResend ? 1 : 0;
                    }
                } else {
                    $windowStart = $now;
                    $resendCount = $isResend ? 1 : 0;
                }
            } else {
                $windowStart = $now;
                $resendCount = $isResend ? 1 : 0;
            }

            $payload = [
                'v' => 1,
                'c' => $challengeId,
                'oh' => $otpHash,
                'rh' => '',
                'a' => 0,
                'r' => $resendCount,
                'st' => $now,
                'ws' => $windowStart,
                'vt' => 0,
            ];

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $tokenKey],
                [
                    'token' => $this->encodePayload($payload),
                    'created_at' => now(),
                ]
            );

            return ['ok' => true, 'reason' => null];
        });

        if ($reservation['ok'] !== true) {
            return [
                'sent' => false,
                'reason' => $reservation['reason'],
                'retry_after' => $reservation['retry_after'] ?? null,
                'resend_count' => $resendCount,
            ];
        }

        try {
            $recipientName = trim((string) ($user->name ?? ''));
            if ($recipientName === '') {
                $recipientName = 'Pengguna';
            }

            Mail::to($email)->send(new ForgotPasswordOtpMail(
                otpCode: $otp,
                expiresInMinutes: (int) (self::OTP_TTL_SECONDS / 60),
                recipientName: $recipientName,
            ));
        } catch (\Throwable $e) {
            $this->restoreTokenSnapshot($tokenKey, $challengeId, $previousSnapshot);
            Log::warning('Pengiriman email OTP lupa password gagal.', [
                'user_id' => (int) $user->id,
                'exception' => $e::class,
            ]);

            return [
                'sent' => false,
                'reason' => 'mail_failed',
                'resend_count' => $resendCount,
            ];
        }

        return [
            'sent' => true,
            'reason' => null,
            'resend_count' => $resendCount,
        ];
    }

    /**
     * @param  array{token: string, created_at: mixed}|null  $previousSnapshot
     */
    private function restoreTokenSnapshot(string $tokenKey, string $challengeId, ?array $previousSnapshot): void
    {
        try {
            DB::transaction(function () use ($tokenKey, $challengeId, $previousSnapshot): void {
                $current = DB::table('password_reset_tokens')
                    ->where('email', $tokenKey)
                    ->lockForUpdate()
                    ->first();

                if (! $current || ! is_string($current->token ?? null)) {
                    return;
                }

                $decoded = $this->decodePayload($current->token);
                if ($decoded === null || ! hash_equals((string) ($decoded['c'] ?? ''), $challengeId)) {
                    return;
                }

                if ($previousSnapshot !== null) {
                    DB::table('password_reset_tokens')
                        ->where('email', $tokenKey)
                        ->update([
                            'token' => $previousSnapshot['token'],
                            'created_at' => $previousSnapshot['created_at'],
                        ]);
                } else {
                    DB::table('password_reset_tokens')->where('email', $tokenKey)->delete();
                }
            });
        } catch (\Throwable) {
            // Tidak melempar error lanjutan saat rollback gagal
        }
    }

    private function findUniqueEligibleUserByNip(string $nip): ?User
    {
        $matches = User::query()
            ->where('nip', $nip)
            ->limit(2)
            ->get();

        if ($matches->count() !== 1) {
            return null;
        }

        $user = $matches->first();
        if (! $user instanceof User || ! $this->isUserStatusEligible($user)) {
            return null;
        }

        return $user;
    }

    private function isUserStatusEligible(User $user): bool
    {
        if (! Schema::hasColumn('users', 'status')) {
            return true;
        }

        $status = strtolower(trim((string) ($user->status ?? '')));
        if ($status === '') {
            return true;
        }

        return ! in_array($status, self::DISABLED_STATUSES, true);
    }

    private function normalizeEmailCandidate(mixed $email): ?string
    {
        if (! is_string($email)) {
            return null;
        }

        $trimmed = trim($email);
        if ($trimmed === '' || strlen($trimmed) > 254) {
            return null;
        }

        if (filter_var($trimmed, FILTER_VALIDATE_EMAIL) === false) {
            return null;
        }

        if (preg_match('/^[^\s<>@]+@[^\s<>@]+\.[^\s<>@]+$/', $trimmed) !== 1) {
            return null;
        }

        return $trimmed;
    }

    private function generateOtpCode(): string
    {
        return str_pad((string) random_int(0, 999999), self::OTP_LENGTH, '0', STR_PAD_LEFT);
    }

    private function generateChallengeId(): string
    {
        return bin2hex(random_bytes(8));
    }

    private function otpHashInput(int $userId, string $challengeId, string $otp): string
    {
        return $userId.'|'.$challengeId.'|'.$otp;
    }

    private function resetTokenHashInput(int $userId, string $challengeId, string $plainResetToken): string
    {
        return $userId.'|'.$challengeId.'|'.$plainResetToken;
    }

    /**
     * @param  array<string, int|string>  $payload
     */
    private function encodePayload(array $payload): string
    {
        return json_encode($payload, JSON_THROW_ON_ERROR);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodePayload(string $raw): ?array
    {
        $decoded = json_decode($raw, true);
        if (! is_array($decoded) || (int) ($decoded['v'] ?? 0) !== 1) {
            return null;
        }

        return $decoded;
    }

    private function runDummyHashOperation(string $challengeId): void
    {
        Hash::make(self::DUMMY_HASH_SECRET.'|'.$challengeId);
    }

    private function runDummyVerifyOperation(string $challengeId, string $otp): void
    {
        $dummyHash = Hash::make(self::DUMMY_HASH_SECRET.'|'.$challengeId);
        Hash::check(self::DUMMY_HASH_SECRET.'|'.$otp, $dummyHash);
    }
}
