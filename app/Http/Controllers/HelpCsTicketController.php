<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpCsAgent;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use App\Models\User;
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

class HelpCsTicketController extends Controller
{
    use InteractsWithHelpTickets;

    private const DEFAULT_LIST_LIMIT = 20;

    /**
     * Mengambil daftar tiket bantuan yang ditugaskan kepada CS yang sedang login.
     */
    public function index(Request $request, ?HelpWebNotificationService $notificationService = null): JsonResponse
    {
        $notificationService ??= app(HelpWebNotificationService::class);
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if (Gate::forUser($user)->denies('viewAnyAsCs', HelpTicket::class)) {
            return $this->forbiddenResponse('Hanya Customer Service aktif yang dapat mengakses daftar tiket ini.');
        }

        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        if (! $csAgent) {
            return $this->forbiddenResponse('Akun Customer Service aktif tidak ditemukan.');
        }

        $validator = $this->makeTicketListValidator($request);
        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Parameter daftar tiket tidak valid.',
                'data' => [],
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $status = trim((string) ($validated['status'] ?? ''));
        $keyword = trim((string) ($validated['q'] ?? ''));
        $limit = isset($validated['limit']) ? (int) $validated['limit'] : self::DEFAULT_LIST_LIMIT;

        $query = HelpTicket::query()
            ->where('assigned_cs_id', $csAgent->id)
            ->with([
                'student:id,name,nip,email',
                'assignedCs:id,name,availability_status',
                'latestMessage.senderCs:id,name',
                'latestMessage.senderUser:id,name',
            ])
            ->withCount('messages');

        $tickets = $this->applyTicketListFilters($query, $status, $keyword, $limit, searchStudentFields: true);
        $ticketIds = $tickets->pluck('id')->map(fn ($ticketId): int => (int) $ticketId)->all();
        $unreadByTicket = $notificationService->getUnreadCountsPerTicketForCsAgent($csAgent, $ticketIds);
        $tickets = $tickets->map(function (array $summary) use ($unreadByTicket): array {
            $summary['unread_messages_count'] = $unreadByTicket[(int) ($summary['id'] ?? 0)] ?? 0;

            return $summary;
        })->values();

        $totalUnreadIncoming = $notificationService->getUnreadIncomingCountForCsAgent($csAgent);

        return response()->json([
            'ok' => true,
            'message' => 'Daftar tiket CS berhasil dimuat.',
            'data' => $tickets,
            'meta' => [
                'total' => $tickets->count(),
                'limit' => $limit,
                'unread_messages_count' => $totalUnreadIncoming,
                'badge_text' => $notificationService->formatBadgeText($totalUnreadIncoming),
                'filters' => [
                    'status' => $status !== '' ? $status : null,
                    'q' => $keyword !== '' ? $keyword : null,
                ],
                'cs_agent' => [
                    'id' => $csAgent->id,
                    'name' => $csAgent->name,
                    'availability_status' => $csAgent->availability_status,
                ],
            ],
        ], 200);
    }

