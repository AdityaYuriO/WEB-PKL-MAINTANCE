<?php

namespace App\Http\Controllers;

use App\Services\Auth\PwaLoginTrackerService;
use App\Services\Auth\TwoFactorAuthService;
use App\Services\Auth\WebAuthnPasskeyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use RuntimeException;

class WebAuthnController extends Controller
{
    public const SETUP_INTENT_SESSION_KEY = 'passkey_setup_after_login';

    public const SETUP_INTENT_TTL_MINUTES = 10;

    public const LOGIN_REQUIRED_MESSAGE = 'Silahkan login terlebih dahulu untuk mengaktifkan login biometric.';

    public function __construct(
        private readonly WebAuthnPasskeyService $passkeyService,
        private readonly TwoFactorAuthService $twoFactorService,
        private readonly PwaLoginTrackerService $pwaTracker,
    ) {
    }

    public static function hasValidActivationIntent(Request $request): bool
    {
        $intent = $request->session()->get(self::SETUP_INTENT_SESSION_KEY);
        if (! is_array($intent) || empty($intent['active'])) {
            return false;
        }

        $expiresAt = (int) ($intent['expires_at'] ?? 0);
        if ($expiresAt <= now()->timestamp) {
            $request->session()->forget(self::SETUP_INTENT_SESSION_KEY);

            return false;
        }

        return true;
    }

    public static function consumeActivationIntent(Request $request): bool
    {
        $isValid = self::hasValidActivationIntent($request);
        $request->session()->forget(self::SETUP_INTENT_SESSION_KEY);

        return $isValid;
    }

    /**
     * Dipanggil saat pengguna menekan "Aktifkan login sidik jari" di halaman login.
     */
    public function startActivationIntent(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            $redirect = app(HakAksesController::class)->redirectToDashboardByRole(
                (string) $user->role,
                (string) ($user->status ?? '')
            );

            return $redirect->with('biometric_autostart', true);
        }

        $request->session()->put(self::SETUP_INTENT_SESSION_KEY, [
            'active' => true,
            'expires_at' => now()->addMinutes(self::SETUP_INTENT_TTL_MINUTES)->timestamp,
        ]);

