<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentRecapAiResult extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    public const SOURCE_AI = 'ai';

    public const SOURCE_FALLBACK = 'fallback';

    public const SOURCE_SYSTEM = 'system';

    protected $table = 'student_recap_ai_results';

    protected $fillable = [
        'user_id',
        'period_year',
        'status',
        'source',
        'provider',
        'model',
        'stats_fingerprint',
        'predicate',
        'reason',
        'appreciation',
        'has_specific_predicate',
        'prompt_tokens',
        'completion_tokens',
        'total_tokens',
        'attempts',
        'error_code',
        'locked_at',
        'processed_at',
        'regenerated_by',
        'regenerated_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'period_year' => 'integer',
        'has_specific_predicate' => 'boolean',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'total_tokens' => 'integer',
        'attempts' => 'integer',
        'locked_at' => 'datetime',
        'processed_at' => 'datetime',
        'regenerated_by' => 'integer',
        'regenerated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function regenerator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'regenerated_by');
    }

    /**
     * @return array{predikat: string, alasan: string, apresiasi: string, source: string, has_specific_predicate: bool, status: string}
     */
    public function toPredicatePayload(): array
    {
        return [
            'predikat' => (string) ($this->predicate ?: 'Apresiasi 2026'),
            'alasan' => (string) ($this->reason ?: ''),
            'apresiasi' => (string) ($this->appreciation ?: ''),
            'source' => (string) ($this->source ?: self::SOURCE_FALLBACK),
            'has_specific_predicate' => (bool) $this->has_specific_predicate,
            'status' => (string) ($this->status ?: self::STATUS_COMPLETED),
        ];
    }
}
