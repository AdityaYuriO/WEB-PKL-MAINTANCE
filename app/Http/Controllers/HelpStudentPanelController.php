<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpTickets;
use App\Models\HelpTicket;
use App\Models\User;
use App\Services\HelpCenter\HelpWebNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class HelpStudentPanelController extends Controller
{
    use InteractsWithHelpTickets;

    /**
     * Menampilkan halaman utama Help Center siswa (/help-center).
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->view('siswa.help_center.index', [
                'initialTicketId' => null,
                'initialSection' => 'faq',
                'studentEndpoints' => [],
            ], 401);
        }

        if (Gate::forUser($user)->denies('viewAny', HelpTicket::class)) {
            return response()->view('siswa.help_center.index', [
                'initialTicketId' => null,
                'initialSection' => 'faq',
                'studentEndpoints' => [],
            ], 403);
        }

        return response()->view('siswa.help_center.index', [
            'initialTicketId' => null,
            'initialSection' => 'faq',
            'hasActiveTickets' => HelpTicket::query()
                ->where('student_id', $user->id)
                ->where('status', '!=', 'closed')
                ->exists(),
            'studentEndpoints' => $this->buildEndpoints(),
        ], 200);
    }

    /**
     * Menampilkan halaman Help Center siswa langsung pada detail percakapan tiket miliknya.
     */
    public function showTicket(Request $request, int $id, ?HelpWebNotificationService $notificationService = null): Response
    {
        $notificationService ??= app(HelpWebNotificationService::class);
        $user = $request->user();
        if (! $user instanceof User) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        if ($user->role !== 'siswa') {
            abort(403, 'Hanya siswa yang dapat mengakses halaman Help Center.');
        }

        if ($id < 1) {
            abort(404);
        }

        $ticket = HelpTicket::query()->find($id);
        if (! $ticket) {
            abort(404, 'Tiket konsultasi tidak ditemukan.');
        }

        if (Gate::forUser($user)->denies('view', $ticket)) {
            abort(403, 'Anda tidak memiliki izin untuk membuka tiket ini.');
        }

        $notificationService->markTicketReadForStudent($user, $ticket);

        return response()->view('siswa.help_center.index', [
            'initialTicketId' => $ticket->id,
            'initialSection' => 'tickets',
            'hasActiveTickets' => $ticket->status !== 'closed',
            'studentEndpoints' => $this->buildEndpoints(),
        ], 200);
    }

    /**
     * @return array<string, string>
     */
    private function buildEndpoints(): array
    {
        return [
            'page_index' => route('help-center.index'),
            'ticket_page_template' => route('help-center.tickets.detail', ['id' => '__TICKET_ID__']),
            'faqs_index' => route('siswa.help-center.faqs.index'),
            'faq_show_template' => route('siswa.help-center.faqs.show', ['id' => '__FAQ_ID__']),
            'tickets_index' => route('siswa.help-center.tickets.index'),
            'tickets_store' => route('siswa.help-center.tickets.store'),
            'ticket_show_template' => route('siswa.help-center.tickets.show', ['id' => '__TICKET_ID__']),
            'ticket_message_template' => route('siswa.help-center.tickets.messages.store', ['id' => '__TICKET_ID__']),
            'ticket_message_delete_template' => route('siswa.help-center.tickets.messages.destroy', [
                'id' => '__TICKET_ID__',
                'messageId' => '__MESSAGE_ID__',
            ]),
        ];
    }
}
