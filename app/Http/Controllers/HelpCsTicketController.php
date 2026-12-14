<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpCsAgent;
use App\Models\HelpTicket;
use App\Models\User;
use App\Services\HelpCenter\HelpTicketService;
use App\Services\HelpCenter\HelpWebNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use RuntimeException;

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

        $messages = $this->loadFormattedMessages($ticket);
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
     * Mengirim balasan teks CS melalui WebPKL pada tiket yang ditugaskan kepadanya.
     */
    public function storeMessage(Request $request, int $id, HelpTicketService $ticketService): JsonResponse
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

        if (Gate::forUser($user)->denies('replyAsCs', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk membalas tiket ini.');
        }

        $validator = Validator::make($request->all(), [
            'message' => ['required', 'string', 'min:1', 'max:4000'],
        ], [
            'message.required' => 'Isi balasan wajib diisi.',
            'message.string' => 'Isi balasan harus berupa teks.',
            'message.min' => 'Isi balasan tidak boleh kosong.',
            'message.max' => 'Isi balasan maksimal 4000 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Pesan balasan tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $result = $ticketService->addCsMessage($user, $ticket, $validated['message']);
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
                'message' => $this->formatTicketMessage($result['message']),
            ],
        ], 201);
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
