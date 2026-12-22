<?php

namespace App\Services\HelpCenter;

use App\Models\HelpCsAgent;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use RuntimeException;

class HelpTicketService
{
    private const TICKET_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const TICKET_SUFFIX_LENGTH = 8;

    private const MAX_NUMBER_ATTEMPTS = 5;

    /**
     * Status target yang dapat dipilih langsung oleh CS melalui perubahan status tiket.
     */
    public const CS_SETTABLE_STATUSES = [
        'in_progress',
        'waiting_student',
        'resolved',
        'closed',
    ];

    /**
     * Peta aturan transisi status tiket yang sah untuk CS.
     * Tiket berstatus closed tidak dapat diubah lewat endpoint status reguler; wajib melalui mekanisme reopen.
     *
     * @var array<string, array<int, string>>
     */
    public const CS_STATUS_TRANSITIONS = [
        'open' => ['in_progress', 'waiting_student', 'resolved', 'closed'],
        'waiting_cs' => ['in_progress', 'waiting_student', 'resolved', 'closed'],
        'in_progress' => ['waiting_student', 'resolved', 'closed'],
        'waiting_student' => ['in_progress', 'resolved', 'closed'],
        'resolved' => ['in_progress', 'waiting_student', 'closed'],
        'closed' => [],
    ];

    private readonly HelpWebNotificationService $webNotifier;

    private readonly HelpMediaService $mediaService;

    public function __construct(
        private readonly HelpTicketAssignmentService $assignmentService,
        private readonly HelpTelegramNotificationService $telegramNotifier,
        ?HelpWebNotificationService $webNotifier = null,
        ?HelpMediaService $mediaService = null
    ) {
        $this->webNotifier = $webNotifier ?? app(HelpWebNotificationService::class);
        $this->mediaService = $mediaService ?? app(HelpMediaService::class);
    }

    /**
     * Membuat tiket konsultasi baru beserta pesan awal siswa dalam satu transaksi database
     * dan melakukan auto-assignment ke CS yang tersedia secara seimbang.
     *
     * @return array{ticket: HelpTicket, message: HelpMessage}
     */
    public function createStudentTicket(User $student, string $subject, string $category, string $messageBody): array
    {
        if ($student->role !== 'siswa') {
            throw new InvalidArgumentException('Hanya akun siswa yang diperbolehkan membuat tiket konsultasi.');
        }

        return $this->createIncomingTicket($student, $student->name, $subject, $category, $messageBody);
    }

    /**
     * Membuat tiket konsultasi baru dari pengunjung publik (tanpa login) dengan identitas pengirim "Anonim".
     *
     * @return array{ticket: HelpTicket, message: HelpMessage}
     */
    public function createAnonymousTicket(string $subject, string $category, string $messageBody): array
    {
        return $this->createIncomingTicket(null, 'Anonim', $subject, $category, $messageBody);
    }

    /**
     * @return array{ticket: HelpTicket, message: HelpMessage}
     */
    private function createIncomingTicket(?User $student, string $senderName, string $subject, string $category, string $messageBody): array
    {
        $cleanSubject = trim($subject);
        $cleanCategory = trim($category);
        $cleanMessage = trim($messageBody);

        for ($attempt = 0; $attempt < self::MAX_NUMBER_ATTEMPTS; $attempt++) {
            try {
                $created = DB::transaction(function () use ($student, $senderName, $cleanSubject, $cleanCategory, $cleanMessage): array {
                    $now = now();
                    $ticketNumber = $this->generateUniqueTicketNumber();
                    $assignedCs = $this->assignmentService->selectNextEligibleAgent();

                    $ticket = new HelpTicket();
                    if ($student !== null) {
                        $ticket->fillStudentSnapshot($student);
                    } else {
                        $ticket->student_id = null;
                        $ticket->student_name = 'Anonim';
                        $ticket->student_nip = null;
                        $ticket->student_email = null;
                    }
                    $ticket->ticket_number = $ticketNumber;
                    $ticket->assigned_cs_id = $assignedCs?->id;
                    $ticket->subject = $cleanSubject;
                    $ticket->category = $cleanCategory;
                    $ticket->status = 'waiting_cs';
                    $ticket->last_message_at = $now;
                    $ticket->save();

                    $message = HelpMessage::create([
                        'ticket_id' => $ticket->id,
                        'sender_type' => 'student',
                        'sender_user_id' => $student?->id,
                        'sender_cs_id' => null,
                        'sender_name' => $senderName,
                        'source' => 'web',
                        'message' => $cleanMessage,
                        'message_type' => 'text',
                        'delivery_status' => 'sent',
                        'sent_at' => $now,
                    ]);

                    return [
                        'ticket' => $ticket->fresh(['assignedCs:id,name,availability_status']),
                        'message' => $message,
                    ];
                });

                if ($created['ticket']->assigned_cs_id !== null) {
                    $this->telegramNotifier->notifyTicketAssigned($created['ticket'], $created['message']);
                    $created['ticket'] = $created['ticket']->fresh(['assignedCs:id,name,availability_status']);
                    $created['message'] = $created['message']->fresh();
                }

                $this->webNotifier->notifyTicketCreated($created['ticket'], $created['message']);

                return $created;
            } catch (QueryException $exception) {
                if ($this->isDuplicateTicketNumberException($exception) && $attempt < self::MAX_NUMBER_ATTEMPTS - 1) {
                    continue;
                }

                throw $exception;
            }
        }

        throw new RuntimeException('Gagal menghasilkan nomor tiket unik. Silakan coba lagi.');
    }

