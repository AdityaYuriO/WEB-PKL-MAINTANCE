<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnouncementDismissal extends Model
{
    public $timestamps = false;

    protected $table = 'announcement_dismissals';

    protected $fillable = [
        'announcement_id',
        'user_id',
        'period_version',
        'dismissed_at',
    ];

    protected $casts = [
        'period_version' => 'integer',
        'dismissed_at' => 'datetime',
    ];

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class, 'announcement_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
