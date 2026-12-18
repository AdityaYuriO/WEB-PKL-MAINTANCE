<?php

namespace App\Http\Controllers;

use App\Services\Admin\AdminPasswordResetLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use InvalidArgumentException;
use RuntimeException;

class AdminPasswordResetLinkController extends Controller
{
    /**
     * Menampilkan halaman buat password baru dari link reset yang dibuat Administrator (tanpa wajib login).
     */
    public function show(Request $request, string $token, AdminPasswordResetLinkService $resetService): Response
    {
        $userId = (int) $request->query('uid', 0);
        $targetUser = $resetService->findValidTargetUser($userId, $token);

        return response()->view('auth.admin_reset_password', [
            'isValid' => $targetUser !== null,
            'targetUser' => $targetUser,
            'uid' => $userId,
            'token' => $token,
            'ttlMinutes' => AdminPasswordResetLinkService::RESET_TOKEN_TTL_MINUTES,
        ], $targetUser !== null ? 200 : 410);
    }

    /**
     * Memvalidasi token sekali pakai, memperbarui password user, lalu mengarahkan ke halaman login.
     */
    public function update(Request $request, AdminPasswordResetLinkService $resetService): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'uid' => ['required', 'integer', 'min:1'],
            'token' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/i'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'uid.required' => 'Identitas akun reset tidak valid.',
            'token.required' => 'Token reset password tidak ditemukan.',
            'token.regex' => 'Format token reset password tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $validated = $validator->validated();

        try {
            $resetService->consumeAndResetPassword(
                (int) $validated['uid'],
                (string) $validated['token'],
                (string) $validated['password']
            );
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return back()->withErrors(['token' => $exception->getMessage()]);
        }

        return redirect()
            ->route('login')
            ->with('success_alert', 'Password Anda berhasil diperbarui. Silakan login menggunakan password baru.');
    }
}