    /**
     * Menambahkan pesan baru dari siswa pada tiket miliknya, memperbarui last_message_at dan status.
     *
     * @param  array<string, mixed>|null  $uploadedPhoto
     * @return array{ticket: HelpTicket, message: HelpMessage}
     *
     * @throws RuntimeException Jika tiket sudah ditutup atau tidak ditemukan.
     */
    public function addStudentMessage(User $student, HelpTicket $ticket, string $messageBody, ?array $uploadedPhoto = null): array
    {
        return $this->addIncomingMessage($student, $student->name, $ticket, $messageBody, $uploadedPhoto);
    }

    /**
     * Menambahkan pesan lanjutan pada tiket anonim (student_id = null) dengan nama pengirim "Anonim".
     *
     * @param  array<string, mixed>|null  $uploadedPhoto
     * @return array{ticket: HelpTicket, message: HelpMessage}
     */
    public function addAnonymousMessage(HelpTicket $ticket, string $messageBody, ?array $uploadedPhoto = null): array
    {
        return $this->addIncomingMessage(null, 'Anonim', $ticket, $messageBody, $uploadedPhoto);
    }

    /**
     * @param  array<string, mixed>|null  $uploadedPhoto
     * @return array{ticket: HelpTicket, message: HelpMessage}
     */
    private function addIncomingMessage(
        ?User $student,
        string $senderName,
        HelpTicket $ticket,
        string $messageBody,
        ?array $uploadedPhoto = null
    ): array {
        $cleanMessage = trim($messageBody);
        if ($cleanMessage === '' && $uploadedPhoto === null) {
            throw new InvalidArgumentException('Tulis pesan teks atau lampirkan foto sebelum mengirim.');
        }

        try {
            $result = DB::transaction(function () use ($student, $senderName, $ticket, $cleanMessage, $uploadedPhoto): array {
                $lockedTicket = HelpTicket::query()
                    ->whereKey($ticket->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedTicket) {
                    throw new RuntimeException('Tiket konsultasi tidak ditemukan.', 404);
                }

                if ($student !== null) {
                    if ((int) $lockedTicket->student_id !== (int) $student->id || $student->role !== 'siswa') {
                        throw new RuntimeException('Anda tidak berhak mengirim pesan ke tiket ini.', 403);
                    }
                } elseif ($lockedTicket->student_id !== null) {
                    throw new RuntimeException('Anda tidak berhak mengirim pesan ke tiket ini.', 403);
                }

                if ($lockedTicket->status === 'closed') {
                    throw new RuntimeException('Tiket yang sudah ditutup tidak dapat menerima pesan baru.', 422);
                }

                $now = now();
                $previousCsId = $lockedTicket->assigned_cs_id !== null ? (int) $lockedTicket->assigned_cs_id : null;

                $messagePayload = [
                    'ticket_id' => $lockedTicket->id,
                    'sender_type' => 'student',
                    'sender_user_id' => $student?->id,
                    'sender_cs_id' => null,
                    'sender_name' => $senderName,
                    'source' => 'web',
                    'message' => $cleanMessage !== '' ? $cleanMessage : null,
                    'message_type' => $uploadedPhoto !== null ? 'image' : 'text',
                    'delivery_status' => 'sent',
                    'sent_at' => $now,
                ];

                if ($uploadedPhoto !== null) {
                    $messagePayload['attachment_path'] = $uploadedPhoto['path'];
                    $messagePayload['attachment_name'] = $uploadedPhoto['name'];
                    $messagePayload['attachment_mime'] = $uploadedPhoto['mime'];
                    $messagePayload['attachment_size'] = $uploadedPhoto['size'];
                    if (Schema::hasColumn('help_messages', 'attachment_expires_at')) {
                        $messagePayload['attachment_expires_at'] = $uploadedPhoto['expires_at'];
                    }
                }

                $message = HelpMessage::create($messagePayload);

            $updates = [
                'status' => $this->resolveNextStatusForStudentReply($lockedTicket),
                'last_message_at' => $now,
            ];

            $currentAgent = $lockedTicket->assigned_cs_id !== null
                ? HelpCsAgent::withTrashed()->whereKey($lockedTicket->assigned_cs_id)->lockForUpdate()->first()
                : null;

            if ($currentAgent === null || ! $this->assignmentService->isAgentEligible($currentAgent)) {
                $replacement = $this->assignmentService->selectNextEligibleAgent($lockedTicket->assigned_cs_id);
                $updates['assigned_cs_id'] = $replacement?->id;
            }

            $wasReassigned = array_key_exists('assigned_cs_id', $updates)
                && $updates['assigned_cs_id'] !== null
                && (int) $updates['assigned_cs_id'] !== $previousCsId;

            $effectiveCsId = array_key_exists('assigned_cs_id', $updates)
                ? $updates['assigned_cs_id']
                : $lockedTicket->assigned_cs_id;

            if ($effectiveCsId === null || $wasReassigned) {
                $updates['status'] = 'waiting_cs';
            }

            if ($lockedTicket->status === 'resolved') {
                $updates['resolved_at'] = null;
                $updates['closed_at'] = null;
            }

            $lockedTicket->update($updates);

            return [
                'ticket' => $lockedTicket->fresh(['assignedCs:id,name,availability_status']),
                'message' => $message,
                'was_reassigned' => $wasReassigned,
                'previous_cs_id' => $previousCsId,
            ];
            });
        } catch (\Throwable $exception) {
            if ($uploadedPhoto !== null && isset($uploadedPhoto['path'])) {
                $this->mediaService->deleteStoredFile((string) $uploadedPhoto['path']);
            }
            throw $exception;
        }

        $readWatermark = max(0, $result['message']->id - 1);
        if ($student !== null) {
            $this->webNotifier->markTicketReadForStudent($student, $result['ticket'], $readWatermark);
        } else {
            $this->webNotifier->markTicketReadForAnonymous($result['ticket'], $readWatermark);
        }

        if ($result['ticket']->assigned_cs_id !== null) {
            $this->telegramNotifier->notifyStudentMessage(
                $result['ticket'],
                $result['message'],
                $result['was_reassigned']
            );
            $result['ticket'] = $result['ticket']->fresh(['assignedCs:id,name,availability_status']);
            $result['message'] = $result['message']->fresh();
        }

        $this->webNotifier->notifyStudentMessage(
            $result['ticket'],
            $result['message'],
            $result['was_reassigned'],
            $result['previous_cs_id']
        );

        return [
            'ticket' => $result['ticket'],
            'message' => $result['message'],
        ];
    }

