<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Announcement extends Model
{
    use SoftDeletes;

    public const TYPE_POPUP = 'popup';

    public const TYPE_ALERT = 'alert';

    /**
     * @var array<int, string>
     */
    public const MANAGER_ROLES = [
        'administrator',
        'hubin',
    ];

    /**
     * @var array<string, string>
     */
    public const AVAILABLE_ROLES = [
        'administrator' => 'Administrator',
        'hubin' => 'Hubin',
        'siswa' => 'Siswa',
        'guru' => 'Guru',
        'kaprog' => 'Kaprog',
        'iduka' => 'IDUKA',
        'persuratan' => 'Persuratan',
        'ppkl' => 'PPKL',
        'orangtua' => 'Orang Tua',
        'psekolah' => 'Pengurus Sekolah',
        'kepsek' => 'Kepala Sekolah',
        'pendamping' => 'Pendamping',
    ];

    protected $table = 'announcements';

    protected $fillable = [
        'title',
        'description',
        'type',
        'image_path',
        'image_mime',
        'image_size',
        'target_all_roles',
        'target_roles',
        'starts_at',
        'ends_at',
        'is_active',
        'period_version',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'target_all_roles' => 'boolean',
        'target_roles' => 'array',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'period_version' => 'integer',
        'image_size' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function dismissals(): HasMany
    {
        return $this->hasMany(AnnouncementDismissal::class, 'announcement_id');
    }

    public function scopeCurrentlyLive(Builder $query, ?Carbon $now = null): Builder
    {
        $moment = $now ?? now();

        return $query
            ->where('is_active', true)
            ->where('starts_at', '<=', $moment)
            ->where('ends_at', '>=', $moment);
    }

    public function scopeForRole(Builder $query, string $role): Builder
    {
        $normalized = strtolower(trim($role));

        return $query->where(function (Builder $sub) use ($normalized): void {
            $sub->where('target_all_roles', true)
                ->orWhereJsonContains('target_roles', $normalized);
        });
    }

    public function isCurrentlyLive(?Carbon $now = null): bool
    {
        if (! $this->is_active || ! $this->starts_at || ! $this->ends_at) {
            return false;
        }

        $moment = $now ?? now();

        return $this->starts_at->lessThanOrEqualTo($moment)
            && $this->ends_at->greaterThanOrEqualTo($moment);
    }

    public function targetsRole(string $role): bool
    {
        if ($this->target_all_roles) {
            return true;
        }

        $normalized = strtolower(trim($role));
        $roles = is_array($this->target_roles) ? $this->target_roles : [];

        return in_array($normalized, $roles, true);
    }

    public function scheduleStatus(?Carbon $now = null): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        $moment = $now ?? now();

        if ($this->starts_at && $this->starts_at->greaterThan($moment)) {
            return 'scheduled';
        }

        if ($this->ends_at && $this->ends_at->lessThan($moment)) {
            return 'expired';
        }

        return 'active';
    }

    public function scheduleStatusLabel(?Carbon $now = null): string
    {
        return match ($this->scheduleStatus($now)) {
            'active' => 'Tayang',
            'scheduled' => 'Terjadwal',
            'expired' => 'Berakhir',
            default => 'Nonaktif',
        };
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_ALERT ? 'Alert' : 'Popup';
    }

    /**
     * @return array<int, string>
     */
    public function targetRoleLabels(): array
    {
        if ($this->target_all_roles) {
            return ['Semua Role'];
        }

        $roles = is_array($this->target_roles) ? $this->target_roles : [];
        $labels = [];
        foreach ($roles as $role) {
            $labels[] = self::AVAILABLE_ROLES[$role] ?? ucfirst((string) $role);
        }

        return $labels;
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return route('announcements.media', ['announcement' => $this->id]);
    }
}
