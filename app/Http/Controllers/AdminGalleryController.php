<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\GalleryAlbumPhoto;
use App\Models\GalleryModerationLog;
use App\Models\GallerySubmission;
use App\Services\GalleryPklService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class AdminGalleryController extends Controller
{
    public function __construct(
        private readonly GalleryPklService $galleryService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->ensureAdministrator($request);

        $activeTab = (string) $request->query('tab', 'submissions');
        if (! in_array($activeTab, ['submissions', 'albums', 'logs'], true)) {
            $activeTab = 'submissions';
        }

        $statusFilter = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $submissionsQuery = GallerySubmission::query()
            ->with('moderator:id,name')
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END ASC")
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (in_array($statusFilter, GallerySubmission::ALLOWED_STATUSES, true)) {
            $submissionsQuery->where('status', $statusFilter);
        }

        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $submissionsQuery->where(function ($q) use ($like): void {
                $q->where('title', 'like', $like)
                    ->orWhere('student_name', 'like', $like)
                    ->orWhere('student_class', 'like', $like);
            });
        }

        $submissions = $submissionsQuery->paginate(12, ['*'], 'sub_page')->withQueryString();

        $subCounts = GallerySubmission::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $albums = GalleryAlbum::query()
            ->withCount('photos')
            ->with(['photos' => fn ($q) => $q->limit(1)])
            ->ordered()
            ->get();

        $logs = GalleryModerationLog::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'log_page')
            ->withQueryString();

        return view('administrator.gallery.index', [
            'activeTab' => $activeTab,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'submissions' => $submissions,
            'albums' => $albums,
            'logs' => $logs,
            'summary' => [
                'pending' => (int) $subCounts->get(GallerySubmission::STATUS_PENDING, 0),
                'approved' => (int) $subCounts->get(GallerySubmission::STATUS_APPROVED, 0),
                'rejected' => (int) $subCounts->get(GallerySubmission::STATUS_REJECTED, 0),
                'albums_total' => $albums->count(),
                'albums_published' => $albums->where('status', GalleryAlbum::STATUS_PUBLISHED)->count(),
            ],
        ]);
    }

    public function approveSubmission(Request $request, GallerySubmission $submission): RedirectResponse
    {
        $this->ensureAdministrator($request);
        $admin = $request->user();

        DB::transaction(function () use ($submission, $admin): void {
            $submission->status = GallerySubmission::STATUS_APPROVED;
            $submission->rejection_reason = null;
            $submission->moderated_by = $admin->id;
            $submission->moderated_at = now();
            if ($submission->approved_at === null) {
                $submission->approved_at = now();
            }
            $submission->save();

            $this->galleryService->logModeration(
                $submission,
                $submission->title,
                $submission->student_name,
                $admin,
                GalleryModerationLog::ACTION_APPROVED,
                null
            );
        });

        return back()->with('success', 'Pengajuan "'.$submission->title.'" disetujui dan kini tampil di Gallery landing page.');
    }

    public function rejectSubmission(Request $request, GallerySubmission $submission): RedirectResponse
    {
        $this->ensureAdministrator($request);
        $admin = $request->user();

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $reason = $this->galleryService->sanitizePlainText($validated['rejection_reason'], 1000);

        DB::transaction(function () use ($submission, $admin, $reason): void {
            $submission->status = GallerySubmission::STATUS_REJECTED;
            $submission->rejection_reason = $reason;
            $submission->moderated_by = $admin->id;
            $submission->moderated_at = now();
            $submission->approved_at = null;
            $submission->save();

            $this->galleryService->logModeration(
                $submission,
                $submission->title,
                $submission->student_name,
                $admin,
                GalleryModerationLog::ACTION_REJECTED,
                $reason
            );
        });

        return back()->with('success', 'Pengajuan "'.$submission->title.'" ditolak dengan alasan tercatat.');
    }

    public function editSubmission(Request $request, GallerySubmission $submission): View
    {
        $this->ensureAdministrator($request);

        $submission->load(['moderator:id,name', 'moderationLogs']);

        return view('administrator.gallery.submission-edit', [
            'submission' => $submission,
        ]);
    }

    public function updateSubmission(Request $request, GallerySubmission $submission): RedirectResponse
    {
        $this->ensureAdministrator($request);
        $admin = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:2000'],
            'activity_date' => ['required', 'date'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $oldPhoto = $submission->photo_filename;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            try {
                $newPhoto = $this->galleryService->storeSubmissionPhoto($request->file('photo'));
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
            $submission->photo_filename = $newPhoto;
        }

        $submission->title = $this->galleryService->sanitizePlainText($validated['title'], 180);
        $submission->description = $this->galleryService->sanitizePlainText($validated['description'], 2000);
        $submission->activity_date = $validated['activity_date'];
        $submission->save();

        if ($newPhoto !== null && $oldPhoto !== $newPhoto) {
            $this->galleryService->deleteSubmissionFile($oldPhoto);
        }

        $this->galleryService->logModeration(
            $submission,
            $submission->title,
            $submission->student_name,
            $admin,
            GalleryModerationLog::ACTION_EDITED,
            null
        );

        return redirect()
            ->route('administrator.gallery.submissions.edit', $submission)
            ->with('success', 'Informasi pengajuan gallery berhasil diperbarui.');
    }

    public function destroySubmission(Request $request, GallerySubmission $submission): RedirectResponse
    {
        $this->ensureAdministrator($request);
        $admin = $request->user();

        $title = $submission->title;
        $studentName = $submission->student_name;
        $filename = $submission->photo_filename;

        DB::transaction(function () use ($submission, $title, $studentName, $admin): void {
            $this->galleryService->logModeration(
                $submission,
                $title,
                $studentName,
                $admin,
                GalleryModerationLog::ACTION_DELETED,
                null
            );

            $submission->delete();
        });

        $this->galleryService->deleteSubmissionFile($filename);

        return redirect()
            ->route('administrator.gallery.index', ['tab' => 'submissions'])
            ->with('success', 'Pengajuan "'.$title.'" berhasil dihapus.');
    }

    // --- Album Kegiatan Resmi Administrator ---

    public function createAlbum(Request $request): View
    {
        $this->ensureAdministrator($request);

        $album = new GalleryAlbum([
            'status' => GalleryAlbum::STATUS_DRAFT,
            'sort_order' => $this->galleryService->nextAlbumSortOrder(),
        ]);

        return view('administrator.gallery.album-form', [
            'album' => $album,
            'isEdit' => false,
        ]);
    }

    public function storeAlbum(Request $request): RedirectResponse
    {
        $this->ensureAdministrator($request);
        $admin = $request->user();

        $validated = $this->validateAlbum($request);

        $coverSource = GalleryAlbum::SOURCE_UPLOAD;
        $coverPath = null;

        if ($request->hasFile('cover')) {
            try {
                $coverPath = $this->galleryService->storeAlbumPhoto($request->file('cover'));
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        $status = $validated['status'];

        $album = DB::transaction(function () use ($request, $validated, $coverSource, $coverPath, $status, $admin): GalleryAlbum {
            $album = GalleryAlbum::query()->create([
                'title' => $this->galleryService->sanitizePlainText($validated['title'], 180),
                'slug' => $this->galleryService->generateUniqueAlbumSlug($validated['title']),
                'description' => $this->nullableClean($validated['description'] ?? null, 2000),
                'period_label' => $this->nullableClean($validated['period_label'] ?? null, 120),
                'event_date' => $validated['event_date'] ?? null,
                'cover_source' => $coverSource,
                'cover_path' => $coverPath,
                'status' => $status,
                'sort_order' => (int) ($validated['sort_order'] ?? $this->galleryService->nextAlbumSortOrder()),
                'is_legacy' => false,
                'published_at' => $status === GalleryAlbum::STATUS_PUBLISHED ? now() : null,
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]);

            $this->appendUploadedPhotosToAlbum($request, $album);

            return $album;
        });

        return redirect()
            ->route('administrator.gallery.albums.edit', $album)
            ->with('success', 'Album kegiatan berhasil dibuat.');
    }

    public function editAlbum(Request $request, GalleryAlbum $album): View
    {
        $this->ensureAdministrator($request);

        $album->load('photos');

        return view('administrator.gallery.album-form', [
            'album' => $album,
            'isEdit' => true,
        ]);
    }

    public function updateAlbum(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $this->ensureAdministrator($request);
        $admin = $request->user();

        $validated = $this->validateAlbum($request);

        $oldCoverSource = $album->cover_source;
        $oldCoverPath = $album->cover_path;

        if ($request->hasFile('cover')) {
            try {
                $newCover = $this->galleryService->storeAlbumPhoto($request->file('cover'));
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
            $album->cover_source = GalleryAlbum::SOURCE_UPLOAD;
            $album->cover_path = $newCover;
        }

        $status = $validated['status'];

        DB::transaction(function () use ($request, $album, $validated, $status, $admin): void {
            $album->title = $this->galleryService->sanitizePlainText($validated['title'], 180);
            $album->description = $this->nullableClean($validated['description'] ?? null, 2000);
            $album->period_label = $this->nullableClean($validated['period_label'] ?? null, 120);
            $album->event_date = $validated['event_date'] ?? null;
            $album->status = $status;
            $album->sort_order = (int) ($validated['sort_order'] ?? $album->sort_order);
            if ($status === GalleryAlbum::STATUS_PUBLISHED && $album->published_at === null) {
                $album->published_at = now();
            }
            $album->updated_by = $admin->id;
            $album->save();

            $this->appendUploadedPhotosToAlbum($request, $album);
        });

        if (
            $oldCoverSource === GalleryAlbum::SOURCE_UPLOAD
            && ! empty($oldCoverPath)
            && $oldCoverPath !== $album->cover_path
        ) {
            $this->galleryService->deleteAlbumUploadIfUnused($oldCoverPath);
        }

        return redirect()
            ->route('administrator.gallery.albums.edit', $album)
            ->with('success', 'Perubahan album kegiatan berhasil disimpan.');
    }

    public function updateAlbumStatus(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(GalleryAlbum::ALLOWED_STATUSES)],
        ]);

        $album->status = $validated['status'];
        if ($album->status === GalleryAlbum::STATUS_PUBLISHED && $album->published_at === null) {
            $album->published_at = now();
        }
        $album->updated_by = $request->user()?->id;
        $album->save();

        return redirect()
            ->route('administrator.gallery.index', ['tab' => 'albums'])
            ->with('success', 'Status album "'.$album->title.'" diubah menjadi '.$album->statusLabel().'.');
    }

    public function moveAlbum(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $validated = $request->validate([
            'direction' => ['required', 'string', Rule::in(['up', 'down'])],
        ]);

        $this->galleryService->moveAlbum($album, $validated['direction']);

        return redirect()
            ->route('administrator.gallery.index', ['tab' => 'albums'])
            ->with('success', 'Urutan album berhasil diperbarui.');
    }

    public function destroyAlbum(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $title = $album->title;
        $coverSource = $album->cover_source;
        $coverPath = $album->cover_path;
        $uploadFiles = $album->photos()
            ->where('source', GalleryAlbumPhoto::SOURCE_UPLOAD)
            ->pluck('file_path')
            ->all();

        $album->delete();

        if ($coverSource === GalleryAlbum::SOURCE_UPLOAD && ! empty($coverPath)) {
            $this->galleryService->deleteAlbumUploadIfUnused($coverPath);
        }
        foreach ($uploadFiles as $filename) {
            $this->galleryService->deleteAlbumUploadIfUnused($filename);
        }

        return redirect()
            ->route('administrator.gallery.index', ['tab' => 'albums'])
            ->with('success', 'Album "'.$title.'" berhasil dihapus.');
    }

    public function storeAlbumPhotos(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:20'],
            'photos.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'photo_captions' => ['nullable', 'array', 'max:20'],
            'photo_captions.*' => ['nullable', 'string', 'max:255'],
        ], [
            'photos.required' => 'Pilih minimal satu foto untuk diunggah.',
            'photos.*.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 4 MB.',
        ]);

        $added = $this->appendUploadedPhotosToAlbum($request, $album, 'photos', 'photo_captions');

        return redirect()
            ->route('administrator.gallery.albums.edit', $album)
            ->with('success', $added.' foto berhasil ditambahkan ke album.');
    }

    public function updateAlbumPhoto(Request $request, GalleryAlbum $album, GalleryAlbumPhoto $photo): RedirectResponse
    {
        $this->ensureAdministrator($request);
        if ((int) $photo->album_id !== (int) $album->id) {
            abort(404);
        }

        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:200'],
        ]);

        $photo->caption = $this->nullableClean($validated['caption'] ?? null, 255);
        $photo->alt_text = $this->nullableClean($validated['alt_text'] ?? null, 200);
        $photo->save();

        return redirect()
            ->route('administrator.gallery.albums.edit', $album)
            ->with('success', 'Keterangan foto berhasil diperbarui.');
    }

    public function moveAlbumPhoto(Request $request, GalleryAlbum $album, GalleryAlbumPhoto $photo): RedirectResponse
    {
        $this->ensureAdministrator($request);
        if ((int) $photo->album_id !== (int) $album->id) {
            abort(404);
        }

        $validated = $request->validate([
            'direction' => ['required', 'string', Rule::in(['up', 'down'])],
        ]);

        $this->galleryService->moveAlbumPhoto($album, $photo, $validated['direction']);

        return redirect()
            ->route('administrator.gallery.albums.edit', $album)
            ->with('success', 'Urutan foto berhasil diperbarui.');
    }

    public function destroyAlbumPhoto(Request $request, GalleryAlbum $album, GalleryAlbumPhoto $photo): RedirectResponse
    {
        $this->ensureAdministrator($request);
        if ((int) $photo->album_id !== (int) $album->id) {
            abort(404);
        }

        $source = $photo->source;
        $filePath = $photo->file_path;

        $photo->delete();
        $this->galleryService->normalizeAlbumPhotoOrders($album);

        if ($source === GalleryAlbumPhoto::SOURCE_UPLOAD) {
            $this->galleryService->deleteAlbumUploadIfUnused($filePath);
        }

        return redirect()
            ->route('administrator.gallery.albums.edit', $album)
            ->with('success', 'Foto berhasil dihapus dari album.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAlbum(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'period_label' => ['nullable', 'string', 'max:120'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(GalleryAlbum::ALLOWED_STATUSES)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'cover' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'new_photos' => ['nullable', 'array', 'max:20'],
            'new_photos.*' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'new_photo_captions' => ['nullable', 'array', 'max:20'],
            'new_photo_captions.*' => ['nullable', 'string', 'max:255'],
        ], [
            'title.required' => 'Nama album wajib diisi.',
            'cover.mimes' => 'Format cover harus JPG, PNG, atau WebP.',
            'cover.max' => 'Ukuran cover maksimal 4 MB.',
            'new_photos.*.mimes' => 'Format foto album harus JPG, PNG, atau WebP.',
            'new_photos.*.max' => 'Ukuran setiap foto album maksimal 4 MB.',
        ]);
    }

    private function appendUploadedPhotosToAlbum(
        Request $request,
        GalleryAlbum $album,
        string $fileField = 'new_photos',
        string $captionField = 'new_photo_captions'
    ): int {
        $files = $request->file($fileField, []);
        if (! is_array($files) || empty($files)) {
            return 0;
        }

        $captions = (array) $request->input($captionField, []);
        $nextOrder = ((int) $album->photos()->max('sort_order')) + 1;
        $count = 0;

        foreach ($files as $idx => $file) {
            if (! $file) {
                continue;
            }
            $filename = $this->galleryService->storeAlbumPhoto($file);
            $caption = $this->nullableClean($captions[$idx] ?? null, 255);
            GalleryAlbumPhoto::query()->create([
                'album_id' => $album->id,
                'source' => GalleryAlbumPhoto::SOURCE_UPLOAD,
                'file_path' => $filename,
                'caption' => $caption,
                'alt_text' => $caption ?: $album->title,
                'sort_order' => $nextOrder++,
            ]);
            $count++;
        }

        return $count;
    }

    private function nullableClean(?string $value, int $maxLength): ?string
    {
        $cleaned = $this->galleryService->sanitizePlainText($value, $maxLength);

        return $cleaned === '' ? null : $cleaned;
    }

    private function ensureAdministrator(Request $request): void
    {
        $user = $request->user();
        if (! $user || $user->role !== 'administrator') {
            abort(403, 'Akses khusus Administrator.');
        }
    }
}
