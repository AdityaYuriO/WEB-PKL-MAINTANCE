<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAlumniRedirect
{
    /**
     * Memastikan akun siswa berstatus alumni hanya dapat mengakses halaman khusus alumni dan logout.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        $role = strtolower(trim((string) ($user->role ?? '')));
        $status = strtolower(trim((string) ($user->status ?? '')));

        if ($role !== 'siswa' || $status !== 'alumni') {
            return $next($request);
        }

        if ($request->routeIs('alumni.page', 'logout') || $request->is('alumni', 'logout')) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'status' => 'alumni',
                'message' => 'Status akun Anda saat ini adalah Alumni. Masa akses Anda sebagai siswa telah berakhir.',
                'redirect' => route('alumni.page'),
            ], 403);
        }

        return redirect()->route('alumni.page');
    }
}