        return redirect()
            ->route('login')
            ->with('warning_alert', self::LOGIN_REQUIRED_MESSAGE);
    }

    public function registrationOptions(Request $request): JsonResponse
    {
        try {
            $context = $this->passkeyService->resolveRelyingPartyContext($request);
            $options = $this->passkeyService->buildRegistrationOptions($request->user(), $request);

            Log::info('WebAuthn registration options issued.', [
                'stage' => 'registration_options',
                'user_id' => (int) $request->user()->id,
                'hostname' => (string) $request->getHost(),
                'origin' => $context['origin'],
                'rp_id' => $context['rp_id'],
                'attestation' => (string) ($options['attestation'] ?? ''),
                'pub_key_algs' => array_column($options['pubKeyCredParams'] ?? [], 'alg'),
                'authenticator_attachment' => (string) ($options['authenticatorSelection']['authenticatorAttachment'] ?? ''),
                'resident_key' => (string) ($options['authenticatorSelection']['residentKey'] ?? ''),
                'user_verification' => (string) ($options['authenticatorSelection']['userVerification'] ?? ''),
                'exclude_count' => count($options['excludeCredentials'] ?? []),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 200),
            ]);

            return $this->jsonNoStore([
                'ok' => true,
                'publicKey' => $options,
            ]);
        } catch (RuntimeException $e) {
            Log::warning('WebAuthn registration options rejected.', [
                'stage' => 'registration_options',
                'user_id' => (int) optional($request->user())->id,
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 200),
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('WebAuthn registration options failed.', [
                'stage' => 'registration_options',
                'user_id' => (int) optional($request->user())->id,
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => 'Gagal menyiapkan pendaftaran autentikasi perangkat.',
            ], 500);
        }
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'clientDataJSON' => ['required', 'string', 'max:8192'],
            'attestationObject' => ['required', 'string', 'max:16384'],
            'transports' => ['nullable', 'array', 'max:10'],
            'transports.*' => ['string', 'max:32'],
            'device_label' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            $context = $this->passkeyService->resolveRelyingPartyContext($request);
            $credential = $this->passkeyService->verifyAndStoreRegistration(
                $request->user(),
                $request,
                $validated
            );

            Log::info('WebAuthn registration completed.', [
                'stage' => 'registration_verify',
                'user_id' => (int) $request->user()->id,
                'hostname' => (string) $request->getHost(),
                'origin' => $context['origin'],
                'rp_id' => $context['rp_id'],
                'credential_row_id' => (int) $credential->id,
                'transports' => $credential->transports,
            ]);

            return $this->jsonNoStore([
                'ok' => true,
                'message' => 'Login biometrik berhasil diaktifkan pada perangkat ini.',
                'credential' => [
                    'id' => (int) $credential->id,
                    'credential_id' => (string) $credential->credential_id,
                    'device_label' => (string) $credential->device_label,
                ],
            ], 201);
        } catch (RuntimeException $e) {
            Log::warning('WebAuthn registration verify rejected.', [
                'stage' => 'registration_verify',
                'user_id' => (int) optional($request->user())->id,
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
                'cause_name' => $e->getPrevious() ? class_basename($e->getPrevious()) : null,
                'cause_code' => $e->getPrevious() ? $e->getPrevious()->getCode() : null,
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('WebAuthn registration verify failed.', [
                'stage' => 'registration_verify',
                'user_id' => (int) optional($request->user())->id,
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => 'Gagal memverifikasi pendaftaran autentikasi perangkat.',
            ], 500);
        }
    }

    /**
     * Endpoint diagnostik aman sisi klien untuk mencatat error WebAuthn tanpa data sensitif.
     */
    public function diagnostic(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phase' => ['nullable', 'string', Rule::in(['pre_create', 'credential_manager', 'post_create'])],
            'stage' => ['required', 'string', Rule::in([
                'support_check',
                'options_request',
                'options_parse',
                'options_validate',
                'credentials_create',
                'register_request',
                'register_parse',
                'complete',
            ])],
            'flow' => ['nullable', 'string', Rule::in(['manual', 'auto_enroll'])],
            'error_name' => ['nullable', 'string', 'max:80'],
            'error_message' => ['nullable', 'string', 'max:240'],
            'hostname' => ['nullable', 'string', 'max:120'],
            'origin' => ['nullable', 'string', 'max:180'],
            'rp_id' => ['nullable', 'string', 'max:120'],
            'rp_id_matches_host' => ['nullable', 'boolean'],
            'is_secure_context' => ['nullable', 'boolean'],
            'user_activation' => ['nullable', 'boolean'],
            'visibility_state' => ['nullable', 'string', 'max:24'],
            'display_mode' => ['nullable', 'string', Rule::in(['browser', 'standalone', 'unknown'])],
            'http_status' => ['nullable', 'integer', 'between:0,599'],
            'response_content_type' => ['nullable', 'string', 'max:100'],
            'response_cache_control' => ['nullable', 'string', 'max:120'],
            'response_redirected' => ['nullable', 'boolean'],
            'user_id_byte_length' => ['nullable', 'integer', 'between:0,128'],
            'challenge_byte_length' => ['nullable', 'integer', 'between:0,128'],
            'attestation' => ['nullable', 'string', 'max:24'],
            'pub_key_algs' => ['nullable', 'array', 'max:10'],
            'pub_key_algs.*' => ['integer'],
            'authenticator_attachment' => ['nullable', 'string', 'max:24'],
            'resident_key' => ['nullable', 'string', 'max:24'],
            'require_resident_key' => ['nullable', 'boolean'],
            'user_verification' => ['nullable', 'string', 'max:24'],
            'exclude_count' => ['nullable', 'integer', 'between:0,50'],
            'exclude_transports' => ['nullable', 'array', 'max:10'],
            'exclude_transports.*' => ['string', 'max:24'],
        ]);

        $context = [
            'phase' => $validated['phase'] ?? null,
            'stage' => $validated['stage'],
            'flow' => $validated['flow'] ?? 'unknown',
            'user_id' => (int) $request->user()->id,
            'hostname' => $validated['hostname'] ?? (string) $request->getHost(),
            'origin' => $validated['origin'] ?? null,
            'rp_id' => $validated['rp_id'] ?? null,
            'rp_id_matches_host' => $validated['rp_id_matches_host'] ?? null,
            'is_secure_context' => $validated['is_secure_context'] ?? null,
            'user_activation' => $validated['user_activation'] ?? null,
            'visibility_state' => $validated['visibility_state'] ?? null,
            'display_mode' => $validated['display_mode'] ?? null,
            'error_name' => $validated['error_name'] ?? null,
            'error_message' => $validated['error_message'] ?? null,
            'http_status' => $validated['http_status'] ?? null,
            'response_content_type' => $validated['response_content_type'] ?? null,
            'response_cache_control' => $validated['response_cache_control'] ?? null,
            'response_redirected' => $validated['response_redirected'] ?? null,
            'user_id_byte_length' => $validated['user_id_byte_length'] ?? null,
            'challenge_byte_length' => $validated['challenge_byte_length'] ?? null,
            'attestation' => $validated['attestation'] ?? null,
            'pub_key_algs' => $validated['pub_key_algs'] ?? null,
            'authenticator_attachment' => $validated['authenticator_attachment'] ?? null,
            'resident_key' => $validated['resident_key'] ?? null,
            'require_resident_key' => $validated['require_resident_key'] ?? null,
            'user_verification' => $validated['user_verification'] ?? null,
            'exclude_count' => $validated['exclude_count'] ?? null,
            'exclude_transports' => $validated['exclude_transports'] ?? null,
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 200),
        ];

        if (($validated['phase'] ?? null) === 'pre_create' && empty($validated['error_name'])) {
            Log::info('WebAuthn client pre-create ready.', $context);
        } else {
            Log::warning('WebAuthn client diagnostic.', $context);
        }

        return $this->jsonNoStore(['ok' => true]);
    }

    public function revoke(Request $request, int $id): RedirectResponse
    {
        $removedCredentialId = $this->passkeyService->revokePasskey($request->user(), $id);
        if ($removedCredentialId === null) {
            return redirect()
                ->to(route('security.index').'#biometrik')
                ->with('error', 'Passkey tidak ditemukan atau bukan milik akun Anda.');
        }

        return redirect()
            ->to(route('security.index').'#biometrik')
            ->with('success', 'Passkey berhasil dicabut dari akun Anda.')
            ->with('removed_credential_id', $removedCredentialId);
    }

    public function authenticationOptions(Request $request): JsonResponse
    {
        $hints = $request->input('credential_ids', []);
        if (! is_array($hints)) {
            $hints = [];
        }

        try {
            $options = $this->passkeyService->buildAuthenticationOptions($request, $hints);

            return $this->jsonNoStore([
                'ok' => true,
                'publicKey' => $options,
            ]);
        } catch (RuntimeException $e) {
            Log::warning('WebAuthn authentication options rejected.', [
                'stage' => 'authentication_options',
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('WebAuthn authentication options failed.', [
                'stage' => 'authentication_options',
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => 'Gagal menyiapkan autentikasi biometrik.',
            ], 500);
        }
    }

    public function authenticate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'string', 'max:1024'],
            'clientDataJSON' => ['required', 'string', 'max:8192'],
            'authenticatorData' => ['required', 'string', 'max:8192'],
            'signature' => ['required', 'string', 'max:4096'],
            'userHandle' => ['nullable', 'string', 'max:512'],
            'is_pwa_standalone' => ['nullable', 'string', 'max:4'],
            'pwa_device_key' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $verified = $this->passkeyService->verifyAuthentication($request, $validated);
            $user = $verified['user'];
        } catch (RuntimeException $e) {
            Log::warning('WebAuthn authentication verify rejected.', [
                'stage' => 'authentication_verify',
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
                'cause_name' => $e->getPrevious() ? class_basename($e->getPrevious()) : null,
                'cause_code' => $e->getPrevious() ? $e->getPrevious()->getCode() : null,
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('WebAuthn authentication verify failed.', [
                'stage' => 'authentication_verify',
                'hostname' => (string) $request->getHost(),
                'error_name' => class_basename($e),
                'error_message' => mb_substr($e->getMessage(), 0, 240),
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'message' => 'Gagal memverifikasi autentikasi biometrik.',
            ], 500);
        }

        // Hormati kebijakan 2FA: bila akun mengaktifkan 2FA & perangkat belum dipercaya, tahan login penuh
        if ($this->twoFactorService->isEnabled($user) && ! $this->twoFactorService->hasValidTrustedDevice($user, $request)) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }

            $request->session()->regenerate();
            $request->session()->put(TwoFactorChallengeController::SESSION_KEY, [
                'user_id' => (int) $user->id,
                'expires_at' => now()->addMinutes(TwoFactorChallengeController::CHALLENGE_TTL_MINUTES)->timestamp,
                'attempts' => 0,
                'is_pwa_standalone' => $request->input('is_pwa_standalone') === '1' ? '1' : '0',
                'pwa_device_key' => (string) $request->input('pwa_device_key', ''),
            ]);

            return $this->jsonNoStore([
                'ok' => false,
                'two_factor_required' => true,
                'redirect' => route('two-factor.challenge.show'),
            ], 200);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $this->pwaTracker->recordIfStandaloneLogin($user, $request);

        $redirectResponse = app(HakAksesController::class)->redirectToDashboardByRole(
            (string) $user->role,
            (string) ($user->status ?? '')
        );

        return $this->jsonNoStore([
            'ok' => true,
            'redirect' => $redirectResponse->getTargetUrl(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function jsonNoStore(array $data, int $status = 200): JsonResponse
    {
        return response()->json($data, $status, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
