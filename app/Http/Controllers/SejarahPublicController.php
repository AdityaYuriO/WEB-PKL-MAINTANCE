<?php

namespace App\Http\Controllers;

use App\Models\LegalDocument;
use App\Models\SejarahEntry;
use App\Models\SejarahSetting;
use App\Services\SejarahService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SejarahPublicController extends Controller
{
    public function __construct(
        private readonly SejarahService $sejarahService,
    ) {
    }

    public function show(): View
    {
        $setting = SejarahSetting::currentOrNew();
        $entries = SejarahEntry::published()
            ->ordered()
            ->get();

        $canonicalUrl = route('sejarah.public');
        $headline = trim((string) ($setting->page_title ?: SejarahSetting::DEFAULT_PAGE_TITLE));
        $seoTitle = trim((string) ($setting->seo_title ?: $headline));

        $metaDescription = trim((string) ($setting->meta_description ?? ''));
        if ($metaDescription === '') {
            $metaDescription = trim((string) ($setting->page_subtitle ?? ''));
        }
        if ($metaDescription === '') {
            $firstExcerpt = $entries
                ->map(fn (SejarahEntry $e) => trim((string) ($e->excerpt ?? '')))
                ->first(fn (string $text) => $text !== '');
            $metaDescription = $firstExcerpt !== null ? $firstExcerpt : '';
        }

        $ogImageUrl = $setting->previewImageUrl();

        $lastModified = collect([
            $setting->updated_at,
            $entries->max('updated_at'),
            $entries->max('published_at'),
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
            ->flatMap(fn (SejarahEntry $entry) => $entry->normalizedTeamMembers())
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

        return view('sejarah.public', [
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
            'isPreview' => false,
            'previewScope' => null,
        ]);
    }

    public function media(Request $request, string $filename): BinaryFileResponse
    {
        if (! $this->sejarahService->isValidFilename($filename)) {
            abort(404);
        }

        $path = $this->sejarahService->resolveAbsolutePath($filename);
        if ($path === null) {
            abort(404);
        }

        $isPublished = $this->sejarahService->isMediaPublished($filename);
        $user = $request->user();

        if (! $isPublished && (! $user || $user->role !== 'administrator')) {
            abort(404);
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        if (! in_array(strtolower($mime), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => $mime,
            'Cache-Control' => $isPublished ? 'public, max-age=86400' : 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [];

        $urls[] = [
            'loc' => url('/'),
            'lastmod' => null,
            'changefreq' => 'weekly',
            'priority' => '1.0',
        ];

        $sejarahLastMod = null;
        if (Schema::hasTable('sejarah_entries')) {
            $entryMod = SejarahEntry::published()->max('updated_at');
            $settingMod = Schema::hasTable('sejarah_settings')
                ? SejarahSetting::query()->max('updated_at')
                : null;
            $candidates = collect([$entryMod, $settingMod])
                ->filter()
                ->map(fn ($dt) => \Illuminate\Support\Carbon::parse($dt))
                ->sortByDesc(fn ($dt) => $dt->timestamp);
            $sejarahLastMod = $candidates->first();
        }

        $urls[] = [
            'loc' => route('sejarah.public'),
            'lastmod' => $sejarahLastMod?->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.8',
        ];

        if (Schema::hasTable('legal_documents')) {
            $docs = LegalDocument::query()
                ->whereIn('slug', [LegalDocument::SLUG_TERMS, LegalDocument::SLUG_PRIVACY])
                ->get(['slug', 'published_at', 'updated_at'])
                ->keyBy('slug');

            $termsDoc = $docs->get(LegalDocument::SLUG_TERMS);
            $urls[] = [
                'loc' => route('legal.terms'),
                'lastmod' => ($termsDoc?->published_at ?? $termsDoc?->updated_at)?->toAtomString(),
                'changefreq' => 'yearly',
                'priority' => '0.4',
            ];

            $privacyDoc = $docs->get(LegalDocument::SLUG_PRIVACY);
            $urls[] = [
                'loc' => route('legal.privacy'),
                'lastmod' => ($privacyDoc?->published_at ?? $privacyDoc?->updated_at)?->toAtomString(),
                'changefreq' => 'yearly',
                'priority' => '0.4',
            ];
        } else {
            $urls[] = [
                'loc' => route('legal.terms'),
                'lastmod' => null,
                'changefreq' => 'yearly',
                'priority' => '0.4',
            ];
            $urls[] = [
                'loc' => route('legal.privacy'),
                'lastmod' => null,
                'changefreq' => 'yearly',
                'priority' => '0.4',
            ];
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $item) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>'.htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';
            if (! empty($item['lastmod'])) {
                $xml[] = '    <lastmod>'.htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</lastmod>';
            }
            if (! empty($item['changefreq'])) {
                $xml[] = '    <changefreq>'.$item['changefreq'].'</changefreq>';
            }
            if (! empty($item['priority'])) {
                $xml[] = '    <priority>'.$item['priority'].'</priority>';
            }
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml)."\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
