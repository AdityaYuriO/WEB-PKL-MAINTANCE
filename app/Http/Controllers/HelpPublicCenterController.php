<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpFaqs;
use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use App\Services\HelpCenter\HelpMediaService;
use App\Services\HelpCenter\HelpTicketService;
use App\Services\HelpCenter\HelpWebNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
            'isPublicHelpCenter' => true,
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

        if ($ticket->student_id !== null || ! $this->guestOwnsTicketInSession($request, $ticket->id)) {
            abort(403, 'Anda tidak memiliki izin untuk membuka tiket ini.');
        }

        $notificationService ??= app(HelpWebNotificationService::class);
        $notificationService->markTicketReadForAnonymous($ticket);

        return response()->view('help_center.public', [
            'isPublicHelpCenter' => true,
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

        $anonSessionId = $this->extractValidAnonymousSessionId($request);
        $authorizedIds = $this->resolveAuthorizedTicketIdsForList($request, $anonSessionId);

        if ($authorizedIds === []) {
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
            ->whereIn('id', $authorizedIds)
            ->with(['assignedCs:id,name,availability_status'])
            ->withCount('messages');

        $tickets = $this->applyTicketListFilters($query, $status, $keyword, $limit);
        $visibleIds = $tickets->pluck('id')->map(fn ($ticketId): int => (int) $ticketId)->all();
        $unreadByTicket = $notificationService->getUnreadCountsPerTicketForAnonymous($visibleIds);

        $tokenLookup = $anonSessionId !== null
            ? HelpTicket::query()
                ->whereNull('student_id')
                ->whereIn('id', $visibleIds)
                ->get(['id', 'ticket_number', 'created_at', 'student_id'])
                ->keyBy('id')
            : collect();

        $tickets = $tickets->map(function (array $summary) use ($unreadByTicket, $anonSessionId, $tokenLookup): array {
            $tid = (int) ($summary['id'] ?? 0);
            $summary['unread_messages_count'] = $unreadByTicket[$tid] ?? 0;

            if ($anonSessionId !== null && $tokenLookup->has($tid)) {
                $summary['access_token'] = $this->issueAnonymousTicketToken($tokenLookup->get($tid), $anonSessionId);
            }

            return $summary;
        })->values();

        $allGuestUnread = $notificationService->getUnreadCountsPerTicketForAnonymous($authorizedIds);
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
        $anonSessionId = $this->extractValidAnonymousSessionId($request) ?? $this->generateAnonymousSessionId();

        $created = $ticketService->createAnonymousTicket(
            $validated['subject'],
            $validated['category'],
            $validated['message']
        );

        $ticket = $created['ticket']->fresh(['assignedCs:id,name,availability_status']);
        $this->rememberGuestTicketId($request, (int) $ticket->id);
        $ticket->setAttribute('messages_count', 1);

        $accessToken = $this->issueAnonymousTicketToken($ticket, $anonSessionId);

        return response()->json([
            'ok' => true,
            'message' => 'Tiket konsultasi berhasil dibuat.',
            'data' => [
                'ticket' => $this->formatTicketSummary($ticket),
                'initial_message' => $this->formatTicketMessage($created['message']),
                'access_token' => $accessToken,
            ],
            'meta' => [
                'anonymous_session_id' => $anonSessionId,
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

        if (! $this->isGuestAuthorizedForTicket($request, $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk membuka tiket ini.');
        }

        $anonSessionId = $this->extractValidAnonymousSessionId($request);
        $this->rememberGuestTicketId($request, (int) $ticket->id);

        $notificationService ??= app(HelpWebNotificationService::class);
        $notificationService->markTicketReadForAnonymous($ticket);
        $messages = $this->loadFormattedMessages(
            $ticket,
            fn (HelpMessage $msg): string => $this->buildPublicMediaUrl($request, $msg, $anonSessionId),
            [
                'actor_type' => 'anonymous',
                'ticket_closed' => $ticket->status === 'closed',
            ]
        );

        $ticket->setAttribute('messages_count', $messages->count());
        $ticketSummary = $this->formatTicketSummary($ticket);
        $ticketSummary['unread_messages_count'] = 0;

        $authorizedIds = $this->resolveAuthorizedTicketIdsForList($request, $anonSessionId);
        $remainingUnread = array_sum(
            $notificationService->getUnreadCountsPerTicketForAnonymous($authorizedIds)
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
     * Mengirim pesan lanjutan anonim ("Anonim") berupa teks dan/atau foto pada tiket yang belum ditutup.
     */
    public function ticketsStoreMessage(
        Request $request,
        int $id,
        HelpTicketService $ticketService,
        HelpMediaService $mediaService
    ): JsonResponse {
        if ($id < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (! $this->isGuestAuthorizedForTicket($request, $ticket)) {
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
            $result = $ticketService->addAnonymousMessage(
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

        $anonSessionId = $this->extractValidAnonymousSessionId($request);
        $result['ticket']->loadCount('messages');

        return response()->json([
            'ok' => true,
            'message' => 'Pesan berhasil dikirim.',
            'data' => [
                'ticket' => $this->formatTicketSummary($result['ticket']),
                'message' => $this->formatTicketMessage(
                    $result['message'],
                    $this->buildPublicMediaUrl($request, $result['message'], $anonSessionId),
                    [
                        'actor_type' => 'anonymous',
                        'ticket_closed' => $result['ticket']->status === 'closed',
                    ]
                ),
            ],
        ], 201);
    }

    /**
     * Menghapus pesan milik pengunjung anonim itu sendiri pada tiket aktif miliknya.
     */
    public function ticketsDestroyMessage(Request $request, int $id, int $messageId, HelpTicketService $ticketService): JsonResponse
    {
        if ($id < 1 || $messageId < 1) {
            return $this->invalidTicketIdResponse();
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            return $this->ticketNotFoundResponse();
        }

        if (! $this->isGuestAuthorizedForTicket($request, $ticket)) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk mengelola pesan pada tiket ini.');
        }

        try {
            $result = $ticketService->deleteMessageByActor('anonymous', null, $ticket, $messageId);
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
                        'actor_type' => 'anonymous',
                        'ticket_closed' => $result['ticket']->status === 'closed',
                    ]
                ),
            ],
        ], 200);
    }

    /**
     * Menyajikan foto lampiran pesan anonim dengan verifikasi sesi atau signature HMAC media.
     */
    public function showMedia(Request $request, int $messageId, HelpMediaService $mediaService): BinaryFileResponse
    {
        if ($messageId < 1) {
            abort(404);
        }

        $message = HelpMessage::query()->find($messageId);
        if (! $message) {
            abort(404);
        }

        $ticket = HelpTicket::query()->find($message->ticket_id);
        if (! $ticket || $ticket->student_id !== null) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses media ini.');
        }

        $authorized = $this->guestOwnsTicketInSession($request, (int) $ticket->id);
        if (! $authorized) {
            $sid = trim((string) $request->query('sid', ''));
            $sig = strtolower(trim((string) $request->query('sig', '')));
            if ($sid !== '' && preg_match('/^[A-Za-z0-9\-_]{16,64}$/', $sid) === 1 && preg_match('/^[a-f0-9]{64}$/', $sig) === 1) {
                $expected = $this->issuePublicMediaSig($message, $sid);
                $authorized = hash_equals($expected, $sig);
            }
        }

        if (! $authorized) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses media tiket ini.');
        }

        return $mediaService->streamPhotoResponse($message);
    }

    private function buildPublicMediaUrl(Request $request, HelpMessage $message, ?string $anonSessionId): string
    {
        if ($anonSessionId !== null && $anonSessionId !== '') {
            return $this->buildMediaRoutePath($request, 'public.help-center.messages.media', [
                'messageId' => $message->id,
                'sid' => $anonSessionId,
                'sig' => $this->issuePublicMediaSig($message, $anonSessionId),
            ]);
        }

        return $this->buildMediaRoutePath($request, 'public.help-center.messages.media', ['messageId' => $message->id]);
    }

    private function issuePublicMediaSig(HelpMessage $message, string $anonSessionId): string
    {
        $payload = implode('|', [
            'hc-anon-media-v1',
            (string) $message->id,
            (string) $message->ticket_id,
            $anonSessionId,
        ]);

        return hash_hmac('sha256', $payload, $this->resolveSigningKey());
    }

    /**
     * Menghapus referensi sesi anonim di HTTP session saat pengunjung secara eksplisit menghapus riwayat browser.
     */
    public function clearSession(Request $request): JsonResponse
    {
        $request->session()->forget(self::GUEST_TICKET_SESSION_KEY);

        return response()->json([
            'ok' => true,
            'message' => 'Riwayat percakapan pada browser ini telah dibersihkan.',
        ], 200);
    }

    /**
     * @return array<int, int>
     */
    private function resolveAuthorizedTicketIdsForList(Request $request, ?string $anonSessionId): array
    {
        $sessionIds = $this->getGuestTicketIds($request);
        $tokenMap = $this->parseAnonymousTicketTokensHeader($request);

        $verifiedTokenIds = [];
        if ($anonSessionId !== null && $tokenMap !== []) {
            $candidates = HelpTicket::query()
                ->whereNull('student_id')
                ->whereIn('id', array_keys($tokenMap))
                ->get(['id', 'ticket_number', 'student_id', 'created_at']);

            foreach ($candidates as $candidate) {
                $provided = $tokenMap[(int) $candidate->id] ?? '';
                if ($provided !== '' && $this->verifyAnonymousTicketToken($candidate, $anonSessionId, $provided)) {
                    $verifiedTokenIds[] = (int) $candidate->id;
                }
            }
        }

        $combined = array_values(array_unique(array_merge($sessionIds, $verifiedTokenIds)));
        if (count($combined) > self::MAX_SESSION_TICKETS) {
            $combined = array_slice($combined, -self::MAX_SESSION_TICKETS);
        }

        return $combined;
    }

    private function isGuestAuthorizedForTicket(Request $request, HelpTicket $ticket): bool
    {
        if ($ticket->student_id !== null) {
            return false;
        }

        if ($request->hasHeader('X-Help-Anonymous-Token')) {
            $anonSessionId = $this->extractValidAnonymousSessionId($request);
            $singleToken = trim((string) $request->header('X-Help-Anonymous-Token', ''));

            return $anonSessionId !== null
                && $singleToken !== ''
                && $this->verifyAnonymousTicketToken($ticket, $anonSessionId, $singleToken);
        }

        if ($request->hasHeader('X-Help-Anonymous-Tickets')) {
            $anonSessionId = $this->extractValidAnonymousSessionId($request);
            if ($anonSessionId === null) {
                return false;
            }

            $tokenMap = $this->parseAnonymousTicketTokensHeader($request);
            $mappedToken = $tokenMap[(int) $ticket->id] ?? '';

            return $mappedToken !== '' && $this->verifyAnonymousTicketToken($ticket, $anonSessionId, $mappedToken);
        }

        return $this->guestOwnsTicketInSession($request, (int) $ticket->id);
    }

    private function extractValidAnonymousSessionId(Request $request): ?string
    {
        $candidate = trim((string) $request->header('X-Help-Anonymous-Session', ''));
        if ($candidate === '' && $request->isMethod('post')) {
            $candidate = trim((string) $request->input('anonymous_session_id', ''));
        }

        if ($candidate === '' || preg_match('/^[A-Za-z0-9\-_]{16,64}$/', $candidate) !== 1) {
            return null;
        }

        return $candidate;
    }

    private function generateAnonymousSessionId(): string
    {
        return Str::lower(bin2hex(random_bytes(16)));
    }

    /**
     * @return array<int, string>
     */
    private function parseAnonymousTicketTokensHeader(Request $request): array
    {
        $raw = trim((string) $request->header('X-Help-Anonymous-Tickets', ''));
        if ($raw === '') {
            return [];
        }

        $pairs = array_slice(explode(',', $raw), 0, self::MAX_SESSION_TICKETS);
        $map = [];

        foreach ($pairs as $pair) {
            $parts = explode(':', trim($pair), 2);
            if (count($parts) !== 2) {
                continue;
            }

            $idStr = trim($parts[0]);
            $token = strtolower(trim($parts[1]));
            if (! ctype_digit($idStr) || preg_match('/^[a-f0-9]{64}$/', $token) !== 1) {
                continue;
            }

            $id = (int) $idStr;
            if ($id > 0) {
                $map[$id] = $token;
            }
        }

        return $map;
    }

    private function issueAnonymousTicketToken(HelpTicket $ticket, string $anonymousSessionId): string
    {
        $payload = implode('|', [
            'hc-anon-ticket-v1',
            (string) $ticket->id,
            (string) $ticket->ticket_number,
            (string) ($ticket->created_at?->getTimestamp() ?? 0),
            $anonymousSessionId,
        ]);

        return hash_hmac('sha256', $payload, $this->resolveSigningKey());
    }

    private function verifyAnonymousTicketToken(HelpTicket $ticket, string $anonymousSessionId, string $providedToken): bool
    {
        if ($ticket->student_id !== null || preg_match('/^[a-f0-9]{64}$/i', $providedToken) !== 1) {
            return false;
        }

        $expected = $this->issueAnonymousTicketToken($ticket, $anonymousSessionId);

        return hash_equals($expected, strtolower($providedToken));
    }

    private function resolveSigningKey(): string
    {
        $key = (string) config('app.key', '');
        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false && $decoded !== '') {
                return $decoded;
            }
        }

        if ($key === '') {
            throw new RuntimeException('Konfigurasi APP_KEY belum tersedia untuk penandatanganan token anonim.');
        }

        return $key;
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

    private function guestOwnsTicketInSession(Request $request, int $ticketId): bool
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
            'ticket_page_template' => '',
            'faqs_index' => route('public.help-center.faqs.index'),
            'faq_show_template' => route('public.help-center.faqs.show', ['id' => '__FAQ_ID__']),
            'tickets_index' => route('public.help-center.tickets.index'),
            'tickets_store' => route('public.help-center.tickets.store'),
            'ticket_show_template' => route('public.help-center.tickets.show', ['id' => '__TICKET_ID__']),
            'ticket_message_template' => route('public.help-center.tickets.messages.store', ['id' => '__TICKET_ID__']),
            'ticket_message_delete_template' => route('public.help-center.tickets.messages.destroy', [
                'id' => '__TICKET_ID__',
                'messageId' => '__MESSAGE_ID__',
            ]),
            'session_clear' => route('public.help-center.session.clear'),
            'student_dashboard' => $fallbackReturnUrl,
        ];
    }
}
