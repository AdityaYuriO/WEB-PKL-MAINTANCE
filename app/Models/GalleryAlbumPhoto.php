<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryAlbumPhoto extends Model
{
    use HasFactory;

    public const SOURCE_UPLOAD = 'upload';
    public const SOURCE_LEGACY = 'legacy';

    protected $table = 'gallery_album_photos';

    protected $fillable = [
        'album_id',
        'source',
        'file_path',
        'caption',
        'alt_text',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'album_id');
    }

    public function photoUrl(): string
    {
        return route('gallery.media.album-photo', ['photo' => $this->id], false);
    }
}
