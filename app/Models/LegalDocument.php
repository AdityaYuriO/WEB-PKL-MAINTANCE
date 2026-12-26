<?php

namespace App\Models;

use App\Support\LegalDocumentDefaults;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegalDocument extends Model
{
    public const SLUG_TERMS = LegalDocumentDefaults::SLUG_TERMS;

    public const SLUG_PRIVACY = LegalDocumentDefaults::SLUG_PRIVACY;

    /**
     * @var array<int, string>
     */
    public const ALLOWED_SLUGS = [
        self::SLUG_TERMS,
        self::SLUG_PRIVACY,
    ];

    /**
     * @var array<int, string>
     */
    public const MANAGER_ROLES = [
        'administrator',
        'hubin',
    ];

    protected $table = 'legal_documents';

    protected $fillable = [
        'slug',
        'title',
        'content_markdown',
        'published_at',
        'updated_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function isManager(?User $user): bool
    {
        if (! $user instanceof User) {
            return false;
        }

        $role = strtolower(trim((string) ($user->role ?? '')));

        return in_array($role, self::MANAGER_ROLES, true);
    }
}
