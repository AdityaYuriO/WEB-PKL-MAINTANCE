<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryAlbum extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    public const ALLOWED_STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PUBLISHED,
        self::STATUS_ARCHIVED,
    ];

    public const SOURCE_UPLOAD = 'upload';
    public const SOURCE_LEGACY = 'legacy';

    protected $table = 'gallery_albums';

    protected $fillable = [
        'legacy_key',
        'title',
        'slug',
        'description',
        'period_label',
        'event_date',
        'cover_source',
        'cover_path',
        'status',
        'sort_order',
        'is_legacy',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'published_at' => 'datetime',
        'sort_order' => 'integer',
        'is_legacy' => 'boolean',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(GalleryAlbumPhoto::class, 'album_id')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('event_date')
            ->orderBy('id', 'asc');
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'Publik',
            self::STATUS_ARCHIVED => 'Arsip',
            default => 'Draft',
        };
    }

    public function coverUrl(): ?string
    {
        if (! empty($this->cover_path)) {
            return route('gallery.media.album-cover', ['album' => $this->id], false);
        }

        $firstPhoto = $this->relationLoaded('photos')
            ? $this->photos->first()
            : $this->photos()->first();

        return $firstPhoto?->photoUrl();
    }
}
