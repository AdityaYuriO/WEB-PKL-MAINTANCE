<?php

namespace App\Http\Controllers;

use App\Models\LegalDocument;
use App\Services\LegalDocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalDocumentManagementController extends Controller
{
    public function __construct(
        private readonly LegalDocumentService $legalDocumentService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', LegalDocument::class);

        $documents = $this->legalDocumentService->getAllDocuments();

        return view('legal.manage.index', [
            'documents' => $documents,
            'routePrefix' => $this->resolveRoutePrefix($request),
        ]);
    }

    public function edit(Request $request, string $slug): View
    {
        $document = $this->legalDocumentService->getBySlugOrFail($slug);
        $this->authorize('update', $document);

        $initialPreviewHtml = $this->legalDocumentService->renderSafeHtml($document->content_markdown);

        return view('legal.manage.edit', [
            'document' => $document,
            'initialPreviewHtml' => $initialPreviewHtml,
            'routePrefix' => $this->resolveRoutePrefix($request),
            'publicUrl' => $this->resolvePublicUrl($document->slug),
        ]);
    }

    public function preview(Request $request, string $slug): JsonResponse
    {
        $document = $this->legalDocumentService->getBySlugOrFail($slug);
        $this->authorize('preview', $document);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'content_markdown' => ['nullable', 'string', 'max:100000'],
        ]);

        $title = trim((string) ($validated['title'] ?? $document->title));
        $markdown = (string) ($validated['content_markdown'] ?? '');

        return response()->json([
            'ok' => true,
            'title' => $title !== '' ? $title : $document->title,
            'html' => $this->legalDocumentService->renderSafeHtml($markdown),
            'preview_date' => now()->translatedFormat('d F Y'),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $document = $this->legalDocumentService->getBySlugOrFail($slug);
        $this->authorize('update', $document);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'content_markdown' => ['required', 'string', 'min:20', 'max:100000'],
        ], [
            'title.required' => 'Judul dokumen wajib diisi.',
            'title.min' => 'Judul dokumen minimal 3 karakter.',
            'title.max' => 'Judul dokumen maksimal 180 karakter.',
            'content_markdown.required' => 'Isi dokumen wajib diisi.',
            'content_markdown.min' => 'Isi dokumen minimal 20 karakter.',
            'content_markdown.max' => 'Isi dokumen terlalu panjang (maksimal 100.000 karakter).',
        ]);

        $this->legalDocumentService->updateAndPublish(
            $document,
            $validated['title'],
            $validated['content_markdown'],
            $request->user()
        );

        return redirect()
            ->route($this->resolveRoutePrefix($request).'edit', ['slug' => $document->slug])
            ->with('success', 'Dokumen "'.trim($validated['title']).'" berhasil disimpan dan diterbitkan.');
    }

    private function resolveRoutePrefix(Request $request): string
    {
        $routeName = (string) optional($request->route())->getName();
        if (str_starts_with($routeName, 'administrator.')) {
            return 'administrator.legal-documents.';
        }

        return 'hubin.legal-documents.';
    }

    private function resolvePublicUrl(string $slug): string
    {
        return $slug === LegalDocument::SLUG_TERMS
            ? route('legal.terms')
            : route('legal.privacy');
    }
}