    /**
     * Mengirim balasan teks atau foto dari CS melalui WebPKL untuk tiket yang ditugaskan kepadanya.
     *
     * @param  array<string, mixed>|null  $uploadedPhoto
     * @return array{ticket: HelpTicket, message: HelpMessage, cs_agent: HelpCsAgent}
     */
    public function addCsMessage(User $csUser, HelpTicket $ticket, string $messageBody, ?array $uploadedPhoto = null): array
    {
        $cleanMessage = trim($messageBody);
        if ($cleanMessage === '' && $uploadedPhoto === null) {
            throw new InvalidArgumentException('Tulis balasan teks atau lampirkan foto sebelum mengirim.');
        }

        try {
            $result = DB::transaction(function () use ($csUser, $ticket, $cleanMessage, $uploadedPhoto): array {
                ['cs_agent' => $csAgent, 'ticket' => $lockedTicket] = $this->lockAssignedTicketForCs($csUser, $ticket->id);

                if ($lockedTicket->status === 'closed') {
                    throw new RuntimeException(
                        'Tiket yang sudah ditutup tidak dapat menerima pesan baru. Buka kembali tiket terlebih dahulu.',
                        422
                    );
                }

                $now = now();

                $messagePayload = [
                    'ticket_id' => $lockedTicket->id,
                    'sender_type' => 'cs',
                    'sender_user_id' => $csUser->id,
                    'sender_cs_id' => $csAgent->id,
                    'sender_name' => $csAgent->name,
                    'source' => 'web',
                    'message' => $cleanMessage !== '' ? $cleanMessage : null,
                    'message_type' => $uploadedPhoto !== null ? 'image' : 'text',
                    'delivery_status' => 'sent',
                    'sent_at' => $now,
                ];

                if ($uploadedPhoto !== null) {
                    $messagePayload['attachment_path'] = $uploadedPhoto['path'];
                    $messagePayload['attachment_name'] = $uploadedPhoto['name'];
                    $messagePayload['attachment_mime'] = $uploadedPhoto['mime'];
                    $messagePayload['attachment_size'] = $uploadedPhoto['size'];
                    if (Schema::hasColumn('help_messages', 'attachment_expires_at')) {
                        $messagePayload['attachment_expires_at'] = $uploadedPhoto['expires_at'];
                    }
                }

                $message = HelpMessage::create($messagePayload);

                $updates = [
                    'status' => 'waiting_student',
                    'last_message_at' => $now,
                ];

                if ($lockedTicket->status === 'resolved') {
                    $updates['resolved_at'] = null;
                    $updates['closed_at'] = null;
                }

                $lockedTicket->update($updates);
                $csAgent->update(['last_active_at' => $now]);

                return [
                    'ticket' => $lockedTicket->fresh(['student:id,name,nip,email', 'assignedCs:id,name,availability_status']),
                    'message' => $message,
                    'cs_agent' => $csAgent->fresh(),
                ];
            });
        } catch (\Throwable $exception) {
            if ($uploadedPhoto !== null && isset($uploadedPhoto['path'])) {
                $this->mediaService->deleteStoredFile((string) $uploadedPhoto['path']);
            }
            throw $exception;
        }

        $this->webNotifier->markTicketReadForAssignedCs(
            $csUser,
            $result['cs_agent'],
            $result['ticket'],
            max(0, $result['message']->id - 1)
        );
        $this->webNotifier->notifyCsMessage($result['ticket'], $result['message'], $result['cs_agent']);

        return $result;
    }

