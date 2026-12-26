<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniPrivacyCleanupLog extends Model
{
    protected $table = 'alumni_privacy_cleanup_logs';

    protected $fillable = [
        'user_id',
        'batch_id',
        'cleaned_by',
        'actor_role',
        'categories_cleaned',
        'counts_summary',
        'cleaned_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'batch_id' => 'integer',
        'cleaned_by' => 'integer',
        'categories_cleaned' => 'array',
        'counts_summary' => 'array',
        'cleaned_at' => 'datetime',
    ];

    public function cleaner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleaned_by');
    }
}
