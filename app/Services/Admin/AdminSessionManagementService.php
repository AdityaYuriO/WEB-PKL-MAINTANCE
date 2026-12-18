<?php

namespace App\Services\Admin;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class AdminSessionManagementService
{
    private const REVOKED_KEY_PREFIX = 'adm_revoked_session:';

    private const REVOKED_INDEX_KEY = 'adm_revoked_session_index';

    /**
     * Memeriksa apakah ID session sudah dihentikan paksa oleh Administrator.
     */
    public function isSessionRevoked(?string $sessionId): bool
    {
        if (! is_string($sessionId) || trim($sessionId) === '') {
            return false;
        }

        return Cache::has($this->revokedCacheKey($sessionId));
    }

    /**
     * Menandai ID session tertentu agar ditolak di seluruh request berikutnya dan tidak dapat dipakai ulang.
     */
    public function markSessionRevoked(string $sessionId): void
    {
        if (trim($sessionId) === '') {
            return;
        }

        $lifetimeMinutes = max(60, (int) config('session.lifetime', 120) + 60);
        $expiresAt = now()->addMinutes($lifetimeMinutes);
        $cacheKey = $this->revokedCacheKey($sessionId);

        Cache::put($cacheKey, $expiresAt->timestamp, $expiresAt);

        $index = Cache::get(self::REVOKED_INDEX_KEY, []);
        if (! is_array($index)) {
            $index = [];
        }

        $nowTs = now()->timestamp;
        $index = array_filter($index, static fn ($exp): bool => is_numeric($exp) && (int) $exp > $nowTs);
        $index[$cacheKey] = $expiresAt->timestamp;

        if (count($index) > 500) {
            asort($index);
            $index = array_slice($index, -500, null, true);
        }

        Cache::put(self::REVOKED_INDEX_KEY, $index, $expiresAt);
    }

