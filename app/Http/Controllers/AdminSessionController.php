<?php

namespace App\Http\Controllers;

use App\Http\Middleware\VerifyRevokedSession;
use App\Models\User;
use App\Services\Admin\AdminSessionManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use RuntimeException;

class AdminSessionController extends Controller
{
    public function __construct(
        private readonly AdminSessionManagementService $sessionService
    ) {
    }

    /**
     * Menampilkan daftar sesi login aktif bagi role administrator.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $this->ensureAdministrator($request);

        $search = trim((string) $request->query('q', ''));
        $currentSessionId = $request->hasSession() ? (string) $request->session()->getId() : '';
        $sessions = $this->sessionService->listActiveSessions($currentSessionId, $search);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Daftar sesi aktif berhasil dimuat.',
                'data' => $sessions->values(),
                'meta' => [
                    'total' => $sessions->count(),
                    'driver' => (string) config('session.driver', 'file'),
                    'lifetime_minutes' => (int) config('session.lifetime', 120),
                ],
            ], 200);
        }

        return response()->view('administrator.sessions.index', [
            'sessions' => $sessions,
            'searchQuery' => $search,
            'sessionDriver' => (string) config('session.driver', 'file'),
            'sessionLifetime' => (int) config('session.lifetime', 120),
        ]);
    }

    /**
     * Mengakhiri sesi akun tertentu (force logout) dan memblokir pemakaian ulang sesi tersebut.
     */
    public function revoke(Request $request): JsonResponse|RedirectResponse
    {
        $this->ensureAdministrator($request);

        $validator = Validator::make($request->all(), [
            'session_ref' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/i'],
            'confirm_self_logout' => ['nullable', 'boolean'],
        ], [
            'session_ref.required' => 'Referensi sesi wajib dipilih.',
            'session_ref.regex' => 'Format referensi sesi tidak valid.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Permintaan penghentian sesi tidak valid.',
                    'errors' => $validator->errors()->toArray(),
                ], 422);
            }

            return back()->withErrors($validator);
        }

        $validated = $validator->validated();
        $currentSessionId = $request->hasSession() ? (string) $request->session()->getId() : '';
        $confirmSelf = (bool) ($validated['confirm_self_logout'] ?? false);

        try {
            $result = $this->sessionService->revokeSessionByRef(
                $validated['session_ref'],
                $currentSessionId,
                $confirmSelf
            );
        } catch (InvalidArgumentException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $exception->getMessage(),
                    'requires_self_confirmation' => true,
                ], 422);
            }

            return back()->withErrors(['session' => $exception->getMessage()]);
        } catch (RuntimeException $exception) {
            $status = $exception->getCode() === 404 ? 404 : 422;
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $exception->getMessage(),
                ], $status);
            }

            return back()->withErrors(['session' => $exception->getMessage()]);
        }

        if ($result['revoked_self']) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerate(true);
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'message' => VerifyRevokedSession::EXPIRED_ALERT_MESSAGE,
                    'revoked_self' => true,
                    'redirect' => route('login'),
                ], 200);
            }

            return redirect()
                ->route('login')
                ->with('session_expired_alert', VerifyRevokedSession::EXPIRED_ALERT_MESSAGE);
        }

        $targetLabel = $result['target_user_name'] ?? 'Pengguna';
        $message = "Sesi login milik {$targetLabel} berhasil diakhiri.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'revoked_self' => false,
            ], 200);
        }

        return redirect()
            ->route('administrator.sessions.index')
            ->with('success', $message);
    }

    /**
     * Membersihkan cache aplikasi dan tampilan terkompilasi tanpa menghapus blokir sesi yang dicabut.
     */
    public function clearCache(Request $request): JsonResponse|RedirectResponse
    {
        $this->ensureAdministrator($request);

        $this->sessionService->clearApplicationCachePreservingRevocations();
        $message = 'Cache aplikasi dan tampilan berhasil dibersihkan tanpa mengubah status pencabutan sesi.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
            ], 200);
        }

        return redirect()
            ->route('administrator.sessions.index')
            ->with('success', $message);
    }

    private function ensureAdministrator(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->role === 'administrator', 403, 'Akses khusus Administrator.');

        return $user;
    }
}
