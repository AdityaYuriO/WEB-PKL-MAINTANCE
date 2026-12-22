<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPwaInstallation extends Model
{
    public $timestamps = false;

    protected $table = 'user_pwa_installations';

    protected $fillable = [
        'user_id',
        'device_key_hash',
        'first_pwa_login_at',
        'last_pwa_login_at',
    ];

    protected $casts = [
        'first_pwa_login_at' => 'datetime',
        'last_pwa_login_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
