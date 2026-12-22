<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpCsAgent;
use App\Models\HelpTicket;
use App\Models\User;
use App\Services\HelpCenter\CsTelegramVerificationService;
use App\Services\HelpCenter\TelegramBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class HelpCsPanelController extends Controller
{
    use InteractsWithHelpTickets;

    private const DEFAULT_BOT_USERNAME = 'tatariksakone_bot';

    private const DEFAULT_CODE_TTL_MINUTES = 15;

    /**
     * Menampilkan Panel CS Help Center khusus role hubin (mendukung aktivasi mandiri awal & manajemen agen).
     */
    public function index(Request $request, TelegramBotService $telegramBotService): Response|JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->view('hubin.help_center.index', [
                'isRegisteredCs' => false,
                'canSelfActivate' => false,
                'canManageAgents' => false,
                'canMonitorTickets' => false,
                'csAgent' => null,
                'stats' => $this->emptyStats(),
                'telegramState' => null,
                'panelEndpoints' => [],
            ], 401);
        }

        if ($user->role !== 'hubin') {
            return response()->view('hubin.help_center.index', [
                'isRegisteredCs' => false,
                'canSelfActivate' => false,
                'canManageAgents' => false,
                'canMonitorTickets' => false,
                'csAgent' => null,
                'stats' => $this->emptyStats(),
                'telegramState' => null,
                'panelEndpoints' => [],
            ], 403);
        }

        $canManageAgents = Gate::forUser($user)->allows('manageAgents', HelpTicket::class);
        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);

        if (! $csAgent || Gate::forUser($user)->denies('viewAnyAsCs', HelpTicket::class)) {
            $existingRecord = HelpCsAgent::withTrashed()
                ->where('user_id', $user->id)
                ->first();

            $canSelfActivate = $existingRecord === null
                && Gate::forUser($user)->allows('activateAsCs', HelpTicket::class);

            return response()->view('hubin.help_center.index', [
                'isRegisteredCs' => false,
                'canSelfActivate' => $canSelfActivate,
                'canManageAgents' => $canManageAgents,
                'canMonitorTickets' => $canManageAgents && $canSelfActivate,
                'csAgent' => null,
                'stats' => $this->emptyStats(),
                'telegramState' => null,
                'panelEndpoints' => $canManageAgents ? $this->buildHubinManagementEndpoints($request) : [],
            ], $canSelfActivate ? 200 : 403);
        }

        return response()->view(
            'hubin.help_center.index',
            $this->buildPanelViewPayload($request, $user, $csAgent, $telegramBotService, includeHubinFeatures: true),
            200
        );
    }

    /**
     * Menampilkan Panel CS Help Center pada route /cs/help-center untuk agen CS aktif (termasuk non-Hubin seperti guru).
     */
    public function agentPanel(Request $request, TelegramBotService $telegramBotService): Response|JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->view('hubin.help_center.index', [
                'isRegisteredCs' => false,
                'canSelfActivate' => false,
                'canManageAgents' => false,
                'canMonitorTickets' => false,
                'csAgent' => null,
                'stats' => $this->emptyStats(),
                'telegramState' => null,
                'panelEndpoints' => [],
            ], 401);
        }

        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        if (! $csAgent || Gate::forUser($user)->denies('viewAnyAsCs', HelpTicket::class)) {
            return response()->view('hubin.help_center.index', [
                'isRegisteredCs' => false,
                'canSelfActivate' => false,
                'canManageAgents' => false,
                'canMonitorTickets' => false,
                'csAgent' => null,
                'stats' => $this->emptyStats(),
                'telegramState' => null,
                'panelEndpoints' => [],
            ], 403);
        }

        return response()->view(
            'hubin.help_center.index',
            $this->buildPanelViewPayload($request, $user, $csAgent, $telegramBotService, includeHubinFeatures: false),
            200
        );
    }

    /**
     * Mendaftarkan akun Hubin yang sedang login sebagai agen Customer Service aktif.
     * Menolak re-aktivasi otomatis bila akun sebelumnya dinonaktifkan atau dihapus oleh sistem.
     */
    public function activateAgent(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $request->expectsJson()
                ? $this->unauthenticatedResponse()
                : redirect()->route('login');
        }

        if (Gate::forUser($user)->denies('activateAsCs', HelpTicket::class)) {
            return $request->expectsJson()
                ? $this->forbiddenResponse('Hanya akun Hubin aktif yang dapat mendaftar sebagai Customer Service.')
                : redirect()->route('hubin.help-center.index')
                    ->with('hc_cs_error', 'Hanya akun Hubin aktif yang dapat mendaftar sebagai Customer Service.');
        }

        $outcome = DB::transaction(function () use ($user): array {
            $existing = HelpCsAgent::withTrashed()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                if ($existing->trashed() || ! $existing->is_active) {
                    return [
                        'ok' => false,
                        'status_code' => 403,
                        'message' => 'Akun Customer Service Anda sebelumnya dinonaktifkan atau dihapus. Hubungi administrator sistem.',
                        'agent' => null,
                    ];
                }

                return [
                    'ok' => true,
                    'status_code' => 200,
                    'message' => 'Akun Hubin Anda sudah terdaftar sebagai Customer Service aktif.',
                    'agent' => $existing,
                ];
            }

            $agentName = Str::limit(trim((string) $user->name) ?: 'CS Hubin', 120, '');
            $agent = HelpCsAgent::create([
                'user_id' => $user->id,
                'name' => $agentName,
                'is_active' => true,
                'availability_status' => 'online',
                'last_active_at' => now(),
            ]);

            Log::info('Akun Hubin berhasil didaftarkan sebagai agen Customer Service.', [
                'user_id' => $user->id,
                'cs_agent_id' => $agent->id,
            ]);

            return [
                'ok' => true,
                'status_code' => 201,
                'message' => 'Akun Hubin Anda berhasil didaftarkan sebagai Customer Service aktif.',
                'agent' => $agent,
            ];
        });

        if (! $outcome['ok']) {
            if ($request->expectsJson()) {
                return $this->forbiddenResponse($outcome['message']);
            }

            return redirect()
                ->route('hubin.help-center.index')
                ->with('hc_cs_error', $outcome['message']);
        }

        if ($request->expectsJson()) {
            $agent = $outcome['agent'];

            return response()->json([
                'ok' => true,
                'message' => $outcome['message'],
                'data' => [
                    'id' => $agent->id,
                    'user_id' => $agent->user_id,
                    'name' => $agent->name,
                    'is_active' => $agent->is_active,
                    'availability_status' => $agent->availability_status,
                ],
            ], $outcome['status_code']);
        }

        return redirect()
            ->route('hubin.help-center.index')
            ->with('hc_cs_success', $outcome['message']);
    }

    /**
     * Memperbarui status ketersediaan agen CS (online, busy, offline) milik agen CS yang sedang login.
     * Perubahan status ini tidak memutus koneksi Telegram agen.
     */
    public function updateAvailability(Request $request): JsonResponse
    {
        if ($guardError = $this->guardAgentSelfService($request)) {
            return $guardError;
        }

        /** @var User $user */
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'availability_status' => ['required', 'string', Rule::in(['online', 'busy', 'offline'])],
        ], [
            'availability_status.required' => 'Status ketersediaan CS wajib dipilih.',
            'availability_status.string' => 'Status ketersediaan CS harus berupa teks.',
            'availability_status.in' => 'Status ketersediaan CS hanya boleh online, busy, atau offline.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Status ketersediaan CS tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $nextStatus = $validator->validated()['availability_status'];

        $updatedAgent = DB::transaction(function () use ($user, $nextStatus): ?HelpCsAgent {
            $lockedAgent = HelpCsAgent::resolveActiveWebAgent($user, lockForUpdate: true);
            if (! $lockedAgent) {
                return null;
            }

            $lockedAgent->update([
                'availability_status' => $nextStatus,
                'last_active_at' => now(),
            ]);

            return $lockedAgent->fresh();
        });

        if (! $updatedAgent) {
            return $this->forbiddenResponse('Akun Customer Service aktif tidak ditemukan.');
        }

        return response()->json([
            'ok' => true,
            'message' => 'Status ketersediaan CS berhasil diperbarui.',
            'data' => [
                'id' => $updatedAgent->id,
                'availability_status' => $updatedAgent->availability_status,
                'last_active_at' => $updatedAgent->last_active_at?->toIso8601String(),
                'is_connected' => $updatedAgent->telegram_verified_at !== null && filled($updatedAgent->telegram_chat_id),
            ],
        ], 200);
    }

    /**
     * Mengembalikan status koneksi Telegram CS milik agen yang sedang login tanpa membocorkan token/secret.
     */
    public function telegramStatus(Request $request, TelegramBotService $telegramBotService): JsonResponse
    {
        if ($guardError = $this->guardAgentSelfService($request)) {
            return $guardError;
        }

        /** @var User $user */
        $user = $request->user();
        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        if (! $csAgent) {
            return $this->forbiddenResponse('Akun Customer Service aktif tidak ditemukan.');
        }

        return response()->json([
            'ok' => true,
            'message' => 'Status koneksi Telegram CS berhasil dimuat.',
            'data' => $this->buildSafeTelegramState($csAgent, $this->resolveBotUsername($telegramBotService)),
        ], 200);
    }

    /**
     * Membuat kode verifikasi unik untuk menghubungkan akun Telegram CS yang sedang login ke @tatariksakone_bot.
     */
    public function generateVerificationCode(
        Request $request,
        CsTelegramVerificationService $verificationService,
        TelegramBotService $telegramBotService
    ): JsonResponse {
        if ($guardError = $this->guardAgentSelfService($request)) {
            return $guardError;
        }

        /** @var User $user */
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'ttl_minutes' => ['nullable', 'integer', 'between:5,60'],
        ], [
            'ttl_minutes.integer' => 'Masa berlaku kode harus berupa bilangan bulat.',
            'ttl_minutes.between' => 'Masa berlaku kode verifikasi harus antara 5 sampai 60 menit.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Parameter pembuatan kode verifikasi tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $ttlMinutes = isset($validated['ttl_minutes'])
            ? (int) $validated['ttl_minutes']
            : self::DEFAULT_CODE_TTL_MINUTES;

        try {
            $generated = $verificationService->generateVerificationCodeForUser($user, $ttlMinutes);
        } catch (RuntimeException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 403);
        }

        $botUsername = $this->resolveBotUsername($telegramBotService, $generated['bot_username'] ?? null);
        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        $state = $csAgent ? $this->buildSafeTelegramState($csAgent, $botUsername) : [];

        return response()->json([
            'ok' => true,
            'message' => 'Kode verifikasi Telegram CS berhasil dibuat.',
            'data' => array_merge($state, [
                'verification_code' => $generated['code'],
                'verification_expires_at' => $generated['expires_at']->toIso8601String(),
                'bot_username' => $botUsername,
                'bot_handle' => '@'.$botUsername,
                'bot_url' => 'https://t.me/'.$botUsername,
                'start_command' => "/start {$generated['code']}",
                'deep_link' => "https://t.me/{$botUsername}?start={$generated['code']}",
                'has_pending_code' => true,
            ]),
        ], 200);
    }

    /**
     * Memutuskan tautan akun Telegram milik agen CS yang sedang login secara eksplisit.
     */
    public function disconnectTelegram(
        Request $request,
        CsTelegramVerificationService $verificationService,
        TelegramBotService $telegramBotService
    ): JsonResponse {
        if ($guardError = $this->guardAgentSelfService($request)) {
            return $guardError;
        }

        /** @var User $user */
        $user = $request->user();

        try {
            $disconnected = $verificationService->disconnectTelegramForUser($user);
        } catch (RuntimeException $exception) {
            return $this->forbiddenResponse($exception->getMessage());
        }

        $botUsername = $this->resolveBotUsername($telegramBotService);

        return response()->json([
            'ok' => true,
            'message' => 'Koneksi Telegram Anda berhasil diputus.',
            'data' => $this->buildSafeTelegramState($disconnected, $botUsername),
        ], 200);
    }

    private function guardAgentSelfService(Request $request): ?JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($request->is('hubin/*') && $user->role !== 'hubin') {
            return $this->forbiddenResponse('Endpoint khusus role Hubin.');
        }

        if (Gate::forUser($user)->denies('manageTelegramAsCs', HelpTicket::class)) {
            return $this->forbiddenResponse('Hanya akun yang terdaftar sebagai CS aktif yang dapat mengakses pengaturan ini.');
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPanelViewPayload(
        Request $request,
        User $user,
        HelpCsAgent $csAgent,
        TelegramBotService $telegramBotService,
        bool $includeHubinFeatures
    ): array {
        $statusCounts = HelpTicket::query()
            ->where('assigned_cs_id', $csAgent->id)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $waitingCount = (int) ($statusCounts->get('open', 0) + $statusCounts->get('waiting_cs', 0));
        $inProgressCount = (int) $statusCounts->get('in_progress', 0);
        $waitingStudentCount = (int) $statusCounts->get('waiting_student', 0);
        $resolvedCount = (int) $statusCounts->get('resolved', 0);
        $closedCount = (int) $statusCounts->get('closed', 0);

        $stats = [
            'total' => $waitingCount + $inProgressCount + $waitingStudentCount + $resolvedCount + $closedCount,
            'active' => $waitingCount + $inProgressCount + $waitingStudentCount,
            'waiting_cs' => $waitingCount,
            'in_progress' => $inProgressCount,
            'waiting_student' => $waitingStudentCount,
            'resolved' => $resolvedCount,
            'closed' => $closedCount,
        ];

        $botUsername = $this->resolveBotUsername($telegramBotService);
        $canManageAgents = $includeHubinFeatures
            && Gate::forUser($user)->allows('manageAgents', HelpTicket::class);

        $endpoints = [
            'tickets_index' => $this->buildMediaRoutePath($request, 'cs.help-center.tickets.index'),
            'ticket_show_template' => $this->buildMediaRoutePath($request, 'cs.help-center.tickets.show', ['id' => '__TICKET_ID__']),
            'ticket_message_template' => $this->buildMediaRoutePath($request, 'cs.help-center.tickets.messages.store', ['id' => '__TICKET_ID__']),
            'ticket_message_update_template' => $this->buildMediaRoutePath($request, 'cs.help-center.tickets.messages.update', [
                'id' => '__TICKET_ID__',
                'messageId' => '__MESSAGE_ID__',
            ]),
            'ticket_message_delete_template' => $this->buildMediaRoutePath($request, 'cs.help-center.tickets.messages.destroy', [
                'id' => '__TICKET_ID__',
                'messageId' => '__MESSAGE_ID__',
            ]),
            'ticket_status_template' => $this->buildMediaRoutePath($request, 'cs.help-center.tickets.status.update', ['id' => '__TICKET_ID__']),
            'ticket_reopen_template' => $this->buildMediaRoutePath($request, 'cs.help-center.tickets.reopen', ['id' => '__TICKET_ID__']),
            'agent_availability' => $includeHubinFeatures
                ? $this->buildMediaRoutePath($request, 'hubin.help-center.agent.availability')
                : $this->buildMediaRoutePath($request, 'cs.help-center.availability.update'),
            'telegram_status' => $includeHubinFeatures
                ? $this->buildMediaRoutePath($request, 'hubin.help-center.telegram.status')
                : $this->buildMediaRoutePath($request, 'cs.help-center.telegram.status'),
            'telegram_generate_code' => $includeHubinFeatures
                ? $this->buildMediaRoutePath($request, 'hubin.help-center.telegram.verification-code')
                : $this->buildMediaRoutePath($request, 'cs.help-center.telegram.verification-code'),
            'telegram_disconnect' => $this->buildMediaRoutePath($request, 'cs.help-center.telegram.disconnect'),
        ];

        if ($canManageAgents) {
            $endpoints = array_merge($endpoints, $this->buildHubinManagementEndpoints($request));
        }

        return [
            'isRegisteredCs' => true,
            'canSelfActivate' => false,
            'canManageAgents' => $canManageAgents,
            'canMonitorTickets' => $canManageAgents,
            'csAgent' => $csAgent,
            'stats' => $stats,
            'telegramState' => $this->buildSafeTelegramState($csAgent, $botUsername),
            'panelEndpoints' => $endpoints,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function buildHubinManagementEndpoints(Request $request): array
    {
        return [
            'hubin_agents_index' => $this->buildMediaRoutePath($request, 'hubin.help-center.agents.index'),
            'hubin_agents_candidates' => $this->buildMediaRoutePath($request, 'hubin.help-center.agents.candidates'),
            'hubin_agents_store' => $this->buildMediaRoutePath($request, 'hubin.help-center.agents.store'),
            'hubin_agents_update_template' => $this->buildMediaRoutePath($request, 'hubin.help-center.agents.update', ['id' => '__AGENT_ID__']),
            'hubin_agents_tg_disconnect_template' => $this->buildMediaRoutePath($request, 'hubin.help-center.agents.telegram.disconnect', ['id' => '__AGENT_ID__']),
            'hubin_all_tickets_index' => $this->buildMediaRoutePath($request, 'hubin.help-center.tickets.index'),
            'hubin_all_tickets_show_template' => $this->buildMediaRoutePath($request, 'hubin.help-center.tickets.show', ['id' => '__TICKET_ID__']),
        ];
    }

    private function resolveBotUsername(TelegramBotService $botService, ?string $preferred = null): string
    {
        $candidate = ltrim(trim((string) ($preferred ?? $botService->getBotUsername() ?? '')), '@');

        return $candidate !== '' ? $candidate : self::DEFAULT_BOT_USERNAME;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildSafeTelegramState(HelpCsAgent $csAgent, string $botUsername): array
    {
        $isConnected = $csAgent->telegram_verified_at !== null && filled($csAgent->telegram_chat_id);
        $hasPendingCode = filled($csAgent->verification_code)
            && $csAgent->verification_expires_at !== null
            && $csAgent->verification_expires_at->isFuture();

        return [
            'is_connected' => $isConnected,
            'availability_status' => $csAgent->availability_status,
            'telegram_username' => $csAgent->telegram_username ? '@'.ltrim($csAgent->telegram_username, '@') : null,
            'telegram_verified_at' => $csAgent->telegram_verified_at?->toIso8601String(),
            'last_active_at' => $csAgent->last_active_at?->toIso8601String(),
            'bot_username' => $botUsername,
            'bot_handle' => '@'.$botUsername,
            'bot_url' => 'https://t.me/'.$botUsername,
            'has_pending_code' => $hasPendingCode,
            'verification_code' => $hasPendingCode ? $csAgent->verification_code : null,
            'verification_expires_at' => $hasPendingCode ? $csAgent->verification_expires_at?->toIso8601String() : null,
            'start_command' => $hasPendingCode ? '/start '.$csAgent->verification_code : null,
            'deep_link' => $hasPendingCode ? "https://t.me/{$botUsername}?start={$csAgent->verification_code}" : null,
        ];
    }

    /**
     * @return array<string, int>
     */
    private function emptyStats(): array
    {
        return [
            'total' => 0,
            'active' => 0,
            'waiting_cs' => 0,
            'in_progress' => 0,
            'waiting_student' => 0,
            'resolved' => 0,
            'closed' => 0,
        ];
    }
}
