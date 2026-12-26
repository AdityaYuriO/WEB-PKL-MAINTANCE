<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryModerationLog extends Model
{
    use HasFactory;

    public const ACTION_APPROVED = 'approved';
    public const ACTION_REJECTED = 'rejected';
    public const ACTION_EDITED = 'edited';
    public const ACTION_DELETED = 'deleted';

    public $timestamps = false;

    protected $table = 'gallery_moderation_logs';

    protected $fillable = [
        'submission_id',
        'submission_title',
        'student_name',
        'actor_id',
        'actor_name',
        'action',
        'reason',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(GallerySubmission::class, 'submission_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            self::ACTION_APPROVED => 'Disetujui',
            self::ACTION_REJECTED => 'Ditolak',
            self::ACTION_EDITED => 'Diubah Admin',
            self::ACTION_DELETED => 'Dihapus',
            default => ucfirst((string) $this->action),
        };
    }
}