    /**
     * Mengedit teks pesan CS yang sudah dikirim pada tiket tanggung jawab agen tersebut.
     *
     * @return array{ticket: HelpTicket, message: HelpMessage}
     */
    public function editCsMessage(User $csUser, HelpTicket $ticket, int $messageId, string $newBody): array
    {
        $cleanBody = trim($newBody);
        if ($cleanBody === '') {
            throw new InvalidArgumentException('Isi pesan edit tidak boleh kosong.');
        }

        return DB::transaction(function () use ($csUser, $ticket, $messageId, $cleanBody): array {
            ['cs_agent' => $csAgent, 'ticket' => $lockedTicket] = $this->lockAssignedTicketForCs($csUser, $ticket->id);

            if ($lockedTicket->status === 'closed') {
                throw new RuntimeException('Tiket berstatus closed tidak mengizinkan pengeditan pesan.', 422);
            }

            $message = HelpMessage::query()
                ->where('ticket_id', $lockedTicket->id)
                ->whereKey($messageId)
                ->lockForUpdate()
                ->first();

            if (! $message) {
                throw new RuntimeException('Pesan tidak ditemukan pada tiket ini.', 404);
            }

            if ($message->sender_type !== 'cs' || $message->sender_cs_id === null || (int) $message->sender_cs_id !== (int) $csAgent->id) {
                throw new RuntimeException('Agent CS hanya dapat mengedit pesan miliknya sendiri.', 403);
            }

            if ($message->deleted_at !== null) {
                throw new RuntimeException('Pesan yang sudah dihapus tidak dapat diedit.', 422);
            }

            $updates = [
                'message' => $cleanBody,
            ];
            if (Schema::hasColumn('help_messages', 'edited_at')) {
                $updates['edited_at'] = now();
            }

            $message->update($updates);
            $csAgent->update(['last_active_at' => now()]);

            return [
                'ticket' => $lockedTicket->fresh([
                    'student:id,name,nip,email',
                    'assignedCs:id,name,availability_status',
                    'latestMessage',
                ]),
                'message' => $message->fresh(['senderUser:id,name', 'senderCs:id,name']),
            ];
        });
    }

