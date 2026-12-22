<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserWebauthnCredential extends Model
{
    protected $table = 'user_webauthn_credentials';

    protected $fillable = [
        'user_id',
        'credential_id_hash',
        'credential_id',
        'public_key',
        'sign_count',
        'aaguid',
        'transports',
        'device_label',
        'last_used_at',
    ];

    protected $hidden = [
        'public_key',
        'credential_id_hash',
    ];

    protected $casts = [
        'sign_count' => 'integer',
        'transports' => 'array',
        'last_used_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
