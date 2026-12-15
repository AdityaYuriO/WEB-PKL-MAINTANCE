<?php

namespace App\Http\Controllers\Concerns;

use App\Models\HelpMessage;
use App\Models\HelpTicket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidationValidator;

trait InteractsWithHelpTickets
{
    protected function makeTicketListValidator(Request $request): ValidationValidator
    {
        return Validator::make($request->query(), [
            'status' => ['nullable', 'in:open,waiting_cs,in_progress,waiting_student,resolved,closed'],
            'q' => ['nullable', 'string', 'max:120'],
            'limit' => ['nullable', 'integer', 'between:1,50'],
        ], [
            'status.in' => 'Filter status tiket tidak valid.',
            'q.string' => 'Kata kunci pencarian tiket harus berupa teks.',
            'q.max' => 'Kata kunci pencarian tiket maksimal 120 karakter.',
            'limit.integer' => 'Batas jumlah tiket harus berupa bilangan bulat.',
            'limit.between' => 'Batas jumlah tiket harus antara 1 sampai 50.',
        ]);
    }

    protected function makeTicketCreateValidator(Request $request): ValidationValidator
    {
        return Validator::make($request->all(), [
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
    }

    protected function makeTicketMessageValidator(Request $request): ValidationValidator
    {
        return Validator::make($request->all(), [
            'message' => ['required', 'string', 'min:1', 'max:4000'],
        ], [
            'message.required' => 'Isi pesan wajib diisi.',
            'message.string' => 'Isi pesan harus berupa teks.',
            'message.min' => 'Isi pesan tidak boleh kosong.',
            'message.max' => 'Isi pesan maksimal 4000 karakter.',
        ]);
    }

    protected function applyTicketListFilters(
        Builder $query,
        string $status,
        string $keyword,
        int $limit,
        bool $searchStudentFields = false
    ): Collection {
        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($keyword !== '') {
            $escaped = addcslashes($keyword, '\\%_');
            $like = "%{$escaped}%";

            $query->where(function ($subQuery) use ($like, $searchStudentFields): void {
                $subQuery
                    ->where('ticket_number', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhere('category', 'like', $like);

                if ($searchStudentFields) {
                    $subQuery
                        ->orWhere('student_name', 'like', $like)
                        ->orWhere('student_nip', 'like', $like);
                }
            });
        }

        return $query
            ->orderByRaw('COALESCE(last_message_at, created_at) DESC')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(fn (HelpTicket $ticket): array => $this->formatTicketSummary($ticket))
            ->values();
    }

    /**
     * Memuat seluruh pesan percakapan suatu tiket secara kronologis.
     *
     * @return Collection<int, array<string, mixed>>
     */
    protected function loadFormattedMessages(HelpTicket $ticket): Collection
    {
        return $ticket->messages()
            ->select([
                'id',
                'ticket_id',
                'sender_type',
                'sender_user_id',
                'sender_cs_id',
                'sender_name',
                'source',
                'message',
                'message_type',
                'attachment_path',
                'attachment_name',
                'attachment_mime',
                'attachment_size',
                'delivery_status',
                'sent_at',
                'read_at',
                'created_at',
            ])
            ->with(['senderUser:id,name', 'senderCs:id,name'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(fn (HelpMessage $message): array => $this->formatTicketMessage($message))
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    protected function formatTicketSummary(HelpTicket $ticket): array
    {
        $studentName = $ticket->student_name;
        $studentNip = $ticket->student_nip;
        $studentEmail = $ticket->student_email;

        if ($ticket->relationLoaded('student')) {
            $studentName = $ticket->resolveStudentName();
            $studentNip = $ticket->resolveStudentNip();
            $studentEmail = $ticket->resolveStudentEmail();
        }

        $summary = [
            'id' => $ticket->id,
            'ticket_number' => $ticket->ticket_number,
            'subject' => $ticket->subject,
            'category' => $ticket->category,
            'status' => $ticket->status,
            'student_name' => $studentName,
            'student_nip' => $studentNip,
            'student_email' => $studentEmail,
            'assigned_cs' => $ticket->assignedCs ? [
                'id' => $ticket->assignedCs->id,
                'name' => $ticket->assignedCs->name,
                'availability_status' => $ticket->assignedCs->availability_status,
            ] : null,
            'messages_count' => $ticket->messages_count ?? null,
            'last_message_at' => $ticket->last_message_at?->toIso8601String(),
            'resolved_at' => $ticket->resolved_at?->toIso8601String(),
            'closed_at' => $ticket->closed_at?->toIso8601String(),
            'created_at' => $ticket->created_at?->toIso8601String(),
            'updated_at' => $ticket->updated_at?->toIso8601String(),
        ];

        if ($ticket->relationLoaded('latestMessage')) {
            $latest = $ticket->latestMessage;
            $summary['last_message'] = $latest ? [
                'id' => $latest->id,
                'sender_type' => $latest->sender_type,
                'sender_name' => $latest->resolveSenderName(),
                'source' => $latest->source,
                'message' => $latest->message,
                'message_type' => $latest->message_type,
                'delivery_status' => $latest->delivery_status,
                'sent_at' => $latest->sent_at?->toIso8601String(),
                'created_at' => $latest->created_at?->toIso8601String(),
            ] : null;
        }

        return $summary;
    }

    /**
     * @return array<string, mixed>
     */
    protected function formatTicketMessage(HelpMessage $message): array
    {
        return [
            'id' => $message->id,
            'ticket_id' => $message->ticket_id,
            'sender_type' => $message->sender_type,
            'sender_name' => $message->resolveSenderName(),
            'source' => $message->source,
            'message' => $message->message,
            'message_type' => $message->message_type,
            'attachment' => $message->attachment_path !== null ? [
                'path' => $message->attachment_path,
                'name' => $message->attachment_name,
                'mime' => $message->attachment_mime,
                'size' => $message->attachment_size,
            ] : null,
            'delivery_status' => $message->delivery_status,
            'sent_at' => $message->sent_at?->toIso8601String(),
            'read_at' => $message->read_at?->toIso8601String(),
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }

    protected function unauthenticatedResponse(): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'message' => 'Silakan login terlebih dahulu.',
            'data' => null,
        ], 401);
    }

    protected function forbiddenResponse(string $message): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'message' => $message,
            'data' => null,
        ], 403);
    }

    protected function invalidTicketIdResponse(): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'message' => 'ID tiket tidak valid.',
            'data' => null,
        ], 422);
    }

    protected function ticketNotFoundResponse(): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'message' => 'Tiket tidak ditemukan.',
            'data' => null,
        ], 404);
    }
}