    /**
     * Membuka detail satu tiket yang ditugaskan kepada CS beserta seluruh riwayat percakapan.
     */
    public function show(
        Request $request,
        int $id,
        HelpTicketService $ticketService,
        ?HelpWebNotificationService $notificationService = null
    ): JsonResponse {
        $notificationService ??= app(HelpWebNotificationService::class);
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()
            ->with(['student:id,name,nip,email', 'assignedCs:id,name,availability_status'])
            ->find($id);

        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (Gate::forUser($user)->denies('viewAsCs', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk membuka tiket CS lain atau tiket yang belum ditugaskan kepada Anda.');
        }

        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        if ($csAgent !== null) {
            $notificationService->markTicketReadForAssignedCs($user, $csAgent, $ticket);
        }

        $messages = $this->loadFormattedMessages(
            $ticket,
            fn (HelpMessage $msg): string => $this->buildMediaRoutePath($request, 'cs.help-center.messages.media', ['messageId' => $msg->id]),
            [
                'actor_type' => 'cs',
                'user_id' => (int) $user->id,
                'cs_agent_id' => $csAgent?->id,
                'ticket_closed' => $ticket->status === 'closed',
            ]
        );
        $ticket->setAttribute('messages_count', $messages->count());
        $ticketSummary = $this->formatTicketSummary($ticket);
        $ticketSummary['unread_messages_count'] = 0;
        $remainingUnread = $notificationService->getUnreadIncomingCountForCsAgent($csAgent);

        return response()->json([
            'ok' => true,
            'message' => 'Detail tiket CS berhasil dimuat.',
            'data' => [
                'ticket' => $ticketSummary,
                'messages' => $messages,
                'allowed_status_transitions' => $ticketService->allowedCsStatusTransitionsFor((string) $ticket->status),
                'can_reopen' => $ticket->status === 'closed',
            ],
            'meta' => [
                'unread_messages_count' => $remainingUnread,
                'badge_text' => $notificationService->formatBadgeText($remainingUnread),
            ],
        ], 200);
    }

    /**
     * Mengirim balasan teks atau foto CS melalui WebPKL pada tiket yang ditugaskan kepadanya.
     */
    public function storeMessage(
        Request $request,
        int $id,
        HelpTicketService $ticketService,
        HelpMediaService $mediaService
    ): JsonResponse {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (Gate::forUser($user)->denies('replyAsCs', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk membalas tiket ini.');
        }

        $validator = $this->makeTicketMessageValidator($request);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Pesan balasan tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $uploadedPhoto = null;

        if ($request->hasFile('photo')) {
            try {
                $uploadedPhoto = $mediaService->storeUploadedPhoto($request->file('photo'));
            } catch (InvalidArgumentException $exception) {
                return response()->json([
                    'ok' => false,
                    'message' => $exception->getMessage(),
                    'data' => null,
                ], 422);
            }
        }

        try {
            $result = $ticketService->addCsMessage(
                $user,
                $ticket,
                (string) ($validated['message'] ?? ''),
                $uploadedPhoto
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 422);
        } catch (RuntimeException $exception) {
            return $this->mapServiceRuntimeException($exception);
        }

        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Balasan CS berhasil dikirim.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'message' => $this->formatTicketMessage(
                    $result['message'],
                    $this->buildMediaRoutePath($request, 'cs.help-center.messages.media', ['messageId' => $result['message']->id]),
                    [
                        'actor_type' => 'cs',
                        'user_id' => (int) $user->id,
                        'cs_agent_id' => $result['cs_agent']->id,
                        'ticket_closed' => $result['ticket']->status === 'closed',
                    ]
                ),
            ],
        ], 201);
    }

    /**
     * Mengedit pesan CS yang dikirim sebelumnya oleh agen CS yang bersangkutan.
     */
    public function updateMessage(Request $request, int $id, int $messageId, HelpTicketService $ticketService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($id < 1 || $messageId < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (Gate::forUser($user)->denies('replyAsCs', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk mengedit pesan pada tiket ini.');
        }

        $validator = $this->makeMessageEditValidator($request);
        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Isi edit pesan tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $result = $ticketService->editCsMessage($user, $ticket, $messageId, $validated['message']);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 422);
        } catch (RuntimeException $exception) {
            return $this->mapServiceRuntimeException($exception);
        }

        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Pesan berhasil diperbarui.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'message' => $this->formatTicketMessage(
                    $result['message'],
                    $this->buildMediaRoutePath($request, 'cs.help-center.messages.media', ['messageId' => $result['message']->id]),
                    [
                        'actor_type' => 'cs',
                        'user_id' => (int) $user->id,
                        'cs_agent_id' => $csAgent?->id,
                        'ticket_closed' => $result['ticket']->status === 'closed',
                    ]
                ),
            ],
        ], 200);
    }

    /**
     * Membatalkan atau menghapus pesan milik agen CS itu sendiri pada tiket tugasnya.
     */
    public function destroyMessage(Request $request, int $id, int $messageId, HelpTicketService $ticketService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($id < 1 || $messageId < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (Gate::forUser($user)->denies('replyAsCs', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk menghapus pesan pada tiket ini.');
        }

        try {
            $result = $ticketService->deleteMessageByActor('cs', $user, $ticket, $messageId);
        } catch (RuntimeException $exception) {
            return $this->mapServiceRuntimeException($exception);
        }

        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Pesan telah dibatalkan dan dihapus.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'message' => $this->formatTicketMessage(
                    $result['message'],
                    null,
                    [
                        'actor_type' => 'cs',
                        'user_id' => (int) $user->id,
                        'cs_agent_id' => $csAgent?->id,
                        'ticket_closed' => $result['ticket']->status === 'closed',
                    ]
                ),
            ],
        ], 200);
    }

    /**
     * Menyajikan foto lampiran pesan hanya untuk CS aktif yang berwenang atas tiket terkait.
     */
    public function showMedia(Request $request, int $messageId, HelpMediaService $mediaService): BinaryFileResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        if ($messageId < 1) {
            abort(404);
        }

        $message = HelpMessage::query()->find($messageId);
        if (! $message) {
            abort(404);
        }

        $ticket = HelpTicket::query()->find($message->ticket_id);
        if (! $ticket || Gate::forUser($user)->denies('viewAsCs', $ticket)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses media tiket ini.');
        }

        return $mediaService->streamPhotoResponse($message);
    }

    /**
     * Mengubah status tiket oleh CS sesuai aturan transisi status yang sah.
     */
    public function updateStatus(Request $request, int $id, HelpTicketService $ticketService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (Gate::forUser($user)->denies('updateStatusAsCs', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk mengubah status tiket ini.');
        }

        $validator = Validator::make($request->all(), [
            'status' => ['required', 'string', Rule::in(HelpTicketService::CS_SETTABLE_STATUSES)],
        ], [
            'status.required' => 'Status tiket tujuan wajib diisi.',
            'status.string' => 'Status tiket harus berupa teks.',
            'status.in' => 'Status tiket hanya dapat diubah menjadi in_progress, waiting_student, resolved, atau closed.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Permintaan perubahan status tiket tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $result = $ticketService->updateTicketStatusByCs($user, $ticket, $validated['status']);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 422);
        } catch (RuntimeException $exception) {
            return $this->mapServiceRuntimeException($exception);
        }

        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Status tiket berhasil diperbarui.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'previous_status' => $result['previous_status'],
                'allowed_status_transitions' => $ticketService->allowedCsStatusTransitionsFor((string) $result['ticket']->status),
                'can_reopen' => $result['ticket']->status === 'closed',
            ],
        ], 200);
    }

    /**
     * Membuka kembali tiket yang sudah berstatus closed agar dapat menerima balasan lagi.
     */
    public function reopen(Request $request, int $id, HelpTicketService $ticketService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (Gate::forUser($user)->denies('reopenAsCs', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk membuka kembali tiket ini.');
        }

        $validator = Validator::make($request->all(), [
            'reason' => ['nullable', 'string', 'max:500'],
        ], [
            'reason.string' => 'Alasan pembukaan kembali tiket harus berupa teks.',
            'reason.max' => 'Alasan pembukaan kembali tiket maksimal 500 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pembukaan kembali tiket tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $result = $ticketService->reopenTicketByCs($user, $ticket, $validated['reason'] ?? null);
        } catch (RuntimeException $exception) {
            return $this->mapServiceRuntimeException($exception);
        }

        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Tiket berhasil dibuka kembali.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'message' => $this->formatTicketMessage($result['message']),
                'allowed_status_transitions' => $ticketService->allowedCsStatusTransitionsFor((string) $result['ticket']->status),
                'can_reopen' => false,
            ],
        ], 200);
    }

    private function mapServiceRuntimeException(RuntimeException $exception): JsonResponse
    {
        $statusCode = in_array($exception->getCode(), [403, 404, 422], true)
            ? $exception->getCode()
            : 422;

        return response()->json([
            'ok' => false,
            'message' => $exception->getMessage(),
            'data' => null,
        ], $statusCode);
    }
}
