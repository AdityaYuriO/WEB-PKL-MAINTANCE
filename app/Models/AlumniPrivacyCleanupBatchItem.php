<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniPrivacyCleanupBatchItem extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SUCCEEDED = 'succeeded';
    public const STATUS_FAILED = 'failed';
    public const STATUS_SKIPPED = 'skipped';

    protected $table = 'alumni_privacy_cleanup_batch_items';

    protected $fillable = [
        'batch_id',
        'user_id',
        'user_nip',
        'status',
        'attempts',
        'summary',
        'error_message',
        'processed_at',
    ];

    protected $casts = [
        'batch_id' => 'integer',
        'user_id' => 'integer',
        'attempts' => 'integer',
        'summary' => 'array',
        'processed_at' => 'datetime',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(AlumniPrivacyCleanupBatch::class, 'batch_id');
    }
}
