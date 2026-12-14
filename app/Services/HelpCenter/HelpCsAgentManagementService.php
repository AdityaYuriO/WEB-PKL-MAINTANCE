<?php

namespace App\Services\HelpCenter;

use App\Models\HelpCsAgent;
use App\Models\HelpTicket;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class HelpCsAgentManagementService
{
    private const ROLE_LABELS = [
        'hubin' => 'Hubin',
        'administrator' => 'Administrator',
        'guru' => 'Guru',
        'kaprog' => 'Kaprog',
        'persuratan' => 'Persuratan',
        'kepsek' => 'Kepala Sekolah',
        'psekolah' => 'Pengawas Sekolah',
        'pendamping' => 'Pendamping PKL',
        'cs' => 'Customer Service',
    ];

    private ?bool $usersHasStatusColumn = null;

    public function __construct(
        private readonly HelpTicketAssignmentService $assignmentService,
        private readonly CsTelegramVerificationService $verificationService
    ) {
    }

    /**
     * Mengambil daftar seluruh agen CS beserta identitas akun WebPKL, status Telegram, dan beban tiketnya.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function listManagedAgents(): Collection
    {
        return HelpCsAgent::query()
            ->with(['user:id,name,nip,email,role'.($this->hasUserStatusColumn() ? ',status' : '')])
            ->withCount([
                'tickets as active_tickets_count' => fn ($query) => $query->whereIn(
                    'status',
                    HelpTicketAssignmentService::ACTIVE_TICKET_STATUSES
                ),
                'tickets as total_tickets_count',
            ])
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(fn (HelpCsAgent $agent): array => $this->formatManagedAgent($agent))
            ->values();
    }

    /**
     * Mengambil daftar role yang terdaftar di tabel users dan memenuhi syarat sebagai CS.
     *
     * @return array<int, array{value: string, label: string, users_count: int}>
     */
    public function listRegisteredEligibleRoles(): array
    {
        $query = User::query()
            ->selectRaw('role, COUNT(*) as users_count')
            ->whereIn('role', HelpCsAgent::ALLOWED_WEB_ROLES);

        if ($this->hasUserStatusColumn()) {
            $query->where(function ($subQuery): void {
                $subQuery->whereNull('status')->orWhere('status', 'aktif');
            });
        }

        return $query
            ->groupBy('role')
            ->orderBy('role')
            ->get()
            ->map(function (User $row): array {
                $roleValue = (string) $row->role;

                return [
                    'value' => $roleValue,
                    'label' => self::ROLE_LABELS[$roleValue] ?? ucfirst($roleValue),
                    'users_count' => (int) ($row->users_count ?? 0),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Mencari akun pengguna WebPKL yang layak didaftarkan sebagai agen CS berdasarkan role, nama, NIP, atau email.
     * Role asli pengguna tidak pernah diubah.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function searchCandidateUsers(string $keyword = '', int $limit = 20, ?string $role = null): Collection
    {
        $cleanKeyword = trim($keyword);
        $cleanRole = $role !== null ? trim($role) : '';
        $boundedLimit = max(1, min($limit, 50));

        if ($cleanRole !== '' && ! in_array($cleanRole, HelpCsAgent::ALLOWED_WEB_ROLES, true)) {
            return collect();
        }

        $query = User::query()
            ->select(array_values(array_filter([
                'id',
                'name',
                'nip',
                'email',
                'role',
                $this->hasUserStatusColumn() ? 'status' : null,
            ])))
            ->whereIn('role', HelpCsAgent::ALLOWED_WEB_ROLES);

        if ($cleanRole !== '') {
            $query->where('role', $cleanRole);
        }

        if ($this->hasUserStatusColumn()) {
            $query->where(function ($subQuery): void {
                $subQuery->whereNull('status')->orWhere('status', 'aktif');
            });
        }

        if ($cleanKeyword !== '') {
            $escaped = addcslashes($cleanKeyword, '\\%_');
            $like = "%{$escaped}%";

            $query->where(function ($subQuery) use ($like): void {
                $subQuery
                    ->where('name', 'like', $like)
                    ->orWhere('nip', 'like', $like)
                    ->orWhere('email', 'like', $like);
            });
        }

        $users = $query
            ->orderBy('name')
            ->orderBy('id')
            ->limit($boundedLimit)
            ->get();

        $existingAgentsByUserId = HelpCsAgent::withTrashed()
            ->whereIn('user_id', $users->pluck('id')->all())
            ->get()
            ->keyBy('user_id');

        return $users->map(function (User $user) use ($existingAgentsByUserId): array {
            $agent = $existingAgentsByUserId->get($user->id);
            $registrationStatus = 'unregistered';
            if ($agent !== null) {
                $registrationStatus = (! $agent->trashed() && $agent->is_active) ? 'active' : 'inactive';
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'nip' => $user->nip,
                'email' => $user->email,
                'role' => $user->role,
                'registration_status' => $registrationStatus,
                'existing_agent' => $agent ? [
                    'id' => $agent->id,
                    'display_name' => $agent->name,
                    'is_active' => (bool) $agent->is_active && ! $agent->trashed(),
                ] : null,
            ];
        })->values();
    }

    /**
     * Mendaftarkan atau mengaktifkan ulang akun pengguna WebPKL sebagai agen CS aktif oleh Hubin.
     * Menjamin satu akun WebPKL hanya memiliki satu registrasi agen aktif dan role asli user tidak berubah.
     *
     * @return array{agent: HelpCsAgent, action: string}
     *
     * @throws InvalidArgumentException Jika pengguna tidak layak atau nama tampilan kosong.
     * @throws RuntimeException Jika pengguna sudah terdaftar sebagai agen CS aktif.
     */
    public function registerAgentByHubin(User $actor, User $targetUser, ?string $displayName = null): array
    {
        if (! HelpCsAgent::hasAllowedWebRole($targetUser)) {
            throw new InvalidArgumentException(
                'Akun pengguna yang dipilih tidak memenuhi syarat role atau status aktif untuk menjadi Customer Service.'
            );
        }

        $cleanName = Str::limit(trim((string) ($displayName ?: $targetUser->name)), 120, '');
        if (mb_strlen($cleanName, 'UTF-8') < 2) {
            throw new InvalidArgumentException('Nama tampilan agen CS minimal 2 karakter.');
        }

        return DB::transaction(function () use ($actor, $targetUser, $cleanName): array {
            $existing = HelpCsAgent::withTrashed()
                ->where('user_id', $targetUser->id)
                ->lockForUpdate()
                ->first();

            $now = now();

            if ($existing !== null) {
                if (! $existing->trashed() && $existing->is_active) {
                    throw new RuntimeException(
                        'Akun pengguna ini sudah terdaftar sebagai agen Customer Service aktif.',
                        409
                    );
                }

                if ($existing->trashed()) {
                    $existing->restore();
                }

                $existing->update([
                    'name' => $cleanName,
                    'is_active' => true,
                    'availability_status' => 'offline',
                    'verification_code' => null,
                    'verification_expires_at' => null,
                    'last_active_at' => $now,
                ]);

                $fresh = $this->loadAgentWithMetrics($existing->id);

                Log::info('Akses agen Customer Service diaktifkan kembali oleh Hubin.', [
                    'hubin_user_id' => $actor->id,
                    'target_user_id' => $targetUser->id,
                    'cs_agent_id' => $fresh->id,
                ]);

                return [
                    'agent' => $fresh,
                    'action' => 'reactivated',
                ];
            }

            $agent = HelpCsAgent::create([
                'user_id' => $targetUser->id,
                'name' => $cleanName,
                'is_active' => true,
                'availability_status' => 'offline',
                'last_active_at' => $now,
            ]);

            $fresh = $this->loadAgentWithMetrics($agent->id);

            Log::info('Agen Customer Service baru didaftarkan oleh Hubin.', [
                'hubin_user_id' => $actor->id,
                'target_user_id' => $targetUser->id,
                'cs_agent_id' => $fresh->id,
            ]);

            return [
                'agent' => $fresh,
                'action' => 'created',
            ];
        });
    }

    /**
     * Memperbarui nama tampilan dan/atau status aktif agen CS oleh Hubin.
     * Bila agen dinonaktifkan, seluruh tiket aktifnya langsung dialihkan aman dengan mempertahankan histori pesan.
     *
     * @param  array{display_name?: string, is_active?: bool}  $attributes
     * @return array{agent: HelpCsAgent, deactivated: bool, reassignment: array<string, mixed>|null}
     */
    public function updateAgentByHubin(User $actor, HelpCsAgent $agent, array $attributes): array
    {
        $outcome = DB::transaction(function () use ($actor, $agent, $attributes): array {
            $locked = HelpCsAgent::query()
                ->whereKey($agent->id)
                ->lockForUpdate()
                ->first();

            if (! $locked) {
                throw new RuntimeException('Agen Customer Service tidak ditemukan.', 404);
            }

            $updates = [];
            $now = now();

            if (array_key_exists('display_name', $attributes)) {
                $cleanName = Str::limit(trim((string) $attributes['display_name']), 120, '');
                if (mb_strlen($cleanName, 'UTF-8') < 2) {
                    throw new InvalidArgumentException('Nama tampilan agen CS minimal 2 karakter.');
                }
                $updates['name'] = $cleanName;
            }

            $deactivatedNow = false;
            if (array_key_exists('is_active', $attributes)) {
                $nextActive = (bool) $attributes['is_active'];
                if ($nextActive && $locked->user_id !== null) {
                    $linkedUser = User::query()->find($locked->user_id);
                    if (! HelpCsAgent::hasAllowedWebRole($linkedUser)) {
                        throw new InvalidArgumentException(
                            'Akun WebPKL agen ini tidak aktif atau tidak berhak diaktifkan sebagai Customer Service.'
                        );
                    }
                }

                if ($locked->is_active && ! $nextActive) {
                    $deactivatedNow = true;
                    $updates['availability_status'] = 'offline';
                    $updates['verification_code'] = null;
                    $updates['verification_expires_at'] = null;
                }

                $updates['is_active'] = $nextActive;
            }

            if ($updates !== []) {
                $updates['last_active_at'] = $now;
                $locked->update($updates);

                Log::info('Data agen Customer Service diperbarui oleh Hubin.', [
                    'hubin_user_id' => $actor->id,
                    'cs_agent_id' => $locked->id,
                    'deactivated' => $deactivatedNow,
                ]);
            }

            return [
                'agent' => $locked->fresh(),
                'deactivated' => $deactivatedNow,
            ];
        });

        $reassignment = null;
        if ($outcome['deactivated']) {
            $reassignment = $this->assignmentService->reassignTicketsFromUnavailableAgent(
                $outcome['agent'],
                'Agen dinonaktifkan oleh Hubin',
                $actor->id
            );
        }

        return [
            'agent' => $this->loadAgentWithMetrics($outcome['agent']->id),
            'deactivated' => $outcome['deactivated'],
            'reassignment' => $reassignment,
        ];
    }

    /**
     * Memutuskan koneksi Telegram milik seorang agen CS secara eksplisit atas permintaan Hubin.
     */
    public function disconnectAgentTelegramByHubin(User $actor, HelpCsAgent $agent): HelpCsAgent
    {
        $disconnected = $this->verificationService->disconnectTelegramForAgent($agent, 'hubin_user_'.$actor->id);

        return $this->loadAgentWithMetrics($disconnected->id);
    }

    /**
     * Menyusun ringkasan tiket lintas seluruh agen dan antrean menunggu CS (khusus Hubin).
     *
     * @return array<string, mixed>
     */
    public function buildCrossAgentSummary(): array
    {
        $statusCounts = HelpTicket::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $waitingCount = (int) ($statusCounts->get('open', 0) + $statusCounts->get('waiting_cs', 0));
        $inProgressCount = (int) $statusCounts->get('in_progress', 0);
        $waitingStudentCount = (int) ($statusCounts->get('waiting_student', 0));
        $resolvedCount = (int) $statusCounts->get('resolved', 0);
        $closedCount = (int) $statusCounts->get('closed', 0);

        $unassignedActive = HelpTicket::query()
            ->whereNull('assigned_cs_id')
            ->whereIn('status', HelpTicketAssignmentService::ACTIVE_TICKET_STATUSES)
            ->count();

        $agents = $this->listManagedAgents();

        return [
            'tickets' => [
                'total' => $waitingCount + $inProgressCount + $waitingStudentCount + $resolvedCount + $closedCount,
                'active' => $waitingCount + $inProgressCount + $waitingStudentCount,
                'unassigned_active' => $unassignedActive,
                'waiting_cs' => $waitingCount,
                'in_progress' => $inProgressCount,
                'waiting_student' => $waitingStudentCount,
                'resolved' => $resolvedCount,
                'closed' => $closedCount,
            ],
            'agents_summary' => [
                'total' => $agents->count(),
                'active' => $agents->where('is_active', true)->count(),
                'inactive' => $agents->where('is_active', false)->count(),
                'online' => $agents->where('is_active', true)->where('availability_status', 'online')->count(),
                'busy' => $agents->where('is_active', true)->where('availability_status', 'busy')->count(),
                'offline' => $agents->where('is_active', true)->where('availability_status', 'offline')->count(),
                'telegram_connected' => $agents->where('telegram_connected', true)->count(),
            ],
            'agents' => $agents,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatManagedAgent(HelpCsAgent $agent): array
    {
        $telegramConnected = $agent->telegram_verified_at !== null && filled($agent->telegram_chat_id);

        return [
            'id' => $agent->id,
            'user_id' => $agent->user_id,
            'display_name' => $agent->name,
            'name' => $agent->name,
            'is_active' => (bool) $agent->is_active,
            'availability_status' => $agent->availability_status,
            'telegram_connected' => $telegramConnected,
            'telegram_username' => $agent->telegram_username ? '@'.ltrim($agent->telegram_username, '@') : null,
            'telegram_verified_at' => $agent->telegram_verified_at?->toIso8601String(),
            'last_active_at' => $agent->last_active_at?->toIso8601String(),
            'active_tickets_count' => (int) ($agent->active_tickets_count ?? 0),
            'total_tickets_count' => (int) ($agent->total_tickets_count ?? 0),
            'is_eligible_for_assignment' => $this->assignmentService->isAgentEligible($agent),
            'user' => $agent->user ? [
                'id' => $agent->user->id,
                'name' => $agent->user->name,
                'nip' => $agent->user->nip,
                'email' => $agent->user->email,
                'role' => $agent->user->role,
                'status' => $agent->user->getAttribute('status'),
            ] : null,
        ];
    }

    private function loadAgentWithMetrics(int $agentId): HelpCsAgent
    {
        return HelpCsAgent::query()
            ->with(['user:id,name,nip,email,role'.($this->hasUserStatusColumn() ? ',status' : '')])
            ->withCount([
                'tickets as active_tickets_count' => fn ($query) => $query->whereIn(
                    'status',
                    HelpTicketAssignmentService::ACTIVE_TICKET_STATUSES
                ),
                'tickets as total_tickets_count',
            ])
            ->findOrFail($agentId);
    }

    private function hasUserStatusColumn(): bool
    {
        if ($this->usersHasStatusColumn === null) {
            $this->usersHasStatusColumn = Schema::hasColumn('users', 'status');
        }

        return $this->usersHasStatusColumn;
    }
}
