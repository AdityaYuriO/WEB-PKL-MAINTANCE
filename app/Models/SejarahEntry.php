<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SejarahEntry extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public const ALLOWED_STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PUBLISHED,
    ];

    public const CATEGORY_AWAL_MULA = 'awal_mula';
    public const CATEGORY_TUJUAN = 'tujuan';
    public const CATEGORY_PROSES_TEKNOLOGI = 'proses_teknologi';
    public const CATEGORY_RIWAYAT_PEMBARUAN = 'riwayat_pembaruan';
    public const CATEGORY_TIM_KONTRIBUTOR = 'tim_kontributor';
    public const CATEGORY_PENCAPAIAN = 'pencapaian';

    /**
     * @var array<string, string>
     */
    public const CATEGORIES = [
        self::CATEGORY_AWAL_MULA => 'Awal Mula & Latar Belakang',
        self::CATEGORY_TUJUAN => 'Tujuan & Alasan Pengembangan',
        self::CATEGORY_PROSES_TEKNOLOGI => 'Proses Pembuatan & Teknologi',
        self::CATEGORY_RIWAYAT_PEMBARUAN => 'Riwayat Pengembangan & Pembaruan',
        self::CATEGORY_TIM_KONTRIBUTOR => 'Tim, Kontributor & Peran',
        self::CATEGORY_PENCAPAIAN => 'Perjalanan & Pencapaian',
    ];

    protected $table = 'sejarah_entries';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'period_label',
        'event_date',
        'excerpt',
        'content_html',
        'team_members',
        'photos',
        'status',
        'sort_order',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'team_members' => 'array',
        'photos' => 'array',
        'event_date' => 'date',
        'published_at' => 'datetime',
        'sort_order' => 'integer',
    ];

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
            ->orderByRaw('CASE WHEN event_date IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('event_date', 'asc')
            ->orderBy('id', 'asc');
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst(str_replace('_', ' ', (string) $this->category));
    }

    /**
     * @return array<int, array{name: string, role: string}>
     */
    public function normalizedTeamMembers(): array
    {
        $rows = is_array($this->team_members) ? $this->team_members : [];
        $result = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $name = trim((string) ($row['name'] ?? ''));
            $role = trim((string) ($row['role'] ?? ''));
            if ($name === '') {
                continue;
            }
            $result[] = [
                'name' => $name,
                'role' => $role,
            ];
        }

        return $result;
    }

    /**
     * @return array<int, array{filename: string, caption: string, alt: string, url: string}>
     */
    public function normalizedPhotos(): array
    {
        $rows = is_array($this->photos) ? $this->photos : [];
        $result = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $filename = basename(trim((string) ($row['filename'] ?? '')));
            if ($filename === '' || preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_\-]{0,120}\.(jpg|jpeg|png|webp)$/i', $filename) !== 1) {
                continue;
            }
            $caption = trim((string) ($row['caption'] ?? ''));
            $alt = trim((string) ($row['alt'] ?? ''));

            $result[] = [
                'filename' => $filename,
                'caption' => $caption,
                'alt' => $alt !== '' ? $alt : ($caption !== '' ? $caption : $this->title),
                'url' => route('sejarah.media', ['filename' => $filename], false),
            ];
        }

        return $result;
    }
}