    /**
     * Menghapus / membatalkan pesan milik pengirim itu sendiri (siswa, anonymous, atau agent CS) dengan otorisasi ketat backend.
     *
     * @return array{ticket: HelpTicket, message: HelpMessage}
     */
    public function deleteMessageByActor(string $actorType, ?User $actorUser, HelpTicket $ticket, int $messageId): array
    {
        if (! in_array($actorType, ['student', 'anonymous', 'cs'], true)) {
            throw new InvalidArgumentException('Jenis pelaku penghapusan pesan tidak valid.');
        }

        $outcome = DB::transaction(function () use ($actorType, $actorUser, $ticket, $messageId): array {
            $csAgent = null;

            if ($actorType === 'cs') {
                if (! $actorUser instanceof User) {
                    throw new RuntimeException('Silakan login terlebih dahulu.', 401);
                }
                ['cs_agent' => $csAgent, 'ticket' => $lockedTicket] = $this->lockAssignedTicketForCs($actorUser, $ticket->id);
            } else {
                $lockedTicket = HelpTicket::query()
                    ->whereKey($ticket->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedTicket) {
                    throw new RuntimeException('Tiket konsultasi tidak ditemukan.', 404);
                }

                if ($actorType === 'student') {
                    if (! $actorUser instanceof User || $actorUser->role !== 'siswa' || (int) $lockedTicket->student_id !== (int) $actorUser->id) {
                        throw new RuntimeException('Anda tidak berhak mengelola pesan pada tiket ini.', 403);
                    }
                } elseif ($lockedTicket->student_id !== null) {
                    throw new RuntimeException('Anda tidak berhak mengelola pesan pada tiket ini.', 403);
                }
            }

            if ($lockedTicket->status === 'closed') {
                throw new RuntimeException('Tiket yang sudah ditutup tidak dapat menghapus atau membatalkan pesan.', 422);
            }

            $message = HelpMessage::query()
                ->where('ticket_id', $lockedTicket->id)
                ->whereKey($messageId)
                ->lockForUpdate()
                ->first();

            if (! $message) {
                throw new RuntimeException('Pesan tidak ditemukan pada tiket ini.', 404);
            }

            $isOwner = match ($actorType) {
                'cs' => $message->sender_type === 'cs'
                    && $csAgent !== null
                    && (
                        ($message->sender_cs_id !== null && (int) $message->sender_cs_id === (int) $csAgent->id)
                        || ($message->sender_cs_id === null && $actorUser !== null && (int) $message->sender_user_id === (int) $actorUser->id)
                    ),
                'student' => $message->sender_type === 'student'
                    && $actorUser !== null
                    && $message->sender_user_id !== null
                    && (int) $message->sender_user_id === (int) $actorUser->id,
                'anonymous' => $message->sender_type === 'student'
                    && $message->sender_user_id === null,
            };

            if (! $isOwner) {
                throw new RuntimeException('Anda hanya diperbolehkan menghapus pesan milik Anda sendiri.', 403);
            }

            if ($message->deleted_at !== null) {
                return [
                    'ticket' => $lockedTicket->fresh([
                        'student:id,name,nip,email',
                        'assignedCs:id,name,availability_status',
                        'latestMessage',
                    ]),
                    'message' => $message->fresh(['senderUser:id,name', 'senderCs:id,name']),
                    'old_attachment' => null,
                ];
            }

            $oldAttachment = $message->attachment_path;
            $now = now();

            $updates = [
                'message' => null,
                'message_type' => 'text',
                'attachment_path' => null,
                'attachment_name' => null,
                'attachment_mime' => null,
                'attachment_size' => null,
                'read_at' => $message->read_at ?? $now,
            ];

            if (Schema::hasColumn('help_messages', 'attachment_expires_at')) {
                $updates['attachment_expires_at'] = null;
            }
            if (Schema::hasColumn('help_messages', 'deleted_at')) {
                $updates['deleted_at'] = $now;
            }

            $message->update($updates);

            if ($csAgent !== null) {
                $csAgent->update(['last_active_at' => $now]);
            }

            return [
                'ticket' => $lockedTicket->fresh([
                    'student:id,name,nip,email',
                    'assignedCs:id,name,availability_status',
                    'latestMessage',
                ]),
                'message' => $message->fresh(['senderUser:id,name', 'senderCs:id,name']),
                'old_attachment' => $oldAttachment,
            ];
        });

        if (filled($outcome['old_attachment'] ?? null)) {
            $this->mediaService->deleteStoredFile((string) $outcome['old_attachment']);
        }

        return [
            'ticket' => $outcome['ticket'],
            'message' => $outcome['message'],
        ];
    }

