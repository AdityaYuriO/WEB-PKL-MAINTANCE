<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpTicket;
use App\Models\User;
use App\Services\HelpCenter\HelpTicketService;
use App\Services\HelpCenter\HelpWebNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use RuntimeException;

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

        $validator = Validator::make($request->all(), [
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'category' => ['required', 'string', 'min:2', 'max:80'],
            'message' => ['required', 'string', 'min:1', 'max:4000'],
        ], [
            'subject.required' => 'Subjek konsultasi wajib diisi.',
            'subject.string' => 'Subjek konsultasi harus berupa teks.',
            'subject.min' => 'Subjek konsultasi minimal 3 karakter.',
            'subject.max' => 'Subjek konsultasi maksimal 180 karakter.',
            'category.required' => 'Kategori konsultasi wajib diisi.',
            'category.string' => 'Kategori konsultasi harus berupa teks.',
            'category.min' => 'Kategori konsultasi minimal 2 karakter.',
            'category.max' => 'Kategori konsultasi maksimal 80 karakter.',
            'message.required' => 'Pesan konsultasi wajib diisi.',
            'message.string' => 'Pesan konsultasi harus berupa teks.',
            'message.min' => 'Pesan konsultasi tidak boleh kosong.',
            'message.max' => 'Pesan konsultasi maksimal 4000 karakter.',
        ]);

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
        $messages = $this->loadFormattedMessages($ticket);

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
     * Mengirim pesan baru dari siswa ke tiket miliknya selama tiket belum closed.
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

        if (Gate::forUser($user)->denies('sendMessage', $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk mengirim pesan ke tiket ini.');
        }

        $validator = Validator::make($request->all(), [
            'message' => ['required', 'string', 'min:1', 'max:4000'],
        ], [
            'message.required' => 'Isi pesan wajib diisi.',
            'message.string' => 'Isi pesan harus berupa teks.',
            'message.min' => 'Isi pesan tidak boleh kosong.',
            'message.max' => 'Isi pesan maksimal 4000 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Pesan tidak valid.',
                'data' => null,
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $result = $ticketService->addStudentMessage($user, $ticket, $validated['message']);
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
                'message' => $this->formatTicketMessage($result['message']),
            ],
        ], 201);
    }
}
