<?php

namespace App\Services;

use App\Models\GalleryAlbum;
use App\Models\GalleryAlbumPhoto;
use App\Models\GalleryModerationLog;
use App\Models\GallerySubmission;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class GalleryPklService
{
    public const SUBMISSIONS_DIR = 'gallery_submissions';
    public const ALBUMS_DIR = 'gallery_albums';

    /**
     * @var array<string, string>
     */
    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/jpg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * @var array<int, string>
     */
    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public function isValidUploadedFilename(string $filename): bool
    {
        if ($filename === '' || $filename !== basename($filename)) {
            return false;
        }

        return preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_\-]{0,120}\.(jpg|jpeg|png|webp)$/i', $filename) === 1;
    }

    public function storeSubmissionPhoto(UploadedFile $file): string
    {
        return $this->storeImageFile($file, self::SUBMISSIONS_DIR, 'gsub');
    }

    public function storeAlbumPhoto(UploadedFile $file): string
    {
        return $this->storeImageFile($file, self::ALBUMS_DIR, 'galb');
    }

    private function storeImageFile(UploadedFile $file, string $directory, string $prefix): string
    {
        $mime = strtolower((string) ($file->getMimeType() ?: ''));
        $ext = self::MIME_TO_EXT[$mime] ?? null;

        if ($ext === null) {
            throw new InvalidArgumentException('Format foto tidak didukung. Gunakan JPG, PNG, atau WebP.');
        }

        $filename = $prefix.'_'.now()->format('Ymd_His').'_'.Str::lower(Str::random(16)).'.'.$ext;
        $stored = Storage::disk('public')->putFileAs($directory, $file, $filename);

        if ($stored === false) {
            throw new InvalidArgumentException('Gagal menyimpan file foto ke penyimpanan.');
        }

        return $filename;
    }

    public function resolveSubmissionPath(string $filename): ?string
    {
        return $this->resolveStoragePath(self::SUBMISSIONS_DIR, $filename);
    }

    public function resolveAlbumUploadPath(string $filename): ?string
    {
        return $this->resolveStoragePath(self::ALBUMS_DIR, $filename);
    }

    public function resolveLegacyImagePath(string $relativePath): ?string
    {
        $normalized = ltrim(str_replace('\\', '/', trim($relativePath)), '/');
        if ($normalized === '' || str_contains($normalized, '..')) {
            return null;
        }

        if (preg_match('#^images/[a-zA-Z0-9_\-]+\.(jpg|jpeg|png|webp)$#i', $normalized) !== 1) {
            return null;
        }

        $baseReal = realpath(public_path('images'));
        $targetReal = realpath(public_path($normalized));
        if ($baseReal === false || $targetReal === false || ! is_file($targetReal)) {
            return null;
        }

        $basePrefix = rtrim($baseReal, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        if (! str_starts_with($targetReal, $basePrefix)) {
            return null;
        }

        return $targetReal;
    }

    public function resolveAlbumFileAbsolutePath(string $source, string $filePath): ?string
    {
        if ($source === GalleryAlbum::SOURCE_LEGACY) {
            return $this->resolveLegacyImagePath($filePath);
        }

        return $this->resolveAlbumUploadPath($filePath);
    }

    public function detectSafeImageMime(string $absolutePath): ?string
    {
        $mime = strtolower((string) (@mime_content_type($absolutePath) ?: ''));

        return in_array($mime, self::ALLOWED_MIMES, true) ? $mime : null;
    }

    public function deleteSubmissionFile(string $filename): bool
    {
        if (! $this->isValidUploadedFilename($filename)) {
            return false;
        }

        $relative = self::SUBMISSIONS_DIR.'/'.$filename;
        $disk = Storage::disk('public');
        if ($disk->exists($relative)) {
            return (bool) $disk->delete($relative);
        }

        return false;
    }

    /**
     * Hapus file foto album yang diunggah saja. File legacy di public/images TIDAK pernah dihapus.
     */
    public function deleteAlbumUploadIfUnused(string $filename): bool
    {
        if (! $this->isValidUploadedFilename($filename)) {
            return false;
        }

        $stillUsedAsCover = GalleryAlbum::query()
            ->where('cover_source', GalleryAlbum::SOURCE_UPLOAD)
            ->where('cover_path', $filename)
            ->exists();

        if ($stillUsedAsCover) {
            return false;
        }

        $stillUsedInPhotos = GalleryAlbumPhoto::query()
            ->where('source', GalleryAlbumPhoto::SOURCE_UPLOAD)
            ->where('file_path', $filename)
            ->exists();

        if ($stillUsedInPhotos) {
            return false;
        }

        $relative = self::ALBUMS_DIR.'/'.$filename;
        $disk = Storage::disk('public');
        if ($disk->exists($relative)) {
            return (bool) $disk->delete($relative);
        }

        return false;
    }

    public function sanitizePlainText(?string $value, int $maxLength = 2000): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", (string) ($value ?? ''));
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text) ?? '';
        $text = strip_tags($text);
        $text = trim($text);

        return Str::limit($text, $maxLength, '');
    }

    public function resolveStudentClassLabel(User $user): ?string
    {
        $user->loadMissing('kelas:id,kelas,name_kelas');
        $kelas = $user->kelas;
        if (! $kelas) {
            return null;
        }

        $label = trim(implode(' ', array_filter([
            trim((string) ($kelas->kelas ?? '')),
            trim((string) ($kelas->name_kelas ?? '')),
        ], fn (string $part) => $part !== '')));

        return $label !== '' ? Str::limit($label, 120, '') : null;
    }

    public function isActiveStudent(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return strtolower(trim((string) $user->role)) === 'siswa'
            && strtolower(trim((string) ($user->status ?? ''))) !== 'alumni';
    }

    public function generateUniqueAlbumSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'album-kegiatan';
        }
        $base = Str::limit($base, 175, '');

        $slug = $base;
        $counter = 2;

        while (
            GalleryAlbum::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function nextAlbumSortOrder(): int
    {
        return ((int) GalleryAlbum::query()->max('sort_order')) + 1;
    }

    public function moveAlbum(GalleryAlbum $album, string $direction): void
    {
        DB::transaction(function () use ($album, $direction): void {
            $albums = GalleryAlbum::query()->ordered()->get(['id', 'sort_order'])->values();
            $index = $albums->search(fn (GalleryAlbum $row) => (int) $row->id === (int) $album->id);
            if ($index === false) {
                return;
            }

            $target = $direction === 'up' ? $index - 1 : $index + 1;
            if ($target < 0 || $target >= $albums->count()) {
                return;
            }

            $ids = $albums->pluck('id')->all();
            $tmp = $ids[$index];
            $ids[$index] = $ids[$target];
            $ids[$target] = $tmp;

            foreach ($ids as $pos => $id) {
                GalleryAlbum::query()->whereKey($id)->update(['sort_order' => $pos + 1]);
            }
        });
    }

    public function moveAlbumPhoto(GalleryAlbum $album, GalleryAlbumPhoto $photo, string $direction): void
    {
        if ((int) $photo->album_id !== (int) $album->id) {
            return;
        }

        DB::transaction(function () use ($album, $photo, $direction): void {
            $photos = $album->photos()->get(['id', 'sort_order'])->values();
            $index = $photos->search(fn (GalleryAlbumPhoto $row) => (int) $row->id === (int) $photo->id);
            if ($index === false) {
                return;
            }

            $target = $direction === 'up' ? $index - 1 : $index + 1;
            if ($target < 0 || $target >= $photos->count()) {
                return;
            }

            $ids = $photos->pluck('id')->all();
            $tmp = $ids[$index];
            $ids[$index] = $ids[$target];
            $ids[$target] = $tmp;

            foreach ($ids as $pos => $id) {
                GalleryAlbumPhoto::query()->whereKey($id)->update(['sort_order' => $pos + 1]);
            }
        });
    }

    public function normalizeAlbumPhotoOrders(GalleryAlbum $album): void
    {
        DB::transaction(function () use ($album): void {
            $ids = $album->photos()->pluck('id')->all();
            foreach ($ids as $pos => $id) {
                GalleryAlbumPhoto::query()->whereKey($id)->update(['sort_order' => $pos + 1]);
            }
        });
    }

    public function logModeration(
        ?GallerySubmission $submission,
        string $title,
        ?string $studentName,
        User $actor,
        string $action,
        ?string $reason = null
    ): void {
        GalleryModerationLog::query()->create([
            'submission_id' => $submission?->id,
            'submission_title' => Str::limit($title, 180, ''),
            'student_name' => $studentName !== null ? Str::limit($studentName, 180, '') : null,
            'actor_id' => $actor->id,
            'actor_name' => Str::limit((string) $actor->name, 180, ''),
            'action' => $action,
            'reason' => $reason !== null && trim($reason) !== '' ? Str::limit(trim($reason), 1000, '') : null,
            'created_at' => now(),
        ]);
    }

    /**
     * Susun feed publik gabungan: Album Resmi (published) + Dokumentasi Siswa (approved).
     * Mengembalikan item aman tanpa data pribadi berlebihan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLandingFeed(): array
    {
        if (! Schema::hasTable('gallery_albums')) {
            return $this->fallbackLegacyFeed();
        }

        $items = [];

        $albums = GalleryAlbum::published()
            ->with('photos')
            ->ordered()
            ->get();

        foreach ($albums as $album) {
            $coverUrl = $album->coverUrl();
            $photos = [];
            foreach ($album->photos as $photo) {
                $photos[] = [
                    'url' => $photo->photoUrl(),
                    'caption' => (string) ($photo->caption ?? ''),
                    'alt' => (string) ($photo->alt_text ?: ($photo->caption ?: $album->title)),
                ];
            }

            if ($coverUrl === null && empty($photos)) {
                continue;
            }

            if ($coverUrl === null) {
                $coverUrl = $photos[0]['url'];
            }

            if (empty($photos)) {
                $photos[] = [
                    'url' => $coverUrl,
                    'caption' => (string) ($album->description ?? ''),
                    'alt' => $album->title,
                ];
            }

            $dateDisplay = trim((string) ($album->period_label ?? ''));
            if ($dateDisplay === '' && $album->event_date) {
                $dateDisplay = $album->event_date->translatedFormat('d M Y');
            }

            $items[] = [
                'id' => 'album-'.$album->id,
                'kind' => 'album',
                'source_label' => 'Album Resmi',
                'title' => $album->title,
                'description' => (string) ($album->description ?? ''),
                'date_label' => $dateDisplay,
                'student_name' => '',
                'student_class' => '',
                'cover_url' => $coverUrl,
                'cover_alt' => $photos[0]['alt'] ?? $album->title,
                'photo_count' => count($photos),
                'photos' => $photos,
            ];
        }

        if (Schema::hasTable('gallery_submissions')) {
            $submissions = GallerySubmission::approved()
                ->orderByDesc('approved_at')
                ->orderByDesc('activity_date')
                ->orderByDesc('id')
                ->get([
                    'id',
                    'student_name',
                    'student_class',
                    'title',
                    'description',
                    'activity_date',
                    'photo_filename',
                    'status',
                    'approved_at',
                ]);

            foreach ($submissions as $submission) {
                $photoUrl = $submission->photoUrl();
                $items[] = [
                    'id' => 'student-'.$submission->id,
                    'kind' => 'student',
                    'source_label' => 'Dokumentasi Siswa',
                    'title' => $submission->title,
                    'description' => (string) $submission->description,
                    'date_label' => $submission->activity_date ? $submission->activity_date->translatedFormat('d M Y') : '',
                    'student_name' => $submission->student_name,
                    'student_class' => (string) ($submission->student_class ?? ''),
                    'cover_url' => $photoUrl,
                    'cover_alt' => $submission->title,
                    'photo_count' => 1,
                    'photos' => [
                        [
                            'url' => $photoUrl,
                            'caption' => $submission->description,
                            'alt' => $submission->title,
                        ],
                    ],
                ];
            }
        }

        return $items;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fallbackLegacyFeed(): array
    {
        $legacy = [
            ['title' => 'Jurusan PPLG', 'path' => 'images/pkl1.jpg', 'alt' => 'Kegiatan PKL Jurusan PPLG'],
            ['title' => 'Seni Karawitan', 'path' => 'images/pkl2.jpg', 'alt' => 'Kegiatan PKL Seni Karawitan'],
            ['title' => 'DPIB', 'path' => 'images/pkl3.jpg', 'alt' => 'Kegiatan PKL DPIB'],
            ['title' => 'Manajemen', 'path' => 'images/pkl4.jpg', 'alt' => 'Kegiatan PKL Manajemen'],
            ['title' => 'TJKT', 'path' => 'images/pkl5.jpg', 'alt' => 'Kegiatan PKL TJKT'],
        ];

        $items = [];
        foreach ($legacy as $idx => $row) {
            if (! is_file(public_path($row['path']))) {
                continue;
            }
            $url = asset($row['path']);
            $items[] = [
                'id' => 'legacy-'.$idx,
                'kind' => 'album',
                'source_label' => 'Album Resmi',
                'title' => $row['title'],
                'description' => '',
                'date_label' => '',
                'student_name' => '',
                'student_class' => '',
                'cover_url' => $url,
                'cover_alt' => $row['alt'],
                'photo_count' => 1,
                'photos' => [
                    ['url' => $url, 'caption' => '', 'alt' => $row['alt']],
                ],
            ];
        }

        return $items;
    }

    private function resolveStoragePath(string $directory, string $filename): ?string
    {
        if (! $this->isValidUploadedFilename($filename)) {
            return null;
        }

        $disk = Storage::disk('public');
        $baseReal = realpath($disk->path($directory));
        $targetReal = realpath($disk->path($directory.'/'.$filename));
        if ($baseReal === false || $targetReal === false || ! is_file($targetReal)) {
            return null;
        }

        $basePrefix = rtrim($baseReal, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        if (! str_starts_with($targetReal, $basePrefix)) {
            return null;
        }

        return $targetReal;
    }
}