    /**
     * Mengambil daftar seluruh sesi login aktif yang terikat ke akun pengguna WebPKL.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function listActiveSessions(?string $currentSessionId = null, string $search = ''): Collection
    {
        $rawRecords = $this->collectRawSessionRecords();
        if ($rawRecords->isEmpty()) {
            return collect();
        }

        $userIds = $rawRecords->pluck('user_id')->unique()->values()->all();
        $users = User::query()
            ->whereIn('id', $userIds)
            ->get(['id', 'name', 'nip', 'email', 'role', 'status'])
            ->keyBy('id');

        $keyword = mb_strtolower(trim($search));
        $signingKey = $this->resolveSigningKey();

        return $rawRecords
            ->map(function (array $record) use ($users, $currentSessionId, $signingKey): ?array {
                $user = $users->get($record['user_id']);
                if (! $user instanceof User) {
                    return null;
                }

                $sessionId = (string) $record['session_id'];
                $isCurrent = $currentSessionId !== null && $currentSessionId !== '' && hash_equals($currentSessionId, $sessionId);

                return [
                    'session_ref' => hash_hmac('sha256', $sessionId, $signingKey),
                    'masked_session_id' => $this->maskSessionId($sessionId),
                    'user_id' => (int) $user->id,
                    'user_name' => (string) $user->name,
                    'user_nip' => $user->nip,
                    'user_email' => $user->email,
                    'user_role' => (string) $user->role,
                    'user_status' => (string) ($user->status ?? 'aktif'),
                    'ip_address' => $record['ip_address'] ?: '-',
                    'user_agent' => $this->summarizeUserAgent($record['user_agent']),
                    'last_activity_ts' => (int) $record['last_activity'],
                    'last_activity_at' => Carbon::createFromTimestamp((int) $record['last_activity'])->toIso8601String(),
                    'last_activity_human' => Carbon::createFromTimestamp((int) $record['last_activity'])->diffForHumans(),
                    'is_current_session' => $isCurrent,
                ];
            })
            ->filter(function (?array $item) use ($keyword): bool {
                if ($item === null) {
                    return false;
                }

                if ($keyword === '') {
                    return true;
                }

                $haystack = mb_strtolower(implode(' ', [
                    $item['user_name'],
                    (string) ($item['user_nip'] ?? ''),
                    (string) ($item['user_email'] ?? ''),
                    $item['user_role'],
                    (string) $item['ip_address'],
                ]));

                return str_contains($haystack, $keyword);
            })
            ->sortByDesc(fn (array $item): int => ($item['is_current_session'] ? 2_000_000_000 : 0) + $item['last_activity_ts'])
            ->values();
    }

    /**
     * Menghentikan sesi tertentu berdasarkan opaque HMAC session_ref dan mewajibkan konfirmasi untuk sesi sendiri.
     *
     * @return array{revoked: bool, revoked_self: bool, target_user_id: int|null, target_user_name: string|null}
     */
    public function revokeSessionByRef(
        string $sessionRef,
        string $currentSessionId,
        bool $confirmSelfLogout = false
    ): array {
        $cleanRef = strtolower(trim($sessionRef));
        if (preg_match('/^[a-f0-9]{64}$/', $cleanRef) !== 1) {
            throw new InvalidArgumentException('Referensi sesi tidak valid.');
        }

        $signingKey = $this->resolveSigningKey();
        $target = $this->collectRawSessionRecords()
            ->first(fn (array $record): bool => hash_equals(
                hash_hmac('sha256', (string) $record['session_id'], $signingKey),
                $cleanRef
            ));

        if ($target === null) {
            throw new RuntimeException('Sesi login tidak ditemukan atau sudah berakhir.', 404);
        }

        $targetSessionId = (string) $target['session_id'];
        $targetUserId = (int) $target['user_id'];
        $isSelfSession = $currentSessionId !== '' && hash_equals($currentSessionId, $targetSessionId);

        if ($isSelfSession && ! $confirmSelfLogout) {
            throw new InvalidArgumentException(
                'Sesi Administrator yang sedang Anda gunakan tidak dapat dihapus tanpa konfirmasi eksplisit.'
            );
        }

        $targetUser = User::query()->find($targetUserId);

        $this->destroyAndLockSession($targetSessionId);

        $remainingUserSessions = $this->collectRawSessionRecords()
            ->where('user_id', $targetUserId)
            ->count();

        if ($remainingUserSessions === 0 && $targetUser instanceof User) {
            $targetUser->setRememberToken(Str::random(60));
            $targetUser->save();
        }

        return [
            'revoked' => true,
            'revoked_self' => $isSelfSession,
            'target_user_id' => $targetUserId,
            'target_user_name' => $targetUser?->name,
        ];
    }

    /**
     * Menghentikan seluruh sesi aktif milik user tertentu (dipakai saat hapus akun atau reset password).
     */
    public function revokeAllSessionsForUser(int $userId, ?string $exceptSessionId = null): int
    {
        if ($userId < 1) {
            return 0;
        }

        $sessions = $this->collectRawSessionRecords()
            ->filter(fn (array $record): bool => (int) $record['user_id'] === $userId)
            ->filter(fn (array $record): bool => $exceptSessionId === null || ! hash_equals($exceptSessionId, (string) $record['session_id']));

        $count = 0;
        foreach ($sessions as $record) {
            $this->destroyAndLockSession((string) $record['session_id']);
            $count++;
        }

        $user = User::query()->find($userId);
        if ($user instanceof User && $exceptSessionId === null) {
            $user->setRememberToken(Str::random(60));
            $user->save();
        }

        return $count;
    }

