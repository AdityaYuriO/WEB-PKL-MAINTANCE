<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpCsAgent;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use App\Models\User;
use App\Services\HelpCenter\HelpCsAgentManagementService;
use App\Services\HelpCenter\HelpMediaService;
use App\Services\HelpCenter\HelpTicketService;
use App\Services\HelpCenter\HelpWebNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HelpHubinAgentController extends Controller
{
    use InteractsWithHelpTickets;

    private const DEFAULT_TICKET_LIMIT = 30;

    /**
     * Menampilkan daftar seluruh agen CS dan ringkasan tiket lintas agen (khusus Hubin).
     */
    public function index(Request $request, HelpCsAgentManagementService $managementService): JsonResponse
    {
        if ($guardError = $this->guardHubinManagement($request, 'manageAgents')) {
            return $guardError;
        }

        $summary = $managementService->buildCrossAgentSummary();

        return response()->json([
            'ok' => true,
            'message' => 'Daftar agen Customer Service berhasil dimuat.',
            'data' => [
                'agents' => $summary['agents'],
                'summary' => [
                    'tickets' => $summary['tickets'],
                    'agents' => $summary['agents_summary'],
                ],
                'registered_roles' => $managementService->listRegisteredEligibleRoles(),
            ],
        ], 200);
    }

    /**
     * Mencari akun pengguna WebPKL yang dapat dipilih Hubin sebagai agen CS berdasarkan nama/NIP/email.
     */
    public function candidates(Request $request, HelpCsAgentManagementService $managementService): JsonResponse
    {
        if ($guardError = $this->guardHubinManagement($request, 'manageAgents')) {
            return $guardError;
        }

        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:120'],
            'role' => ['nullable', 'string', Rule::in(HelpCsAgent::ALLOWED_WEB_ROLES)],
            'limit' => ['nullable', 'integer', 'between:1,50'],
        ], [
            'q.string' => 'Kata kunci pencarian pengguna harus berupa teks.',
            'q.max' => 'Kata kunci pencarian pengguna maksimal 120 karakter.',
            'role.string' => 'Role pengguna harus berupa teks.',
            'role.in' => 'Role yang dipilih tidak diizinkan sebagai Customer Service.',
            'limit.integer' => 'Batas jumlah pengguna harus berupa bilangan bulat.',
            'limit.between' => 'Batas jumlah pengguna harus antara 1 sampai 50.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Parameter pencarian kandidat agen tidak valid.',
                'data' => [],
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $keyword = trim((string) ($validated['q'] ?? ''));
        $role = isset($validated['role']) ? trim((string) $validated['role']) : null;
        $limit = isset($validated['limit']) ? (int) $validated['limit'] : 20;

        $candidates = $managementService->searchCandidateUsers($keyword, $limit, $role);

        return response()->json([
            'ok' => true,
            'message' => 'Daftar kandidat pengguna berhasil dimuat.',
            'data' => $candidates,
            'meta' => [
                'total' => $candidates->count(),
                'q' => $keyword !== '' ? $keyword : null,
                'role' => $role !== '' ? $role : null,
                'registered_roles' => $managementService->listRegisteredEligibleRoles(),
            ],
        ], 200);
    }

    /**
     * Mendaftarkan atau mengaktifkan ulang akun pengguna WebPKL sebagai agen CS oleh Hubin.
     * Role asli pengguna tidak diubah.
     */
    public function store(Request $request, HelpCsAgentManagementService $managementService): JsonResponse
    {
        if ($guardError = $this->guardHubinManagement($request, 'manageAgents')) {
            return $guardError;
        }

        /** @var User $actor */
        $actor = $request->user();

        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'integer', 'min:1'],
            'display_name' => ['nullable', 'string', 'max:120'],
        ], [
            'user_id.required' => 'Akun pengguna wajib dipilih.',
            'user_id.integer' => 'ID akun pengguna tidak valid.',
            'user_id.min' => 'ID akun pengguna tidak valid.',
            'display_name.string' => 'Nama tampilan agen harus berupa teks.',
            'display_name.max' => 'Nama tampilan agen maksimal 120 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pendaftaran agen CS tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $targetUser = User::query()->find((int) $validated['user_id']);
        if (! $targetUser) {
            return response()->json([
                'ok' => false,
                'message' => 'Akun pengguna WebPKL tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        try {
            $result = $managementService->registerAgentByHubin(
                $actor,
                $targetUser,
                $validated['display_name'] ?? null
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 422);
        } catch (RuntimeException $exception) {
            $code = $exception->getCode() === 409 ? 409 : 422;

            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], $code);
        }

        $statusCode = $result['action'] === 'created' ? 201 : 200;
        $message = $result['action'] === 'created'
            ? 'Agen Customer Service berhasil ditambahkan.'
            : 'Akses agen Customer Service berhasil diaktifkan kembali.';

        return response()->json([
            'ok' => true,
            'message' => $message,
            'data' => [
                'agent' => $managementService->formatManagedAgent($result['agent']),
                'action' => $result['action'],
            ],
        ], $statusCode);
    }

    /**
     * Memperbarui nama tampilan atau status aktif agen CS oleh Hubin.
     * Penonaktifan agen otomatis mengalihkan tiket aktifnya melalui mekanisme assignment yang ada.
     */
    public function update(Request $request, int $id, HelpCsAgentManagementService $managementService): JsonResponse
    {
        if ($guardError = $this->guardHubinManagement($request, 'manageAgents')) {
            return $guardError;
        }

        if ($id < 1) {
            return response()->json([
                'ok' => false,
                'message' => 'ID agen CS tidak valid.',
                'data' => null,
            ], 422);
        }

        /** @var User $actor */
        $actor = $request->user();

        $validator = Validator::make($request->all(), [
            'display_name' => ['sometimes', 'required', 'string', 'min:2', 'max:120'],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ], [
            'display_name.required' => 'Nama tampilan agen tidak boleh kosong.',
            'display_name.string' => 'Nama tampilan agen harus berupa teks.',
            'display_name.min' => 'Nama tampilan agen minimal 2 karakter.',
            'display_name.max' => 'Nama tampilan agen maksimal 120 karakter.',
            'is_active.required' => 'Status aktif agen wajib diisi.',
            'is_active.boolean' => 'Status aktif agen harus berupa nilai boolean.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pembaruan agen CS tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        if (! array_key_exists('display_name', $validated) && ! array_key_exists('is_active', $validated)) {
            return response()->json([
                'ok' => false,
                'message' => 'Sertakan minimal satu perubahan (nama tampilan atau status aktif).',
                'data' => null,
            ], 422);
        }

        $agent = HelpCsAgent::query()->find($id);
        if (! $agent) {
            return response()->json([
                'ok' => false,
                'message' => 'Agen Customer Service tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        try {
            $result = $managementService->updateAgentByHubin($actor, $agent, $validated);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 422);
        } catch (RuntimeException $exception) {
            $code = $exception->getCode() === 404 ? 404 : 422;

            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], $code);
        }

        return response()->json([
            'ok' => true,
            'message' => $result['deactivated']
                ? 'Agen CS dinonaktifkan dan tiket aktifnya telah diproses pengalihan.'
                : 'Data agen Customer Service berhasil diperbarui.',
            'data' => [
                'agent' => $managementService->formatManagedAgent($result['agent']),
                'deactivated' => $result['deactivated'],
                'reassignment' => $result['reassignment'],
            ],
        ], 200);
    }

    /**
     * Memutuskan koneksi Telegram seorang agen CS secara eksplisit oleh Hubin.
     */
    public function disconnectTelegram(Request $request, int $id, HelpCsAgentManagementService $managementService): JsonResponse
    {
        if ($guardError = $this->guardHubinManagement($request, 'manageAgents')) {
            return $guardError;
        }

        if ($id < 1) {
            return response()->json([
                'ok' => false,
                'message' => 'ID agen CS tidak valid.',
                'data' => null,
            ], 422);
        }

        /** @var User $actor */
        $actor = $request->user();

        $agent = HelpCsAgent::query()->find($id);
        if (! $agent) {
            return response()->json([
                'ok' => false,
                'message' => 'Agen Customer Service tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        try {
            $updated = $managementService->disconnectAgentTelegramByHubin($actor, $agent);
        } catch (RuntimeException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Koneksi Telegram agen berhasil diputus.',
            'data' => [
                'agent' => $managementService->formatManagedAgent($updated),
            ],
        ], 200);
    }

    /**
     * Menampilkan daftar seluruh tiket lintas agen beserta ringkasan sistem secara read-only untuk Hubin.
     */
    public function ticketsIndex(
        Request $request,
        HelpCsAgentManagementService $managementService,
        ?HelpWebNotificationService $notificationService = null
    ): JsonResponse {
        $notificationService ??= app(HelpWebNotificationService::class);
        if ($guardError = $this->guardHubinManagement($request, 'viewCrossAgentTickets')) {
            return $guardError;
        }

        /** @var User $user */
        $user = $request->user();
        $ownAgent = HelpCsAgent::resolveActiveWebAgent($user);

        $validator = Validator::make($request->query(), [
            'status' => ['nullable', 'in:open,waiting_cs,in_progress,waiting_student,resolved,closed'],
            'q' => ['nullable', 'string', 'max:120'],
            'limit' => ['nullable', 'integer', 'between:1,50'],
            'assigned_cs_id' => ['nullable', 'string', 'max:32'],
        ], [
            'status.in' => 'Filter status tiket tidak valid.',
            'q.string' => 'Kata kunci pencarian tiket harus berupa teks.',
            'q.max' => 'Kata kunci pencarian tiket maksimal 120 karakter.',
            'limit.integer' => 'Batas jumlah tiket harus berupa bilangan bulat.',
            'limit.between' => 'Batas jumlah tiket harus antara 1 sampai 50.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Parameter daftar tiket pengawasan tidak valid.',
                'data' => [],
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $status = trim((string) ($validated['status'] ?? ''));
        $keyword = trim((string) ($validated['q'] ?? ''));
        $limit = isset($validated['limit']) ? (int) $validated['limit'] : self::DEFAULT_TICKET_LIMIT;
        $assignedCsFilter = trim((string) ($validated['assigned_cs_id'] ?? ''));

        $query = HelpTicket::query()
            ->with([
                'student:id,name,nip,email',
                'assignedCs:id,name,availability_status,is_active,user_id',
                'latestMessage.senderCs:id,name',
                'latestMessage.senderUser:id,name',
            ])
            ->withCount('messages');

        if ($assignedCsFilter === 'unassigned') {
            $query->whereNull('assigned_cs_id');
        } elseif ($assignedCsFilter !== '') {
            if (! ctype_digit($assignedCsFilter) || (int) $assignedCsFilter < 1) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Filter agen CS tidak valid.',
                    'data' => [],
                ], 422);
            }
            $query->where('assigned_cs_id', (int) $assignedCsFilter);
        }

        $filteredTickets = $this->applyTicketListFilters($query, $status, $keyword, $limit, searchStudentFields: true);
        $ticketIds = $filteredTickets->pluck('id')->map(fn ($ticketId): int => (int) $ticketId)->all();
        $ownUnreadByTicket = $ownAgent ? $notificationService->getUnreadCountsPerTicketForCsAgent($ownAgent, $ticketIds) : [];
        $monitorUnreadByTicket = $notificationService->getUnreadMonitoringCountsPerTicketForHubin($user, $ticketIds);

        $tickets = $filteredTickets
            ->map(function (array $summary) use ($ownAgent, $ownUnreadByTicket, $monitorUnreadByTicket): array {
                $ticketId = (int) ($summary['id'] ?? 0);
                $assignedId = $summary['assigned_cs']['id'] ?? null;
                $isMine = $ownAgent !== null && $assignedId !== null && (int) $assignedId === (int) $ownAgent->id;
                $unreadCount = $isMine
                    ? ($ownUnreadByTicket[$ticketId] ?? 0)
                    : ($monitorUnreadByTicket[$ticketId] ?? 0);

                return array_merge($summary, [
                    'assigned_to_current_user' => $isMine,
                    'can_reply' => $isMine && ($summary['status'] ?? '') !== 'closed',
                    'can_manage' => $isMine,
                    'unread_messages_count' => $unreadCount,
                ]);
            })
            ->values();

        $crossAgentSummary = $managementService->buildCrossAgentSummary();
        $unreadSummary = $notificationService->buildUnreadSummaryForUser($user);

        return response()->json([
            'ok' => true,
            'message' => 'Daftar seluruh tiket Help Center berhasil dimuat.',
            'data' => $tickets,
            'summary' => [
                'tickets' => $crossAgentSummary['tickets'],
                'agents' => $crossAgentSummary['agents_summary'],
            ],
            'meta' => [
                'total' => $tickets->count(),
                'limit' => $limit,
                'unread_messages_count' => $unreadSummary['unread_messages_count'],
                'badge_text' => $unreadSummary['badge_text'],
                'unread_summary' => $unreadSummary,
                'filters' => [
                    'status' => $status !== '' ? $status : null,
                    'q' => $keyword !== '' ? $keyword : null,
                    'assigned_cs_id' => $assignedCsFilter !== '' ? $assignedCsFilter : null,
                ],
            ],
        ], 200);
    }

    /**
     * Menampilkan detail suatu tiket lintas agen secara read-only untuk Hubin.
     * Hubin tidak otomatis mendapat izin membalas atau mengubah status jika tiket ditugaskan ke agen lain.
     */
    public function ticketsShow(
        Request $request,
        int $id,
        HelpTicketService $ticketService,
        ?HelpWebNotificationService $notificationService = null
    ): JsonResponse {
        $notificationService ??= app(HelpWebNotificationService::class);
        if ($guardError = $this->guardHubinManagement($request, 'viewCrossAgentTickets')) {
            return $guardError;
        }

        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()
            ->with(['student:id,name,nip,email', 'assignedCs:id,name,availability_status,is_active,user_id'])
            ->find($id);

        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        /** @var User $user */
        $user = $request->user();
        $ownAgent = HelpCsAgent::resolveActiveWebAgent($user);
        $canManage = $ownAgent !== null
            && $ticket->assigned_cs_id !== null
            && (int) $ticket->assigned_cs_id === (int) $ownAgent->id;

        if ($canManage && $ownAgent !== null) {
            $notificationService->markTicketReadForAssignedCs($user, $ownAgent, $ticket);
        } else {
            $notificationService->markMonitoringNotificationsReadForHubin($user, $ticket);
        }

        $messages = $this->loadFormattedMessages(
            $ticket,
            fn (HelpMessage $msg): string => $this->buildMediaRoutePath($request, 'hubin.help-center.messages.media', ['messageId' => $msg->id]),
            $canManage ? [
                'actor_type' => 'cs',
                'user_id' => (int) $user->id,
                'cs_agent_id' => $ownAgent?->id,
                'ticket_closed' => $ticket->status === 'closed',
            ] : [
                'actor_type' => 'hubin_readonly',
                'ticket_closed' => true,
            ]
        );
        $ticket->setAttribute('messages_count', $messages->count());
        $ticketSummary = $this->formatTicketSummary($ticket);
        $ticketSummary['unread_messages_count'] = 0;
        $unreadSummary = $notificationService->buildUnreadSummaryForUser($user);

        return response()->json([
            'ok' => true,
            'message' => 'Detail tiket pemantauan berhasil dimuat.',
            'data' => [
                'ticket' => $ticketSummary,
                'messages' => $messages,
                'read_only' => ! $canManage,
                'can_reply' => $canManage && $ticket->status !== 'closed',
                'can_manage' => $canManage,
                'allowed_status_transitions' => $canManage
                    ? $ticketService->allowedCsStatusTransitionsFor((string) $ticket->status)
                    : [],
                'can_reopen' => $canManage && $ticket->status === 'closed',
            ],
            'meta' => [
                'unread_messages_count' => $unreadSummary['unread_messages_count'],
                'badge_text' => $unreadSummary['badge_text'],
                'unread_summary' => $unreadSummary,
            ],
        ], 200);
    }

    /**
     * Menyajikan foto lampiran pesan secara aman untuk pemantauan Hubin aktif.
     */
    public function showMedia(Request $request, int $messageId, HelpMediaService $mediaService): BinaryFileResponse
    {
        $user = $request->user();
        if (! $user instanceof User || Gate::forUser($user)->denies('viewCrossAgentTickets', HelpTicket::class)) {
            abort(403, 'Hanya akun Hubin aktif yang berhak mengakses media pemantauan Help Center.');
        }

        if ($messageId < 1) {
            abort(404);
        }

        $message = HelpMessage::query()->find($messageId);
        if (! $message) {
            abort(404);
        }

        return $mediaService->streamPhotoResponse($message);
    }

    private function guardHubinManagement(Request $request, string $ability): ?JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if (Gate::forUser($user)->denies($ability, HelpTicket::class)) {
            return $this->forbiddenResponse('Hanya akun Hubin aktif yang berhak mengakses manajemen dan pemantauan Help Center.');
        }

        return null;
    }
}
