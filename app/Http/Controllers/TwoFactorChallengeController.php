<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Auth\PwaLoginTrackerService;
use App\Services\Auth\TwoFactorAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public const SESSION_KEY = 'two_factor_pending';

    public const CHALLENGE_TTL_MINUTES = 5;

    public const MAX_ATTEMPTS = 5;

    public function __construct(
        private readonly TwoFactorAuthService $twoFactorService,
    ) {
    }

    public function show(Request $request): View|RedirectResponse
    {
        $pending = $this->readValidPending($request);
        if ($pending === null) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()
                ->route('login')
                ->withErrors('Sesi verifikasi 2FA telah berakhir. Silakan masuk kembali.');
        }

        return view('auth.two_factor_challenge', [
            'useRecoveryMode' => $request->boolean('recovery'),
            'trustDays' => TwoFactorAuthService::TRUST_TTL_DAYS,
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $pending = $this->readValidPending($request);
        if ($pending === null) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()
                ->route('login')
                ->withErrors('Sesi verifikasi 2FA telah berakhir. Silakan masuk kembali.');
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32'],
            'remember_device' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode verifikasi wajib diisi.',
        ]);

        $user = User::query()->find((int) $pending['user_id']);
        if (! $user instanceof User || ! $this->twoFactorService->isEnabled($user)) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()->route('login');
        }

        $result = $this->twoFactorService->verifyChallengeCode($user, (string) $validated['code']);
        if (! ($result['ok'] ?? false)) {
            $attempts = (int) ($pending['attempts'] ?? 0) + 1;
            if ($attempts >= self::MAX_ATTEMPTS) {
                $request->session()->forget(self::SESSION_KEY);

                return redirect()
                    ->route('login')
                    ->withErrors('Percobaan verifikasi 2FA melebihi batas. Silakan masuk kembali dengan password Anda.');
            }

            $pending['attempts'] = $attempts;
            $request->session()->put(self::SESSION_KEY, $pending);

            return back()->withErrors([
                'code' => 'Kode verifikasi tidak valid atau sudah pernah digunakan.',
            ]);
        }

        $pwaFlag = (string) ($pending['is_pwa_standalone'] ?? '0');
        $pwaKey = (string) ($pending['pwa_device_key'] ?? '');
        $request->session()->forget(self::SESSION_KEY);

        $request->session()->regenerate();
        Auth::login($user);

        // Teruskan pencatatan status PWA dari proses submit login awal
        if ($pwaFlag === '1') {
            $syntheticRequest = Request::create('/login', 'POST', [
                'is_pwa_standalone' => '1',
                'pwa_device_key' => $pwaKey,
            ], [], [], ['HTTP_USER_AGENT' => (string) $request->userAgent()]);
            app(PwaLoginTrackerService::class)->recordIfStandaloneLogin($user, $syntheticRequest);
        }

        $response = app(HakAksesController::class)->redirectToDashboardByRole(
            (string) $user->role,
            (string) ($user->status ?? '')
        );
        $isAlumni = strtolower(trim((string) $user->role)) === 'siswa'
            && strtolower(trim((string) ($user->status ?? ''))) === 'alumni';

        if (WebAuthnController::consumeActivationIntent($request) && ! $isAlumni) {
            $response->with('biometric_autostart', true);
        }

        if ($request->boolean('remember_device')) {
            $trustCookie = $this->twoFactorService->issueTrustedDeviceCookie($user, $request);
            $response->withCookie($trustCookie);
        }

        return $response;
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);
        $request->session()->forget(WebAuthnController::SETUP_INTENT_SESSION_KEY);

        return redirect()->route('login');
    }

    /**
     * @return array<string, mixed>|null
     */
    private function readValidPending(Request $request): ?array
    {
        $pending = $request->session()->get(self::SESSION_KEY);
        if (! is_array($pending)) {
            return null;
        }

        $userId = (int) ($pending['user_id'] ?? 0);
        $expiresAt = (int) ($pending['expires_at'] ?? 0);

        if ($userId < 1 || $expiresAt < now()->timestamp) {
            return null;
        }

        return $pending;
    }
}
