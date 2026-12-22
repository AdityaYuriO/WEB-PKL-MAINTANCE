<?php

namespace App\Http\Controllers;

use App\Services\Auth\LoginPasswordGuardService;
use App\Services\Auth\TwoFactorAuthService;
use App\Services\Auth\WebAuthnPasskeyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TwoFactorSettingsController extends Controller
{
    private const SETUP_SESSION_UNLOCK_KEY = 'tfa_setup_unlocked_until';

    public function __construct(
        private readonly TwoFactorAuthService $twoFactorService,
        private readonly LoginPasswordGuardService $passwordGuard,
        private readonly WebAuthnPasskeyService $passkeyService,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $isEnabled = $this->twoFactorService->isEnabled($user);
        $setting = $this->twoFactorService->getSetting($user);

        $setupUnlockedUntil = (int) $request->session()->get(self::SETUP_SESSION_UNLOCK_KEY, 0);
        $pendingSetup = (! $isEnabled && $setupUnlockedUntil > now()->timestamp)
            ? $this->twoFactorService->getPendingSetupData($user)
            : null;

        $recoveryCodesOnce = $request->session()->get('tfa_recovery_codes_once');
        if (! is_array($recoveryCodesOnce)) {
            $recoveryCodesOnce = null;
        }

        return view('security.index', [
            'user' => $user,
            'isEnabled' => $isEnabled,
            'enabledAt' => $setting?->enabled_at,
            'remainingRecoveryCodes' => $this->twoFactorService->remainingRecoveryCodesCount($user),
            'pendingSetup' => $pendingSetup,
            'recoveryCodesOnce' => $recoveryCodesOnce,
            'trustedDevices' => $this->twoFactorService->getActiveTrustedDevices($user),
            'currentDeviceId' => $this->twoFactorService->resolveCurrentTrustedDeviceId($user, $request),
            'passkeys' => $this->passkeyService->getUserPasskeys($user),
            'biometricAutostart' => (bool) $request->session()->get('biometric_autostart', false),
        ]);
    }

    public function beginSetup(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($this->twoFactorService->isEnabled($user)) {
            return redirect()
                ->route('security.index')
                ->with('error', 'Autentikasi dua faktor sudah aktif pada akun Anda.');
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'max:255'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi untuk memulai aktivasi 2FA.',
        ]);

        if (! $this->passwordGuard->verifyPasswordForUser($user, (string) $validated['current_password'])) {
            return back()->withErrors([
                'current_password' => 'Password yang Anda masukkan tidak sesuai.',
            ]);
        }

        $this->twoFactorService->beginSetup($user);
        $request->session()->put(self::SETUP_SESSION_UNLOCK_KEY, now()->addMinutes(10)->timestamp);

        return redirect()
            ->route('security.index')
            ->with('status', 'Pindai QR Code menggunakan Google Authenticator, lalu masukkan kode 6 digit untuk menyelesaikan aktivasi.');
    }

    public function confirmSetup(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($this->twoFactorService->isEnabled($user)) {
            $request->session()->forget(self::SETUP_SESSION_UNLOCK_KEY);

            return redirect()->route('security.index');
        }

        $validated = $request->validate([
            'otp_code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ], [
            'otp_code.required' => 'Kode 6 digit dari Google Authenticator wajib diisi.',
            'otp_code.regex' => 'Kode verifikasi harus berupa 6 digit angka.',
        ]);

        $result = $this->twoFactorService->confirmSetup($user, (string) $validated['otp_code']);
        if (! ($result['ok'] ?? false)) {
            return back()->withErrors([
                'otp_code' => 'Kode verifikasi tidak valid atau sudah kedaluwarsa. Pastikan waktu perangkat Anda sudah sinkron.',
            ]);
        }

        $request->session()->forget(self::SETUP_SESSION_UNLOCK_KEY);

        return redirect()
            ->route('security.index')
            ->with('success', 'Two-Factor Authentication (2FA) berhasil diaktifkan.')
            ->with('tfa_recovery_codes_once', $result['recovery_codes'] ?? []);
    }

    public function cancelSetup(Request $request): RedirectResponse
    {
        $this->twoFactorService->cancelPendingSetup($request->user());
        $request->session()->forget(self::SETUP_SESSION_UNLOCK_KEY);

        return redirect()
            ->route('security.index')
            ->with('status', 'Proses aktivasi 2FA dibatalkan.');
    }

    public function disable(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $this->twoFactorService->isEnabled($user)) {
            return redirect()->route('security.index');
        }

        $validated = $request->validate([
            'disable_password' => ['required', 'string', 'max:255'],
            'disable_code' => ['required', 'string', 'max:32'],
        ], [
            'disable_password.required' => 'Password saat ini wajib diisi untuk menonaktifkan 2FA.',
            'disable_code.required' => 'Kode authenticator atau recovery code wajib diisi.',
        ]);

        if (! $this->passwordGuard->verifyPasswordForUser($user, (string) $validated['disable_password'])) {
            return back()->withErrors([
                'disable_password' => 'Password yang Anda masukkan tidak sesuai.',
            ]);
        }

        if (! $this->twoFactorService->disable($user, (string) $validated['disable_code'])) {
            return back()->withErrors([
                'disable_code' => 'Kode authenticator atau recovery code tidak valid atau sudah pernah digunakan.',
            ]);
        }

        $forgetCookie = cookie()->forget(TwoFactorAuthService::TRUST_COOKIE_NAME, '/');

        return redirect()
            ->route('security.index')
            ->withCookie($forgetCookie)
            ->with('success', 'Two-Factor Authentication (2FA) berhasil dinonaktifkan dan seluruh perangkat terpercaya telah dicabut.');
    }

    public function revokeDevice(Request $request, int $deviceId): RedirectResponse
    {
        $user = $request->user();
        $isCurrent = $this->twoFactorService->resolveCurrentTrustedDeviceId($user, $request) === $deviceId;
        $revoked = $this->twoFactorService->revokeTrustedDevice($user, $deviceId);

        if (! $revoked) {
            return redirect()
                ->route('security.index')
                ->with('error', 'Perangkat tidak ditemukan atau bukan milik akun Anda.');
        }

        $response = redirect()
            ->route('security.index')
            ->with('success', 'Akses perangkat terpercaya berhasil dicabut.');

        if ($isCurrent) {
            $response->withCookie(cookie()->forget(TwoFactorAuthService::TRUST_COOKIE_NAME, '/'));
        }

        return $response;
    }

    public function revokeAllDevices(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->twoFactorService->revokeAllTrustedDevices($user);

        return redirect()
            ->route('security.index')
            ->withCookie(cookie()->forget(TwoFactorAuthService::TRUST_COOKIE_NAME, '/'))
            ->with('success', 'Seluruh perangkat terpercaya berhasil dicabut.');
    }
}