    /**
     * Membersihkan cache aplikasi & compiled views sambil tetap mempertahankan daftar blokir sesi yang dicabut.
     *
     * @return array{views_cleared: bool, app_cache_cleared: bool}
     */
    public function clearApplicationCachePreservingRevocations(): array
    {
        $preservedRevocations = $this->snapshotActiveRevocations();

        Cache::flush();

        if ($preservedRevocations !== []) {
            $nowTs = now()->timestamp;
            $validIndex = [];
            foreach ($preservedRevocations as $key => $expiresTs) {
                if ($expiresTs > $nowTs) {
                    Cache::put($key, $expiresTs, Carbon::createFromTimestamp($expiresTs));
                    $validIndex[$key] = $expiresTs;
                }
            }
            if ($validIndex !== []) {
                $maxExp = max($validIndex);
                Cache::put(self::REVOKED_INDEX_KEY, $validIndex, Carbon::createFromTimestamp($maxExp));
            }
        }

        $viewsCleared = false;
        try {
            Artisan::call('view:clear');
            $viewsCleared = true;
        } catch (\Throwable) {
            $viewsCleared = false;
        }

        return [
            'views_cleared' => $viewsCleared,
            'app_cache_cleared' => true,
        ];
    }

    private function destroyAndLockSession(string $sessionId): void
    {
        $this->markSessionRevoked($sessionId);

        try {
            Session::getHandler()->destroy($sessionId);
        } catch (\Throwable) {
            // Fallback pembersihan langsung sesuai driver aktif jika handler gagal
        }

        $driver = (string) config('session.driver', 'file');
        if ($driver === 'file') {
            $filePath = rtrim((string) config('session.files', storage_path('framework/sessions')), '\\/').DIRECTORY_SEPARATOR.$sessionId;
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        } elseif ($driver === 'database' && $this->hasSessionsTable()) {
            $connection = config('session.connection');
            $table = (string) config('session.table', 'sessions');
            DB::connection($connection)->table($table)->where('id', $sessionId)->delete();
        }
    }

    /**
     * @return Collection<int, array{session_id: string, user_id: int, ip_address: string|null, user_agent: string|null, last_activity: int}>
     */
    private function collectRawSessionRecords(): Collection
    {
        $driver = (string) config('session.driver', 'file');
        $minTimestamp = now()->subMinutes((int) config('session.lifetime', 120))->timestamp;
        $authSessionKey = Auth::guard('web')->getName();

        if ($driver === 'database' && $this->hasSessionsTable()) {
            return $this->collectFromDatabaseDriver($minTimestamp, $authSessionKey);
        }

        if ($driver === 'file') {
            return $this->collectFromFileDriver($minTimestamp, $authSessionKey);
        }

        return collect();
    }

    /**
     * @return Collection<int, array{session_id: string, user_id: int, ip_address: string|null, user_agent: string|null, last_activity: int}>
     */
    private function collectFromFileDriver(int $minTimestamp, string $authSessionKey): Collection
    {
        $sessionDir = (string) config('session.files', storage_path('framework/sessions'));
        if (! is_dir($sessionDir)) {
            return collect();
        }

        $files = @scandir($sessionDir);
        if (! is_array($files)) {
            return collect();
        }

        $records = collect();

        foreach ($files as $entry) {
            if ($entry === '.' || $entry === '..' || str_starts_with($entry, '.')) {
                continue;
            }

            $filePath = rtrim($sessionDir, '\\/').DIRECTORY_SEPARATOR.$entry;
            if (! is_file($filePath)) {
                continue;
            }

            $lastActivity = @filemtime($filePath);
            if ($lastActivity === false || $lastActivity < $minTimestamp) {
                continue;
            }

            if ($this->isSessionRevoked($entry)) {
                continue;
            }

            $raw = @file_get_contents($filePath);
            if (! is_string($raw) || $raw === '') {
                continue;
            }

            $payload = $this->safeUnserializePayload($raw);
            if ($payload === null) {
                continue;
            }

            $userId = $this->extractUserIdFromPayload($payload, $authSessionKey);
            if ($userId === null) {
                continue;
            }

            $records->push([
                'session_id' => $entry,
                'user_id' => $userId,
                'ip_address' => null,
                'user_agent' => null,
                'last_activity' => (int) $lastActivity,
            ]);
        }

        return $records;
    }

