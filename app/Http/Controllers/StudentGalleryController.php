<?php

namespace App\Http\Controllers;

use App\Models\GallerySubmission;
use App\Models\User;
use App\Services\GalleryPklService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class StudentGalleryController extends Controller
{
    public function __construct(
        private readonly GalleryPklService $galleryService,
    ) {
    }

    public function index(Request $request): View
    {
        $student = $this->ensureActiveStudent($request);
        $classLabel = $this->galleryService->resolveStudentClassLabel($student);

        $submissions = GallerySubmission::query()
            ->where('user_id', $student->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        $summaryRows = GallerySubmission::query()
            ->where('user_id', $student->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'pending' => (int) $summaryRows->get(GallerySubmission::STATUS_PENDING, 0),
            'approved' => (int) $summaryRows->get(GallerySubmission::STATUS_APPROVED, 0),
            'rejected' => (int) $summaryRows->get(GallerySubmission::STATUS_REJECTED, 0),
        ];

        return view('siswa.gallery.index', [
            'student' => $student,
            'classLabel' => $classLabel,
            'submissions' => $submissions,
            'summary' => $summary,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $student = $this->ensureActiveStudent($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:2000'],
            'activity_date' => ['required', 'date', 'before_or_equal:today'],
            'photo' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'title.max' => 'Judul kegiatan maksimal 180 karakter.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'description.max' => 'Deskripsi kegiatan maksimal 2000 karakter.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
            'activity_date.before_or_equal' => 'Tanggal kegiatan tidak boleh melebihi hari ini.',
            'photo.required' => 'Foto dokumentasi wajib diunggah.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        try {
            $filename = $this->galleryService->storeSubmissionPhoto($request->file('photo'));
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Identitas siswa diambil otomatis dari akun yang sedang login (anti-manipulasi frontend)
        GallerySubmission::query()->create([
            'user_id' => $student->id,
            'student_name' => $this->galleryService->sanitizePlainText((string) $student->name, 180),
            'student_class' => $this->galleryService->resolveStudentClassLabel($student),
            'title' => $this->galleryService->sanitizePlainText($validated['title'], 180),
            'description' => $this->galleryService->sanitizePlainText($validated['description'], 2000),
            'activity_date' => $validated['activity_date'],
            'photo_filename' => $filename,
            'status' => GallerySubmission::STATUS_PENDING,
            'rejection_reason' => null,
            'moderated_by' => null,
            'moderated_at' => null,
            'approved_at' => null,
        ]);

        return redirect()
            ->route('siswa.gallery.index')
            ->with('success', 'Pengajuan Gallery PKL berhasil dikirim dan sedang menunggu verifikasi Administrator.');
    }

    public function edit(Request $request, GallerySubmission $submission): View
    {
        $student = $this->ensureActiveStudent($request);
        $this->ensureOwnerEditable($student, $submission);

        return view('siswa.gallery.edit', [
            'student' => $student,
            'submission' => $submission,
        ]);
    }

    public function update(Request $request, GallerySubmission $submission): RedirectResponse
    {
        $student = $this->ensureActiveStudent($request);
        $this->ensureOwnerEditable($student, $submission);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:2000'],
            'activity_date' => ['required', 'date', 'before_or_equal:today'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
            'activity_date.before_or_equal' => 'Tanggal kegiatan tidak boleh melebihi hari ini.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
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

        // Identitas siswa selalu disinkronkan dari akun yang sedang login
        $submission->student_name = $this->galleryService->sanitizePlainText((string) $student->name, 180);
        $submission->student_class = $this->galleryService->resolveStudentClassLabel($student);
        $submission->title = $this->galleryService->sanitizePlainText($validated['title'], 180);
        $submission->description = $this->galleryService->sanitizePlainText($validated['description'], 2000);
        $submission->activity_date = $validated['activity_date'];

        // Pengajuan yang sebelumnya ditolak otomatis dikirim ulang sebagai pending untuk diverifikasi lagi
        if ($submission->isRejected()) {
            $submission->status = GallerySubmission::STATUS_PENDING;
            $submission->rejection_reason = null;
            $submission->moderated_by = null;
            $submission->moderated_at = null;
        }

        $submission->save();

        if ($newPhoto !== null && $oldPhoto !== $newPhoto) {
            $this->galleryService->deleteSubmissionFile($oldPhoto);
        }

        return redirect()
            ->route('siswa.gallery.index')
            ->with('success', 'Pengajuan Gallery PKL berhasil diperbarui dan menunggu verifikasi.');
    }

    public function destroy(Request $request, GallerySubmission $submission): RedirectResponse
    {
        $student = $this->ensureActiveStudent($request);
        if ((int) $submission->user_id !== (int) $student->id) {
            abort(403, 'Anda tidak berwenang menghapus pengajuan ini.');
        }

        if ($submission->isApproved()) {
            return redirect()
                ->route('siswa.gallery.index')
                ->with('error', 'Gallery yang sudah disetujui dan tampil di publik tidak dapat dihapus langsung oleh siswa.');
        }

        $filename = $submission->photo_filename;
        $submission->delete();
        $this->galleryService->deleteSubmissionFile($filename);

        return redirect()
            ->route('siswa.gallery.index')
            ->with('success', 'Pengajuan Gallery PKL berhasil dihapus.');
    }

    private function ensureActiveStudent(Request $request): User
    {
        $user = $request->user();
        if (! $this->galleryService->isActiveStudent($user)) {
            abort(403, 'Akses khusus siswa aktif.');
        }

        return $user;
    }

    private function ensureOwnerEditable(User $student, GallerySubmission $submission): void
    {
        if ((int) $submission->user_id !== (int) $student->id) {
            abort(403, 'Anda tidak berwenang mengakses pengajuan ini.');
        }

        if ($submission->isApproved()) {
            abort(403, 'Gallery yang sudah disetujui tidak dapat diubah oleh siswa.');
        }
    }
}
