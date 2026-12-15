<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpFaqs;
use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpTicket;
use App\Services\HelpCenter\HelpTicketService;
use App\Services\HelpCenter\HelpWebNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use InvalidArgumentException;
use RuntimeException;

class HelpPublicCenterController extends Controller
{
    use InteractsWithHelpFaqs;
    use InteractsWithHelpTickets;

    private const DEFAULT_LIST_LIMIT = 20;

    private const MAX_SESSION_TICKETS = 50;

    private const GUEST_TICKET_SESSION_KEY = 'help_center_guest_ticket_ids';

    /**
     * Menampilkan halaman Pusat Bantuan publik (tanpa login) dari Landing Page atau Login.
     */
    public function index(Request $request): Response
    {
        $guestTicketIds = $this->getGuestTicketIds($request);
        $hasActiveTickets = $guestTicketIds !== []
            && HelpTicket::query()
                ->whereNull('student_id')
                ->whereIn('id', $guestTicketIds)
                ->where('status', '!=', 'closed')
                ->exists();

        return response()->view('help_center.public', [
            'initialTicketId' => null,
            'initialSection' => 'faq',
            'hasActiveTickets' => $hasActiveTickets,
            'studentEndpoints' => $this->buildEndpoints($this->resolveFallbackReturnUrl($request)),
        ], 200);
    }

    /**
     * Menampilkan halaman Pusat Bantuan publik langsung pada detail percakapan tiket anonim milik sesi ini.
     */
    public function showTicketPage(Request $request, int $id, ?HelpWebNotificationService $notificationService = null): Response
    {
        if ($id < 1) {
            abort(404);
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            abort(404, 'Tiket konsultasi tidak ditemukan.');
        }

        if ($ticket->student_id !== null || ! $this->guestOwnsTicket($request, $ticket->id)) {
            abort(403, 'Anda tidak memiliki izin untuk membuka tiket ini.');
        }

        $notificationService ??= app(HelpWebNotificationService::class);
        $notificationService->markTicketReadForAnonymous($ticket);

        return response()->view('help_center.public', [
            'initialTicketId' => $ticket->id,
            'initialSection' => 'tickets',
            'hasActiveTickets' => $ticket->status !== 'closed',
            'studentEndpoints' => $this->buildEndpoints($this->resolveFallbackReturnUrl($request)),
        ], 200);
    }

    /**
     * Mengambil daftar FAQ aktif beserta pencarian dan kategori untuk pengunjung publik.
     */
    public function faqsIndex(Request $request): JsonResponse
    {
        return $this->handleFaqIndex($request);
    }

    /**
     * Mengambil detail jawaban FAQ aktif untuk pengunjung publik.
     */
    public function faqsShow(int $id): JsonResponse
    {
        return $this->handleFaqShow($id);
    }

