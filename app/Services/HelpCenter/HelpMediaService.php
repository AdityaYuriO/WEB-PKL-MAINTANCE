<?php

namespace App\Services\HelpCenter;

use App\Models\HelpMessage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HelpMediaService
{
    public const RETENTION_HOURS = 48;

    public const MAX_UPLOAD_KB = 5120;

    private const DISK = 'local';

    private const ROOT_DIR = 'help_center_media';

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
     * Memvalidasi magic byte & MIME gambar (JPEG/PNG/WebP), lalu menyimpannya secara aman di disk privat.
     *
     * @return array{path: string, name: string, mime: string, size: int, expires_at: \Illuminate\Support\Carbon}
     */
    public function storeUploadedPhoto(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            throw new InvalidArgumentException('Berkas foto gagal diunggah atau rusak.');
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw new InvalidArgumentException('Berkas foto sementara tidak ditemukan.');
        }

        $imageInfo = @getimagesize($realPath);
        $detectedType = is_array($imageInfo) && isset($imageInfo[2]) ? (int) $imageInfo[2] : 0;
        if (! array_key_exists($detectedType, self::ALLOWED_IMAGETYPES)) {
            throw new InvalidArgumentException('Format foto harus berupa gambar JPEG, PNG, atau WebP yang valid.');
        }

        $canonicalMime = self::ALLOWED_IMAGETYPES[$detectedType];
        $extension = self::MIME_TO_EXT[$canonicalMime];

        $subDir = self::ROOT_DIR.'/'.now()->format('Y/m');
        $fileName = Str::uuid()->toString().'.'.$extension;
        $storedPath = Storage::disk(self::DISK)->putFileAs($subDir, $file, $fileName);

        if (! is_string($storedPath) || $storedPath === '') {
            throw new InvalidArgumentException('Gagal menyimpan foto ke penyimpanan server.');
        }

        $baseName = pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME);
        $cleanBase = trim((string) preg_replace('/[^\p{L}\p{N}._-]+/u', '-', $baseName), '-_. ');
        $displayName = Str::limit($cleanBase !== '' ? $cleanBase : 'foto', 120, '').'.'.$extension;

        $size = (int) ($file->getSize() ?: Storage::disk(self::DISK)->size($storedPath));

        return [
            'path' => $storedPath,
            'name' => $displayName,
            'mime' => $canonicalMime,
            'size' => $size,
            'expires_at' => now()->addHours(self::RETENTION_HOURS),
        ];
    }

    public function deleteStoredFile(?string $relativePath): bool
    {
        if (! is_string($relativePath)) {
            return false;
        }

        $clean = str_replace('\\', '/', trim($relativePath));
        if ($clean === '' || ! str_starts_with($clean, self::ROOT_DIR.'/') || str_contains($clean, '..')) {
            return false;
        }

        $disk = Storage::disk(self::DISK);
        if (! $disk->exists($clean)) {
            return false;
        }

        return (bool) $disk->delete($clean);
    }

    public function isExpired(HelpMessage $message): bool
    {
        if ($message->attachment_path === null) {
            return false;
        }

        if ($message->attachment_expires_at !== null) {
            return $message->attachment_expires_at->lessThanOrEqualTo(now());
        }

        $anchor = $message->sent_at ?? $message->created_at;
        if ($anchor === null) {
            return false;
        }

        return $anchor->copy()->addHours(self::RETENTION_HOURS)->lessThanOrEqualTo(now());
    }

    public function streamPhotoResponse(HelpMessage $message): BinaryFileResponse
    {
        if ($message->deleted_at !== null
            || $message->message_type !== 'image'
            || blank($message->attachment_path)
            || $this->isExpired($message)) {
            abort(404, 'Foto tidak tersedia atau telah kedaluwarsa.');
        }

        $clean = str_replace('\\', '/', trim((string) $message->attachment_path));
        if (! str_starts_with($clean, self::ROOT_DIR.'/') || str_contains($clean, '..')) {
            abort(404);
        }

        $disk = Storage::disk(self::DISK);
        if (! $disk->exists($clean)) {
            abort(404, 'Berkas foto tidak ditemukan.');
        }

        $absPath = $disk->path($clean);
        $mime = in_array($message->attachment_mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            ? (string) $message->attachment_mime
            : 'application/octet-stream';

        return response()->file($absPath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Menghapus foto fisik dan metadata lampiran pada pesan yang melewati batas 48 jam
     * tanpa menghapus riwayat pesan teks percakapan.
     *
     * @return array{messages_cleaned: int, files_deleted: int}
     */
    public function purgeExpiredMedia(bool $dryRun = false): array
    {
        if (! Schema::hasTable('help_messages')) {
            return ['messages_cleaned' => 0, 'files_deleted' => 0];
        }

        $now = now();
        $cutoff = $now->copy()->subHours(self::RETENTION_HOURS);
        $hasExpiresCol = Schema::hasColumn('help_messages', 'attachment_expires_at');

        $query = HelpMessage::query()
            ->whereNotNull('attachment_path')
            ->where(function ($q) use ($now, $cutoff, $hasExpiresCol): void {
                if ($hasExpiresCol) {
                    $q->where(function ($sub) use ($now): void {
                        $sub->whereNotNull('attachment_expires_at')
                            ->where('attachment_expires_at', '<=', $now);
                    })->orWhere(function ($sub) use ($cutoff): void {
                        $sub->whereNull('attachment_expires_at')
                            ->whereRaw('COALESCE(sent_at, created_at) <= ?', [$cutoff]);
                    });
                } else {
                    $q->whereRaw('COALESCE(sent_at, created_at) <= ?', [$cutoff]);
                }
            });

        $messagesCleaned = 0;
        $filesDeleted = 0;

        $query->orderBy('id')->chunkById(100, function ($chunk) use ($dryRun, &$messagesCleaned, &$filesDeleted): void {
            foreach ($chunk as $message) {
                if (! $this->isExpired($message)) {
                    continue;
                }

                if ($dryRun) {
                    $messagesCleaned++;
                    $clean = str_replace('\\', '/', trim((string) $message->attachment_path));
                    if (str_starts_with($clean, self::ROOT_DIR.'/') && Storage::disk(self::DISK)->exists($clean)) {
                        $filesDeleted++;
                    }
                    continue;
                }

                $pathToDelete = DB::transaction(function () use ($message): ?string {
                    $locked = HelpMessage::query()->whereKey($message->id)->lockForUpdate()->first();
                    if (! $locked || $locked->attachment_path === null || ! $this->isExpired($locked)) {
                        return null;
                    }

                    $path = (string) $locked->attachment_path;
                    $hasText = filled($locked->message);

                    $updates = [
                        'attachment_path' => null,
                        'attachment_name' => null,
                        'attachment_mime' => null,
                        'attachment_size' => null,
                        'message_type' => $hasText ? 'text' : 'image',
                    ];

                    if (Schema::hasColumn('help_messages', 'attachment_expires_at')) {
                        $updates['attachment_expires_at'] = null;
                    }

                    $locked->update($updates);

                    return $path;
                });

                if ($pathToDelete !== null) {
                    $messagesCleaned++;
                    if ($this->deleteStoredFile($pathToDelete)) {
                        $filesDeleted++;
                    }
                }
            }
        });

        return [
            'messages_cleaned' => $messagesCleaned,
            'files_deleted' => $filesDeleted,
        ];
    }
}
