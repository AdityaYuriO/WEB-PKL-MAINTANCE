<?php

namespace App\Http\Controllers;

use App\Models\SejarahEntry;
use App\Models\SejarahSetting;
use App\Services\SejarahService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class AdminSejarahController extends Controller
{
    public function __construct(
        private readonly SejarahService $sejarahService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->ensureAdministrator($request);

        $entries = SejarahEntry::query()
            ->with('updater:id,name')
            ->ordered()
            ->get();

        $setting = SejarahSetting::currentOrNew();

        $summary = [
            'total' => $entries->count(),
            'published' => $entries->where('status', SejarahEntry::STATUS_PUBLISHED)->count(),
            'draft' => $entries->where('status', SejarahEntry::STATUS_DRAFT)->count(),
        ];

        return view('administrator.sejarah.index', [
            'entries' => $entries,
            'setting' => $setting,
            'summary' => $summary,
            'categories' => SejarahEntry::CATEGORIES,
        ]);
    }

    public function create(Request $request): View
    {
        $this->ensureAdministrator($request);

        $entry = new SejarahEntry([
            'category' => SejarahEntry::CATEGORY_AWAL_MULA,
            'status' => SejarahEntry::STATUS_DRAFT,
            'sort_order' => $this->sejarahService->nextSortOrder(),
            'team_members' => [],
            'photos' => [],
        ]);

        return view('administrator.sejarah.form', [
            'entry' => $entry,
            'isEdit' => false,
            'categories' => SejarahEntry::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $validated = $this->validateEntry($request);

        $photos = [];
        $uploadedFiles = $request->file('new_photos', []);
        $captions = (array) $request->input('new_photo_captions', []);
        $alts = (array) $request->input('new_photo_alts', []);

        if (is_array($uploadedFiles)) {
            foreach ($uploadedFiles as $idx => $file) {
                if (! $file) {
                    continue;
                }
                $filename = $this->sejarahService->storePhoto($file);
                $photos[] = [
                    'filename' => $filename,
                    'caption' => Str::limit(trim((string) ($captions[$idx] ?? '')), 255, ''),
                    'alt' => Str::limit(trim((string) ($alts[$idx] ?? '')), 200, ''),
                ];
            }
        }

        $status = $validated['status'];
        $userId = $request->user()?->id;

        $entry = SejarahEntry::query()->create([
            'title' => trim($validated['title']),
            'slug' => $this->sejarahService->generateUniqueSlug($validated['title']),
            'category' => $validated['category'],
            'period_label' => $this->nullableTrim($validated['period_label'] ?? null),
            'event_date' => $validated['event_date'] ?? null,
            'excerpt' => $this->nullableTrim($validated['excerpt'] ?? null),
            'content_html' => $this->sejarahService->sanitizeHtml($validated['content_html'] ?? ''),
            'team_members' => $this->sejarahService->sanitizeTeamMembers((array) $request->input('team_members', [])),
            'photos' => $photos,
            'status' => $status,
            'sort_order' => (int) ($validated['sort_order'] ?? $this->sejarahService->nextSortOrder()),
            'published_at' => $status === SejarahEntry::STATUS_PUBLISHED ? now() : null,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);

        return redirect()
            ->route('administrator.sejarah.edit', $entry)
            ->with('success', 'Bagian sejarah berhasil ditambahkan.');
    }

    public function edit(Request $request, SejarahEntry $entry): View
    {
        $this->ensureAdministrator($request);

        return view('administrator.sejarah.form', [
            'entry' => $entry,
            'isEdit' => true,
            'categories' => SejarahEntry::CATEGORIES,
        ]);
    }

    public function update(Request $request, SejarahEntry $entry): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $validated = $this->validateEntry($request);

        $oldFilenames = $this->collectEntryFilenames($entry);

        // Kelola foto yang sudah tersimpan
        $currentPhotosByName = [];
        foreach ($entry->normalizedPhotos() as $photo) {
            $currentPhotosByName[$photo['filename']] = $photo;
        }

        $keptPhotos = [];
        $removedFilenames = [];
        $existingInputs = $request->input('existing_photos');

        if (is_array($existingInputs)) {
            foreach ($existingInputs as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $filename = basename(trim((string) ($row['filename'] ?? '')));
                if (! isset($currentPhotosByName[$filename])) {
                    continue;
                }
                if (! empty($row['remove'])) {
                    $removedFilenames[] = $filename;
                    continue;
                }
                $keptPhotos[] = [
                    'filename' => $filename,
                    'caption' => Str::limit(trim((string) ($row['caption'] ?? '')), 255, ''),
                    'alt' => Str::limit(trim((string) ($row['alt'] ?? '')), 200, ''),
                ];
            }
        } else {
            foreach ($currentPhotosByName as $photo) {
                $keptPhotos[] = [
                    'filename' => $photo['filename'],
                    'caption' => $photo['caption'],
                    'alt' => $photo['alt'],
                ];
            }
        }

        // Tambah foto dokumentasi baru
        $uploadedFiles = $request->file('new_photos', []);
        $captions = (array) $request->input('new_photo_captions', []);
        $alts = (array) $request->input('new_photo_alts', []);

        if (is_array($uploadedFiles)) {
            foreach ($uploadedFiles as $idx => $file) {
                if (! $file) {
                    continue;
                }
                $filename = $this->sejarahService->storePhoto($file);
                $keptPhotos[] = [
                    'filename' => $filename,
                    'caption' => Str::limit(trim((string) ($captions[$idx] ?? '')), 255, ''),
                    'alt' => Str::limit(trim((string) ($alts[$idx] ?? '')), 200, ''),
                ];
            }
        }

        $status = $validated['status'];
        $titleChanged = trim($validated['title']) !== $entry->title;

        $entry->title = trim($validated['title']);
        if ($titleChanged && trim((string) $entry->slug) === '') {
            $entry->slug = $this->sejarahService->generateUniqueSlug($entry->title, (int) $entry->id);
        }
        $entry->category = $validated['category'];
        $entry->period_label = $this->nullableTrim($validated['period_label'] ?? null);
        $entry->event_date = $validated['event_date'] ?? null;
        $entry->excerpt = $this->nullableTrim($validated['excerpt'] ?? null);
        $entry->content_html = $this->sejarahService->sanitizeHtml($validated['content_html'] ?? '');
        $entry->team_members = $this->sejarahService->sanitizeTeamMembers((array) $request->input('team_members', []));
        $entry->photos = $keptPhotos;
        $entry->status = $status;
        $entry->sort_order = (int) ($validated['sort_order'] ?? $entry->sort_order);
        if ($status === SejarahEntry::STATUS_PUBLISHED && $entry->published_at === null) {
            $entry->published_at = now();
        }
        $entry->updated_by = $request->user()?->id;
        $entry->save();

        // Bersihkan file fisik foto yang tidak lagi dirujuk entri/setting mana pun
        $newFilenames = $this->collectEntryFilenames($entry);
        $toCheckCleanup = array_unique(array_merge($removedFilenames, array_diff($oldFilenames, $newFilenames)));
        foreach ($toCheckCleanup as $filename) {
            $this->sejarahService->deletePhotoFileIfUnused($filename);
        }

        return redirect()
            ->route('administrator.sejarah.edit', $entry)
            ->with('success', 'Perubahan bagian sejarah berhasil disimpan.');
    }

    public function destroy(Request $request, SejarahEntry $entry): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $filenames = $this->collectEntryFilenames($entry);
        $title = $entry->title;

        $entry->delete();

        foreach ($filenames as $filename) {
            $this->sejarahService->deletePhotoFileIfUnused($filename);
        }

        $this->sejarahService->normalizeSortOrders();

        return redirect()
            ->route('administrator.sejarah.index')
            ->with('success', 'Bagian sejarah "'.$title.'" berhasil dihapus.');
    }

    public function toggleStatus(Request $request, SejarahEntry $entry): RedirectResponse
    {
        $this->ensureAdministrator($request);

        if ($entry->isPublished()) {
            $entry->status = SejarahEntry::STATUS_DRAFT;
            $message = 'Bagian sejarah dikembalikan ke draft.';
        } else {
            $entry->status = SejarahEntry::STATUS_PUBLISHED;
            if ($entry->published_at === null) {
                $entry->published_at = now();
            }
            $message = 'Bagian sejarah berhasil dipublikasikan.';
        }

        $entry->updated_by = $request->user()?->id;
        $entry->save();

        return redirect()
            ->route('administrator.sejarah.index')
            ->with('success', $message);
    }

    public function move(Request $request, SejarahEntry $entry): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $validated = $request->validate([
            'direction' => ['required', 'string', Rule::in(['up', 'down'])],
        ]);

        $this->sejarahService->moveEntry($entry, $validated['direction']);

        return redirect()
            ->route('administrator.sejarah.index')
            ->with('success', 'Urutan bagian sejarah berhasil diperbarui.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $this->ensureAdministrator($request);

        $validated = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['integer', 'min:1'],
        ]);

        $this->sejarahService->reorder($validated['ordered_ids']);

        return response()->json(['ok' => true]);
    }

    public function uploadMedia(Request $request): JsonResponse
    {
        $this->ensureAdministrator($request);

        $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'image.required' => 'Pilih file gambar terlebih dahulu.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        try {
            $filename = $this->sejarahService->storePhoto($request->file('image'));
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'filename' => $filename,
            'url' => route('sejarah.media', ['filename' => $filename], false),
        ]);
    }

    public function deleteMedia(Request $request, SejarahEntry $entry): RedirectResponse|JsonResponse
    {
        $this->ensureAdministrator($request);

        $validated = $request->validate([
            'filename' => ['required', 'string', 'max:160'],
        ]);

        $target = basename(trim($validated['filename']));
        if (! $this->sejarahService->isValidFilename($target)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Nama file tidak valid.'], 422)
                : back()->with('error', 'Nama file tidak valid.');
        }

        $photos = is_array($entry->photos) ? $entry->photos : [];
        $updatedPhotos = array_values(array_filter(
            $photos,
            fn ($item) => is_array($item) && basename((string) ($item['filename'] ?? '')) !== $target
        ));

        $entry->photos = $updatedPhotos;
        $entry->updated_by = $request->user()?->id;
        $entry->save();

        $this->sejarahService->deletePhotoFileIfUnused($target);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->ensureAdministrator($request);

        $validated = $request->validate([
            'page_title' => ['required', 'string', 'max:200'],
            'page_subtitle' => ['nullable', 'string', 'max:1000'],
            'seo_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'organization_name' => ['nullable', 'string', 'max:180'],
            'organization_url' => ['nullable', 'string', 'max:255'],
            'preview_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_preview_image' => ['nullable', 'boolean'],
        ], [
            'page_title.required' => 'Judul halaman wajib diisi.',
            'meta_description.max' => 'Meta description maksimal 320 karakter.',
            'preview_image.mimes' => 'Gambar preview harus berformat JPG, PNG, atau WebP.',
            'preview_image.max' => 'Ukuran gambar preview maksimal 4 MB.',
        ]);

        $setting = SejarahSetting::query()->orderBy('id')->first() ?? new SejarahSetting();
        $oldPreview = $setting->preview_image;

        $setting->page_title = trim($validated['page_title']);
        $setting->page_subtitle = $this->nullableTrim($validated['page_subtitle'] ?? null);
        $setting->seo_title = $this->nullableTrim($validated['seo_title'] ?? null);
        $setting->meta_description = $this->nullableTrim($validated['meta_description'] ?? null);
        $setting->organization_name = $this->nullableTrim($validated['organization_name'] ?? null);
        $setting->organization_url = $this->sejarahService->sanitizeOrganizationUrl($validated['organization_url'] ?? null);

        if ($request->boolean('remove_preview_image')) {
            $setting->preview_image = null;
        }

        if ($request->hasFile('preview_image')) {
            $setting->preview_image = $this->sejarahService->storePhoto($request->file('preview_image'));
        }

        $setting->updated_by = $request->user()?->id;
        $setting->save();

        if ($oldPreview && $oldPreview !== $setting->preview_image) {
            $this->sejarahService->deletePhotoFileIfUnused($oldPreview);
        }

        return redirect()
            ->route('administrator.sejarah.index')
            ->with('success', 'Pengaturan halaman dan SEO Sejarah berhasil disimpan.');
    }

    public function preview(Request $request): Response
    {
        $this->ensureAdministrator($request);

        $setting = SejarahSetting::currentOrNew();
        $entryId = $request->query('entry');
        $previewScope = 'all';

        if ($entryId !== null && $entryId !== '') {
            $entry = SejarahEntry::query()->findOrFail((int) $entryId);
            $entries = collect([$entry]);
            $previewScope = 'entry';
        } else {
            $entries = SejarahEntry::query()->ordered()->get();
        }

        $canonicalUrl = route('sejarah.public');
        $headline = trim((string) ($setting->page_title ?: SejarahSetting::DEFAULT_PAGE_TITLE));
        $seoTitle = trim((string) ($setting->seo_title ?: $headline));
        $metaDescription = trim((string) ($setting->meta_description ?: ($setting->page_subtitle ?? '')));
        $ogImageUrl = $setting->previewImageUrl();

        $lastModified = collect([
            $setting->updated_at,
            $entries->max('updated_at'),
        ])->filter()->sortByDesc(fn ($dt) => $dt->timestamp)->first();

        $activeCategories = $entries
            ->groupBy('category')
            ->map(fn ($group, string $key) => [
                'key' => $key,
                'label' => SejarahEntry::CATEGORIES[$key] ?? ucfirst(str_replace('_', ' ', $key)),
                'count' => $group->count(),
            ])
            ->values();

        $teamDirectory = $entries
            ->flatMap(fn (SejarahEntry $item) => $item->normalizedTeamMembers())
            ->unique(fn (array $member) => mb_strtolower($member['name'].'|'.$member['role']))
            ->values();

        $jsonLd = $this->sejarahService->buildJsonLd(
            $setting,
            $entries,
            $canonicalUrl,
            $headline,
            $metaDescription !== '' ? $metaDescription : null,
            $ogImageUrl,
            $lastModified
        );

        return response()
            ->view('sejarah.public', [
                'setting' => $setting,
                'entries' => $entries,
                'headline' => $headline,
                'seoTitle' => $seoTitle,
                'metaDescription' => $metaDescription,
                'canonicalUrl' => $canonicalUrl,
                'ogImageUrl' => $ogImageUrl,
                'lastModified' => $lastModified,
                'activeCategories' => $activeCategories,
                'teamDirectory' => $teamDirectory,
                'jsonLd' => $jsonLd,
                'isPreview' => true,
                'previewScope' => $previewScope,
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'private, no-store');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEntry(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', Rule::in(array_keys(SejarahEntry::CATEGORIES))],
            'period_label' => ['nullable', 'string', 'max:120'],
            'event_date' => ['nullable', 'date'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content_html' => ['nullable', 'string', 'max:150000'],
            'status' => ['required', 'string', Rule::in(SejarahEntry::ALLOWED_STATUSES)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'team_members' => ['nullable', 'array', 'max:100'],
            'team_members.*.name' => ['nullable', 'string', 'max:120'],
            'team_members.*.role' => ['nullable', 'string', 'max:120'],
            'new_photos' => ['nullable', 'array', 'max:12'],
            'new_photos.*' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'new_photo_captions' => ['nullable', 'array', 'max:12'],
            'new_photo_captions.*' => ['nullable', 'string', 'max:255'],
            'new_photo_alts' => ['nullable', 'array', 'max:12'],
            'new_photo_alts.*' => ['nullable', 'string', 'max:200'],
        ], [
            'title.required' => 'Judul bagian sejarah wajib diisi.',
            'category.in' => 'Kategori bagian sejarah tidak valid.',
            'status.in' => 'Status publikasi tidak valid.',
            'new_photos.*.image' => 'Setiap file foto dokumentasi harus berupa gambar.',
            'new_photos.*.mimes' => 'Format foto dokumentasi harus JPG, PNG, atau WebP.',
            'new_photos.*.max' => 'Ukuran setiap foto dokumentasi maksimal 4 MB.',
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function collectEntryFilenames(SejarahEntry $entry): array
    {
        $names = [];
        foreach ($entry->normalizedPhotos() as $photo) {
            $names[] = $photo['filename'];
        }
        foreach ($this->sejarahService->extractMediaFilenamesFromHtml($entry->content_html) as $name) {
            $names[] = $name;
        }

        return array_values(array_unique($names));
    }

    private function nullableTrim(?string $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed === '' ? null : $trimmed;
    }

    private function ensureAdministrator(Request $request): void
    {
        $user = $request->user();
        if (! $user || $user->role !== 'administrator') {
            abort(403, 'Akses khusus Administrator.');
        }
    }
}
