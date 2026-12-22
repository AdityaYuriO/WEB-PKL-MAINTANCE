<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\AnnouncementDismissal;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AnnouncementService
{
    public const DISK = 'local';

    public const ROOT_DIR = 'announcements';

    public const MAX_UPLOAD_KB = 4096;

    /**
     * @var array<int, string>
     */
    private const ALLOWED_IMAGETYPES = [
        IMAGETYPE_JPEG => 'image/jpeg',
        IMAGETYPE_PNG => 'image/png',
        IMAGETYPE_WEBP => 'image/webp',
    ];

    /**
     * @var array<string, string>
     */
    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * @param  array<string, mixed>  $filters
     */
    public function buildFilteredQuery(array $filters): Builder
    {
        $now = now();
        $query = Announcement::query()
            ->with(['creator:id,name,role', 'updater:id,name,role'])
            ->withCount('dismissals');

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function (Builder $sub) use ($escaped): void {
                $sub->where('title', 'like', '%'.$escaped.'%')
                    ->orWhere('description', 'like', '%'.$escaped.'%');
            });
        }

        $type = trim((string) ($filters['type'] ?? ''));
        if (in_array($type, [Announcement::TYPE_POPUP, Announcement::TYPE_ALERT], true)) {
            $query->where('type', $type);
        }

        $status = trim((string) ($filters['status'] ?? ''));
        if ($status === 'active') {
            $query->currentlyLive($now);
        } elseif ($status === 'scheduled') {
            $query->where('is_active', true)->where('starts_at', '>', $now);
        } elseif ($status === 'expired') {
            $query->where('is_active', true)->where('ends_at', '<', $now);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $role = strtolower(trim((string) ($filters['role'] ?? '')));
        if ($role === 'all') {
            $query->where('target_all_roles', true);
        } elseif ($role !== '' && array_key_exists($role, Announcement::AVAILABLE_ROLES)) {
            $query->forRole($role);
        }

        return $query->orderByDesc('starts_at')->orderByDesc('id');
    }

    /**
     * @return array{total: int, active: int, scheduled: int, expired: int, inactive: int}
     */
    public function buildSummaryStats(?Carbon $now = null): array
    {
        $moment = $now ?? now();

        return [
            'total' => Announcement::query()->count(),
            'active' => Announcement::query()->currentlyLive($moment)->count(),
            'scheduled' => Announcement::query()->where('is_active', true)->where('starts_at', '>', $moment)->count(),
            'expired' => Announcement::query()->where('is_active', true)->where('ends_at', '<', $moment)->count(),
            'inactive' => Announcement::query()->where('is_active', false)->count(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createAnnouncement(array $data, User $actor, ?UploadedFile $image = null): Announcement
    {
        $targetAll = (bool) ($data['target_all_roles'] ?? false);
        $targetRoles = $this->normalizeTargetRoles($targetAll, (array) ($data['target_roles'] ?? []));

        $storedImage = null;
        if ($image instanceof UploadedFile) {
            $storedImage = $this->storeImage($image);
        }

        try {
            return DB::transaction(function () use ($data, $actor, $targetAll, $targetRoles, $storedImage): Announcement {
                return Announcement::query()->create([
                    'title' => trim((string) $data['title']),
                    'description' => trim((string) $data['description']),
                    'type' => (string) $data['type'],
                    'image_path' => $storedImage['path'] ?? null,
                    'image_mime' => $storedImage['mime'] ?? null,
                    'image_size' => $storedImage['size'] ?? null,
                    'target_all_roles' => $targetAll,
                    'target_roles' => $targetAll ? null : $targetRoles,
                    'starts_at' => Carbon::parse((string) $data['starts_at']),
                    'ends_at' => Carbon::parse((string) $data['ends_at']),
                    'is_active' => (bool) ($data['is_active'] ?? true),
                    'period_version' => 1,
                    'created_by' => $actor->id,
                    'updated_by' => $actor->id,
                ]);
            });
        } catch (\Throwable $e) {
            if ($storedImage !== null) {
                $this->deleteStoredImage($storedImage['path']);
            }
            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateAnnouncement(
        Announcement $announcement,
        array $data,
        User $actor,
        ?UploadedFile $image = null,
        bool $removeImage = false
    ): Announcement {
        $targetAll = (bool) ($data['target_all_roles'] ?? false);
        $targetRoles = $this->normalizeTargetRoles($targetAll, (array) ($data['target_roles'] ?? []));

        $newStartsAt = Carbon::parse((string) $data['starts_at']);
        $newEndsAt = Carbon::parse((string) $data['ends_at']);

        $newStoredImage = null;
        if ($image instanceof UploadedFile) {
            $newStoredImage = $this->storeImage($image);
        }

        $oldImageToDelete = null;

        try {
            $updated = DB::transaction(function () use (
                $announcement,
                $data,
                $actor,
                $targetAll,
                $targetRoles,
                $newStartsAt,
                $newEndsAt,
                $newStoredImage,
                $removeImage,
                &$oldImageToDelete
            ): Announcement {
                $locked = Announcement::query()->whereKey($announcement->id)->lockForUpdate()->firstOrFail();

                $periodChanged = ($locked->starts_at?->toDateTimeString() !== $newStartsAt->toDateTimeString())
                    || ($locked->ends_at?->toDateTimeString() !== $newEndsAt->toDateTimeString());

                $attributes = [
                    'title' => trim((string) $data['title']),
                    'description' => trim((string) $data['description']),
                    'type' => (string) $data['type'],
                    'target_all_roles' => $targetAll,
                    'target_roles' => $targetAll ? null : $targetRoles,
                    'starts_at' => $newStartsAt,
                    'ends_at' => $newEndsAt,
                    'is_active' => (bool) ($data['is_active'] ?? $locked->is_active),
                    'updated_by' => $actor->id,
                ];

                if ($periodChanged) {
                    $attributes['period_version'] = (int) $locked->period_version + 1;
                }

                if ($newStoredImage !== null) {
                    if ($locked->image_path) {
                        $oldImageToDelete = $locked->image_path;
                    }
                    $attributes['image_path'] = $newStoredImage['path'];
                    $attributes['image_mime'] = $newStoredImage['mime'];
                    $attributes['image_size'] = $newStoredImage['size'];
                } elseif ($removeImage && $locked->image_path) {
                    $oldImageToDelete = $locked->image_path;
                    $attributes['image_path'] = null;
                    $attributes['image_mime'] = null;
                    $attributes['image_size'] = null;
                }

                $locked->fill($attributes);
                $locked->save();

                return $locked->fresh();
            });
        } catch (\Throwable $e) {
            if ($newStoredImage !== null) {
                $this->deleteStoredImage($newStoredImage['path']);
            }
            throw $e;
        }

        if ($oldImageToDelete !== null) {
            $this->deleteStoredImage($oldImageToDelete);
        }

        return $updated;
    }

    public function toggleStatus(Announcement $announcement, User $actor, ?bool $targetState = null): Announcement
    {
        return DB::transaction(function () use ($announcement, $actor, $targetState): Announcement {
            $locked = Announcement::query()->whereKey($announcement->id)->lockForUpdate()->firstOrFail();
            $locked->is_active = $targetState ?? ! $locked->is_active;
            $locked->updated_by = $actor->id;
            $locked->save();

            return $locked->fresh();
        });
    }

    public function deleteAnnouncement(Announcement $announcement): void
    {
        $imagePath = null;

        DB::transaction(function () use ($announcement, &$imagePath): void {
            $locked = Announcement::query()->whereKey($announcement->id)->lockForUpdate()->first();
            if (! $locked instanceof Announcement) {
                return;
            }

            $imagePath = $locked->image_path;
            $locked->image_path = null;
            $locked->image_mime = null;
            $locked->image_size = null;
            $locked->save();
            $locked->delete();
        });

        if ($imagePath !== null) {
            $this->deleteStoredImage($imagePath);
        }
    }

    /**
     * Mengambil pengumuman aktif sesuai role pengguna yang belum ditutup pada periode tayang berjalan.
     *
     * @return array{popups: Collection<int, Announcement>, alerts: Collection<int, Announcement>}
     */
    public function getVisibleForUser(User $user, ?Carbon $now = null): array
    {
        if (! Schema::hasTable('announcements') || ! Schema::hasTable('announcement_dismissals')) {
            return [
                'popups' => collect(),
                'alerts' => collect(),
            ];
        }

        $role = strtolower(trim((string) $user->role));
        if ($role === '') {
            return [
                'popups' => collect(),
                'alerts' => collect(),
            ];
        }

        $moment = $now ?? now();

        $visible = Announcement::query()
            ->currentlyLive($moment)
            ->forRole($role)
            ->whereNotExists(function ($sub) use ($user): void {
                $sub->select(DB::raw(1))
                    ->from('announcement_dismissals')
                    ->whereColumn('announcement_dismissals.announcement_id', 'announcements.id')
                    ->whereColumn('announcement_dismissals.period_version', 'announcements.period_version')
                    ->where('announcement_dismissals.user_id', $user->id);
            })
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->get();

        return [
            'popups' => $visible->where('type', Announcement::TYPE_POPUP)->values(),
            'alerts' => $visible->where('type', Announcement::TYPE_ALERT)->values(),
        ];
    }

    public function dismissForUser(User $user, Announcement $announcement): void
    {
        AnnouncementDismissal::query()->firstOrCreate(
            [
                'announcement_id' => $announcement->id,
                'user_id' => $user->id,
                'period_version' => (int) $announcement->period_version,
            ],
            [
                'dismissed_at' => now(),
            ]
        );
    }

    /**
     * Memvalidasi magic bytes dan menyimpan gambar pengumuman secara privat di disk local.
     *
     * @return array{path: string, mime: string, size: int}
     */
    public function storeImage(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            throw new InvalidArgumentException('Berkas gambar gagal diunggah atau rusak.');
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw new InvalidArgumentException('Berkas gambar sementara tidak ditemukan.');
        }

        $sizeBytes = (int) ($file->getSize() ?: 0);
        if ($sizeBytes <= 0 || $sizeBytes > self::MAX_UPLOAD_KB * 1024) {
            throw new InvalidArgumentException('Ukuran gambar harus antara 1 byte hingga 4 MB.');
        }

        $imageInfo = @getimagesize($realPath);
        $detectedType = is_array($imageInfo) && isset($imageInfo[2]) ? (int) $imageInfo[2] : 0;
        if (! array_key_exists($detectedType, self::ALLOWED_IMAGETYPES)) {
            throw new InvalidArgumentException('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
        }

        $mime = self::ALLOWED_IMAGETYPES[$detectedType];
        $ext = self::MIME_TO_EXT[$mime];
        $filename = Str::uuid()->toString().'.'.$ext;
        $relativePath = self::ROOT_DIR.'/'.$filename;

        $stream = @fopen($realPath, 'rb');
        if ($stream === false) {
            throw new InvalidArgumentException('Gagal membaca berkas gambar yang diunggah.');
        }

        try {
            $written = Storage::disk(self::DISK)->put($relativePath, $stream);
        } finally {
            fclose($stream);
        }

        if (! $written) {
            throw new InvalidArgumentException('Gagal menyimpan berkas gambar ke server.');
        }

        return [
            'path' => $relativePath,
            'mime' => $mime,
            'size' => $sizeBytes,
        ];
    }

    public function streamImage(Announcement $announcement): BinaryFileResponse
    {
        $path = $this->sanitizeStoredPath($announcement->image_path);
        if ($path === null || ! Storage::disk(self::DISK)->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk(self::DISK)->path($path);
        $mime = $announcement->image_mime ?: 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function deleteStoredImage(?string $path): void
    {
        $sanitized = $this->sanitizeStoredPath($path);
        if ($sanitized === null) {
            return;
        }

        if (Storage::disk(self::DISK)->exists($sanitized)) {
            Storage::disk(self::DISK)->delete($sanitized);
        }
    }

    /**
     * @param  array<int, mixed>  $rawRoles
     * @return array<int, string>
     */
    private function normalizeTargetRoles(bool $targetAll, array $rawRoles): array
    {
        if ($targetAll) {
            return [];
        }

        $allowed = array_keys(Announcement::AVAILABLE_ROLES);
        $cleaned = [];

        foreach ($rawRoles as $role) {
            $normalized = strtolower(trim((string) $role));
            if (in_array($normalized, $allowed, true) && ! in_array($normalized, $cleaned, true)) {
                $cleaned[] = $normalized;
            }
        }

        if ($cleaned === []) {
            throw new InvalidArgumentException('Pilih minimal satu target role atau aktifkan Semua Role.');
        }

        return $cleaned;
    }

    private function sanitizeStoredPath(?string $path): ?string
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        $normalized = str_replace('\\', '/', trim($path));
        if (str_contains($normalized, '..') || ! str_starts_with($normalized, self::ROOT_DIR.'/')) {
            return null;
        }

        return $normalized;
    }
}
