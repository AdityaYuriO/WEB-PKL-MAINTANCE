<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class StudentRegistrationLink extends Model
{
    use SoftDeletes;

    protected $table = 'student_registration_links';

    protected $fillable = [
        'label',
        'slug',
        'token_hash',
        'token_encrypted',
        'max_uses',
        'used_count',
        'expires_at',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'token_hash',
        'token_encrypted',
    ];

    protected $casts = [
        'max_uses' => 'integer',
        'used_count' => 'integer',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(StudentRegistrationUsage::class, 'registration_link_id');
    }

    public function remainingQuota(): int
    {
        return max(0, (int) $this->max_uses - (int) $this->used_count);
    }

    public function statusKey(?Carbon $now = null): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        $moment = $now ?? now();

        if ($this->expires_at && $this->expires_at->lessThan($moment)) {
            return 'expired';
        }

        if ($this->remainingQuota() <= 0) {
            return 'quota_full';
        }

        return 'active';
    }

    public function statusLabel(?Carbon $now = null): string
    {
        return match ($this->statusKey($now)) {
            'active' => 'Aktif',
            'expired' => 'Kedaluwarsa',
            'quota_full' => 'Kuota Habis',
            default => 'Nonaktif',
        };
    }

    public function isUsable(?Carbon $now = null): bool
    {
        return $this->statusKey($now) === 'active';
    }

    public function publicUrl(): string
    {
        return route('student-registration.show', ['slug' => $this->slug]);
    }
}