    /**
     * Mengubah status tiket yang ditugaskan ke CS sesuai aturan transisi status yang sah.
     *
     * @return array{ticket: HelpTicket, previous_status: string, cs_agent: HelpCsAgent}
     */
    public function updateTicketStatusByCs(User $csUser, HelpTicket $ticket, string $targetStatus): array
    {
        $cleanTarget = trim($targetStatus);
        if (! in_array($cleanTarget, self::CS_SETTABLE_STATUSES, true)) {
            throw new InvalidArgumentException('Status tiket tujuan tidak diizinkan untuk CS.');
        }

        $result = DB::transaction(function () use ($csUser, $ticket, $cleanTarget): array {
            ['cs_agent' => $csAgent, 'ticket' => $lockedTicket] = $this->lockAssignedTicketForCs($csUser, $ticket->id);

            $currentStatus = (string) $lockedTicket->status;

            if ($currentStatus === 'closed') {
                throw new RuntimeException(
                    'Tiket yang sudah ditutup tidak dapat diubah statusnya secara langsung. Buka kembali tiket terlebih dahulu.',
                    422
                );
            }

            if ($currentStatus === $cleanTarget) {
                throw new RuntimeException("Status tiket sudah berada pada {$cleanTarget}.", 422);
            }

            $allowedTargets = self::CS_STATUS_TRANSITIONS[$currentStatus] ?? [];
            if (! in_array($cleanTarget, $allowedTargets, true)) {
                throw new RuntimeException(
                    "Transisi status tiket dari {$currentStatus} ke {$cleanTarget} tidak diizinkan.",
                    422
                );
            }

            $now = now();
            $updates = ['status' => $cleanTarget];

            if ($cleanTarget === 'resolved') {
                $updates['resolved_at'] = $lockedTicket->resolved_at ?? $now;
                $updates['closed_at'] = null;
            } elseif ($cleanTarget === 'closed') {
                $updates['closed_at'] = $now;
                $updates['resolved_at'] = $lockedTicket->resolved_at ?? $now;
            } else {
                $updates['resolved_at'] = null;
                $updates['closed_at'] = null;
            }

            $lockedTicket->update($updates);
            $csAgent->update(['last_active_at' => $now]);

            return [
                'ticket' => $lockedTicket->fresh(['student:id,name,nip,email', 'assignedCs:id,name,availability_status']),
                'previous_status' => $currentStatus,
                'cs_agent' => $csAgent->fresh(),
            ];
        });

        $this->webNotifier->notifyOperationalStatusChange($result['ticket'], $csUser, $result['ticket']->status);

        return $result;
    }

    /**
     * Membuka kembali tiket berstatus closed secara sah oleh CS yang ditugaskan.
     *
     * @return array{ticket: HelpTicket, message: HelpMessage, cs_agent: HelpCsAgent}
     */
    public function reopenTicketByCs(User $csUser, HelpTicket $ticket, ?string $reason = null): array
    {
        $cleanReason = $reason !== null ? trim($reason) : '';

        $result = DB::transaction(function () use ($csUser, $ticket, $cleanReason): array {
            ['cs_agent' => $csAgent, 'ticket' => $lockedTicket] = $this->lockAssignedTicketForCs($csUser, $ticket->id);

            if ($lockedTicket->status !== 'closed') {
                throw new RuntimeException('Hanya tiket berstatus closed yang dapat dibuka kembali.', 422);
            }

            $now = now();

            $lockedTicket->update([
                'status' => 'in_progress',
                'resolved_at' => null,
                'closed_at' => null,
                'last_message_at' => $now,
            ]);

            $systemText = $cleanReason !== ''
                ? "Tiket dibuka kembali oleh CS {$csAgent->name}: {$cleanReason}"
                : "Tiket dibuka kembali oleh CS {$csAgent->name}.";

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

            $csAgent->update(['last_active_at' => $now]);

            return [
                'ticket' => $lockedTicket->fresh(['student:id,name,nip,email', 'assignedCs:id,name,availability_status']),
                'message' => $systemMessage,
                'cs_agent' => $csAgent->fresh(),
            ];
        });

        $this->webNotifier->notifyOperationalStatusChange($result['ticket'], $csUser, 'reopened', $result['message']);

        return $result;
    }

