<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HelpTelegramLog extends Model
{
    use HasFactory;

    protected $table = 'help_telegram_logs';

    protected $fillable = [
        'telegram_update_id',
        'telegram_chat_id',
        'telegram_message_id',
        'event_type',
        'payload',
        'ticket_id',
        'processing_status',
        'error_message',
        'received_at',
        'processed_at',
    ];

    protected $casts = [
        'telegram_update_id' => 'integer',
        'telegram_message_id' => 'integer',
        'payload' => 'array',
        'received_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    /**
     * Tiket terkait update Telegram ini (opsional / nullable, tetap terjangkau jika soft-deleted).
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(HelpTicket::class, 'ticket_id')->withTrashed();
    }
}
