<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\AnnouncementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class AnnouncementManagementController extends Controller
{
    public function __construct(
        private readonly AnnouncementService $announcementService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Announcement::class);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'type' => trim((string) $request->query('type', '')),
            'status' => trim((string) $request->query('status', '')),
            'role' => trim((string) $request->query('role', '')),
        ];

        $announcements = $this->announcementService
            ->buildFilteredQuery($filters)
            ->paginate(10)
            ->withQueryString();

        return view('announcements.index', [
            'announcements' => $announcements,
            'stats' => $this->announcementService->buildSummaryStats(),
            'filters' => $filters,
            'availableRoles' => Announcement::AVAILABLE_ROLES,
            'routePrefix' => $this->resolveRoutePrefix($request),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Announcement::class);

        return view('announcements.form', [
            'announcement' => null,
            'availableRoles' => Announcement::AVAILABLE_ROLES,
            'routePrefix' => $this->resolveRoutePrefix($request),
            'maxUploadMb' => (int) (AnnouncementService::MAX_UPLOAD_KB / 1024),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Announcement::class);

        $validated = $this->validatePayload($request, null);
        $image = $request->file('image');

        try {
            $this->announcementService->createAnnouncement(
                $validated,
                $request->user(),
                $image instanceof UploadedFile ? $image : null
            );
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['image' => $e->getMessage()]);
        }

        return redirect()
            ->route($this->resolveRoutePrefix($request).'index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Request $request, Announcement $announcement): View
    {
        $this->authorize('update', $announcement);

        return view('announcements.form', [
            'announcement' => $announcement,
            'availableRoles' => Announcement::AVAILABLE_ROLES,
            'routePrefix' => $this->resolveRoutePrefix($request),
            'maxUploadMb' => (int) (AnnouncementService::MAX_UPLOAD_KB / 1024),
        ]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('update', $announcement);

        $validated = $this->validatePayload($request, $announcement);
        $image = $request->file('image');
        $removeImage = $validated['type'] === Announcement::TYPE_POPUP
            ? false
            : $request->boolean('remove_image');

        try {
            $this->announcementService->updateAnnouncement(
                $announcement,
                $validated,
                $request->user(),
                $image instanceof UploadedFile ? $image : null,
                $removeImage
            );
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['image' => $e->getMessage()]);
        }

        return redirect()
            ->route($this->resolveRoutePrefix($request).'index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function toggle(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('toggleStatus', $announcement);

        $updated = $this->announcementService->toggleStatus($announcement, $request->user());
        $label = $updated->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Pengumuman berhasil {$label}.");
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('delete', $announcement);

        $this->announcementService->deleteAnnouncement($announcement);

        return redirect()
            ->route($this->resolveRoutePrefix($request).'index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?Announcement $existing = null): array
    {
        $type = (string) $request->input('type', Announcement::TYPE_POPUP);
        $isPopup = $type === Announcement::TYPE_POPUP;
        $targetAll = $request->boolean('target_all_roles');
        $removeImage = $request->boolean('remove_image');
        $allowedRoles = array_keys(Announcement::AVAILABLE_ROLES);
        $hasExistingImage = $existing instanceof Announcement && ! empty($existing->image_path) && ! $removeImage;

        $imageRules = [
            $isPopup && ! $hasExistingImage ? 'required' : 'nullable',
            'file',
            'mimes:jpeg,jpg,png,webp',
            'max:'.AnnouncementService::MAX_UPLOAD_KB,
        ];

        $rules = [
            'title' => $isPopup ? ['nullable', 'string', 'max:160'] : ['required', 'string', 'max:160'],
            'description' => $isPopup ? ['nullable', 'string', 'max:5000'] : ['required', 'string', 'max:5000'],
            'type' => ['required', Rule::in([Announcement::TYPE_POPUP, Announcement::TYPE_ALERT])],
            'image' => $imageRules,
            'target_all_roles' => ['nullable', 'boolean'],
            'target_roles' => $targetAll
                ? ['nullable', 'array']
                : ['required', 'array', 'min:1'],
            'target_roles.*' => ['string', Rule::in($allowedRoles)],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
        ];

        $messages = [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul pengumuman maksimal 160 karakter.',
            'description.required' => 'Deskripsi pengumuman wajib diisi.',
            'description.max' => 'Deskripsi pengumuman maksimal 5000 karakter.',
            'type.required' => 'Jenis pengumuman wajib dipilih.',
            'type.in' => 'Jenis pengumuman harus Popup atau Alert.',
            'image.required' => 'Poster gambar wajib diunggah untuk pengumuman Popup.',
            'image.file' => 'Lampiran gambar tidak valid.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
            'target_roles.required' => 'Pilih minimal satu target role atau aktifkan Semua Role.',
            'target_roles.min' => 'Pilih minimal satu target role atau aktifkan Semua Role.',
            'target_roles.*.in' => 'Terdapat role target yang tidak valid.',
            'starts_at.required' => 'Tanggal dan jam mulai tayang wajib diisi.',
            'starts_at.date' => 'Format tanggal mulai tayang tidak valid.',
            'ends_at.required' => 'Tanggal dan jam berakhir wajib diisi.',
            'ends_at.date' => 'Format tanggal berakhir tidak valid.',
            'ends_at.after' => 'Waktu berakhir harus lebih lambat dari waktu mulai tayang.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        $validated = $validator->validate();
        $validated['title'] = $isPopup ? '' : (string) ($validated['title'] ?? '');
        $validated['description'] = $isPopup ? '' : (string) ($validated['description'] ?? '');
        $validated['target_all_roles'] = $targetAll;
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function resolveRoutePrefix(Request $request): string
    {
        $routeName = (string) ($request->route()?->getName() ?? '');
        if (str_starts_with($routeName, 'hubin.announcements.')) {
            return 'hubin.announcements.';
        }

        return 'administrator.announcements.';
    }
}
