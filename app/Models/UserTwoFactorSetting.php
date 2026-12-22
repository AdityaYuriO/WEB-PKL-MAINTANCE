<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserTwoFactorSetting extends Model
{
    protected $table = 'user_two_factor_settings';

    protected $fillable = [
        'user_id',
        'secret_encrypted',
        'pending_secret_encrypted',
        'recovery_codes',
        'is_enabled',
        'enabled_at',
        'last_totp_timestamp',
    ];

    protected $hidden = [
        'secret_encrypted',
        'pending_secret_encrypted',
        'recovery_codes',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'enabled_at' => 'datetime',
        'last_totp_timestamp' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
