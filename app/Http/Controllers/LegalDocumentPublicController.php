<?php

namespace App\Http\Controllers;

use App\Models\LegalDocument;
use App\Services\LegalDocumentService;
use Illuminate\View\View;

class LegalDocumentPublicController extends Controller
{
    public function __construct(
        private readonly LegalDocumentService $legalDocumentService,
    ) {
    }

    public function terms(): View
    {
        return $this->renderDocument(LegalDocument::SLUG_TERMS, LegalDocument::SLUG_PRIVACY);
    }

    public function privacy(): View
    {
        return $this->renderDocument(LegalDocument::SLUG_PRIVACY, LegalDocument::SLUG_TERMS);
    }

    private function renderDocument(string $slug, string $siblingSlug): View
    {
        $document = $this->legalDocumentService->getBySlugOrFail($slug);
        $sibling = $this->legalDocumentService->getBySlugOrFail($siblingSlug);
        $renderedHtml = $this->legalDocumentService->renderSafeHtml($document->content_markdown);
        $lastUpdated = $document->published_at ?? $document->updated_at;

        return view('legal.public', [
            'document' => $document,
            'renderedHtml' => $renderedHtml,
            'lastUpdated' => $lastUpdated,
            'sibling' => $sibling,
            'siblingUrl' => $siblingSlug === LegalDocument::SLUG_TERMS
                ? route('legal.terms')
                : route('legal.privacy'),
        ]);
    }
}
