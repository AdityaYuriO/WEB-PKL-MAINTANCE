<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentRegistrationUsage extends Model
{
    public $timestamps = false;

    protected $table = 'student_registration_usages';

    protected $fillable = [
        'registration_link_id',
        'user_id',
        'registered_at',
        'ip_address',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
    ];

    public function link(): BelongsTo
    {
        return $this->belongsTo(StudentRegistrationLink::class, 'registration_link_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
