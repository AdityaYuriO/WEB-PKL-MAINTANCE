<?php

namespace App\Services;

use App\Jobs\ProcessAlumniPrivacyCleanupChunkJob;
use App\Models\AlumniPrivacyCleanupBatch;
use App\Models\AlumniPrivacyCleanupBatchItem;
use App\Models\AlumniPrivacyCleanupLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class AlumniPrivacyCleanupService
{
    public const ANONYMIZED_NAME = 'Alumni';

    public const CHUNK_SIZE = 1;

    /**
     * Cache pengecekan Schema::hasTable/hasColumn per instance request/job
     * agar tidak menembak information_schema puluhan kali per alumni.
     *
     * @var array<string, bool>|null
     */
    private ?array $schemaFlags = null;

    /**
     * @return array<string, bool>
     */
    private function schemaFlags(): array
    {
        if ($this->schemaFlags !== null) {
            return $this->schemaFlags;
        }

        $hasHelpTickets = Schema::hasTable('help_tickets');
        $hasHelpMessages = Schema::hasTable('help_messages');
        $hasRegUsages = Schema::hasTable('student_registration_usages');

        $this->schemaFlags = [
            'users_updated_at' => Schema::hasColumn('users', 'updated_at'),
            'data_pribadis' => Schema::hasTable('data_pribadis'),
            'data_pribadi_persuratans' => Schema::hasTable('data_pribadi_persuratans'),
            'help_tickets' => $hasHelpTickets,
            'help_tickets_student_name' => $hasHelpTickets && Schema::hasColumn('help_tickets', 'student_name'),
            'help_tickets_student_email' => $hasHelpTickets && Schema::hasColumn('help_tickets', 'student_email'),
            'help_messages' => $hasHelpMessages,
            'help_messages_sender_name' => $hasHelpMessages && Schema::hasColumn('help_messages', 'sender_name'),
            'password_reset_tokens' => Schema::hasTable('password_reset_tokens'),
            'student_registration_usages' => $hasRegUsages,
            'student_registration_usages_ip' => $hasRegUsages && Schema::hasColumn('student_registration_usages', 'ip_address'),
            'cleanup_logs' => Schema::hasTable('alumni_privacy_cleanup_logs'),
            'cleanup_batches' => Schema::hasTable('alumni_privacy_cleanup_batches'),
        ];

        return $this->schemaFlags;
    }

    /**
     * Daftar kategori data pribadi yang dibersihkan (dipakai modal konfirmasi & audit log).
     *
     * @var array<string, array{label: string, detail: string}>
     */
    public const CLEANUP_CATEGORIES = [
        'identitas_dan_kontak_siswa' => [
            'label' => 'Identitas & Kontak Siswa',
            'detail' => 'Baris data_pribadis & data_pribadi_persuratans (alamat, no. HP, jenis kelamin, agama, tempat/tgl lahir, email), serta users.email (NULL), users.profile_photo (file & kolom dihapus), dan users.name dianonimkan menjadi "Alumni".',
        ],
        'data_orang_tua_wali' => [
            'label' => 'Data Orang Tua / Wali',
            'detail' => 'Seluruh kolom ayah/ibu/wali pada data_pribadis (nama, NIK, tempat/tgl lahir, pekerjaan, ttd_ortu, ttd_ortu_nama, email_ortu, no_tlp). Akun terpisah role orangtua tidak dihapus.',
        ],
        'kontak_tiket_bantuan' => [
            'label' => 'Identitas Kontak Tiket Bantuan',
            'detail' => 'help_tickets.student_name menjadi "Alumni", student_email menjadi NULL, dan help_messages.sender_name (pesan siswa) menjadi "Alumni". Riwayat pesan CS tetap utuh.',
        ],
        'token_reset_dan_ip_daftar' => [
            'label' => 'Token Pemulihan & IP Pendaftaran',
            'detail' => 'Menghapus token reset password/OTP lama milik alumni di password_reset_tokens dan mengosongkan student_registration_usages.ip_address menjadi NULL.',
        ],
    ];

    /**
     * Daftar data yang wajib dipertahankan.
     *
     * @var array<int, string>
     */
    public const RETAINED_DATA_ITEMS = [
        'Akun login alumni (users.id, NIS/NIP, password hash, role siswa, status alumni, tahun lulus, kelas, konsentrasi keahlian, tahun ajaran, relasi IDUKA & pembimbing).',
        'Riwayat PKL dan akademik (pengajuan_pkl, pengajuan_usulans, usulan_idukas, cetak_usulans, history_pkl, pindah_pkl, riwayat_kelas, penilaian, nilai_akhir, surat_balasan_histories).',
        'Riwayat presensi & jurnal PKL (absensi, absensi_pending, dinas_pending, izin_pending, jurnals).',
        'Data akun milik role lain (guru, IDUKA, orangtua, hubin, administrator, dan lainnya).',
        'Konfigurasi keamanan akun yang sudah terdaftar (2FA / Google Authenticator & Passkey).',
    ];

    public function usesSyncQueue(): bool
    {
        return (string) config('queue.default', 'sync') === 'sync';
    }

    /**
     * @return array<string, mixed>
     */
    public function getSummaryStats(): array
    {
        $totalAlumni = User::query()
            ->where('role', 'siswa')
            ->where('status', 'alumni')
            ->count();

        $cleanedAlumni = 0;
        if ($this->schemaFlags()['cleanup_logs']) {
            $cleanedAlumni = DB::table('users')
                ->where('users.role', 'siswa')
                ->where('users.status', 'alumni')
                ->whereExists(function ($query): void {
                    $query->select(DB::raw(1))
                        ->from('alumni_privacy_cleanup_logs')
                        ->whereColumn('alumni_privacy_cleanup_logs.user_id', 'users.id');
                })
                ->count();
        }

        return [
            'total' => $totalAlumni,
            'cleaned' => $cleanedAlumni,
            'available' => max(0, $totalAlumni - $cleanedAlumni),
        ];
    }

    /**
     * @param  array{search?: string, status?: string}  $filters
     */
    public function buildAlumniQuery(array $filters): Builder
    {
        $query = User::query()
            ->select([
                'users.id',
                'users.nip',
                'users.tahun_lulus',
                'users.email',
                'users.profile_photo',
                'users.name',
                'users.status',
                'users.role',
            ])
            ->where('users.role', 'siswa')
            ->where('users.status', 'alumni');

        if ($this->schemaFlags()['cleanup_logs']) {
            $query->leftJoin('alumni_privacy_cleanup_logs as apcl', 'apcl.user_id', '=', 'users.id')
                ->addSelect([
                    'apcl.cleaned_at as privacy_cleaned_at',
                    'apcl.actor_role as privacy_cleaned_by_role',
                ]);

            $status = strtolower(trim((string) ($filters['status'] ?? '')));
            if ($status === 'cleaned') {
                $query->whereNotNull('apcl.id');
            } elseif ($status === 'available') {
                $query->whereNull('apcl.id');
            }
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where('users.nip', 'like', $like);
        }

        return $query->orderByRaw('CASE WHEN users.nip IS NULL THEN 1 ELSE 0 END')
            ->orderBy('users.nip')
            ->orderBy('users.id');
    }

    public function getActiveBatch(): ?AlumniPrivacyCleanupBatch
    {
        if (! $this->schemaFlags()['cleanup_batches']) {
            return null;
        }

        return AlumniPrivacyCleanupBatch::query()
            ->whereIn('status', [
                AlumniPrivacyCleanupBatch::STATUS_QUEUED,
                AlumniPrivacyCleanupBatch::STATUS_PROCESSING,
            ])
            ->latest('id')
            ->first();
    }

    public function getLatestBatch(): ?AlumniPrivacyCleanupBatch
    {
        if (! $this->schemaFlags()['cleanup_batches']) {
            return null;
        }

        return AlumniPrivacyCleanupBatch::query()
            ->latest('id')
            ->first();
    }

    /**
     * Memulai penghapusan data pribadi satu akun alumni.
     */
    public function startSingleCleanup(User $actor, int $targetUserId): array
    {
        $lock = Cache::lock('alumni-privacy-cleanup-create', 15);
        if (! $lock->get()) {
            throw new RuntimeException('Sedang memproses permintaan penghapusan lain. Silakan coba beberapa detik lagi.');
        }

        try {
            $active = $this->getActiveBatch();
            if ($active !== null) {
                throw new RuntimeException('Masih ada proses penghapusan massal yang sedang berjalan. Tunggu hingga selesai.');
            }

            $target = User::query()
                ->whereKey($targetUserId)
                ->where('role', 'siswa')
                ->where('status', 'alumni')
                ->first();

            if (! $target instanceof User) {
                throw new RuntimeException('Akun alumni tidak ditemukan atau bukan siswa berstatus alumni.');
            }

            $alreadyCleaned = AlumniPrivacyCleanupLog::query()
                ->where('user_id', $target->id)
                ->exists() && ! $this->hasRemainingTargetPersonalData($target);

            if ($alreadyCleaned) {
                throw new RuntimeException('Data pribadi alumni ini sudah dibersihkan sebelumnya.');
            }

            $batch = DB::transaction(function () use ($actor, $target): AlumniPrivacyCleanupBatch {
                $batch = AlumniPrivacyCleanupBatch::query()->create([
                    'initiated_by' => (int) $actor->id,
                    'actor_role' => (string) $actor->role,
                    'scope' => 'single',
                    'status' => AlumniPrivacyCleanupBatch::STATUS_QUEUED,
                    'total_target' => 1,
                    'cleaned_categories' => array_keys(self::CLEANUP_CATEGORIES),
                ]);

                AlumniPrivacyCleanupBatchItem::query()->create([
                    'batch_id' => $batch->id,
                    'user_id' => (int) $target->id,
                    'user_nip' => $target->nip !== null ? (string) $target->nip : null,
                    'status' => AlumniPrivacyCleanupBatchItem::STATUS_PENDING,
                ]);

                return $batch;
            });

            $lastProcessed = null;
            if ($this->usesSyncQueue()) {
                $chunkResult = $this->processChunk($batch->id, 1);
                $lastProcessed = $chunkResult['last_item'];
            } else {
                ProcessAlumniPrivacyCleanupChunkJob::dispatch($batch->id, 1);
            }

            return [
                'batch' => $batch->fresh() ?? $batch,
                'last_item' => $lastProcessed,
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Memulai batch penghapusan massal seluruh alumni yang belum dibersihkan.
     *
     * @return array{batch: AlumniPrivacyCleanupBatch|null, already_active: bool}
     */
    public function startBulkCleanup(User $actor): array
    {
        $lock = Cache::lock('alumni-privacy-cleanup-create', 15);
        if (! $lock->get()) {
            $active = $this->getActiveBatch();

            return ['batch' => $active, 'already_active' => true];
        }

        try {
            $active = $this->getActiveBatch();
            if ($active !== null) {
                return ['batch' => $active, 'already_active' => true];
            }

            $targets = User::query()
                ->select(['users.id', 'users.nip'])
                ->where('users.role', 'siswa')
                ->where('users.status', 'alumni')
                ->whereNotExists(function ($query): void {
                    $query->select(DB::raw(1))
                        ->from('alumni_privacy_cleanup_logs')
                        ->whereColumn('alumni_privacy_cleanup_logs.user_id', 'users.id');
                })
                ->orderBy('users.id')
                ->get();

            if ($targets->isEmpty()) {
                throw new RuntimeException('Seluruh akun alumni sudah dibersihkan atau tidak ada target yang tersisa.');
            }

            $batch = DB::transaction(function () use ($actor, $targets): AlumniPrivacyCleanupBatch {
                $batch = AlumniPrivacyCleanupBatch::query()->create([
                    'initiated_by' => (int) $actor->id,
                    'actor_role' => (string) $actor->role,
                    'scope' => 'bulk',
                    'status' => AlumniPrivacyCleanupBatch::STATUS_QUEUED,
                    'total_target' => $targets->count(),
                    'cleaned_categories' => array_keys(self::CLEANUP_CATEGORIES),
                ]);

                $now = now();
                $rows = [];
                foreach ($targets as $target) {
                    $rows[] = [
                        'batch_id' => $batch->id,
                        'user_id' => (int) $target->id,
                        'user_nip' => $target->nip !== null ? (string) $target->nip : null,
                        'status' => AlumniPrivacyCleanupBatchItem::STATUS_PENDING,
                        'attempts' => 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    if (count($rows) >= 200) {
                        AlumniPrivacyCleanupBatchItem::query()->insert($rows);
                        $rows = [];
                    }
                }

                if ($rows !== []) {
                    AlumniPrivacyCleanupBatchItem::query()->insert($rows);
                }

                return $batch;
            });

            if (! $this->usesSyncQueue()) {
                ProcessAlumniPrivacyCleanupChunkJob::dispatch($batch->id, self::CHUNK_SIZE);
            }

            return ['batch' => $batch, 'already_active' => false];
        } finally {
            $lock->release();
        }
    }

    /**
     * Mengulang hanya item yang berstatus gagal tanpa memproses ulang akun yang sudah berhasil/dilewati.
     */
    public function retryFailedItems(AlumniPrivacyCleanupBatch $batch): AlumniPrivacyCleanupBatch
    {
        $lock = Cache::lock('alumni-privacy-cleanup-create', 15);
        if (! $lock->get()) {
            throw new RuntimeException('Sedang memproses permintaan lain. Silakan coba beberapa saat lagi.');
        }

        try {
            $activeOther = AlumniPrivacyCleanupBatch::query()
                ->where('id', '!=', $batch->id)
                ->whereIn('status', [
                    AlumniPrivacyCleanupBatch::STATUS_QUEUED,
                    AlumniPrivacyCleanupBatch::STATUS_PROCESSING,
                ])
                ->exists();

            if ($activeOther) {
                throw new RuntimeException('Masih ada batch penghapusan lain yang sedang aktif.');
            }

            $updated = DB::transaction(function () use ($batch): int {
                $lockedBatch = AlumniPrivacyCleanupBatch::query()->whereKey($batch->id)->lockForUpdate()->first();
                if (! $lockedBatch instanceof AlumniPrivacyCleanupBatch) {
                    return 0;
                }

                $count = AlumniPrivacyCleanupBatchItem::query()
                    ->where('batch_id', $lockedBatch->id)
                    ->where('status', AlumniPrivacyCleanupBatchItem::STATUS_FAILED)
                    ->update([
                        'status' => AlumniPrivacyCleanupBatchItem::STATUS_PENDING,
                        'error_message' => null,
                        'processed_at' => null,
                        'updated_at' => now(),
                    ]);

                if ($count > 0) {
                    $this->recalculateBatchCounters($lockedBatch, true);
                }

                return $count;
            });

            if ($updated === 0) {
                throw new RuntimeException('Tidak ada item gagal yang dapat dilanjutkan pada batch ini.');
            }

            if (! $this->usesSyncQueue()) {
                ProcessAlumniPrivacyCleanupChunkJob::dispatch($batch->id, self::CHUNK_SIZE);
            }

            return $batch->fresh() ?? $batch;
        } finally {
            $lock->release();
        }
    }

    /**
     * Memproses item pada batch secara berurutan (default 1 alumni per langkah) menggunakan lock agar aman dari eksekusi ganda.
     *
     * @return array{processed_in_chunk: int, has_more: bool, locked: bool, batch: AlumniPrivacyCleanupBatch|null, last_item: array<string, mixed>|null, processed_items: array<int, array<string, mixed>>}
     */
    public function processChunk(int $batchId, int $chunkSize = self::CHUNK_SIZE): array
    {
        return $this->processSequentialSlice($batchId, $chunkSize, 0.0);
    }

    /**
     * Menjalankan penghapusan alumni SATU PER SATU secara berurutan (transaksi terpisah per alumni,
     * progress disimpan setelah setiap alumni selesai) dalam satu slice waktu atau satu Job Queue
     * untuk menghindari overhead HTTP request / dispatch Job per alumni.
     *
     * @return array{processed_in_chunk: int, has_more: bool, locked: bool, batch: AlumniPrivacyCleanupBatch|null, last_item: array<string, mixed>|null, processed_items: array<int, array<string, mixed>>}
     */
    public function processSequentialSlice(int $batchId, int $maxItems = 1, float $maxSeconds = 0.0): array
    {
        $maxItems = max(1, min(5000, $maxItems));
        $maxSeconds = max(0.0, min(55.0, $maxSeconds));
        $lock = Cache::lock('alumni-privacy-cleanup-batch-'.$batchId, 120);

        if (! $lock->get()) {
            return [
                'processed_in_chunk' => 0,
                'has_more' => true,
                'locked' => true,
                'batch' => AlumniPrivacyCleanupBatch::query()->find($batchId),
                'last_item' => null,
                'processed_items' => [],
            ];
        }

        try {
            $batch = AlumniPrivacyCleanupBatch::query()->find($batchId);
            if (! $batch instanceof AlumniPrivacyCleanupBatch) {
                return [
                    'processed_in_chunk' => 0,
                    'has_more' => false,
                    'locked' => false,
                    'batch' => null,
                    'last_item' => null,
                    'processed_items' => [],
                ];
            }

            if ($batch->started_at === null || $batch->status !== AlumniPrivacyCleanupBatch::STATUS_PROCESSING) {
                $batch->started_at = $batch->started_at ?? now();
                $batch->status = AlumniPrivacyCleanupBatch::STATUS_PROCESSING;
                $batch->save();
            }

            // Pastikan schema flags dihangatkan satu kali sebelum loop
            $this->schemaFlags();

            $startedAt = microtime(true);
            $processedInChunk = 0;
            $processedItems = [];
            $lastProcessedItem = null;
            $runningSeq = (int) $batch->processed_count;
            $totalTarget = (int) $batch->total_target;
            $cursorId = 0;
            $exhausted = false;

            while ($processedInChunk < $maxItems) {
                if ($maxSeconds > 0.0 && $processedInChunk > 0 && (microtime(true) - $startedAt) >= $maxSeconds) {
                    break;
                }

                // Ambil beberapa ID pending berikutnya saja (bukan memproses batch transaksi)
                $fetchLimit = min(max(1, $maxItems - $processedInChunk), 25);
                $pendingIds = AlumniPrivacyCleanupBatchItem::query()
                    ->where('batch_id', $batch->id)
                    ->where('status', AlumniPrivacyCleanupBatchItem::STATUS_PENDING)
                    ->where('id', '>', $cursorId)
                    ->orderBy('id')
                    ->limit($fetchLimit)
                    ->pluck('id');

                if ($pendingIds->isEmpty()) {
                    $exhausted = true;
                    break;
                }

                foreach ($pendingIds as $itemId) {
                    $itemIdInt = (int) $itemId;
                    $cursorId = $itemIdInt;

                    // Transaksi & commit progress dilakukan independen untuk 1 alumni ini saja
                    $itemResult = $this->processSingleBatchItem($batch, $itemIdInt);
                    $processedInChunk++;

                    if ($itemResult !== null) {
                        $runningSeq++;
                        $itemResult['sequence_no'] = min($totalTarget, $runningSeq);
                        $itemResult['total_target'] = $totalTarget;
                        $processedItems[] = $itemResult;
                        $lastProcessedItem = $itemResult;
                    }

                    if ($processedInChunk >= $maxItems) {
                        break 2;
                    }
                    if ($maxSeconds > 0.0 && (microtime(true) - $startedAt) >= $maxSeconds) {
                        break 2;
                    }
                }
            }

            $hasMore = $exhausted
                ? false
                : AlumniPrivacyCleanupBatchItem::query()
                    ->where('batch_id', $batch->id)
                    ->where('status', AlumniPrivacyCleanupBatchItem::STATUS_PENDING)
                    ->exists();

            if (! $hasMore) {
                $freshBatch = DB::transaction(function () use ($batch): AlumniPrivacyCleanupBatch {
                    $lockedBatch = AlumniPrivacyCleanupBatch::query()->whereKey($batch->id)->lockForUpdate()->firstOrFail();
                    $this->recalculateBatchCounters($lockedBatch, false);

                    return $lockedBatch;
                });

                Log::info('Alumni personal data cleanup batch finished.', [
                    'batch_id' => (int) $freshBatch->id,
                    'initiated_by' => $freshBatch->initiated_by,
                    'actor_role' => $freshBatch->actor_role,
                    'scope' => $freshBatch->scope,
                    'status' => $freshBatch->status,
                    'total_target' => (int) $freshBatch->total_target,
                    'succeeded_count' => (int) $freshBatch->succeeded_count,
                    'failed_count' => (int) $freshBatch->failed_count,
                    'skipped_count' => (int) $freshBatch->skipped_count,
                    'categories' => $freshBatch->cleaned_categories,
                ]);
            } else {
                // Counter sudah diinkremen atomik per alumni — cukup baca ulang row batch (1 query PK)
                $freshBatch = AlumniPrivacyCleanupBatch::query()->find($batch->id);
            }

            return [
                'processed_in_chunk' => $processedInChunk,
                'has_more' => $hasMore,
                'locked' => false,
                'batch' => $freshBatch,
                'last_item' => $lastProcessedItem,
                'processed_items' => $processedItems,
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Memformat status batch, progres per alumni, log langkah nyata (tanpa PII), dan daftar item gagal.
     *
     * @param  array<string, mixed>|null  $justProcessedItem
     * @param  array<int, array<string, mixed>>  $processedItems
     * @return array<string, mixed>
     */
    public function serializeBatch(
        AlumniPrivacyCleanupBatch $batch,
        ?array $justProcessedItem = null,
        array $processedItems = []
    ): array {
        $failedItems = [];
        if ((int) $batch->failed_count > 0) {
            $failedItems = AlumniPrivacyCleanupBatchItem::query()
                ->where('batch_id', $batch->id)
                ->where('status', AlumniPrivacyCleanupBatchItem::STATUS_FAILED)
                ->orderBy('id')
                ->limit(100)
                ->get(['user_id', 'user_nip', 'attempts', 'error_message', 'processed_at'])
                ->map(static fn (AlumniPrivacyCleanupBatchItem $item): array => [
                    'user_id' => (int) $item->user_id,
                    'nip' => (string) ($item->user_nip ?: ('#'.$item->user_id)),
                    'attempts' => (int) $item->attempts,
                    'error' => (string) ($item->error_message ?: 'Terjadi kesalahan saat membersihkan akun ini.'),
                    'processed_at' => $item->processed_at?->format('d M Y H:i:s'),
                ])
                ->all();
        }

        // Hitung sisa dari penghitung atomik batch tanpa full-scan COUNT(*) per request
        $pendingCount = $batch->isActive()
            ? max(0, (int) $batch->total_target - (int) $batch->processed_count)
            : 0;

        $currentItem = null;
        if ($batch->isActive() && $pendingCount > 0) {
            $nextPending = AlumniPrivacyCleanupBatchItem::query()
                ->where('batch_id', $batch->id)
                ->where('status', AlumniPrivacyCleanupBatchItem::STATUS_PENDING)
                ->orderBy('id')
                ->first(['id', 'user_id', 'user_nip']);

            if ($nextPending instanceof AlumniPrivacyCleanupBatchItem) {
                $pendingName = DB::table('users')
                    ->where('id', $nextPending->user_id)
                    ->where('role', 'siswa')
                    ->where('status', 'alumni')
                    ->value('name');

                $nipLabel = (string) ($nextPending->user_nip ?: ('#'.$nextPending->user_id));
                $displayName = is_string($pendingName) && trim($pendingName) !== '' && trim($pendingName) !== self::ANONYMIZED_NAME
                    ? trim($pendingName)
                    : ('Alumni (NIS/NIP: '.$nipLabel.')');

                $currentItem = [
                    'item_id' => (int) $nextPending->id,
                    'user_id' => (int) $nextPending->user_id,
                    'nip' => $nipLabel,
                    'display_name' => $displayName,
                    'sequence_no' => min((int) $batch->total_target, (int) $batch->processed_count + 1),
                    'total_target' => (int) $batch->total_target,
                ];
            }
        }

        // Hindari query recentRows jika slice ini sudah membawa item terbaru langsung dari transaksi
        $recentItems = [];
        if ($processedItems === [] && $justProcessedItem === null) {
            $recentRows = AlumniPrivacyCleanupBatchItem::query()
                ->where('batch_id', $batch->id)
                ->whereIn('status', [
                    AlumniPrivacyCleanupBatchItem::STATUS_SUCCEEDED,
                    AlumniPrivacyCleanupBatchItem::STATUS_FAILED,
                    AlumniPrivacyCleanupBatchItem::STATUS_SKIPPED,
                ])
                ->orderByDesc('processed_at')
                ->orderByDesc('id')
                ->limit(6)
                ->get(['id', 'user_id', 'user_nip', 'status', 'summary', 'error_message', 'processed_at'])
                ->reverse()
                ->values();

            $recentItems = $recentRows->map(static function (AlumniPrivacyCleanupBatchItem $item): array {
                $nipLabel = (string) ($item->user_nip ?: ('#'.$item->user_id));
                $summary = is_array($item->summary) ? $item->summary : [];
                $steps = isset($summary['steps']) && is_array($summary['steps']) ? array_values($summary['steps']) : [];

                return [
                    'item_id' => (int) $item->id,
                    'user_id' => (int) $item->user_id,
                    'nip' => $nipLabel,
                    'display_name' => 'Alumni (NIS/NIP: '.$nipLabel.')',
                    'status' => (string) $item->status,
                    'error' => $item->error_message ? (string) $item->error_message : null,
                    'processed_at' => $item->processed_at?->format('H:i:s'),
                    'steps' => $steps,
                ];
            })->all();
        }

        $lastProcessedItem = $justProcessedItem;
        if ($lastProcessedItem === null && $processedItems !== []) {
            $lastProcessedItem = $processedItems[count($processedItems) - 1];
        } elseif ($lastProcessedItem === null && $recentItems !== []) {
            $lastProcessedItem = $recentItems[count($recentItems) - 1];
            $lastProcessedItem['sequence_no'] = (int) $batch->processed_count;
            $lastProcessedItem['total_target'] = (int) $batch->total_target;
        }

        return [
            'id' => (int) $batch->id,
            'scope' => (string) $batch->scope,
            'status' => (string) $batch->status,
            'is_active' => $batch->isActive(),
            'execution_mode' => $this->usesSyncQueue() ? 'chunked_sync' : 'queue',
            'total_target' => (int) $batch->total_target,
            'processed_count' => (int) $batch->processed_count,
            'succeeded_count' => (int) $batch->succeeded_count,
            'failed_count' => (int) $batch->failed_count,
            'skipped_count' => (int) $batch->skipped_count,
            'pending_count' => $pendingCount,
            'remaining_count' => $pendingCount,
            'percent' => $batch->progressPercent(),
            'cleaned_categories' => array_values((array) ($batch->cleaned_categories ?? [])),
            'last_error_summary' => $batch->last_error_summary,
            'started_at' => $batch->started_at?->format('d M Y H:i:s'),
            'finished_at' => $batch->finished_at?->format('d M Y H:i:s'),
            'current_item' => $currentItem,
            'last_processed_item' => $lastProcessedItem,
            'processed_items' => $processedItems,
            'recent_items' => $recentItems,
            'failed_items' => $failedItems,
            'stats' => $this->getSummaryStats(),
        ];
    }

    /**
     * Memeriksa apakah masih ada data pribadi target pada akun alumni (tanpa mengembalikan isinya).
     * Seluruh flag skema di-cache dan tabel relasi diverifikasi dalam satu query SELECT tunggal.
     */
    public function hasRemainingTargetPersonalData(User $user): bool
    {
        return $this->hasRemainingTargetPersonalDataById((int) $user->id, $user);
    }

    private function hasRemainingTargetPersonalDataById(int $userId, ?object $userSnapshot = null): bool
    {
        $flags = $this->schemaFlags();

        if ($userSnapshot === null) {
            $userSnapshot = DB::table('users')
                ->where('id', $userId)
                ->first(['name', 'email', 'profile_photo']);
        }

        if ($userSnapshot === null) {
            return false;
        }

        if ($userSnapshot->email !== null && $userSnapshot->email !== '') {
            return true;
        }

        if ($userSnapshot->profile_photo !== null && $userSnapshot->profile_photo !== '') {
            return true;
        }

        if ((string) $userSnapshot->name !== self::ANONYMIZED_NAME) {
            return true;
        }

        $selectParts = [];
        $bindings = [];

        if ($flags['data_pribadis']) {
            $selectParts[] = 'EXISTS (SELECT 1 FROM data_pribadis WHERE user_id = ?) AS has_dp';
            $bindings[] = $userId;
        }
        if ($flags['data_pribadi_persuratans']) {
            $selectParts[] = 'EXISTS (SELECT 1 FROM data_pribadi_persuratans WHERE user_id = ?) AS has_dpp';
            $bindings[] = $userId;
        }
        if ($flags['help_tickets'] && $flags['help_tickets_student_email']) {
            if ($flags['help_tickets_student_name']) {
                $selectParts[] = 'EXISTS (SELECT 1 FROM help_tickets WHERE student_id = ? AND (student_email IS NOT NULL OR (student_name IS NOT NULL AND student_name != ?))) AS has_ht';
                $bindings[] = $userId;
                $bindings[] = self::ANONYMIZED_NAME;
            } else {
                $selectParts[] = 'EXISTS (SELECT 1 FROM help_tickets WHERE student_id = ? AND student_email IS NOT NULL) AS has_ht';
                $bindings[] = $userId;
            }
        }
        if ($flags['student_registration_usages'] && $flags['student_registration_usages_ip']) {
            $selectParts[] = 'EXISTS (SELECT 1 FROM student_registration_usages WHERE user_id = ? AND ip_address IS NOT NULL) AS has_sru';
            $bindings[] = $userId;
        }

        if ($selectParts === []) {
            return false;
        }

        $row = DB::selectOne('SELECT '.implode(', ', $selectParts), $bindings);
        if ($row === null) {
            return false;
        }

        foreach ((array) $row as $val) {
            if ((int) $val > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function processSingleBatchItem(AlumniPrivacyCleanupBatch $batch, int $itemId): ?array
    {
        $photoToDelete = null;
        $displayLabelInMemory = null;
        $nipLabel = null;
        $userIdForResult = null;
        $finalStatus = null;
        $errorText = null;
        $steps = [];

        try {
            DB::transaction(function () use (
                $batch,
                $itemId,
                &$photoToDelete,
                &$displayLabelInMemory,
                &$nipLabel,
                &$userIdForResult,
                &$finalStatus,
                &$errorText,
                &$steps
            ): void {
                $item = AlumniPrivacyCleanupBatchItem::query()
                    ->whereKey($itemId)
                    ->where('batch_id', $batch->id)
                    ->lockForUpdate()
                    ->first();

                if (! $item instanceof AlumniPrivacyCleanupBatchItem || $item->status !== AlumniPrivacyCleanupBatchItem::STATUS_PENDING) {
                    return;
                }

                $userIdForResult = (int) $item->user_id;
                $nipLabel = (string) ($item->user_nip ?: ('#'.$item->user_id));
                $now = now();
                $nextAttempt = (int) $item->attempts + 1;

                $user = User::query()
                    ->whereKey($item->user_id)
                    ->lockForUpdate()
                    ->first(['id', 'name', 'nip', 'email', 'profile_photo', 'role', 'status']);

                if (! $user instanceof User) {
                    $displayLabelInMemory = 'Alumni (NIS/NIP: '.$nipLabel.')';
                    $finalStatus = AlumniPrivacyCleanupBatchItem::STATUS_SKIPPED;
                    $errorText = 'Akun pengguna tidak ditemukan.';
                    $steps = [
                        ['key' => 'verify', 'label' => 'Verifikasi akun pengguna...', 'status' => 'skipped'],
                    ];

                    $item->attempts = $nextAttempt;
                    $item->status = $finalStatus;
                    $item->summary = ['reason' => 'user_not_found', 'steps' => $steps];
                    $item->error_message = $errorText;
                    $item->processed_at = $now;
                    $item->save();

                    $this->incrementBatchCounterAtomic($batch->id, $finalStatus, $now);

                    return;
                }

                $rawName = trim((string) $user->name);
                $displayLabelInMemory = $rawName !== '' && $rawName !== self::ANONYMIZED_NAME
                    ? $rawName
                    : ('Alumni (NIS/NIP: '.$nipLabel.')');

                // Pengamanan berlapis: hanya role siswa dengan status alumni yang boleh dibersihkan
                if (strtolower(trim((string) $user->role)) !== 'siswa' || strtolower(trim((string) $user->status)) !== 'alumni') {
                    $finalStatus = AlumniPrivacyCleanupBatchItem::STATUS_SKIPPED;
                    $errorText = 'Akun bukan siswa berstatus alumni.';
                    $steps = [
                        ['key' => 'verify', 'label' => 'Verifikasi status alumni...', 'status' => 'skipped'],
                    ];

                    $item->attempts = $nextAttempt;
                    $item->status = $finalStatus;
                    $item->summary = ['reason' => 'not_alumni', 'steps' => $steps];
                    $item->error_message = $errorText;
                    $item->processed_at = $now;
                    $item->save();

                    $this->incrementBatchCounterAtomic($batch->id, $finalStatus, $now);

                    return;
                }

                $hasLog = AlumniPrivacyCleanupLog::query()
                    ->where('user_id', $user->id)
                    ->exists();

                if ($hasLog && ! $this->hasRemainingTargetPersonalDataById((int) $user->id, $user)) {
                    $finalStatus = AlumniPrivacyCleanupBatchItem::STATUS_SKIPPED;
                    $steps = [
                        ['key' => 'verify', 'label' => 'Verifikasi penghapusan...', 'status' => 'skipped'],
                    ];

                    $item->attempts = $nextAttempt;
                    $item->status = $finalStatus;
                    $item->summary = ['reason' => 'already_cleaned', 'steps' => $steps];
                    $item->processed_at = $now;
                    $item->save();

                    $this->incrementBatchCounterAtomic($batch->id, $finalStatus, $now);

                    return;
                }

                $counts = $this->cleanAlumniRecordsInsideTransaction($user, $photoToDelete, $steps);

                // Verifikasi nyata pasca-penghapusan dalam 1 query SELECT EXISTS gabungan
                if ($this->hasRemainingTargetPersonalDataById((int) $user->id)) {
                    throw new RuntimeException('Verifikasi pasca-penghapusan menemukan sisa data pribadi target.');
                }

                $steps[] = [
                    'key' => 'verify',
                    'label' => 'Memverifikasi penghapusan...',
                    'status' => 'ok',
                ];

                $logPayload = [
                    'batch_id' => (int) $batch->id,
                    'cleaned_by' => $batch->initiated_by,
                    'actor_role' => (string) $batch->actor_role,
                    'categories_cleaned' => json_encode(array_keys(self::CLEANUP_CATEGORIES)),
                    'counts_summary' => json_encode($counts),
                    'cleaned_at' => $now,
                    'updated_at' => $now,
                ];
                if ($hasLog) {
                    DB::table('alumni_privacy_cleanup_logs')->where('user_id', (int) $user->id)->update($logPayload);
                } else {
                    $logPayload['user_id'] = (int) $user->id;
                    $logPayload['created_at'] = $now;
                    DB::table('alumni_privacy_cleanup_logs')->insert($logPayload);
                }

                // Simpan hanya status langkah boolean/label (zero PII) di summary batch_items
                $item->attempts = $nextAttempt;
                $item->status = AlumniPrivacyCleanupBatchItem::STATUS_SUCCEEDED;
                $item->summary = array_merge($counts, ['steps' => $steps]);
                $item->error_message = null;
                $item->processed_at = $now;
                $item->save();

                $finalStatus = AlumniPrivacyCleanupBatchItem::STATUS_SUCCEEDED;
                $this->incrementBatchCounterAtomic($batch->id, $finalStatus, $now);

                if ($photoToDelete !== null) {
                    $pathCopy = $photoToDelete;
                    DB::afterCommit(function () use ($pathCopy): void {
                        $this->deleteProfilePhotoFileSafely($pathCopy);
                    });
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal membersihkan data pribadi satu akun alumni.', [
                'batch_id' => (int) $batch->id,
                'item_id' => $itemId,
                'exception' => class_basename($e),
            ]);

            $errorText = $this->sanitizeErrorMessage($e);
            $finalStatus = AlumniPrivacyCleanupBatchItem::STATUS_FAILED;
            $now = now();
            // Transaksi di-rollback: jangan pernah melaporkan field sebelumnya sebagai [OK] palsu
            $steps = [
                [
                    'key' => 'verify',
                    'label' => 'Transaksi dibatalkan & diverifikasi...',
                    'status' => 'failed',
                ],
            ];

            DB::transaction(function () use ($batch, $itemId, $steps, $errorText, $now): void {
                DB::table('alumni_privacy_cleanup_batch_items')
                    ->where('id', $itemId)
                    ->where('batch_id', $batch->id)
                    ->update([
                        'status' => AlumniPrivacyCleanupBatchItem::STATUS_FAILED,
                        'attempts' => DB::raw('attempts + 1'),
                        'summary' => json_encode(['steps' => $steps]),
                        'error_message' => $errorText,
                        'processed_at' => $now,
                        'updated_at' => $now,
                    ]);

                DB::table('alumni_privacy_cleanup_batches')
                    ->where('id', $batch->id)
                    ->update([
                        'processed_count' => DB::raw('processed_count + 1'),
                        'failed_count' => DB::raw('failed_count + 1'),
                        'last_error_summary' => $errorText,
                        'status' => AlumniPrivacyCleanupBatch::STATUS_PROCESSING,
                        'updated_at' => $now,
                    ]);
            });
        }

        if ($finalStatus === null) {
            return null;
        }

        return [
            'item_id' => $itemId,
            'user_id' => $userIdForResult,
            'nip' => (string) ($nipLabel ?: ('#'.$itemId)),
            'display_name' => $displayLabelInMemory ?: ('Alumni (NIS/NIP: '.($nipLabel ?: '#'.$itemId).')'),
            'status' => $finalStatus,
            'error' => $errorText,
            'processed_at' => now()->format('H:i:s'),
            'steps' => $steps,
        ];
    }

    private function incrementBatchCounterAtomic(int $batchId, string $itemStatus, mixed $now): void
    {
        $updates = [
            'processed_count' => DB::raw('processed_count + 1'),
            'status' => AlumniPrivacyCleanupBatch::STATUS_PROCESSING,
            'updated_at' => $now,
        ];

        if ($itemStatus === AlumniPrivacyCleanupBatchItem::STATUS_SUCCEEDED) {
            $updates['succeeded_count'] = DB::raw('succeeded_count + 1');
        } elseif ($itemStatus === AlumniPrivacyCleanupBatchItem::STATUS_SKIPPED) {
            $updates['skipped_count'] = DB::raw('skipped_count + 1');
        } elseif ($itemStatus === AlumniPrivacyCleanupBatchItem::STATUS_FAILED) {
            $updates['failed_count'] = DB::raw('failed_count + 1');
        }

        DB::table('alumni_privacy_cleanup_batches')->where('id', $batchId)->update($updates);
    }

    /**
     * @param  array<int, array{key: string, label: string, status: string}>  $steps
     * @return array<string, int>
     */
    private function cleanAlumniRecordsInsideTransaction(User $user, ?string &$photoToDelete, array &$steps): array
    {
        $counts = [
            'data_pribadis_deleted' => 0,
            'data_pribadi_persuratans_deleted' => 0,
            'user_email_cleared' => 0,
            'user_name_anonymized' => 0,
            'user_photo_cleared' => 0,
            'help_tickets_anonymized' => 0,
            'help_messages_anonymized' => 0,
            'password_reset_tokens_deleted' => 0,
            'registration_ips_cleared' => 0,
        ];

        $hasNik = false;
        $hasFullName = ((string) $user->name !== self::ANONYMIZED_NAME);
        $hasFatherName = false;
        $hasMotherName = false;
        $hasAddress = false;
        $hasPhone = false;
        $hasEmail = ($user->email !== null && trim((string) $user->email) !== '');
        $hasOtherIdentity = false;

        $oldEmails = [];
        if ($hasEmail) {
            $oldEmails[] = (string) $user->email;
        }

        $flags = $this->schemaFlags();

        if ($flags['data_pribadis']) {
            $dpRows = DB::table('data_pribadis')
                ->where('user_id', $user->id)
                ->get([
                    'nik_ayh', 'nik_ibu', 'name', 'name_ayh', 'name_ibu',
                    'alamat_siswa', 'no_hp', 'no_tlp', 'email', 'email_ortu',
                    'jk', 'agama', 'tempat_lhr', 'tgl_lahir',
                    'tempat_lhr_ayh', 'tgl_lahir_ayh', 'pekerjaan_ayh',
                    'tempat_lhr_ibu', 'tgl_lahir_ibu', 'pekerjaan_ibu',
                    'ttd_ortu', 'ttd_ortu_nama',
                ]);

            foreach ($dpRows as $row) {
                if ($this->rowHasAnyFilledValue($row, ['nik_ayh', 'nik_ibu'])) {
                    $hasNik = true;
                }
                if ($this->rowHasAnyFilledValue($row, ['name'])) {
                    $hasFullName = true;
                }
                if ($this->rowHasAnyFilledValue($row, ['name_ayh'])) {
                    $hasFatherName = true;
                }
                if ($this->rowHasAnyFilledValue($row, ['name_ibu'])) {
                    $hasMotherName = true;
                }
                if ($this->rowHasAnyFilledValue($row, ['alamat_siswa'])) {
                    $hasAddress = true;
                }
                if ($this->rowHasAnyFilledValue($row, ['no_hp', 'no_tlp'])) {
                    $hasPhone = true;
                }
                if ($this->rowHasAnyFilledValue($row, ['email', 'email_ortu'])) {
                    $hasEmail = true;
                }
                if ($this->rowHasAnyFilledValue($row, ['jk', 'agama', 'tempat_lhr', 'tgl_lahir', 'tempat_lhr_ayh', 'tgl_lahir_ayh', 'pekerjaan_ayh', 'tempat_lhr_ibu', 'tgl_lahir_ibu', 'pekerjaan_ibu', 'ttd_ortu', 'ttd_ortu_nama'])) {
                    $hasOtherIdentity = true;
                }
                if (property_exists($row, 'email') && is_string($row->email) && trim($row->email) !== '') {
                    $oldEmails[] = $row->email;
                }
            }

            $counts['data_pribadis_deleted'] = DB::table('data_pribadis')
                ->where('user_id', $user->id)
                ->delete();
        }

        if ($flags['data_pribadi_persuratans']) {
            $counts['data_pribadi_persuratans_deleted'] = DB::table('data_pribadi_persuratans')
                ->where('user_id', $user->id)
                ->delete();
            if ($counts['data_pribadi_persuratans_deleted'] > 0) {
                $hasOtherIdentity = true;
            }
        }

        $userUpdates = [];
        if ($user->email !== null) {
            $userUpdates['email'] = null;
            $counts['user_email_cleared'] = 1;
        }

        if ((string) $user->name !== self::ANONYMIZED_NAME) {
            $userUpdates['name'] = self::ANONYMIZED_NAME;
            $counts['user_name_anonymized'] = 1;
        }

        if ($user->profile_photo !== null && trim((string) $user->profile_photo) !== '') {
            $photoToDelete = (string) $user->profile_photo;
            $userUpdates['profile_photo'] = null;
            $counts['user_photo_cleared'] = 1;
            $hasOtherIdentity = true;
        }

        // Gunakan Query Builder langsung agar nip, password, role, status, tahun_lulus, kelas, konke, dll. tidak tersentuh
        if ($userUpdates !== []) {
            if ($flags['users_updated_at']) {
                $userUpdates['updated_at'] = now();
            }

            DB::table('users')
                ->where('id', $user->id)
                ->where('role', 'siswa')
                ->where('status', 'alumni')
                ->update($userUpdates);
        }

        if ($flags['help_tickets']) {
            $ticketUpdates = [];
            if ($flags['help_tickets_student_name']) {
                $ticketUpdates['student_name'] = self::ANONYMIZED_NAME;
            }
            if ($flags['help_tickets_student_email']) {
                $ticketUpdates['student_email'] = null;
            }
            if ($ticketUpdates !== []) {
                $counts['help_tickets_anonymized'] = DB::table('help_tickets')
                    ->where('student_id', $user->id)
                    ->where(function ($q): void {
                        $q->whereNotNull('student_email')
                            ->orWhere(function ($q2): void {
                                $q2->whereNotNull('student_name')
                                    ->where('student_name', '!=', self::ANONYMIZED_NAME);
                            });
                    })
                    ->update($ticketUpdates);
                if ($counts['help_tickets_anonymized'] > 0) {
                    $hasOtherIdentity = true;
                }
            }
        }

        if ($flags['help_messages'] && $flags['help_messages_sender_name']) {
            $counts['help_messages_anonymized'] = DB::table('help_messages')
                ->where('sender_user_id', $user->id)
                ->where('sender_type', 'student')
                ->where(function ($q): void {
                    $q->whereNull('sender_name')
                        ->orWhere('sender_name', '!=', self::ANONYMIZED_NAME);
                })
                ->update(['sender_name' => self::ANONYMIZED_NAME]);
            if ($counts['help_messages_anonymized'] > 0) {
                $hasOtherIdentity = true;
            }
        }

        if ($flags['password_reset_tokens']) {
            $keys = array_values(array_unique(array_merge(
                ['pwd_otp_uid:'.$user->id],
                $oldEmails
            )));
            $counts['password_reset_tokens_deleted'] = DB::table('password_reset_tokens')
                ->whereIn('email', $keys)
                ->delete();
            if ($counts['password_reset_tokens_deleted'] > 0) {
                $hasOtherIdentity = true;
            }
        }

        if ($flags['student_registration_usages'] && $flags['student_registration_usages_ip']) {
            $counts['registration_ips_cleared'] = DB::table('student_registration_usages')
                ->where('user_id', $user->id)
                ->whereNotNull('ip_address')
                ->update(['ip_address' => null]);
            if ($counts['registration_ips_cleared'] > 0) {
                $hasOtherIdentity = true;
            }
        }

        // Bangun daftar status field nyata berdasarkan apa yang benar-benar ada & dibersihkan (tanpa nilai PII)
        $steps = [
            ['key' => 'nik', 'label' => 'Menghapus NIK...', 'status' => $hasNik ? 'ok' : 'skipped'],
            ['key' => 'full_name', 'label' => 'Menghapus nama lengkap...', 'status' => $hasFullName ? 'ok' : 'skipped'],
            ['key' => 'father_name', 'label' => 'Menghapus nama ayah...', 'status' => $hasFatherName ? 'ok' : 'skipped'],
            ['key' => 'mother_name', 'label' => 'Menghapus nama ibu...', 'status' => $hasMotherName ? 'ok' : 'skipped'],
            ['key' => 'address', 'label' => 'Menghapus alamat...', 'status' => $hasAddress ? 'ok' : 'skipped'],
            ['key' => 'phone', 'label' => 'Menghapus nomor HP...', 'status' => $hasPhone ? 'ok' : 'skipped'],
            ['key' => 'email', 'label' => 'Menghapus email...', 'status' => $hasEmail ? 'ok' : 'skipped'],
            ['key' => 'other_identity', 'label' => 'Membersihkan data pribadi lainnya...', 'status' => $hasOtherIdentity ? 'ok' : 'skipped'],
        ];

        return $counts;
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function rowHasAnyFilledValue(object $row, array $columns): bool
    {
        foreach ($columns as $column) {
            if (property_exists($row, $column) && $row->{$column} !== null && trim((string) $row->{$column}) !== '') {
                return true;
            }
        }

        return false;
    }

    private function recalculateBatchCounters(AlumniPrivacyCleanupBatch $batch, bool $stillRunning): void
    {
        $row = DB::table('alumni_privacy_cleanup_batch_items')
            ->where('batch_id', $batch->id)
            ->selectRaw("
                SUM(CASE WHEN status = 'succeeded' THEN 1 ELSE 0 END) as succeeded_cnt,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_cnt,
                SUM(CASE WHEN status = 'skipped' THEN 1 ELSE 0 END) as skipped_cnt,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_cnt
            ")
            ->first();

        $succeeded = (int) ($row->succeeded_cnt ?? 0);
        $failed = (int) ($row->failed_cnt ?? 0);
        $skipped = (int) ($row->skipped_cnt ?? 0);
        $pending = (int) ($row->pending_cnt ?? 0);
        $processed = $succeeded + $failed + $skipped;

        $batch->succeeded_count = $succeeded;
        $batch->failed_count = $failed;
        $batch->skipped_count = $skipped;
        $batch->processed_count = $processed;

        if ($stillRunning && $pending > 0) {
            $batch->status = $processed > 0
                ? AlumniPrivacyCleanupBatch::STATUS_PROCESSING
                : AlumniPrivacyCleanupBatch::STATUS_QUEUED;
            $batch->finished_at = null;
        } elseif ($pending === 0) {
            if ($failed > 0 && $succeeded === 0 && $skipped === 0) {
                $batch->status = AlumniPrivacyCleanupBatch::STATUS_FAILED;
            } elseif ($failed > 0) {
                $batch->status = AlumniPrivacyCleanupBatch::STATUS_COMPLETED_WITH_ERRORS;
            } else {
                $batch->status = AlumniPrivacyCleanupBatch::STATUS_COMPLETED;
            }
            $batch->finished_at = now();
        }

        $batch->save();
    }

    private function deleteProfilePhotoFileSafely(string $relativePath): void
    {
        $normalized = str_replace('\\', '/', trim($relativePath));
        if (
            $normalized === ''
            || str_contains($normalized, "\0")
            || str_contains($normalized, '..')
            || str_starts_with($normalized, 'http://')
            || str_starts_with($normalized, 'https://')
            || str_starts_with($normalized, '/')
        ) {
            return;
        }

        if (! str_starts_with($normalized, 'profile_photos/')) {
            return;
        }

        $fileName = substr($normalized, strlen('profile_photos/'));
        if ($fileName === '' || str_contains($fileName, '/')) {
            return;
        }

        $roots = [
            public_path('profile_photos'),
            storage_path('app/public/profile_photos'),
        ];

        foreach ($roots as $root) {
            $realRoot = realpath($root);
            if ($realRoot === false || ! is_dir($realRoot)) {
                continue;
            }

            $candidate = $realRoot.DIRECTORY_SEPARATOR.$fileName;
            $realCandidate = realpath($candidate);
            if (
                $realCandidate !== false
                && is_file($realCandidate)
                && str_starts_with($realCandidate, $realRoot.DIRECTORY_SEPARATOR)
            ) {
                @unlink($realCandidate);
            }
        }
    }

    private function sanitizeErrorMessage(\Throwable $e): string
    {
        return 'Gagal memproses akun ('.class_basename($e).'). Silakan periksa log server atau coba lanjutkan ulang.';
    }
}
