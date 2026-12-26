<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlumniPrivacyCleanupBatch extends Model
{
    public const MANAGER_ROLES = ['administrator', 'hubin'];

    public const STATUS_QUEUED = 'queued';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_COMPLETED_WITH_ERRORS = 'completed_with_errors';
    public const STATUS_FAILED = 'failed';

    protected $table = 'alumni_privacy_cleanup_batches';

    protected $fillable = [
        'initiated_by',
        'actor_role',
        'scope',
        'status',
        'total_target',
        'processed_count',
        'succeeded_count',
        'failed_count',
        'skipped_count',
        'cleaned_categories',
        'last_error_summary',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'initiated_by' => 'integer',
        'total_target' => 'integer',
        'processed_count' => 'integer',
        'succeeded_count' => 'integer',
        'failed_count' => 'integer',
        'skipped_count' => 'integer',
        'cleaned_categories' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(AlumniPrivacyCleanupBatchItem::class, 'batch_id');
    }

    public function isActive(): bool
    {
        return in_array($this->status, [self::STATUS_QUEUED, self::STATUS_PROCESSING], true);
    }

    public function progressPercent(): int
    {
        if ($this->total_target <= 0) {
            return $this->isActive() ? 0 : 100;
        }

        return (int) min(100, floor(($this->processed_count / $this->total_target) * 100));
    }
}
