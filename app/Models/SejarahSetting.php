<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SejarahSetting extends Model
{
    use HasFactory;

    public const DEFAULT_PAGE_TITLE = 'Sejarah Tata Riksa K-One';

    protected $table = 'sejarah_settings';

    protected $fillable = [
        'page_title',
        'page_subtitle',
        'seo_title',
        'meta_description',
        'preview_image',
        'organization_name',
        'organization_url',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function currentOrNew(): self
    {
        $existing = static::query()->orderBy('id')->first();
        if ($existing instanceof self) {
            return $existing;
        }

        return new self([
            'page_title' => self::DEFAULT_PAGE_TITLE,
            'page_subtitle' => null,
            'seo_title' => null,
            'meta_description' => null,
            'preview_image' => null,
            'organization_name' => null,
            'organization_url' => null,
        ]);
    }

    public function previewImageUrl(): ?string
    {
        $filename = trim((string) ($this->preview_image ?? ''));
        if ($filename === '') {
            return null;
        }

        return route('sejarah.media', ['filename' => basename($filename)]);
    }
}
