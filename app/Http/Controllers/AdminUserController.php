<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Admin\AdminPasswordResetLinkService;
use App\Services\Admin\AdminSessionManagementService;
use App\Services\Auth\PwaLoginTrackerService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class AdminUserController extends Controller
{
    /**
     * Role penting yang dilindungi dari penghapusan melalui panel ini.
     *
     * @var array<int, string>
     */
    public const PROTECTED_ROLES = [
        'administrator',
        'kepsek',
        'hubin',
    ];

    /**
     * Menampilkan daftar seluruh user berstatus aktif dengan pencarian dan pagination.
     */
    public function index(Request $request): Response
    {
        $admin = $this->ensureAdministrator($request);

        $search = trim((string) $request->query('q', ''));
        $roleFilter = trim((string) $request->query('role', ''));

        $query = User::query()
            ->select(['id', 'name', 'nip', 'email', 'role', 'status', 'tahun_ajaran', 'created_at', 'updated_at'])
            ->where('status', 'aktif');

        if ($roleFilter !== '') {
            $query->where('role', $roleFilter);
        }

        if ($search !== '') {
            $escaped = addcslashes($search, '\\%_');
            $like = "%{$escaped}%";
            $query->where(function ($subQuery) use ($like): void {
                $subQuery
                    ->where('name', 'like', $like)
                    ->orWhere('nip', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('role', 'like', $like);
            });
        }

        $users = $query
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        $availableRoles = User::query()
            ->where('status', 'aktif')
            ->select('role')
            ->distinct()
            ->orderBy('role')
            ->pluck('role');

        $pageUserIds = $users->getCollection()->pluck('id')->map(static fn ($id): int => (int) $id)->all();

        $pwaInstalledUserIds = app(PwaLoginTrackerService::class)->getInstalledUserIds($pageUserIds);

        $twoFactorEnabledUserIds = ($pageUserIds !== [] && Schema::hasTable('user_two_factor_settings'))
            ? DB::table('user_two_factor_settings')
                ->whereIn('user_id', $pageUserIds)
                ->where('is_enabled', true)
                ->pluck('user_id')
                ->map(static fn ($id): int => (int) $id)
                ->all()
            : [];

        $biometricEnabledUserIds = ($pageUserIds !== [] && Schema::hasTable('user_webauthn_credentials'))
            ? DB::table('user_webauthn_credentials')
                ->whereIn('user_id', $pageUserIds)
                ->distinct()
                ->pluck('user_id')
                ->map(static fn ($id): int => (int) $id)
                ->all()
            : [];

        return response()->view('administrator.users.index', [
            'users' => $users,
            'searchQuery' => $search,
            'roleFilter' => $roleFilter,
            'availableRoles' => $availableRoles,
            'protectedRoles' => self::PROTECTED_ROLES,
            'currentAdminId' => (int) $admin->id,
            'pwaInstalledUserIds' => $pwaInstalledUserIds,
            'twoFactorEnabledUserIds' => $twoFactorEnabledUserIds,
            'biometricEnabledUserIds' => $biometricEnabledUserIds,
        ]);
    }

    /**
     * Memperbarui data dasar user yang diizinkan (nama, NIP, email) tanpa mengubah role atau password.
     */
    public function update(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $this->ensureAdministrator($request);

        $targetUser = User::query()
            ->where('status', 'aktif')
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'nip' => ['nullable', 'string', 'max:255', Rule::unique('users', 'nip')->ignore($targetUser->id)],
            'email' => ['nullable', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($targetUser->id)],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'name.min' => 'Nama pengguna minimal 2 karakter.',
            'name.max' => 'Nama pengguna maksimal 255 karakter.',
            'nip.unique' => 'NIP / ID masuk sudah digunakan akun lain.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan akun lain.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Data pengguna tidak valid.',
                    'errors' => $validator->errors()->toArray(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
        $cleanNip = trim((string) ($validated['nip'] ?? ''));
        $cleanEmail = trim((string) ($validated['email'] ?? ''));

        if ($cleanNip === '' && $cleanEmail === '') {
            $msg = 'Minimal salah satu dari NIP atau Email harus tetap terisi.';
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $msg,
                    'errors' => ['nip' => [$msg]],
                ], 422);
            }

            return back()->withErrors(['nip' => $msg])->withInput();
        }

        $targetUser->name = trim((string) $validated['name']);
        $targetUser->nip = $cleanNip !== '' ? $cleanNip : null;
        $targetUser->email = $cleanEmail !== '' ? $cleanEmail : null;
        $targetUser->save();

        $successMessage = "Data akun {$targetUser->name} berhasil diperbarui.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
                'data' => [
                    'id' => (int) $targetUser->id,
                    'name' => $targetUser->name,
                    'nip' => $targetUser->nip,
                    'email' => $targetUser->email,
                    'role' => $targetUser->role,
                    'status' => $targetUser->status,
                ],
            ], 200);
        }

        return redirect()
            ->route('administrator.users.index')
            ->with('success', $successMessage);
    }

    /**
     * Menghapus akun user dengan perlindungan terhadap akun sendiri dan role penting.
     */
    public function destroy(
        Request $request,
        int $id,
        AdminSessionManagementService $sessionService,
        AdminPasswordResetLinkService $resetService
    ): JsonResponse|RedirectResponse {
        $admin = $this->ensureAdministrator($request);

        $targetUser = User::query()
            ->where('status', 'aktif')
            ->findOrFail($id);

        if ((int) $targetUser->id === (int) $admin->id) {
            return $this->deleteRejectedResponse($request, 'Akun Administrator yang sedang Anda gunakan tidak dapat dihapus.');
        }

        if (in_array($targetUser->role, self::PROTECTED_ROLES, true)) {
            return $this->deleteRejectedResponse(
                $request,
                "Akun penting dengan role {$targetUser->role} dilindungi dan tidak dapat dihapus."
            );
        }

        $targetName = (string) $targetUser->name;

        try {
            $sessionService->revokeAllSessionsForUser((int) $targetUser->id);

            DB::transaction(function () use ($targetUser, $resetService): void {
                $resetService->deletePendingTokenForUser((int) $targetUser->id);
                $targetUser->delete();
            });
        } catch (QueryException) {
            return $this->deleteRejectedResponse(
                $request,
                "Akun {$targetName} masih terhubung dengan data akademik/transaksi sehingga tidak dapat dihapus."
            );
        }

        $successMessage = "Akun {$targetName} berhasil dihapus.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
            ], 200);
        }

        return redirect()
            ->route('administrator.users.index')
            ->with('success', $successMessage);
    }

    /**
     * Membuat link reset password sekali pakai untuk satu akun user tertentu tanpa menampilkan password.
     */
    public function generateResetLink(
        Request $request,
        int $id,
        AdminPasswordResetLinkService $resetService
    ): JsonResponse {
        $this->ensureAdministrator($request);

        $targetUser = User::query()
            ->where('status', 'aktif')
            ->findOrFail($id, ['id', 'name', 'nip', 'role', 'status']);

        try {
            $linkData = $resetService->generateForUser($targetUser);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => "Link reset password sekali pakai berhasil dibuat untuk {$targetUser->name}.",
            'data' => [
                'user_id' => (int) $targetUser->id,
                'user_name' => (string) $targetUser->name,
                'user_nip' => $targetUser->nip,
                'user_role' => (string) $targetUser->role,
                'reset_url' => $linkData['reset_url'],
                'expires_in_minutes' => $linkData['expires_in_minutes'],
                'expires_at' => $linkData['expires_at'],
            ],
        ], 200);
    }

    private function deleteRejectedResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => $message,
            ], 422);
        }

        return back()->withErrors(['user' => $message]);
    }

    private function ensureAdministrator(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->role === 'administrator', 403, 'Akses khusus Administrator.');

        return $user;
    }
}
