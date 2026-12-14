<?php

namespace App\Http\Middleware;

use App\Models\HelpCsAgent;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHelpCsAgent
{
    /**
     * Memastikan pengguna terautentikasi pada session WebPKL, memiliki role yang sah,
     * dan tertaut ke record HelpCsAgent yang aktif (tidak terhapus).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Silakan login terlebih dahulu.',
                    'data' => null,
                ], 401);
            }

            return redirect()->route('login');
        }

        if (HelpCsAgent::resolveActiveWebAgent($user) === null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Akses ditolak. Akun Anda tidak terdaftar sebagai Customer Service aktif.',
                    'data' => null,
                ], 403);
            }

            abort(403, 'Akses ditolak. Akun Anda tidak terdaftar sebagai Customer Service aktif.');
        }

        return $next($request);
    }
}
