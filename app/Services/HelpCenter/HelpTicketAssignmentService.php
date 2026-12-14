<?php

namespace App\Services\HelpCenter;

use App\Models\HelpCsAgent;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HelpTicketAssignmentService
{
    private readonly HelpWebNotificationService $webNotifier;

    public function __construct(
        private readonly HelpTelegramNotificationService $telegramNotifier,
        ?HelpWebNotificationService $webNotifier = null
    ) {
        $this->webNotifier = $webNotifier ?? app(HelpWebNotificationService::class);
    }
    /**
     * Status tiket yang masih dihitung sebagai beban aktif CS.
     */
    public const ACTIVE_TICKET_STATUSES = [
        'open',
        'waiting_cs',
        'in_progress',
        'waiting_student',
    ];

    /**
     * Status final tiket yang tidak boleh ditugaskan atau dialihkan lagi.
     */
    public const FINAL_TICKET_STATUSES = [
        'resolved',
        'closed',
    ];

    /**
     * Memeriksa apakah agen CS memenuhi seluruh syarat kelayakan menerima tiket.
     */
    public function isAgentEligible(?HelpCsAgent $agent): bool
    {
        if (! $agent || $agent->trashed()) {
            return false;
        }

        return $agent->is_active === true
            && $agent->availability_status === 'online'
            && filled($agent->telegram_chat_id)
            && $agent->telegram_verified_at !== null;
    }

    /**
     * Menentukan CS berikutnya secara seimbang (jumlah tiket aktif terkecil + round-robin).
     * Wajib dipanggil di dalam database transaction untuk menjaga konsistensi lockForUpdate().
     */
    public function selectNextEligibleAgent(?int $excludeAgentId = null): ?HelpCsAgent
    {
        $eligibleAgents = HelpCsAgent::query()
            ->available()
            ->when($excludeAgentId !== null, fn ($query) => $query->where('id', '!=', $excludeAgentId))
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($eligibleAgents->isEmpty()) {
            return null;
        }

        return $this->pickBalancedAgent($eligibleAgents);
    }

    /**
     * Menugaskan tiket yang belum memiliki CS eligible (mencegah assignment ganda).
     *
     * @return array{assigned: bool, ticket: HelpTicket|null, cs_agent: HelpCsAgent|null}
     */
    public function assignTicket(HelpTicket $ticket, bool $notifyTelegram = true): array
    {
        $result = DB::transaction(function () use ($ticket): array {
            $lockedTicket = HelpTicket::query()
                ->whereKey($ticket->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedTicket || in_array($lockedTicket->status, self::FINAL_TICKET_STATUSES, true)) {
                return [
                    'assigned' => false,
                    'ticket' => $lockedTicket,
                    'cs_agent' => null,
                ];
            }

            $previousCsId = $lockedTicket->assigned_cs_id !== null ? (int) $lockedTicket->assigned_cs_id : null;

            if ($previousCsId !== null) {
                $currentAgent = HelpCsAgent::withTrashed()
                    ->whereKey($previousCsId)
                    ->lockForUpdate()
                    ->first();

                if ($this->isAgentEligible($currentAgent)) {
                    return [
                        'assigned' => false,
                        'ticket' => $lockedTicket->fresh(['assignedCs:id,name,availability_status']),
                        'cs_agent' => $currentAgent,
                        'previous_cs_id' => $previousCsId,
                    ];
                }
            }

            $selectedAgent = $this->selectNextEligibleAgent();
            if ($selectedAgent === null) {
                if ($lockedTicket->assigned_cs_id !== null || $lockedTicket->status !== 'waiting_cs') {
                    $lockedTicket->update([
                        'assigned_cs_id' => null,
                        'status' => 'waiting_cs',
                    ]);
                }

                return [
                    'assigned' => false,
                    'ticket' => $lockedTicket->fresh(['assignedCs:id,name,availability_status']),
                    'cs_agent' => null,
                    'previous_cs_id' => $previousCsId,
                ];
            }

            $lockedTicket->update([
                'assigned_cs_id' => $selectedAgent->id,
                'status' => 'waiting_cs',
            ]);

            return [
                'assigned' => true,
                'ticket' => $lockedTicket->fresh(['assignedCs:id,name,availability_status']),
                'cs_agent' => $selectedAgent,
                'previous_cs_id' => $previousCsId,
            ];
        });

        if ($result['assigned'] && $result['ticket'] !== null) {
            if ($notifyTelegram) {
                $this->telegramNotifier->notifyTicketAssigned($result['ticket']);
            }
            $previousAgent = ! empty($result['previous_cs_id'])
                ? HelpCsAgent::withTrashed()->find((int) $result['previous_cs_id'])
                : null;
            $this->webNotifier->notifyTicketAssignmentChanged(
                $result['ticket'],
                $result['cs_agent'],
                $previousAgent
            );
        }

        unset($result['previous_cs_id']);

        return $result;
    }

    /**
     * Menugaskan ulang satu tiket apabila CS saat ini kosong, nonaktif, atau tidak lagi memenuhi syarat.
     * Histori pesan tetap dipertahankan dan perubahan dicatat sebagai pesan sistem non-destruktif.
     *
     * @return array{
     *     reassigned: bool,
     *     reason: string,
     *     ticket: HelpTicket|null,
     *     previous_cs_id: int|null,
     *     assigned_cs: HelpCsAgent|null
     * }
     */
    public function reassignTicket(
        HelpTicket $ticket,
        ?string $reason = null,
        bool $notifyTelegram = true,
        ?int $actorUserId = null
    ): array {
        $result = DB::transaction(function () use ($ticket, $reason): array {
            $lockedTicket = HelpTicket::query()
                ->whereKey($ticket->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedTicket) {
                return [
                    'reassigned' => false,
                    'reason' => 'ticket_not_found',
                    'ticket' => null,
                    'previous_cs_id' => null,
                    'assigned_cs' => null,
                    'system_message' => null,
                ];
            }

            if (in_array($lockedTicket->status, self::FINAL_TICKET_STATUSES, true)) {
                return [
                    'reassigned' => false,
                    'reason' => 'ticket_finalized',
                    'ticket' => $lockedTicket,
                    'previous_cs_id' => $lockedTicket->assigned_cs_id,
                    'assigned_cs' => null,
                    'system_message' => null,
                ];
            }

            $previousCsId = $lockedTicket->assigned_cs_id;
            $currentAgent = $previousCsId !== null
                ? HelpCsAgent::withTrashed()->whereKey($previousCsId)->lockForUpdate()->first()
                : null;

            if ($this->isAgentEligible($currentAgent)) {
                return [
                    'reassigned' => false,
                    'reason' => 'current_cs_still_eligible',
                    'ticket' => $lockedTicket->fresh(['assignedCs:id,name,availability_status']),
                    'previous_cs_id' => $previousCsId,
                    'assigned_cs' => $currentAgent,
                    'system_message' => null,
                ];
            }

            $newAgent = $this->selectNextEligibleAgent($previousCsId);
            $now = now();

            $lockedTicket->update([
                'assigned_cs_id' => $newAgent?->id,
                'status' => 'waiting_cs',
                'last_message_at' => $now,
            ]);

            $systemText = $newAgent !== null
                ? "Tiket dialihkan ke CS {$newAgent->name}".($reason ? " ({$reason})." : '.')
                : 'CS sebelumnya tidak tersedia. Tiket menunggu penugasan CS aktif berikutnya.';

            $systemMessage = HelpMessage::create([
                'ticket_id' => $lockedTicket->id,
                'sender_type' => 'system',
                'sender_user_id' => null,
                'sender_cs_id' => null,
                'sender_name' => 'Sistem',
                'source' => 'system',
                'message' => $systemText,
                'message_type' => 'system',
                'delivery_status' => 'sent',
                'sent_at' => $now,
            ]);

            return [
                'reassigned' => true,
                'reason' => $newAgent !== null ? 'reassigned_to_available_cs' : 'returned_to_waiting_queue',
                'ticket' => $lockedTicket->fresh(['assignedCs:id,name,availability_status']),
                'previous_cs_id' => $previousCsId,
                'assigned_cs' => $newAgent,
                'system_message' => $systemMessage,
            ];
        });

        if ($result['reassigned'] && $result['ticket'] !== null) {
            if ($notifyTelegram && $result['assigned_cs'] !== null) {
                $this->telegramNotifier->notifyTicketAssigned($result['ticket'], isReassignment: true);
            }

            $previousAgent = $result['previous_cs_id'] !== null
                ? HelpCsAgent::withTrashed()->find((int) $result['previous_cs_id'])
                : null;

            $this->webNotifier->notifyTicketAssignmentChanged(
                $result['ticket'],
                $result['assigned_cs'],
                $previousAgent,
                $reason ?? 'CS tidak tersedia',
                $result['system_message'] ?? null,
                $actorUserId
            );
        }

        unset($result['system_message']);

        return $result;
    }

    /**
     * Menugaskan ulang seluruh tiket aktif milik CS yang dinonaktifkan, dihapus, atau tidak eligible.
     *
     * @return array{
     *     processed: int,
     *     reassigned_to_cs: int,
     *     returned_to_queue: int,
     *     ticket_ids: array<int, int>
     * }
     */
    public function reassignTicketsFromUnavailableAgent(
        HelpCsAgent $agent,
        ?string $reason = null,
        ?int $actorUserId = null
    ): array {
        $freshAgent = HelpCsAgent::withTrashed()->find($agent->id);
        if ($this->isAgentEligible($freshAgent)) {
            return [
                'processed' => 0,
                'reassigned_to_cs' => 0,
                'returned_to_queue' => 0,
                'ticket_ids' => [],
            ];
        }

        $ticketIds = HelpTicket::query()
            ->where('assigned_cs_id', $agent->id)
            ->whereIn('status', self::ACTIVE_TICKET_STATUSES)
            ->orderBy('created_at')
            ->orderBy('id')
            ->pluck('id');

        $reassignedToCs = 0;
        $returnedToQueue = 0;
        $processedIds = [];

        foreach ($ticketIds as $ticketId) {
            $ticket = HelpTicket::query()->find($ticketId);
            if (! $ticket) {
                continue;
            }

            $outcome = $this->reassignTicket($ticket, $reason ?? 'CS tidak tersedia', true, $actorUserId);
            if (! $outcome['reassigned']) {
                continue;
            }

            $processedIds[] = $ticket->id;
            if ($outcome['assigned_cs'] !== null) {
                $reassignedToCs++;
            } else {
                $returnedToQueue++;
            }
        }

        return [
            'processed' => count($processedIds),
            'reassigned_to_cs' => $reassignedToCs,
            'returned_to_queue' => $returnedToQueue,
            'ticket_ids' => $processedIds,
        ];
    }

    /**
     * Mendistribusikan antrean tiket aktif yang belum memiliki CS (`assigned_cs_id = null`)
     * saat ada CS baru yang online.
     *
     * @return array{assigned: int, ticket_ids: array<int, int>}
     */
    public function assignWaitingTickets(): array
    {
        $waitingIds = HelpTicket::query()
            ->whereNull('assigned_cs_id')
            ->whereIn('status', self::ACTIVE_TICKET_STATUSES)
            ->orderBy('created_at')
            ->orderBy('id')
            ->pluck('id');

        $assignedIds = [];

        foreach ($waitingIds as $ticketId) {
            $ticket = HelpTicket::query()->find($ticketId);
            if (! $ticket) {
                continue;
            }

            $outcome = $this->assignTicket($ticket);
            if (! $outcome['assigned']) {
                break;
            }

            $assignedIds[] = $ticket->id;
        }

        return [
            'assigned' => count($assignedIds),
            'ticket_ids' => $assignedIds,
        ];
    }

    /**
     * Memilih satu CS terbaik dari kandidat terkunci berdasarkan beban tiket aktif terkecil
     * dan urutan round-robin (tiket penugasan paling lama / belum pernah menerima).
     *
     * @param  Collection<int, HelpCsAgent>  $eligibleAgents
     */
    private function pickBalancedAgent(Collection $eligibleAgents): HelpCsAgent
    {
        $agentIds = $eligibleAgents->pluck('id')->all();

        $activeCounts = HelpTicket::query()
            ->selectRaw('assigned_cs_id, COUNT(*) as aggregate')
            ->whereIn('assigned_cs_id', $agentIds)
            ->whereIn('status', self::ACTIVE_TICKET_STATUSES)
            ->groupBy('assigned_cs_id')
            ->pluck('aggregate', 'assigned_cs_id');

        $lastAssignedTicketIds = HelpTicket::withTrashed()
            ->selectRaw('assigned_cs_id, MAX(id) as last_ticket_id')
            ->whereIn('assigned_cs_id', $agentIds)
            ->groupBy('assigned_cs_id')
            ->pluck('last_ticket_id', 'assigned_cs_id');

        return $eligibleAgents
            ->sort(function (HelpCsAgent $a, HelpCsAgent $b) use ($activeCounts, $lastAssignedTicketIds): int {
                $loadA = (int) ($activeCounts[$a->id] ?? 0);
                $loadB = (int) ($activeCounts[$b->id] ?? 0);
                if ($loadA !== $loadB) {
                    return $loadA <=> $loadB;
                }

                $lastA = (int) ($lastAssignedTicketIds[$a->id] ?? 0);
                $lastB = (int) ($lastAssignedTicketIds[$b->id] ?? 0);
                if ($lastA !== $lastB) {
                    return $lastA <=> $lastB;
                }

                return $a->id <=> $b->id;
            })
            ->first();
    }
}