    /**
     * Mengambil daftar tiket anonim yang dibuat dari sesi browser pengunjung saat ini.
     */
    public function ticketsIndex(Request $request, ?HelpWebNotificationService $notificationService = null): JsonResponse
    {
        $notificationService ??= app(HelpWebNotificationService::class);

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

        $guestTicketIds = $this->getGuestTicketIds($request);
        if ($guestTicketIds === []) {
            return response()->json([
                'ok' => true,
                'message' => 'Daftar tiket berhasil dimuat.',
                'data' => [],
                'meta' => [
                    'total' => 0,
                    'limit' => $limit,
                    'unread_messages_count' => 0,
                    'badge_text' => null,
                    'filters' => [
                        'status' => $status !== '' ? $status : null,
                        'q' => $keyword !== '' ? $keyword : null,
                    ],
                ],
            ], 200);
        }

        $query = HelpTicket::query()
            ->whereNull('student_id')
            ->whereIn('id', $guestTicketIds)
            ->with(['assignedCs:id,name,availability_status'])
            ->withCount('messages');

        $tickets = $this->applyTicketListFilters($query, $status, $keyword, $limit);
        $visibleIds = $tickets->pluck('id')->map(fn ($ticketId): int => (int) $ticketId)->all();
        $unreadByTicket = $notificationService->getUnreadCountsPerTicketForAnonymous($visibleIds);

        $tickets = $tickets->map(function (array $summary) use ($unreadByTicket): array {
            $summary['unread_messages_count'] = $unreadByTicket[(int) ($summary['id'] ?? 0)] ?? 0;

            return $summary;
        })->values();

        $allGuestUnread = $notificationService->getUnreadCountsPerTicketForAnonymous($guestTicketIds);
        $totalUnreadIncoming = array_sum($allGuestUnread);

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
     * Membuat tiket bantuan anonim baru tanpa memerlukan login maupun identitas pengguna.
     */
    public function ticketsStore(Request $request, HelpTicketService $ticketService): JsonResponse
    {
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

        $created = $ticketService->createAnonymousTicket(
            $validated['subject'],
            $validated['category'],
            $validated['message']
        );

        $this->rememberGuestTicketId($request, (int) $created['ticket']->id);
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
     * Membuka detail percakapan satu tiket anonim milik sesi pengunjung saat ini.
     */
    public function ticketsShow(Request $request, int $id, ?HelpWebNotificationService $notificationService = null): JsonResponse
    {
        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()
            ->with(['assignedCs:id,name,availability_status'])
            ->find($id);

        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if ($ticket->student_id !== null || ! $this->guestOwnsTicket($request, $ticket->id)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk membuka tiket ini.');
        }

        $notificationService ??= app(HelpWebNotificationService::class);
        $notificationService->markTicketReadForAnonymous($ticket);
        $messages = $this->loadFormattedMessages($ticket);

        $ticket->setAttribute('messages_count', $messages->count());
        $ticketSummary = $this->formatTicketSummary($ticket);
        $ticketSummary['unread_messages_count'] = 0;

        $remainingUnread = array_sum(
            $notificationService->getUnreadCountsPerTicketForAnonymous($this->getGuestTicketIds($request))
        );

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
     * Mengirim pesan lanjutan anonim ("Anonim") pada tiket yang belum ditutup.
     */
    public function ticketsStoreMessage(Request $request, int $id, HelpTicketService $ticketService): JsonResponse
    {
        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if ($ticket->student_id !== null || ! $this->guestOwnsTicket($request, $ticket->id)) {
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

        try {
            $result = $ticketService->addAnonymousMessage($ticket, $validated['message']);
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

    /**
     * @return array<int, int>
     */
    private function getGuestTicketIds(Request $request): array
    {
        $rawIds = $request->session()->get(self::GUEST_TICKET_SESSION_KEY, []);
        if (! is_array($rawIds)) {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map(static fn ($id): int => is_numeric($id) ? (int) $id : 0, $rawIds),
            static fn (int $id): bool => $id > 0
        )));
    }

    private function guestOwnsTicket(Request $request, int $ticketId): bool
    {
        return $ticketId > 0 && in_array($ticketId, $this->getGuestTicketIds($request), true);
    }

    private function rememberGuestTicketId(Request $request, int $ticketId): void
    {
        if ($ticketId < 1) {
            return;
        }

        $ids = $this->getGuestTicketIds($request);
        $ids = array_values(array_filter($ids, static fn (int $existing): bool => $existing !== $ticketId));
        $ids[] = $ticketId;

        if (count($ids) > self::MAX_SESSION_TICKETS) {
            $ids = array_slice($ids, -self::MAX_SESSION_TICKETS);
        }

        $request->session()->put(self::GUEST_TICKET_SESSION_KEY, $ids);
    }

    private function resolveFallbackReturnUrl(Request $request): string
    {
        $from = strtolower(trim((string) $request->query('from', '')));
        if ($from === 'login') {
            return route('login');
        }
        if ($from === 'landing') {
            return url('/');
        }

        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '') {
            $refererHost = parse_url($referer, PHP_URL_HOST);
            $requestHost = $request->getHost();
            $refererPath = (string) (parse_url($referer, PHP_URL_PATH) ?? '');

            if ($refererHost === $requestHost && $refererPath === '/login') {
                return route('login');
            }
        }

        return url('/');
    }

    /**
     * @return array<string, string>
     */
    private function buildEndpoints(string $fallbackReturnUrl): array
    {
        return [
            'page_index' => route('public.help-center.index'),
            'ticket_page_template' => route('public.help-center.tickets.detail', ['id' => '__TICKET_ID__']),
            'faqs_index' => route('public.help-center.faqs.index'),
            'faq_show_template' => route('public.help-center.faqs.show', ['id' => '__FAQ_ID__']),
            'tickets_index' => route('public.help-center.tickets.index'),
            'tickets_store' => route('public.help-center.tickets.store'),
            'ticket_show_template' => route('public.help-center.tickets.show', ['id' => '__TICKET_ID__']),
            'ticket_message_template' => route('public.help-center.tickets.messages.store', ['id' => '__TICKET_ID__']),
            'student_dashboard' => $fallbackReturnUrl,
        ];
    }
}
