<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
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
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HelpTicketController extends Controller
{
    use InteractsWithHelpTickets;

    private const DEFAULT_LIST_LIMIT = 20;

    /**
     * Mengambil daftar tiket bantuan milik siswa yang sedang login.
     */
    public function index(Request $request, ?HelpWebNotificationService $notificationService = null): JsonResponse
    {
        $notificationService ??= app(HelpWebNotificationService::class);
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if (Gate::forUser($user)->denies('viewAny', HelpTicket::class)) {
            return $this->forbiddenResponse('Hanya siswa yang dapat mengakses daftar tiket bantuan.');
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
            ->where('student_id', $user->id)
            ->with(['assignedCs:id,name,availability_status'])
            ->withCount('messages');

        $tickets = $this->applyTicketListFilters($query, $status, $keyword, $limit);
        $ticketIds = $tickets->pluck('id')->map(fn ($ticketId): int => (int) $ticketId)->all();
        $unreadByTicket = $notificationService->getUnreadCountsPerTicketForStudent($user, $ticketIds);
        $tickets = $tickets->map(function (array $summary) use ($unreadByTicket): array {
            $summary['unread_messages_count'] = $unreadByTicket[(int) ($summary['id'] ?? 0)] ?? 0;

            return $summary;
        })->values();

        $totalUnreadIncoming = $notificationService->getUnreadIncomingCountForStudent($user);

        return response()->json([
            'ok' => true,
            'message' => 'Daftar tiket berhasil dimuat.',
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
            ],
        ], 200);
    }

    /**
     * Membuat tiket konsultasi baru milik siswa beserta pesan awalnya.
     */
    public function store(Request $request, HelpTicketService $ticketService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if (Gate::forUser($user)->denies('create', HelpTicket::class)) {
            return $this->forbiddenResponse('Hanya siswa yang dapat membuat tiket konsultasi.');
        }

        $validator = $this->makeTicketCreateValidator($request);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pengajuan tiket tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();

        $created = $ticketService->createStudentTicket(
            $user,
            $validated['subject'],
            $validated['category'],
            $validated['message']
        );

        $created['ticket']->setAttribute('messages_count', 1);

        return response()->json([
            'ok' => true,
            'message' => 'Tiket konsultasi berhasil dibuat.',
            'data' => [
                'ticket' => $this->formatTicketSummary($created['ticket']),
                'initial_message' => $this->formatTicketMessage($created['message']),
            ],
        ], 201);
    }

    /**
     * Membuka detail satu tiket milik siswa beserta riwayat pesannya.
     */
    public function show(Request $request, int $id, ?HelpWebNotificationService $notificationService = null): JsonResponse
    {
        $notificationService ??= app(HelpWebNotificationService::class);
        $user = $request->user();
        if (! $user instanceof User) {
            return $this->unauthenticatedResponse();
        }

        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()
            ->with(['assignedCs:id,name,availability_status'])
            ->find($id);

        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (Gate::forUser($user)->denies('view', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk membuka tiket ini.');
        }

        $notificationService->markTicketReadForStudent($user, $ticket);
        $messages = $this->loadFormattedMessages(
            $ticket,
            fn (HelpMessage $msg): string => $this->buildMediaRoutePath($request, 'siswa.help-center.messages.media', ['messageId' => $msg->id]),
            [
                'actor_type' => 'student',
                'user_id' => (int) $user->id,
                'ticket_closed' => $ticket->status === 'closed',
            ]
        );

        $ticket->setAttribute('messages_count', $messages->count());
        $ticketSummary = $this->formatTicketSummary($ticket);
        $ticketSummary['unread_messages_count'] = 0;
        $remainingUnread = $notificationService->getUnreadIncomingCountForStudent($user);

        return response()->json([
            'ok' => true,
            'message' => 'Detail tiket berhasil dimuat.',
            'data' => [
                'ticket' => $ticketSummary,
                'messages' => $messages,
            ],
            'meta' => [
                'unread_messages_count' => $remainingUnread,
                'badge_text' => $notificationService->formatBadgeText($remainingUnread),
            ],
        ], 200);
    }

    /**
     * Mengirim pesan baru (teks dan/atau foto) dari siswa ke tiket miliknya selama tiket belum closed.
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

        if (Gate::forUser($user)->denies('sendMessage', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk mengirim pesan ke tiket ini.');
        }

        $validator = $this->makeTicketMessageValidator($request);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Pesan tidak valid.',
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
            $result = $ticketService->addStudentMessage(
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
            $statusCode = in_array($exception->getCode(), [403, 404, 422], true)
                ? $exception->getCode()
                : 422;

            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], $statusCode);
        }

        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Pesan berhasil dikirim.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'message' => $this->formatTicketMessage(
                    $result['message'],
                    $this->buildMediaRoutePath($request, 'siswa.help-center.messages.media', ['messageId' => $result['message']->id]),
                    [
                        'actor_type' => 'student',
                        'user_id' => (int) $user->id,
                        'ticket_closed' => $result['ticket']->status === 'closed',
                    ]
                ),
            ],
        ], 201);
    }

    /**
     * Menghapus pesan milik siswa itu sendiri pada tiket aktif miliknya.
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

        if (Gate::forUser($user)->denies('sendMessage', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk mengelola pesan pada tiket ini.');
        }

        try {
            $result = $ticketService->deleteMessageByActor('student', $user, $ticket, $messageId);
        } catch (RuntimeException $exception) {
            $statusCode = in_array($exception->getCode(), [403, 404, 422], true)
                ? $exception->getCode()
                : 422;

            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], $statusCode);
        }

        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Pesan telah dihapus.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'message' => $this->formatTicketMessage(
                    $result['message'],
                    null,
                    [
                        'actor_type' => 'student',
                        'user_id' => (int) $user->id,
                        'ticket_closed' => $result['ticket']->status === 'closed',
                    ]
                ),
            ],
        ], 200);
    }

    /**
     * Menyajikan foto lampiran pesan secara aman hanya kepada siswa pemilik tiket.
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
        if (! $ticket || Gate::forUser($user)->denies('view', $ticket)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses media tiket ini.');
        }

        return $mediaService->streamPhotoResponse($message);
    }
}
