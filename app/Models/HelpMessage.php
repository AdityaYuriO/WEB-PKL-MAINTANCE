<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HelpMessage extends Model
{
    use HasFactory;

    protected $table = 'help_messages';

    protected $fillable = [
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
        'attachment_expires_at',
        'telegram_chat_id',
        'telegram_message_id',
        'delivery_status',
        'sent_at',
        'read_at',
        'edited_at',
        'deleted_at',
    ];

    protected $casts = [
        'attachment_size' => 'integer',
        'attachment_expires_at' => 'datetime',
        'telegram_message_id' => 'integer',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'edited_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Tiket induk dari pesan percakapan (tetap terjangkau meski tiket soft-deleted).
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(HelpTicket::class, 'ticket_id')->withTrashed();
    }

    /**
     * Pengirim dari tabel users (siswa atau staf WebPKL, nullable).
     */
    public function senderUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    /**
     * Pengirim dari tabel help_cs_agents (nullable, menjaga histori CS soft-deleted).
     */
    public function senderCs(): BelongsTo
    {
        return $this->belongsTo(HelpCsAgent::class, 'sender_cs_id')->withTrashed();
    }

    /**
     * Mengembalikan nama pengirim dengan fallback snapshot dan relasi yang tersedia.
     */
    public function resolveSenderName(): string
    {
        if (filled($this->sender_name)) {
            return $this->sender_name;
        }

        return match ($this->sender_type) {
            'system' => 'Sistem',
            'cs' => $this->senderCs?->name ?? 'Customer Service',
            default => $this->senderUser?->name ?? 'Siswa',
        };
    }
}
