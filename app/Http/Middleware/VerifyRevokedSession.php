<?php

namespace App\Http\Middleware;

use App\Services\Admin\AdminSessionManagementService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifyRevokedSession
{
    public const EXPIRED_ALERT_MESSAGE = 'Sesi anda telah berakhir, silahkan login kembali';

    public function __construct(
        private readonly AdminSessionManagementService $sessionService
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->hasSession()) {
            return $next($request);
        }

        $sessionId = (string) $request->session()->getId();
        if (! $this->sessionService->isSessionRevoked($sessionId)) {
            return $next($request);
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        // Rotasi ke session ID baru agar session lama yang sudah dicabut tidak pernah dapat dipakai ulang
        $request->session()->invalidate();
        $request->session()->regenerate(true);
        $request->session()->regenerateToken();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => false,
                'message' => self::EXPIRED_ALERT_MESSAGE,
                'redirect' => route('login'),
            ], 401);
        }

        return redirect()
            ->route('login')
            ->with('session_expired_alert', self::EXPIRED_ALERT_MESSAGE);
    }
}