    /**
     * Mencatat balasan CS yang masuk melalui fitur Reply Telegram dengan verifikasi pengirim & kepemilikan tiket.
     * Tidak memicu pengiriman balik ke Telegram sehingga terhindar dari loop pesan.
     *
     * @return array{
     *     ok: bool,
     *     status: string,
     *     reason: string|null,
     *     ticket_id: int|null,
     *     message: HelpMessage|null
     * }
     */
    public function recordCsTelegramReply(
        string $chatId,
        ?int $telegramMessageId,
        mixed $replyToMessageId,
        string $messageBody
    ): array {
        $cleanText = trim($messageBody);
        if ($cleanText === '') {
            return [
                'ok' => false,
                'status' => 'ignored_non_text_message',
                'reason' => 'Pesan Telegram kosong tidak dapat dicatat.',
                'ticket_id' => null,
                'message' => null,
            ];
        }

        $outcome = DB::transaction(function () use ($chatId, $telegramMessageId, $replyToMessageId, $cleanText): array {
            $csAgent = HelpCsAgent::query()
                ->where('telegram_chat_id', $chatId)
                ->where('is_active', true)
                ->whereNotNull('telegram_verified_at')
                ->lockForUpdate()
                ->first();

            if (! $csAgent) {
                return [
                    'ok' => false,
                    'status' => 'unverified_sender_ignored',
                    'reason' => 'Pengirim belum terverifikasi sebagai CS aktif.',
                    'ticket_id' => null,
                    'message' => null,
                ];
            }

            if ($csAgent->user_id !== null) {
                $linkedUser = User::query()->find($csAgent->user_id);
                if (! HelpCsAgent::hasAllowedWebRole($linkedUser)) {
                    return [
                        'ok' => false,
                        'status' => 'unverified_sender_ignored',
                        'reason' => 'Akun WebPKL agen CS tidak aktif atau tidak berhak mengakses sistem CS.',
                        'ticket_id' => null,
                        'message' => null,
                    ];
                }
            }

            $now = now();
            $csAgent->update(['last_active_at' => $now]);

            if (! is_numeric($replyToMessageId) || (int) $replyToMessageId <= 0) {
                return [
                    'ok' => false,
                    'status' => 'missing_reply_context',
                    'reason' => 'Pesan tanpa konteks Reply ke notifikasi tiket tidak diproses.',
                    'ticket_id' => null,
                    'message' => null,
                ];
            }

            $referencedMessage = HelpMessage::query()
                ->where('telegram_chat_id', $chatId)
                ->where('telegram_message_id', (int) $replyToMessageId)
                ->orderByDesc('id')
                ->first();

            if (! $referencedMessage) {
                return [
                    'ok' => false,
                    'status' => 'reply_target_not_found',
                    'reason' => 'Pesan Telegram yang dibalas tidak memiliki konteks tiket Help Center yang valid.',
                    'ticket_id' => null,
                    'message' => null,
                ];
            }

            $ticket = HelpTicket::query()
                ->whereKey($referencedMessage->ticket_id)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return [
                    'ok' => false,
                    'status' => 'ticket_not_found',
                    'reason' => 'Tiket yang dirujuk oleh pesan balasan tidak ditemukan.',
                    'ticket_id' => null,
                    'message' => null,
                ];
            }

            if ($ticket->assigned_cs_id === null || (int) $ticket->assigned_cs_id !== (int) $csAgent->id) {
                return [
                    'ok' => false,
                    'status' => 'wrong_assigned_cs',
                    'reason' => 'CS pengirim bukan penanggung jawab yang ditugaskan pada tiket ini.',
                    'ticket_id' => $ticket->id,
                    'message' => null,
                ];
            }

            if ($ticket->status === 'closed') {
                return [
                    'ok' => false,
                    'status' => 'ticket_closed',
                    'reason' => 'Tiket berstatus closed tidak dapat menerima balasan baru.',
                    'ticket_id' => $ticket->id,
                    'message' => null,
                ];
            }

            if ($telegramMessageId !== null) {
                $existingReply = HelpMessage::query()
                    ->where('ticket_id', $ticket->id)
                    ->where('source', 'telegram')
                    ->where('telegram_chat_id', $chatId)
                    ->where('telegram_message_id', $telegramMessageId)
                    ->first();

                if ($existingReply !== null) {
                    return [
                        'ok' => true,
                        'status' => 'duplicate_reply_ignored',
                        'reason' => null,
                        'ticket_id' => $ticket->id,
                        'message' => $existingReply,
                    ];
                }
            }

            $replyMessage = HelpMessage::create([
                'ticket_id' => $ticket->id,
                'sender_type' => 'cs',
                'sender_user_id' => $csAgent->user_id,
                'sender_cs_id' => $csAgent->id,
                'sender_name' => $csAgent->name,
                'source' => 'telegram',
                'message' => $cleanText,
                'message_type' => 'text',
                'telegram_chat_id' => $chatId,
                'telegram_message_id' => $telegramMessageId,
                'delivery_status' => 'sent',
                'sent_at' => $now,
            ]);

            $ticketUpdates = [
                'status' => 'waiting_student',
                'last_message_at' => $now,
            ];
            if ($ticket->status === 'resolved') {
                $ticketUpdates['resolved_at'] = null;
                $ticketUpdates['closed_at'] = null;
            }

            $ticket->update($ticketUpdates);

            return [
                'ok' => true,
                'status' => 'ticket_reply_recorded',
                'reason' => null,
                'ticket_id' => $ticket->id,
                'message' => $replyMessage,
                '_ticket' => $ticket->fresh(['student:id,name,nip,email', 'assignedCs:id,name,user_id']),
                '_cs_agent' => $csAgent->fresh(),
            ];
        });

