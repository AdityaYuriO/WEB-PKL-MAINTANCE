<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HelpCsAgent extends Model
{
    use HasFactory, SoftDeletes;

    public const ALLOWED_WEB_ROLES = [
        'hubin',
        'administrator',
        'persuratan',
        'kaprog',
        'guru',
        'psekolah',
        'kepsek',
        'pendamping',
        'cs',
    ];

    protected $table = 'help_cs_agents';

    protected $fillable = [
        'user_id',
        'name',
        'telegram_chat_id',
        'telegram_username',
        'is_active',
        'availability_status',
        'verification_code',
        'verification_expires_at',
        'telegram_verified_at',
        'last_active_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'verification_expires_at' => 'datetime',
        'telegram_verified_at' => 'datetime',
        'last_active_at' => 'datetime',
    ];

    /**
     * Akun pengguna WebPKL terkait (opsional / nullable).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Daftar tiket bantuan yang ditugaskan ke CS ini.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(HelpTicket::class, 'assigned_cs_id');
    }

    /**
     * Daftar pesan percakapan yang dikirim oleh CS ini.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(HelpMessage::class, 'sender_cs_id');
    }

    /**
     * Memeriksa apakah akun pengguna WebPKL memiliki role staf dan status aktif yang diizinkan bertindak sebagai CS.
     */
    public static function hasAllowedWebRole(?User $user): bool
    {
        if (! ($user instanceof User) || ! $user->exists || $user->id === null) {
            return false;
        }

        if (! in_array($user->role, self::ALLOWED_WEB_ROLES, true)) {
            return false;
        }

        $status = $user->getAttribute('status');

        return $status === null || $status === 'aktif';
    }

    /**
     * Mengambil record HelpCsAgent aktif (tidak terhapus) yang tertaut ke akun login WebPKL.
     * Keberadaan akun Telegram tanpa tautan user_id WebPKL yang sah tidak memberikan akses.
     */
    public static function resolveActiveWebAgent(?User $user, bool $lockForUpdate = false): ?self
    {
        if (! self::hasAllowedWebRole($user)) {
            return null;
        }

        $query = static::query()
            ->where('user_id', $user->id)
            ->where('is_active', true);

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /**
     * Scope agen CS aktif dan siap menerima tiket.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('availability_status', 'online')
            ->whereNotNull('telegram_chat_id')
            ->whereNotNull('telegram_verified_at');
    }
}
