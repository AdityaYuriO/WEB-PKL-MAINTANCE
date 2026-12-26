<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\GalleryAlbumPhoto;
use App\Models\GallerySubmission;
use App\Services\GalleryPklService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GalleryPublicController extends Controller
{
    public function __construct(
        private readonly GalleryPklService $galleryService,
    ) {
    }

    /**
     * Titik masuk tombol "Tambahkan Gallery PKL" di landing page.
     * Tamu diarahkan ke login; siswa aktif ke form pengajuan; role lain ditolak 403.
     */
    public function submitEntry(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()
                ->route('login')
                ->with('warning_alert', 'Silakan login sebagai siswa terlebih dahulu untuk menambahkan Gallery PKL.');
        }

        if (! $this->galleryService->isActiveStudent($user)) {
            abort(403, 'Hanya siswa aktif yang dapat mengirim Gallery PKL.');
        }

        return redirect()->route('siswa.gallery.index');
    }

    public function albumCover(Request $request, GalleryAlbum $album): BinaryFileResponse
    {
        $user = $request->user();
        if (! $album->isPublished() && (! $user || $user->role !== 'administrator')) {
            abort(404);
        }

        if (empty($album->cover_path)) {
            abort(404);
        }

        $path = $this->galleryService->resolveAlbumFileAbsolutePath(
            (string) $album->cover_source,
            (string) $album->cover_path
        );

        return $this->streamSafeImage($path, $album->isPublished());
    }

    public function albumPhoto(Request $request, GalleryAlbumPhoto $photo): BinaryFileResponse
    {
        $photo->loadMissing('album:id,status');
        $album = $photo->album;
        if (! $album) {
            abort(404);
        }

        $user = $request->user();
        if (! $album->isPublished() && (! $user || $user->role !== 'administrator')) {
            abort(404);
        }

        $path = $this->galleryService->resolveAlbumFileAbsolutePath(
            (string) $photo->source,
            (string) $photo->file_path
        );

        return $this->streamSafeImage($path, $album->isPublished());
    }

    public function submissionPhoto(Request $request, GallerySubmission $submission): BinaryFileResponse
    {
        $user = $request->user();
        $isPublic = $submission->isApproved();
        $isAdmin = $user && $user->role === 'administrator';
        $isOwner = $user && (int) $user->id === (int) $submission->user_id;

        if (! $isPublic && ! $isAdmin && ! $isOwner) {
            abort(404);
        }

        $path = $this->galleryService->resolveSubmissionPath((string) $submission->photo_filename);

        return $this->streamSafeImage($path, $isPublic);
    }

    private function streamSafeImage(?string $absolutePath, bool $isPublic): BinaryFileResponse
    {
        if ($absolutePath === null) {
            abort(404);
        }

        $mime = $this->galleryService->detectSafeImageMime($absolutePath);
        if ($mime === null) {
            abort(404);
        }

        return response()->file($absolutePath, [
            'Content-Type' => $mime,
            'Cache-Control' => $isPublic ? 'public, max-age=86400' : 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