        if (($outcome['ok'] ?? false) === true && ($outcome['status'] ?? '') === 'ticket_reply_recorded') {
            /** @var HelpTicket|null $recordedTicket */
            $recordedTicket = $outcome['_ticket'] ?? null;
            /** @var HelpCsAgent|null $recordedAgent */
            $recordedAgent = $outcome['_cs_agent'] ?? null;
            /** @var HelpMessage|null $recordedMsg */
            $recordedMsg = $outcome['message'] ?? null;

            if ($recordedTicket && $recordedMsg) {
                if ($recordedAgent?->user_id !== null) {
                    $agentUser = User::query()->find($recordedAgent->user_id);
                    if ($agentUser instanceof User) {
                        $this->webNotifier->markTicketReadForAssignedCs(
                            $agentUser,
                            $recordedAgent,
                            $recordedTicket,
                            max(0, $recordedMsg->id - 1)
                        );
                    }
                }

                $this->webNotifier->notifyCsMessage($recordedTicket, $recordedMsg, $recordedAgent);
            }
        }

        unset($outcome['_ticket'], $outcome['_cs_agent']);

        return $outcome;
    }

    /**
     * Daftar transisi status CS yang valid untuk status tiket saat ini.
     *
     * @return array<int, string>
     */
    public function allowedCsStatusTransitionsFor(string $currentStatus): array
    {
        return self::CS_STATUS_TRANSITIONS[$currentStatus] ?? [];
    }

    /**
     * Mengunci agen CS aktif dan tiket yang ditugaskan kepadanya di dalam transaksi database.
     *
     * @return array{cs_agent: HelpCsAgent, ticket: HelpTicket}
     *
     * @throws RuntimeException
     */
    private function lockAssignedTicketForCs(User $csUser, int $ticketId): array
    {
        $csAgent = HelpCsAgent::resolveActiveWebAgent($csUser, lockForUpdate: true);
        if (! $csAgent) {
            throw new RuntimeException('Akun Anda tidak terdaftar sebagai Customer Service aktif.', 403);
        }

        $lockedTicket = HelpTicket::query()
            ->whereKey($ticketId)
            ->lockForUpdate()
            ->first();

        if (! $lockedTicket) {
            throw new RuntimeException('Tiket konsultasi tidak ditemukan.', 404);
        }

        if ($lockedTicket->assigned_cs_id === null || (int) $lockedTicket->assigned_cs_id !== (int) $csAgent->id) {
            throw new RuntimeException('Anda tidak memiliki izin untuk mengakses atau mengelola tiket ini.', 403);
        }

        return [
            'cs_agent' => $csAgent,
            'ticket' => $lockedTicket,
        ];
    }

    private function resolveNextStatusForStudentReply(HelpTicket $ticket): string
    {
        return match ($ticket->status) {
            'open', 'resolved', 'waiting_student' => 'waiting_cs',
            'in_progress', 'waiting_cs' => $ticket->status,
            default => 'waiting_cs',
        };
    }

    private function generateUniqueTicketNumber(): string
    {
        $prefix = 'HLP-'.now()->format('Ymd').'-';
        $alphabetLen = strlen(self::TICKET_ALPHABET);

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $suffix = '';
            for ($i = 0; $i < self::TICKET_SUFFIX_LENGTH; $i++) {
                $suffix .= self::TICKET_ALPHABET[random_int(0, $alphabetLen - 1)];
            }

            $candidate = $prefix.$suffix;
            $exists = HelpTicket::withTrashed()
                ->where('ticket_number', $candidate)
                ->exists();

            if (! $exists) {
                return $candidate;
            }
        }

        throw new RuntimeException('Gagal menghasilkan nomor tiket unik.');
    }

    private function isDuplicateTicketNumberException(QueryException $exception): bool
    {
        $sqlState = (string) ($exception->errorInfo[0] ?? '');
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);
        $message = strtoupper($exception->getMessage());

        if ($driverCode === 1062 && str_contains($message, 'TICKET_NUMBER')) {
            return true;
        }

        return $sqlState === '23000'
            && str_contains($message, 'UNIQUE')
            && str_contains($message, 'TICKET_NUMBER');
    }
}
