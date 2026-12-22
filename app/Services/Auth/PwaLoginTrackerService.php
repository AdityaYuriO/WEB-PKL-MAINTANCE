<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PwaLoginTrackerService
{
    /**
     * Mencatat login melalui mode PWA standalone untuk akun terautentikasi yang valid.
     * Login dari browser biasa diabaikan agar tidak menghapus riwayat instalasi perangkat lain.
     */
    public function recordIfStandaloneLogin(User $user, Request $request): bool
    {
        if (! $this->isStandaloneSignal($request)) {
            return false;
        }

        if (! Auth::check() || (int) Auth::id() !== (int) $user->id) {
            return false;
        }

        if (! Schema::hasTable('user_pwa_installations')) {
            return false;
        }

        $deviceKeyHash = $this->resolveDeviceKeyHash((int) $user->id, $request);
        $now = now();

        try {
            $updated = DB::table('user_pwa_installations')
                ->where('user_id', (int) $user->id)
                ->where('device_key_hash', $deviceKeyHash)
                ->update([
                    'last_pwa_login_at' => $now,
                ]);

            if ($updated === 0) {
                DB::table('user_pwa_installations')->insertOrIgnore([
                    'user_id' => (int) $user->id,
                    'device_key_hash' => $deviceKeyHash,
                    'first_pwa_login_at' => $now,
                    'last_pwa_login_at' => $now,
                ]);
            }

            return true;
        } catch (\Throwable) {
            // Kegagalan pencatatan metadata PWA tidak boleh menghambat alur login user
            return false;
        }
    }

    /**
     * Mengambil daftar user_id yang minimal memiliki satu perangkat pernah login via PWA.
     *
     * @param  array<int, int|string>  $userIds
     * @return array<int, int>
     */
    public function getInstalledUserIds(array $userIds): array
    {
        $normalizedIds = array_values(array_unique(array_filter(
            array_map(static fn ($id): int => (int) $id, $userIds),
            static fn (int $id): bool => $id > 0
        )));

        if ($normalizedIds === [] || ! Schema::hasTable('user_pwa_installations')) {
            return [];
        }

        return DB::table('user_pwa_installations')
            ->whereIn('user_id', $normalizedIds)
            ->distinct()
            ->pluck('user_id')
            ->map(static fn ($id): int => (int) $id)
            ->values()
            ->all();
    }

    private function isStandaloneSignal(Request $request): bool
    {
        $raw = $request->input('is_pwa_standalone');

        return $raw === '1' || $raw === 1 || $raw === true;
    }

    private function resolveDeviceKeyHash(int $userId, Request $request): string
    {
        $secret = (string) config('app.key', 'webpkl-pwa-device-salt');
        $rawDeviceKey = trim((string) $request->input('pwa_device_key', ''));

        if (preg_match('/^[A-Za-z0-9\-_]{16,80}$/', $rawDeviceKey) === 1) {
            return hash_hmac('sha256', "v1|{$userId}|{$rawDeviceKey}", $secret);
        }

        $uaSample = substr((string) $request->userAgent(), 0, 255);

        return hash_hmac('sha256', "ua|{$userId}|{$uaSample}", $secret);
    }
}
