<?php

namespace App\Services\HelpCenter;

use App\Models\HelpCsAgent;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use App\Models\User;
use App\Notifications\HelpCenterNotification;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class HelpWebNotificationService
{
    public const NOTIF_CLASS = HelpCenterNotification::class;

    private const MAX_SNIPPET_CHARS = 120;

    /**
     * Memformat angka pesan belum dibaca untuk badge menu dan floating icon (1..9, 9+).
     */
    public function formatBadgeText(int $count): ?string
    {
        if ($count <= 0) {
            return null;
        }

        if ($count > 9) {
            return '9+';
        }

        return (string) $count;
    }

    /**
     * Mengetahui apakah tabel notifikasi WebPKL tersedia pada koneksi database aktif.
     */
    public function hasNotificationsTable(): bool
    {
        try {
            return Schema::hasTable('notifications');
        } catch (Throwable) {
            return false;
        }
    }

    public function hasHelpTables(): bool
    {
        try {
            return Schema::hasTable('help_tickets') && Schema::hasTable('help_messages');
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Mengirim notifikasi WebPKL saat siswa membuat tiket bantuan baru.
     */
    public function notifyTicketCreated(HelpTicket $ticket, HelpMessage $initialMessage): void
    {
        $freshTicket = HelpTicket::query()
            ->with(['student:id,name,nip,email', 'assignedCs.user'])
            ->find($ticket->id);

        if (! $freshTicket) {
            return;
        }

        $studentName = $freshTicket->resolveStudentName();
        $snippet = $this->formatMessageSnippet($initialMessage);
        $assignedAgent = $freshTicket->assignedCs;
        $assignedUser = $assignedAgent ? $this->resolveValidCsUser($assignedAgent) : null;

        if ($assignedUser !== null && (int) $assignedUser->id !== (int) ($freshTicket->student_id ?? 0)) {
            $this->sendUniqueDatabaseNotification($assignedUser, [
                'category' => 'help_center',
                'event' => 'ticket_created',
                'target_role' => 'cs',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $initialMessage->id,
                'sender_name' => $studentName,
                'sender_type' => 'student',
                'source' => (string) $initialMessage->source,
                'student_name' => $studentName,
                'assigned_cs_name' => $assignedAgent->name,
                'snippet' => $snippet,
                'title' => "Tiket Baru • {$freshTicket->ticket_number}",
                'pesan' => "{$studentName}: \"{$snippet}\" — {$freshTicket->subject}",
                'url' => $this->resolveCsPanelTicketUrl($assignedUser, $freshTicket->id, forceAllScope: false),
                'read_only' => false,
                'is_incoming_message' => true,
                'dedup_key' => "hc:msg:{$initialMessage->id}:cs:{$assignedUser->id}",
            ]);
        }

        $assigneeText = $assignedAgent !== null
            ? "Ditugaskan ke {$assignedAgent->name}"
            : 'Belum ada CS online (antrean)';
        $monitorTitle = $assignedAgent !== null
            ? "Tiket Masuk • {$freshTicket->ticket_number}"
            : "Tiket Antrean • {$freshTicket->ticket_number}";

        foreach ($this->getActiveHubinUsers($assignedUser?->id) as $hubinUser) {
            if ((int) $hubinUser->id === (int) ($freshTicket->student_id ?? 0)) {
                continue;
            }

            $this->sendUniqueDatabaseNotification($hubinUser, [
                'category' => 'help_center',
                'event' => 'hubin_ticket_created',
                'target_role' => 'hubin_monitor',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $initialMessage->id,
                'sender_name' => $studentName,
                'sender_type' => 'student',
                'source' => (string) $initialMessage->source,
                'student_name' => $studentName,
                'assigned_cs_name' => $assignedAgent?->name,
                'snippet' => $snippet,
                'title' => $monitorTitle,
                'pesan' => "{$studentName}: \"{$snippet}\" — {$freshTicket->subject} ({$assigneeText})",
                'url' => $this->resolveCsPanelTicketUrl($hubinUser, $freshTicket->id, forceAllScope: true),
                'read_only' => true,
                'is_incoming_message' => true,
                'dedup_key' => "hc:msg:{$initialMessage->id}:hubin:{$hubinUser->id}",
            ]);
        }
    }

    /**
     * Mengirim notifikasi WebPKL saat siswa mengirim pesan lanjutan pada tiket aktif.
     */
    public function notifyStudentMessage(
        HelpTicket $ticket,
        HelpMessage $studentMessage,
        bool $wasReassigned = false,
        ?int $previousCsId = null
    ): void {
        if ($studentMessage->sender_type !== 'student') {
            return;
        }

        if ($wasReassigned && $previousCsId !== null && $previousCsId !== (int) ($ticket->assigned_cs_id ?? 0)) {
            $previousAgent = HelpCsAgent::withTrashed()->find($previousCsId);
            if ($previousAgent?->user_id !== null) {
                $this->markNotificationsReadForUserTicket((int) $previousAgent->user_id, $ticket->id);
            }
        }

        $freshTicket = HelpTicket::query()
            ->with(['student:id,name,nip,email', 'assignedCs.user'])
            ->find($ticket->id);

        if (! $freshTicket) {
            return;
        }

        $studentName = $freshTicket->resolveStudentName();
        $snippet = $this->formatMessageSnippet($studentMessage);
        $assignedAgent = $freshTicket->assignedCs;
        $assignedUser = $assignedAgent ? $this->resolveValidCsUser($assignedAgent) : null;

        if ($assignedUser !== null
            && (int) $assignedUser->id !== (int) ($studentMessage->sender_user_id ?? 0)) {
            $event = $wasReassigned ? 'ticket_reassigned' : 'student_reply';
            $title = $wasReassigned
                ? "Tiket Dialihkan • {$freshTicket->ticket_number}"
                : "Pesan Siswa • {$freshTicket->ticket_number}";

            $this->sendUniqueDatabaseNotification($assignedUser, [
                'category' => 'help_center',
                'event' => $event,
                'target_role' => 'cs',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $studentMessage->id,
                'sender_name' => $studentName,
                'sender_type' => 'student',
                'source' => (string) $studentMessage->source,
                'student_name' => $studentName,
                'assigned_cs_name' => $assignedAgent->name,
                'snippet' => $snippet,
                'title' => $title,
                'pesan' => "{$studentName}: \"{$snippet}\" — {$freshTicket->subject}",
                'url' => $this->resolveCsPanelTicketUrl($assignedUser, $freshTicket->id, forceAllScope: false),
                'read_only' => false,
                'is_incoming_message' => true,
                'dedup_key' => "hc:msg:{$studentMessage->id}:cs:{$assignedUser->id}",
            ]);
        }

        $assigneeText = $assignedAgent !== null
            ? "CS: {$assignedAgent->name}"
            : 'Belum ada CS online (antrean)';
        $monitorEvent = $wasReassigned ? 'hubin_ticket_reassigned' : 'hubin_student_message';
        $monitorTitle = $wasReassigned
            ? "Pengalihan Tiket • {$freshTicket->ticket_number}"
            : "Aktivitas Tiket • {$freshTicket->ticket_number}";

        foreach ($this->getActiveHubinUsers($assignedUser?->id) as $hubinUser) {
            if ((int) $hubinUser->id === (int) ($studentMessage->sender_user_id ?? 0)) {
                continue;
            }

            $this->sendUniqueDatabaseNotification($hubinUser, [
                'category' => 'help_center',
                'event' => $monitorEvent,
                'target_role' => 'hubin_monitor',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $studentMessage->id,
                'sender_name' => $studentName,
                'sender_type' => 'student',
                'source' => (string) $studentMessage->source,
                'student_name' => $studentName,
                'assigned_cs_name' => $assignedAgent?->name,
                'snippet' => $snippet,
                'title' => $monitorTitle,
                'pesan' => "{$studentName}: \"{$snippet}\" — {$freshTicket->subject} ({$assigneeText})",
                'url' => $this->resolveCsPanelTicketUrl($hubinUser, $freshTicket->id, forceAllScope: true),
                'read_only' => true,
                'is_incoming_message' => true,
                'dedup_key' => "hc:msg:{$studentMessage->id}:hubin:{$hubinUser->id}",
            ]);
        }
    }

    /**
     * Mengirim notifikasi WebPKL saat CS membalas tiket (baik melalui WebPKL maupun Reply Telegram).
     */
    public function notifyCsMessage(HelpTicket $ticket, HelpMessage $csMessage, ?HelpCsAgent $csAgent = null): void
    {
        if ($csMessage->sender_type !== 'cs') {
            return;
        }

        $freshTicket = HelpTicket::query()
            ->with(['student:id,name,nip,email,role', 'assignedCs:id,name,user_id'])
            ->find($ticket->id);

        if (! $freshTicket) {
            return;
        }

        $csUserId = $csAgent?->user_id ?? $csMessage->sender_user_id;
        $csName = $csMessage->resolveSenderName();
        $studentName = $freshTicket->resolveStudentName();
        $snippet = $this->formatMessageSnippet($csMessage);

        $student = $freshTicket->student;
        if ($student instanceof User
            && $student->role === 'siswa'
            && (int) $student->id !== (int) ($csUserId ?? 0)) {
            $this->sendUniqueDatabaseNotification($student, [
                'category' => 'help_center',
                'event' => 'cs_reply',
                'target_role' => 'siswa',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $csMessage->id,
                'sender_name' => $csName,
                'sender_type' => 'cs',
                'source' => (string) $csMessage->source,
                'student_name' => $studentName,
                'assigned_cs_name' => $csName,
                'snippet' => $snippet,
                'title' => "Balasan CS • {$freshTicket->ticket_number}",
                'pesan' => "{$csName}: \"{$snippet}\" — {$freshTicket->subject}",
                'url' => $this->resolveStudentTicketUrl($freshTicket->id),
                'read_only' => false,
                'is_incoming_message' => true,
                'dedup_key' => "hc:msg:{$csMessage->id}:student:{$student->id}",
            ]);
        }

        foreach ($this->getActiveHubinUsers($csUserId !== null ? (int) $csUserId : null) as $hubinUser) {
            if ((int) $hubinUser->id === (int) ($freshTicket->student_id ?? 0)) {
                continue;
            }

            $sourceTag = $csMessage->source === 'telegram' ? ' via Telegram' : '';

            $this->sendUniqueDatabaseNotification($hubinUser, [
                'category' => 'help_center',
                'event' => 'hubin_cs_reply',
                'target_role' => 'hubin_monitor',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $csMessage->id,
                'sender_name' => $csName,
                'sender_type' => 'cs',
                'source' => (string) $csMessage->source,
                'student_name' => $studentName,
                'assigned_cs_name' => $csName,
                'snippet' => $snippet,
                'title' => "Balasan CS{$sourceTag} • {$freshTicket->ticket_number}",
                'pesan' => "{$csName} membalas {$studentName}: \"{$snippet}\"",
                'url' => $this->resolveCsPanelTicketUrl($hubinUser, $freshTicket->id, forceAllScope: true),
                'read_only' => true,
                'is_incoming_message' => false,
                'dedup_key' => "hc:msg:{$csMessage->id}:hubin:{$hubinUser->id}",
            ]);
        }
    }

    /**
     * Mengirim notifikasi operasional saat penugasan tiket berpindah (reassign / pickup antrean / masuk antrean).
     */
    public function notifyTicketAssignmentChanged(
        HelpTicket $ticket,
        ?HelpCsAgent $newAgent,
        ?HelpCsAgent $previousAgent = null,
        string $reason = '',
        ?HelpMessage $systemMessage = null,
        ?int $actorUserId = null
    ): void {
        $freshTicket = HelpTicket::query()
            ->with(['student:id,name,nip,email'])
            ->find($ticket->id);

        if (! $freshTicket) {
            return;
        }

        if ($previousAgent !== null
            && $previousAgent->user_id !== null
            && (int) $previousAgent->id !== (int) ($newAgent?->id ?? 0)) {
            $this->markNotificationsReadForUserTicket((int) $previousAgent->user_id, $freshTicket->id);
        }

        $latestStudentMsg = $freshTicket->messages()
            ->where('sender_type', 'student')
            ->orderByDesc('id')
            ->first();

        $studentName = $freshTicket->resolveStudentName();
        $snippet = $latestStudentMsg !== null
            ? $this->formatMessageSnippet($latestStudentMsg)
            : $this->sanitizeSnippet($freshTicket->subject);
        $eventKey = $systemMessage !== null
            ? "sysmsg:{$systemMessage->id}"
            : ('assign:'.($freshTicket->updated_at?->timestamp ?? 0));

        $newUser = $newAgent ? $this->resolveValidCsUser($newAgent) : null;
        if ($newUser !== null && (int) $newUser->id !== (int) ($freshTicket->student_id ?? 0)) {
            $reasonSuffix = $reason !== '' ? " ({$reason})" : '';
            $this->sendUniqueDatabaseNotification($newUser, [
                'category' => 'help_center',
                'event' => 'ticket_reassigned',
                'target_role' => 'cs',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $latestStudentMsg?->id,
                'sender_name' => $studentName,
                'sender_type' => 'student',
                'source' => 'web',
                'student_name' => $studentName,
                'assigned_cs_name' => $newAgent->name,
                'snippet' => $snippet,
                'title' => "Penugasan Tiket • {$freshTicket->ticket_number}",
                'pesan' => "{$studentName}: \"{$snippet}\" — {$freshTicket->subject}{$reasonSuffix}",
                'url' => $this->resolveCsPanelTicketUrl($newUser, $freshTicket->id, forceAllScope: false),
                'read_only' => false,
                'is_incoming_message' => true,
                'dedup_key' => "hc:assign:{$freshTicket->id}:{$eventKey}:cs:{$newUser->id}",
            ]);
        }

        if ($reason === '' && $newAgent !== null) {
            return;
        }

        $excludeIds = array_values(array_filter([$newUser?->id, $actorUserId]));
        foreach ($this->getActiveHubinUsers() as $hubinUser) {
            if (in_array((int) $hubinUser->id, $excludeIds, true)) {
                continue;
            }
            if ((int) $hubinUser->id === (int) ($freshTicket->student_id ?? 0)) {
                continue;
            }

            $isUnassigned = $newAgent === null;
            $title = $isUnassigned
                ? "Tiket Menunggu CS • {$freshTicket->ticket_number}"
                : "Pengalihan Tiket • {$freshTicket->ticket_number}";
            $statusDetail = $isUnassigned
                ? 'Belum ada CS aktif yang tersedia'
                : "Dialihkan ke CS {$newAgent->name}";
            $reasonSuffix = $reason !== '' ? " — {$reason}" : '';

            $this->sendUniqueDatabaseNotification($hubinUser, [
                'category' => 'help_center',
                'event' => $isUnassigned ? 'hubin_ticket_unassigned' : 'hubin_ticket_reassigned',
                'target_role' => 'hubin_monitor',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $systemMessage?->id ?? $latestStudentMsg?->id,
                'sender_name' => 'Sistem Help Center',
                'sender_type' => 'system',
                'source' => 'system',
                'student_name' => $studentName,
                'assigned_cs_name' => $newAgent?->name,
                'snippet' => $statusDetail,
                'title' => $title,
                'pesan' => "{$statusDetail} ({$freshTicket->subject}){$reasonSuffix}",
                'url' => $this->resolveCsPanelTicketUrl($hubinUser, $freshTicket->id, forceAllScope: true),
                'read_only' => true,
                'is_incoming_message' => $isUnassigned,
                'dedup_key' => "hc:assign:{$freshTicket->id}:{$eventKey}:hubin:{$hubinUser->id}",
            ]);
        }
    }

    /**
     * Mengirim notifikasi pemantauan operasional ke Hubin pada milestone status penting
     * (resolved, closed, reopened) tanpa mengirim ke pelaku aksi sendiri.
     */
    public function notifyOperationalStatusChange(
        HelpTicket $ticket,
        User $actorUser,
        string $statusEvent,
        ?HelpMessage $systemMessage = null
    ): void {
        if (! in_array($statusEvent, ['resolved', 'closed', 'reopened'], true)) {
            return;
        }

        $freshTicket = HelpTicket::query()
            ->with(['student:id,name', 'assignedCs:id,name'])
            ->find($ticket->id);

        if (! $freshTicket) {
            return;
        }

        $csName = $freshTicket->assignedCs?->name ?? $actorUser->name;
        $studentName = $freshTicket->resolveStudentName();
        $label = match ($statusEvent) {
            'resolved' => 'Diselesaikan',
            'closed' => 'Ditutup',
            'reopened' => 'Dibuka Kembali',
        };
        $versionKey = $systemMessage !== null
            ? "sysmsg:{$systemMessage->id}"
            : ('ts:'.($freshTicket->updated_at?->timestamp ?? 0));

        foreach ($this->getActiveHubinUsers((int) $actorUser->id) as $hubinUser) {
            if ((int) $hubinUser->id === (int) ($freshTicket->student_id ?? 0)) {
                continue;
            }

            $this->sendUniqueDatabaseNotification($hubinUser, [
                'category' => 'help_center',
                'event' => 'hubin_ticket_'.$statusEvent,
                'target_role' => 'hubin_monitor',
                'ticket_id' => $freshTicket->id,
                'ticket_number' => $freshTicket->ticket_number,
                'subject' => $freshTicket->subject,
                'category_name' => $freshTicket->category,
                'message_id' => $systemMessage?->id,
                'sender_name' => $csName,
                'sender_type' => 'system',
                'source' => 'system',
                'student_name' => $studentName,
                'assigned_cs_name' => $csName,
                'snippet' => "Tiket {$label} oleh {$csName}",
                'title' => "Tiket {$label} • {$freshTicket->ticket_number}",
                'pesan' => "{$csName} menandai tiket {$studentName} ({$freshTicket->subject}) sebagai {$label}.",
                'url' => $this->resolveCsPanelTicketUrl($hubinUser, $freshTicket->id, forceAllScope: true),
                'read_only' => true,
                'is_incoming_message' => false,
                'dedup_key' => "hc:status:{$freshTicket->id}:{$statusEvent}:{$versionKey}:hubin:{$hubinUser->id}",
            ]);
        }
    }

    /**
     * Menandai seluruh pesan CS dan notifikasi terkait pada satu tiket telah dibaca oleh siswa pemilik tiket.
     */
    public function markTicketReadForStudent(User $student, HelpTicket $ticket, ?int $upToMessageId = null): int
    {
        if ($student->role !== 'siswa'
            || $ticket->student_id === null
            || (int) $ticket->student_id !== (int) $student->id) {
            return 0;
        }

        $markedCount = $this->markCsMessagesReadOnTicket($ticket->id, $upToMessageId);
        $this->markNotificationsReadForUserTicket($student->id, $ticket->id);

        return $markedCount;
    }

    /**
     * Menandai pesan masuk dari CS sebagai sudah dibaca pada tiket anonim (student_id bernilai null).
     */
    public function markTicketReadForAnonymous(HelpTicket $ticket, ?int $upToMessageId = null): int
    {
        if ($ticket->student_id !== null) {
            return 0;
        }

        return $this->markCsMessagesReadOnTicket($ticket->id, $upToMessageId);
    }

    /**
     * Menandai pesan siswa yang belum dibaca dan notifikasi terkait telah dibaca oleh CS yang ditugaskan.
     */
    public function markTicketReadForAssignedCs(
        User $csUser,
        HelpCsAgent $csAgent,
        HelpTicket $ticket,
        ?int $upToMessageId = null
    ): int {
        if ($ticket->assigned_cs_id === null || (int) $ticket->assigned_cs_id !== (int) $csAgent->id) {
            return 0;
        }

        $markedCount = 0;
        if ($this->hasHelpTables()) {
            $now = now();
            $markedCount = HelpMessage::query()
                ->where('ticket_id', $ticket->id)
                ->where('sender_type', 'student')
                ->whereNull('read_at')
                ->when($upToMessageId !== null, fn ($q) => $q->where('id', '<=', $upToMessageId))
                ->update(['read_at' => $now]);
        }

        $this->markNotificationsReadForUserTicket($csUser->id, $ticket->id);

        return (int) $markedCount;
    }

    /**
     * Menandai notifikasi monitoring milik Hubin untuk tiket tertentu telah dibaca
     * tanpa mengubah read_at pesan yang menjadi tanggung jawab CS lain.
     */
    public function markMonitoringNotificationsReadForHubin(User $hubinUser, HelpTicket $ticket): int
    {
        if ($hubinUser->role !== 'hubin') {
            return 0;
        }

        return $this->markNotificationsReadForUserTicket($hubinUser->id, $ticket->id);
    }

    /**
     * Menghitung jumlah pesan masuk CS yang belum dibaca oleh siswa (bukan jumlah tiket dan bukan pesan sendiri).
     */
    public function getUnreadIncomingCountForStudent(User $student): int
    {
        if ($student->role !== 'siswa' || ! $this->hasHelpTables()) {
            return 0;
        }

        return (int) HelpMessage::query()
            ->where('sender_type', 'cs')
            ->whereNull('read_at')
            ->when(Schema::hasColumn('help_messages', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->whereHas('ticket', fn ($q) => $q->where('student_id', $student->id))
            ->count();
    }

    /**
     * Mengambil jumlah pesan masuk belum dibaca per tiket untuk siswa dalam satu query.
     *
     * @param  array<int, int>  $ticketIds
     * @return array<int, int>
     */
    public function getUnreadCountsPerTicketForStudent(User $student, array $ticketIds): array
    {
        if ($student->role !== 'siswa' || $ticketIds === [] || ! $this->hasHelpTables()) {
            return [];
        }

        return $this->getUnreadCsMessageCountsByTicketIds($ticketIds);
    }

    /**
     * Mengambil jumlah pesan masuk CS yang belum dibaca per tiket anonim.
     *
     * @param  array<int, int>  $ticketIds
     * @return array<int, int>
     */
    public function getUnreadCountsPerTicketForAnonymous(array $ticketIds): array
    {
        if ($ticketIds === [] || ! $this->hasHelpTables()) {
            return [];
        }

        $anonymousIds = HelpTicket::query()
            ->whereNull('student_id')
            ->whereIn('id', $ticketIds)
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        if ($anonymousIds === []) {
            return [];
        }

        return $this->getUnreadCsMessageCountsByTicketIds($anonymousIds);
    }

    private function markCsMessagesReadOnTicket(int $ticketId, ?int $upToMessageId = null): int
    {
        if ($ticketId < 1 || ! $this->hasHelpTables()) {
            return 0;
        }

        $now = now();

        return (int) HelpMessage::query()
            ->where('ticket_id', $ticketId)
            ->where('sender_type', 'cs')
            ->whereNull('read_at')
            ->when($upToMessageId !== null, fn ($q) => $q->where('id', '<=', $upToMessageId))
            ->update(['read_at' => $now]);
    }

    /**
     * @param  array<int, int>  $ticketIds
     * @return array<int, int>
     */
    private function getUnreadCsMessageCountsByTicketIds(array $ticketIds): array
    {
        return HelpMessage::query()
            ->selectRaw('ticket_id, COUNT(*) as aggregate')
            ->whereIn('ticket_id', $ticketIds)
            ->where('sender_type', 'cs')
            ->whereNull('read_at')
            ->when(Schema::hasColumn('help_messages', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->groupBy('ticket_id')
            ->pluck('aggregate', 'ticket_id')
            ->map(fn ($count): int => (int) $count)
            ->all();
    }

    /**
     * Menghitung jumlah pesan masuk siswa yang belum dibaca pada tiket tanggung jawab agen CS.
     */
    public function getUnreadIncomingCountForCsAgent(?HelpCsAgent $agent): int
    {
        if (! $agent || ! $agent->is_active || $agent->trashed() || ! $this->hasHelpTables()) {
            return 0;
        }

        return (int) HelpMessage::query()
            ->where('sender_type', 'student')
            ->whereNull('read_at')
            ->when(Schema::hasColumn('help_messages', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->whereHas('ticket', fn ($q) => $q->where('assigned_cs_id', $agent->id))
            ->count();
    }

    /**
     * Mengambil jumlah pesan masuk belum dibaca per tiket untuk agen CS dalam satu query.
     *
     * @param  array<int, int>  $ticketIds
     * @return array<int, int>
     */
    public function getUnreadCountsPerTicketForCsAgent(?HelpCsAgent $agent, array $ticketIds): array
    {
        if (! $agent || $ticketIds === [] || ! $this->hasHelpTables()) {
            return [];
        }

        return HelpMessage::query()
            ->selectRaw('ticket_id, COUNT(*) as aggregate')
            ->whereIn('ticket_id', $ticketIds)
            ->where('sender_type', 'student')
            ->whereNull('read_at')
            ->when(Schema::hasColumn('help_messages', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->whereHas('ticket', fn ($q) => $q->where('assigned_cs_id', $agent->id))
            ->groupBy('ticket_id')
            ->pluck('aggregate', 'ticket_id')
            ->map(fn ($count): int => (int) $count)
            ->all();
    }

    /**
     * Menghitung jumlah notifikasi monitoring belum dibaca milik Hubin (di luar tiket yang ditangani sendiri).
     */
    public function getUnreadMonitoringCountForHubin(User $hubinUser): int
    {
        if ($hubinUser->role !== 'hubin' || ! $this->hasNotificationsTable()) {
            return 0;
        }

        return (int) DatabaseNotification::query()
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $hubinUser->id)
            ->where('type', HelpCenterNotification::class)
            ->whereNull('read_at')
            ->where('data', 'like', '%"target_role":"hubin_monitor"%')
            ->where('data', 'like', '%"is_incoming_message":true%')
            ->count();
    }

    /**
     * Mengambil jumlah notifikasi monitoring belum dibaca per tiket milik Hubin.
     *
     * @param  array<int, int>  $ticketIds
     * @return array<int, int>
     */
    public function getUnreadMonitoringCountsPerTicketForHubin(User $hubinUser, array $ticketIds): array
    {
        if ($hubinUser->role !== 'hubin' || $ticketIds === [] || ! $this->hasNotificationsTable()) {
            return [];
        }

        $ticketIdLookup = array_flip(array_map('intval', $ticketIds));
        $counts = [];

        $rows = DatabaseNotification::query()
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $hubinUser->id)
            ->where('type', HelpCenterNotification::class)
            ->whereNull('read_at')
            ->where('data', 'like', '%"target_role":"hubin_monitor"%')
            ->where('data', 'like', '%"is_incoming_message":true%')
            ->get(['data']);

        foreach ($rows as $row) {
            $data = is_array($row->data) ? $row->data : [];
            $ticketId = isset($data['ticket_id']) ? (int) $data['ticket_id'] : 0;
            if ($ticketId > 0 && isset($ticketIdLookup[$ticketId])) {
                $counts[$ticketId] = ($counts[$ticketId] ?? 0) + 1;
            }
        }

        return $counts;
    }

    /**
     * Menghitung ringkasan badge menu Help Center untuk pengguna aktif sesuai perannya.
     *
     * @return array{
     *     role: string,
     *     is_cs_agent: bool,
     *     is_hubin: bool,
     *     unread_messages_count: int,
     *     own_cs_unread_count: int,
     *     hubin_monitoring_unread_count: int,
     *     badge_text: string|null
     * }
     */
    public function buildUnreadSummaryForUser(User $user): array
    {
        if ($user->role === 'siswa') {
            $count = $this->getUnreadIncomingCountForStudent($user);

            return [
                'role' => 'siswa',
                'is_cs_agent' => false,
                'is_hubin' => false,
                'unread_messages_count' => $count,
                'own_cs_unread_count' => 0,
                'hubin_monitoring_unread_count' => 0,
                'badge_text' => $this->formatBadgeText($count),
            ];
        }

        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        $ownCsUnread = $this->getUnreadIncomingCountForCsAgent($csAgent);
        $isHubin = $user->role === 'hubin';
        $hubinMonitorUnread = $isHubin ? $this->getUnreadMonitoringCountForHubin($user) : 0;
        $totalUnread = $ownCsUnread + $hubinMonitorUnread;

        return [
            'role' => (string) $user->role,
            'is_cs_agent' => $csAgent !== null,
            'is_hubin' => $isHubin,
            'unread_messages_count' => $totalUnread,
            'own_cs_unread_count' => $ownCsUnread,
            'hubin_monitoring_unread_count' => $hubinMonitorUnread,
            'badge_text' => $this->formatBadgeText($totalUnread),
        ];
    }

    /**
     * Menyusun payload lengkap untuk polling notifikasi navbar bell, badge menu/FAB, dan toast alert dashboard/Panel CS.
     *
     * @return array<string, mixed>
     */
    public function buildPollPayloadForUser(User $user, int $limit = 15): array
    {
        $unreadBellCount = 0;
        $notifications = [];
        $latestAlert = null;

        if ($this->hasNotificationsTable()) {
            $unreadBellCount = (int) $user->unreadNotifications()->count();
            $rows = $user->notifications()->latest()->limit(max(1, min($limit, 30)))->get();

            foreach ($rows as $notif) {
                $data = is_array($notif->data) ? $notif->data : [];
                $isHelpCenter = ($data['category'] ?? null) === 'help_center'
                    || $notif->type === HelpCenterNotification::class;
                $rawUrl = $data['url'] ?? $data['link'] ?? $data['action_url'] ?? null;
                $openUrl = $isHelpCenter
                    ? route('help-center.notifications.open', ['id' => $notif->id], false)
                    : $rawUrl;

                $item = [
                    'id' => (string) $notif->id,
                    'title' => $data['title'] ?? $data['judul'] ?? null,
                    'pesan' => $data['pesan'] ?? $data['message'] ?? $data['body'] ?? $data['keterangan'] ?? 'Notifikasi baru',
                    'url' => $rawUrl,
                    'open_url' => $openUrl,
                    'is_unread' => $notif->read_at === null,
                    'is_help_center' => $isHelpCenter,
                    'ticket_id' => isset($data['ticket_id']) ? (int) $data['ticket_id'] : null,
                    'ticket_number' => $data['ticket_number'] ?? null,
                    'subject' => $data['subject'] ?? null,
                    'message_id' => isset($data['message_id']) ? (int) $data['message_id'] : null,
                    'sender_name' => $data['sender_name'] ?? null,
                    'snippet' => $data['snippet'] ?? null,
                    'event' => $data['event'] ?? null,
                    'target_role' => $data['target_role'] ?? null,
                    'read_only' => (bool) ($data['read_only'] ?? false),
                    'created_at_human' => $notif->created_at?->diffForHumans(),
                    'created_at_title' => $notif->created_at?->format('d M Y, H:i'),
                    'created_at_iso' => $notif->created_at?->toIso8601String(),
                ];

                $notifications[] = $item;

                if ($latestAlert === null && $isHelpCenter && $notif->read_at === null) {
                    $latestAlert = $item;
                }
            }
        }

        $helpSummary = $this->buildUnreadSummaryForUser($user);

        return [
            'unread_bell_count' => $unreadBellCount,
            'unread_bell_badge' => $unreadBellCount > 99 ? '99+' : (string) $unreadBellCount,
            'notifications' => $notifications,
            'help_center' => array_merge($helpSummary, [
                'latest_alert' => $latestAlert,
            ]),
        ];
    }

    /**
     * Memvalidasi hak akses pengguna sebelum membuka notifikasi Help Center dan mengembalikan URL tujuan yang aman.
     *
     * @return array{target_url: string, valid_target: bool}
     */
    public function resolveSafeRedirectUrlForNotification(User $user, DatabaseNotification $notification): array
    {
        $data = is_array($notification->data) ? $notification->data : [];
        $fallbackDashboard = $this->resolveUserFallbackDashboard($user);
        $ticketId = isset($data['ticket_id']) ? (int) $data['ticket_id'] : 0;

        if (($data['category'] ?? null) !== 'help_center' && $notification->type !== HelpCenterNotification::class) {
            $rawUrl = $data['url'] ?? $data['link'] ?? $data['action_url'] ?? null;

            return [
                'target_url' => is_string($rawUrl) && str_starts_with($rawUrl, '/') ? $rawUrl : $fallbackDashboard,
                'valid_target' => true,
            ];
        }

        $ticket = $ticketId > 0 ? HelpTicket::query()->find($ticketId) : null;
        if (! $ticket) {
            return [
                'target_url' => $fallbackDashboard,
                'valid_target' => false,
            ];
        }

        if ($user->role === 'siswa') {
            if (Gate::forUser($user)->allows('view', $ticket)) {
                return [
                    'target_url' => $this->resolveStudentTicketUrl($ticket->id),
                    'valid_target' => true,
                ];
            }

            return [
                'target_url' => $fallbackDashboard,
                'valid_target' => false,
            ];
        }

        $targetRole = (string) ($data['target_role'] ?? '');
        $csAgent = HelpCsAgent::resolveActiveWebAgent($user);
        $isAssignedToMe = $csAgent !== null
            && $ticket->assigned_cs_id !== null
            && (int) $ticket->assigned_cs_id === (int) $csAgent->id;

        if ($user->role === 'hubin' && Gate::forUser($user)->allows('viewCrossAgentTickets', HelpTicket::class)) {
            $useAllScope = $targetRole === 'hubin_monitor' || ! $isAssignedToMe;

            return [
                'target_url' => $this->resolveCsPanelTicketUrl($user, $ticket->id, forceAllScope: $useAllScope),
                'valid_target' => true,
            ];
        }

        if ($isAssignedToMe) {
            return [
                'target_url' => $this->resolveCsPanelTicketUrl($user, $ticket->id, forceAllScope: false),
                'valid_target' => true,
            ];
        }

        if ($csAgent !== null) {
            return [
                'target_url' => route('cs.help-center.panel', [], false),
                'valid_target' => false,
            ];
        }

        return [
            'target_url' => $fallbackDashboard,
            'valid_target' => false,
        ];
    }

    /**
     * Menandai notifikasi Help Center pada tabel notifications milik user untuk tiket tertentu telah dibaca.
     */
    public function markNotificationsReadForUserTicket(int $userId, int $ticketId): int
    {
        if ($userId < 1 || $ticketId < 1 || ! $this->hasNotificationsTable()) {
            return 0;
        }

        $now = now();
        $unread = DatabaseNotification::query()
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $userId)
            ->where('type', HelpCenterNotification::class)
            ->whereNull('read_at')
            ->get(['id', 'data']);

        $matchingIds = [];
        foreach ($unread as $row) {
            $data = is_array($row->data) ? $row->data : [];
            if ((int) ($data['ticket_id'] ?? 0) === $ticketId) {
                $matchingIds[] = $row->id;
            }
        }

        if ($matchingIds === []) {
            return 0;
        }

        return (int) DatabaseNotification::query()
            ->whereIn('id', $matchingIds)
            ->update(['read_at' => $now]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function sendUniqueDatabaseNotification(User $recipient, array $payload): bool
    {
        if (! $this->hasNotificationsTable()) {
            return false;
        }

        $dedupKey = (string) ($payload['dedup_key'] ?? '');
        $lockKey = 'hc_web_notif_'.sha1($recipient->id.'|'.$dedupKey);

        try {
            return Cache::lock($lockKey, 5)->block(2, function () use ($recipient, $payload, $dedupKey): bool {
                if ($dedupKey !== '') {
                    $escapedKey = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $dedupKey);
                    $alreadyExists = DatabaseNotification::query()
                        ->where('notifiable_type', User::class)
                        ->where('notifiable_id', $recipient->id)
                        ->where('type', HelpCenterNotification::class)
                        ->where('data', 'like', '%"dedup_key":"'.$escapedKey.'"%')
                        ->exists();

                    if ($alreadyExists) {
                        return false;
                    }
                }

                $recipient->notify(new HelpCenterNotification($payload));

                return true;
            });
        } catch (Throwable $exception) {
            Log::warning('Gagal menyimpan notifikasi WebPKL Help Center.', [
                'recipient_user_id' => $recipient->id,
                'ticket_id' => $payload['ticket_id'] ?? null,
                'event' => $payload['event'] ?? null,
                'error' => Str::limit($exception->getMessage(), 200, '...'),
            ]);

            return false;
        }
    }

    private function resolveValidCsUser(HelpCsAgent $agent): ?User
    {
        if ($agent->trashed() || ! $agent->is_active || $agent->user_id === null) {
            return null;
        }

        $user = User::query()->find($agent->user_id);

        return HelpCsAgent::hasAllowedWebRole($user) ? $user : null;
    }

    /**
     * @return Collection<int, User>
     */
    private function getActiveHubinUsers(?int $excludeUserId = null): Collection
    {
        $query = User::query()->where('role', 'hubin');

        try {
            if (Schema::hasColumn('users', 'status')) {
                $query->where(function ($subQuery): void {
                    $subQuery->whereNull('status')->orWhere('status', 'aktif');
                });
            }
        } catch (Throwable) {
            // Abaikan bila schema introspection tidak tersedia
        }

        if ($excludeUserId !== null) {
            $query->where('id', '!=', $excludeUserId);
        }

        return $query->orderBy('id')->get();
    }

    private function resolveCsPanelTicketUrl(User $csUser, int $ticketId, bool $forceAllScope): string
    {
        if ($csUser->role === 'hubin') {
            $params = ['ticket' => $ticketId];
            if ($forceAllScope) {
                $params['scope'] = 'all';
            }

            return route('hubin.help-center.index', $params, false);
        }

        return route('cs.help-center.panel', ['ticket' => $ticketId], false);
    }

    private function resolveStudentTicketUrl(int $ticketId): string
    {
        return route('help-center.tickets.detail', ['id' => $ticketId], false);
    }

    private function resolveUserFallbackDashboard(User $user): string
    {
        $routeName = match ($user->role) {
            'siswa' => 'siswa.dashboard',
            'hubin' => 'hubin.dashboard',
            'guru' => 'guru.dashboard',
            'administrator' => 'administrator.dashboard',
            'kaprog' => 'kaprog.dashboard',
            'persuratan' => 'persuratan.dashboard',
            'kepsek' => 'kepsek.dashboard',
            'psekolah' => 'psekolah.dashboard',
            'pendamping' => 'pendamping.dashboard',
            'iduka' => 'iduka.dashboard',
            'orangtua' => 'orangtua.dashboard',
            default => null,
        };

        if ($routeName !== null && \Illuminate\Support\Facades\Route::has($routeName)) {
            return route($routeName, [], false);
        }

        return '/';
    }

    private function formatMessageSnippet(HelpMessage $message): string
    {
        if ($message->deleted_at !== null) {
            return 'Pesan telah dihapus';
        }

        if (filled($message->message)) {
            return $this->sanitizeSnippet($message->message);
        }

        if ($message->message_type === 'image') {
            return 'Mengirim lampiran foto';
        }

        return '(Pesan tanpa teks)';
    }

    private function sanitizeSnippet(?string $text): string
    {
        $normalized = preg_replace('/\s+/u', ' ', trim((string) $text)) ?? '';
        if ($normalized === '') {
            return '(Pesan tanpa teks)';
        }

        return Str::limit($normalized, self::MAX_SNIPPET_CHARS, '...');
    }
}
