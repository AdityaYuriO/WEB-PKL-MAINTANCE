<?php

namespace App\Services\Admin;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class AdminPasswordResetLinkService
{
    public const RESET_TOKEN_TTL_MINUTES = 60;

    private const TOKEN_KEY_PREFIX = 'adm_reset_uid:';

    public function __construct(
        private readonly AdminSessionManagementService $sessionService
    ) {
    }

    /**
     * Membuat link reset password sekali pakai berjangka waktu untuk satu akun aktif.
     * Password lama maupun baru tidak pernah dibuat, dilihat, atau dikirimkan ke Administrator.
     *
     * @return array{reset_url: string, expires_in_minutes: int, expires_at: string}
     */
    public function generateForUser(User $targetUser): array
    {
        if (($targetUser->status ?? 'aktif') !== 'aktif') {
            throw new InvalidArgumentException('Link reset password hanya dapat dibuat untuk akun berstatus aktif.');
        }

        $plainToken = bin2hex(random_bytes(32));
        $now = now();

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $this->tokenKey($targetUser->id)],
            [
                'token' => Hash::make($plainToken),
                'created_at' => $now,
            ]
        );

        $resetUrl = route('password.admin-reset.show', [
            'token' => $plainToken,
            'uid' => $targetUser->id,
        ]);

        return [
            'reset_url' => $resetUrl,
            'expires_in_minutes' => self::RESET_TOKEN_TTL_MINUTES,
            'expires_at' => $now->copy()->addMinutes(self::RESET_TOKEN_TTL_MINUTES)->toIso8601String(),
        ];
    }

    /**
     * Memvalidasi link reset password untuk user tujuan tanpa menghabiskan token (dipakai pada GET form).
     */
    public function findValidTargetUser(int $userId, string $plainToken): ?User
    {
        if ($userId < 1 || preg_match('/^[a-f0-9]{64}$/i', trim($plainToken)) !== 1) {
            return null;
        }

        $user = User::query()
            ->where('id', $userId)
            ->where('status', 'aktif')
            ->first(['id', 'name', 'nip', 'role', 'status']);

        if (! $user instanceof User) {
            return null;
        }

        $key = $this->tokenKey($userId);
        $record = DB::table('password_reset_tokens')->where('email', $key)->first();
        if (! $record) {
            return null;
        }

        if ($this->isRecordExpired($record->created_at ?? null)) {
            DB::table('password_reset_tokens')->where('email', $key)->delete();

            return null;
        }

        if (! Hash::check(trim($plainToken), (string) $record->token)) {
            return null;
        }

        return $user;
    }

    /**
     * Memvalidasi ulang token, mengonsumsi token secara atomik (sekali pakai), dan menyimpan password baru.
     */
    public function consumeAndResetPassword(int $userId, string $plainToken, string $newPassword): User
    {
        $cleanToken = trim($plainToken);
        if ($userId < 1 || preg_match('/^[a-f0-9]{64}$/i', $cleanToken) !== 1) {
            throw new InvalidArgumentException('Link reset password tidak valid.');
        }

        $key = $this->tokenKey($userId);

        $updatedUser = DB::transaction(function () use ($userId, $cleanToken, $newPassword, $key): User {
            $user = User::query()
                ->where('id', $userId)
                ->where('status', 'aktif')
                ->lockForUpdate()
                ->first();

            if (! $user instanceof User) {
                throw new RuntimeException('Akun pengguna tidak ditemukan atau berstatus nonaktif.');
            }

            $record = DB::table('password_reset_tokens')
                ->where('email', $key)
                ->lockForUpdate()
                ->first();

            if (! $record) {
                throw new RuntimeException('Link reset password tidak valid atau sudah digunakan.');
            }

            if ($this->isRecordExpired($record->created_at ?? null)) {
                DB::table('password_reset_tokens')->where('email', $key)->delete();
                throw new RuntimeException('Link reset password telah kedaluwarsa. Silakan minta link baru kepada Administrator.');
            }

            if (! Hash::check($cleanToken, (string) $record->token)) {
                throw new RuntimeException('Token reset password tidak cocok untuk akun ini.');
            }

            $deleted = DB::table('password_reset_tokens')
                ->where('email', $key)
                ->delete();

            if ($deleted !== 1) {
                throw new RuntimeException('Link reset password sudah digunakan sebelumnya.');
            }

            $user->password = Hash::make($newPassword);
            $user->setRememberToken(Str::random(60));
            $user->save();

            return $user;
        });

        // Hentikan sesi login lama user agar login berikutnya wajib memakai password baru
        $this->sessionService->revokeAllSessionsForUser((int) $updatedUser->id);

        return $updatedUser;
    }

    public function deletePendingTokenForUser(int $userId): void
    {
        if ($userId < 1) {
            return;
        }

        DB::table('password_reset_tokens')
            ->where('email', $this->tokenKey($userId))
            ->delete();
    }

    private function tokenKey(int $userId): string
    {
        return self::TOKEN_KEY_PREFIX.$userId;
    }

    private function isRecordExpired(mixed $createdAt): bool
    {
        if ($createdAt === null || $createdAt === '') {
            return true;
        }

        try {
            $created = Carbon::parse((string) $createdAt);

            return $created->copy()->addMinutes(self::RESET_TOKEN_TTL_MINUTES)->isPast();
        } catch (\Throwable) {
            return true;
        }
    }
}
