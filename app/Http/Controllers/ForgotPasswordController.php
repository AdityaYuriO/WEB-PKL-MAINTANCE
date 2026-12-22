<?php

namespace App\Http\Controllers;

use App\Services\Auth\ForgotPasswordOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public const SESSION_KEY = 'hc_fpw_state';

    public function __construct(
        private readonly ForgotPasswordOtpService $otpService,
    ) {
    }

    public function showNipForm(Request $request): View
    {
        if ($request->boolean('ulang')) {
            $request->session()->forget(self::SESSION_KEY);
        }

        return view('auth.forgot_password', [
            'step' => 'nip',
            'maskedEmail' => null,
            'cooldownRemaining' => 0,
            'expiresRemaining' => 0,
            'resendsRemaining' => ForgotPasswordOtpService::MAX_RESENDS_PER_WINDOW,
        ]);
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:100'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.max' => 'Format NIP tidak valid.',
        ]);

        $state = $this->otpService->requestOtpForNip((string) $validated['nip']);
        $request->session()->put(self::SESSION_KEY, $state);
        $request->session()->regenerate();

        return redirect()
            ->route('password.forgot.verify.form')
            ->with('status_info', $this->genericDispatchNotice());
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        $state = $this->readSessionState($request);
        if ($state === null) {
            return redirect()
                ->route('password.forgot.form')
                ->with('error_alert', 'Silakan masukkan NIP Anda terlebih dahulu untuk memulai pemulihan kata sandi.');
        }

        if (($state['verified'] ?? false) === true) {
            return redirect()->route('password.forgot.reset.form');
        }

        $now = now()->timestamp;
        $cooldownRemaining = max(
            0,
            ForgotPasswordOtpService::RESEND_COOLDOWN_SECONDS - ($now - (int) ($state['sent_at'] ?? 0))
        );
        $expiresRemaining = max(0, (int) ($state['expires_at'] ?? 0) - $now);
        $resendsRemaining = max(
            0,
            ForgotPasswordOtpService::MAX_RESENDS_PER_WINDOW - (int) ($state['resends'] ?? 0)
        );

        return view('auth.forgot_password', [
            'step' => 'otp',
            'maskedEmail' => isset($state['masked_email']) && is_string($state['masked_email'])
                ? $state['masked_email']
                : null,
            'cooldownRemaining' => $cooldownRemaining,
            'expiresRemaining' => $expiresRemaining,
            'resendsRemaining' => $resendsRemaining,
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $state = $this->readSessionState($request);
        if ($state === null) {
            return redirect()
                ->route('password.forgot.form')
                ->with('error_alert', 'Sesi pemulihan telah berakhir. Silakan ulangi dari langkah memasukkan NIP.');
        }

        if (($state['verified'] ?? false) === true) {
            return redirect()->route('password.forgot.reset.form');
        }

        $validated = $request->validate([
            'otp' => ['required', 'string', 'regex:/^\d{6}$/'],
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.regex' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $result = $this->otpService->verifyOtp($state, (string) $validated['otp']);

        if (($result['ok'] ?? false) === true && is_array($result['session_state'] ?? null)) {
            $request->session()->put(self::SESSION_KEY, $result['session_state']);
            $request->session()->regenerate();

            return redirect()
                ->route('password.forgot.reset.form')
                ->with('status_info', 'Kode OTP terverifikasi. Silakan buat kata sandi baru Anda.');
        }

        $reason = (string) ($result['reason'] ?? 'invalid');

        if ($reason === 'too_many_attempts') {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()
                ->route('password.forgot.form')
                ->with('error_alert', 'Percobaan kode OTP melebihi batas. Silakan mulai ulang permintaan kode OTP.');
        }

        if ($reason === 'expired') {
            if (is_array($result['session_state'] ?? null)) {
                $request->session()->put(self::SESSION_KEY, $result['session_state']);
            }

            return back()->with('error_alert', 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode OTP baru.');
        }

        if (is_array($result['session_state'] ?? null)) {
            $request->session()->put(self::SESSION_KEY, $result['session_state']);
        }

        return back()->with('error_alert', 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan periksa kembali.');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $state = $this->readSessionState($request);
        if ($state === null) {
            return redirect()
                ->route('password.forgot.form')
                ->with('error_alert', 'Sesi pemulihan telah berakhir. Silakan masukkan NIP Anda kembali.');
        }

        if (($state['verified'] ?? false) === true) {
            return redirect()->route('password.forgot.reset.form');
        }

        $result = $this->otpService->resendOtp($state);

        if (($result['ok'] ?? false) === true && is_array($result['session_state'] ?? null)) {
            $request->session()->put(self::SESSION_KEY, $result['session_state']);

            return redirect()
                ->route('password.forgot.verify.form')
                ->with('status_info', $this->genericDispatchNotice());
        }

        $reason = (string) ($result['reason'] ?? '');
        if ($reason === 'cooldown') {
            $retryAfter = max(1, (int) ($result['retry_after'] ?? ForgotPasswordOtpService::RESEND_COOLDOWN_SECONDS));

            return back()->with('error_alert', 'Mohon tunggu '.$retryAfter.' detik sebelum mengirim ulang kode OTP.');
        }

        if ($reason === 'limit_reached') {
            return back()->with('error_alert', 'Batas pengiriman ulang kode OTP telah tercapai. Silakan coba kembali nanti.');
        }

        return back()->with('error_alert', 'Permintaan pengiriman ulang belum dapat diproses saat ini. Silakan coba lagi beberapa saat.');
    }

    public function showResetForm(Request $request): View|RedirectResponse
    {
        $state = $this->readSessionState($request);
        if ($state === null || ! $this->otpService->validateResetSessionState($state)) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()
                ->route('password.forgot.form')
                ->with('error_alert', 'Sesi verifikasi tidak valid atau sudah kedaluwarsa. Silakan mulai ulang.');
        }

        return view('auth.forgot_password', [
            'step' => 'reset',
            'maskedEmail' => null,
            'cooldownRemaining' => 0,
            'expiresRemaining' => 0,
            'resendsRemaining' => 0,
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $state = $this->readSessionState($request);
        if ($state === null) {
            return redirect()
                ->route('password.forgot.form')
                ->with('error_alert', 'Sesi verifikasi tidak valid atau sudah kedaluwarsa. Silakan mulai ulang.');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.max' => 'Kata sandi baru maksimal 128 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $completed = $this->otpService->completePasswordReset($state, (string) $validated['password']);
        $request->session()->forget(self::SESSION_KEY);

        if (! $completed) {
            return redirect()
                ->route('password.forgot.form')
                ->with('error_alert', 'Sesi reset kata sandi tidak valid atau sudah digunakan. Silakan mulai ulang.');
        }

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success_alert', 'Password berhasil diubah. Silakan masuk dengan password baru Anda.');
    }

    /**
     * @return array<string, mixed>|null
     */
    private function readSessionState(Request $request): ?array
    {
        $state = $request->session()->get(self::SESSION_KEY);
        if (! is_array($state) || ! isset($state['cid']) || ! is_string($state['cid']) || $state['cid'] === '') {
            return null;
        }

        return $state;
    }

    private function genericDispatchNotice(): string
    {
        return 'Jika NIP yang Anda masukkan terdaftar dan memiliki email pemulihan yang valid, kode OTP 6 digit telah dikirimkan ke email tersebut.';
    }
}