    /**
     * @return Collection<int, array{session_id: string, user_id: int, ip_address: string|null, user_agent: string|null, last_activity: int}>
     */
    private function collectFromDatabaseDriver(int $minTimestamp, string $authSessionKey): Collection
    {
        $connection = config('session.connection');
        $table = (string) config('session.table', 'sessions');

        $rows = DB::connection($connection)
            ->table($table)
            ->where('last_activity', '>=', $minTimestamp)
            ->orderByDesc('last_activity')
            ->get(['id', 'user_id', 'ip_address', 'user_agent', 'payload', 'last_activity']);

        $records = collect();

        foreach ($rows as $row) {
            $sessionId = (string) ($row->id ?? '');
            if ($sessionId === '' || $this->isSessionRevoked($sessionId)) {
                continue;
            }

            $userId = isset($row->user_id) && is_numeric($row->user_id) ? (int) $row->user_id : null;
            if ($userId === null && is_string($row->payload ?? null)) {
                $decoded = base64_decode((string) $row->payload, true);
                $payload = is_string($decoded) ? $this->safeUnserializePayload($decoded) : null;
                if ($payload !== null) {
                    $userId = $this->extractUserIdFromPayload($payload, $authSessionKey);
                }
            }

            if ($userId === null || $userId < 1) {
                continue;
            }

            $records->push([
                'session_id' => $sessionId,
                'user_id' => $userId,
                'ip_address' => $row->ip_address ? (string) $row->ip_address : null,
                'user_agent' => $row->user_agent ? (string) $row->user_agent : null,
                'last_activity' => (int) $row->last_activity,
            ]);
        }

        return $records;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function safeUnserializePayload(string $raw): ?array
    {
        $data = null;
        set_error_handler(static fn (): bool => true);
        try {
            $unserialized = unserialize($raw, ['allowed_classes' => false]);
            if (is_array($unserialized)) {
                $data = $unserialized;
            }
        } catch (\Throwable) {
            $data = null;
        } finally {
            restore_error_handler();
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function extractUserIdFromPayload(array $payload, string $authSessionKey): ?int
    {
        if (isset($payload[$authSessionKey]) && is_numeric($payload[$authSessionKey])) {
            $uid = (int) $payload[$authSessionKey];

            return $uid > 0 ? $uid : null;
        }

        foreach ($payload as $key => $value) {
            if (is_string($key) && str_starts_with($key, 'login_web_') && is_numeric($value)) {
                $uid = (int) $value;
                if ($uid > 0) {
                    return $uid;
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, int>
     */
    private function snapshotActiveRevocations(): array
    {
        $index = Cache::get(self::REVOKED_INDEX_KEY, []);
        if (! is_array($index)) {
            return [];
        }

        $nowTs = now()->timestamp;
        $active = [];

        foreach ($index as $cacheKey => $expiresTs) {
            if (is_string($cacheKey) && is_numeric($expiresTs) && (int) $expiresTs > $nowTs && Cache::has($cacheKey)) {
                $active[$cacheKey] = (int) $expiresTs;
            }
        }

        return $active;
    }

    private function hasSessionsTable(): bool
    {
        try {
            $connection = config('session.connection');
            $table = (string) config('session.table', 'sessions');

            return Schema::connection($connection)->hasTable($table);
        } catch (\Throwable) {
            return false;
        }
    }

    private function revokedCacheKey(string $sessionId): string
    {
        return self::REVOKED_KEY_PREFIX.hash('sha256', $sessionId);
    }

    private function maskSessionId(string $sessionId): string
    {
        if (strlen($sessionId) <= 10) {
            return substr($sessionId, 0, 3).'••••';
        }

        return substr($sessionId, 0, 6).'••••'.substr($sessionId, -4);
    }

    private function summarizeUserAgent(?string $userAgent): string
    {
        if (! is_string($userAgent) || trim($userAgent) === '') {
            return 'Peramban Web';
        }

        return Str::limit(trim($userAgent), 60, '...');
    }

    private function resolveSigningKey(): string
    {
        $key = (string) config('app.key', '');
        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false && $decoded !== '') {
                return $decoded;
            }
        }

        if ($key === '') {
            throw new RuntimeException('APP_KEY belum dikonfigurasi untuk penandatanganan referensi sesi.');
        }

        return $key;
    }
}
