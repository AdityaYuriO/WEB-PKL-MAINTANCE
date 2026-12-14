<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class HelpTicket extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'help_tickets';

    protected $fillable = [
        'ticket_number',
        'student_id',
        'student_name',
        'student_nip',
        'student_email',
        'assigned_cs_id',
        'subject',
        'category',
        'status',
        'last_message_at',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    /**
     * Siswa pemilik tiket (nullable jika akun siswa dihapus).
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * CS penanggung jawab aktif saat ini (menyertakan histori CS soft-deleted).
     */
    public function assignedCs(): BelongsTo
    {
        return $this->belongsTo(HelpCsAgent::class, 'assigned_cs_id')->withTrashed();
    }

    /**
     * Pesan-pesan percakapan dalam tiket ini.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(HelpMessage::class, 'ticket_id');
    }

    /**
     * Pesan terbaru dalam tiket untuk pratinjau ringkasan daftar tiket.
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(HelpMessage::class, 'ticket_id')->latestOfMany('id');
    }

    /**
     * Log webhook Telegram yang terkait dengan tiket ini.
     */
    public function telegramLogs(): HasMany
    {
        return $this->hasMany(HelpTelegramLog::class, 'ticket_id');
    }

    /**
     * Menyalin snapshot identitas dari record User (users.name, users.nip, users.email).
     */
    public function fillStudentSnapshot(User $student): static
    {
        $this->student_id = $student->id;
        $this->student_name = $student->name;
        $this->student_nip = $student->nip;
        $this->student_email = $student->email;

        return $this;
    }

    /**
     * Mengembalikan nama siswa dengan fallback ke snapshot apabila relasi user bernilai null.
     */
    public function resolveStudentName(): string
    {
        return $this->student?->name ?? $this->student_name ?? 'Siswa';
    }

    /**
     * Mengembalikan NIP/NIS siswa (users.nip) dengan fallback ke snapshot.
     */
    public function resolveStudentNip(): ?string
    {
        return $this->student?->nip ?? $this->student_nip;
    }

    /**
     * Mengembalikan email siswa dengan fallback ke snapshot.
     */
    public function resolveStudentEmail(): ?string
    {
        return $this->student?->email ?? $this->student_email;
    }
}
