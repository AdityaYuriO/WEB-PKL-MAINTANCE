<?php

namespace App\Services;

use App\Models\LegalDocument;
use App\Models\User;
use App\Support\LegalDocumentDefaults;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use InvalidArgumentException;

class LegalDocumentService
{
    /**
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'p', 'br', 'hr',
        'ul', 'ol', 'li',
        'strong', 'b', 'em', 'i', 'u', 's',
        'code', 'pre', 'blockquote',
        'a',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    /**
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'th' => ['colspan', 'rowspan'],
        'td' => ['colspan', 'rowspan'],
        'ol' => ['start'],
    ];

    public function ensureDefaultsExist(): void
    {
        $now = now();

        foreach (LegalDocumentDefaults::all() as $doc) {
            LegalDocument::query()->firstOrCreate(
                ['slug' => $doc['slug']],
                [
                    'title' => $doc['title'],
                    'content_markdown' => $doc['content_markdown'],
                    'published_at' => $now,
                    'updated_by' => null,
                ]
            );
        }
    }

    /**
     * @return Collection<int, LegalDocument>
     */
    public function getAllDocuments(): Collection
    {
        $this->ensureDefaultsExist();

        return LegalDocument::query()
            ->with('updater:id,name,role')
            ->whereIn('slug', LegalDocument::ALLOWED_SLUGS)
            ->orderByRaw("CASE slug WHEN ? THEN 0 WHEN ? THEN 1 ELSE 2 END", [
                LegalDocument::SLUG_TERMS,
                LegalDocument::SLUG_PRIVACY,
            ])
            ->get();
    }

    public function getBySlugOrFail(string $slug): LegalDocument
    {
        if (! in_array($slug, LegalDocument::ALLOWED_SLUGS, true)) {
            throw new InvalidArgumentException('Dokumen tidak ditemukan.');
        }

        $this->ensureDefaultsExist();

        return LegalDocument::query()
            ->with('updater:id,name,role')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function updateAndPublish(LegalDocument $document, string $title, string $markdown, User $actor): LegalDocument
    {
        $document->title = trim($title);
        $document->content_markdown = $this->normalizeNewlines($markdown);
        $document->published_at = now();
        $document->updated_by = $actor->id;
        $document->save();

        return $document->fresh(['updater:id,name,role']);
    }

    /**
     * Mengubah Markdown menjadi HTML aman tanpa raw HTML dan tanpa skema tautan berbahaya.
     */
    public function renderSafeHtml(string $markdown): string
    {
        $normalized = $this->normalizeNewlines($markdown);
        if (trim($normalized) === '') {
            return '';
        }

        $rawHtml = Str::markdown($normalized, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]);

        return $this->sanitizeHtml($rawHtml);
    }

    private function normalizeNewlines(string $text): string
    {
        return str_replace(["\r\n", "\r"], "\n", $text);
    }

    private function sanitizeHtml(string $html): string
    {
        $wrapped = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body><div id="ld-root">'
            .$html
            .'</div></body></html>';

        $previousState = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $loaded = $dom->loadHTML(
            mb_encode_numericentity($wrapped, [0x80, 0x10FFFF, 0, 0xFFFFFF], 'UTF-8'),
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        if (! $loaded) {
            return '<p>'.e(strip_tags($html)).'</p>';
        }

        $root = $dom->getElementById('ld-root');
        if (! $root instanceof DOMElement) {
            return '<p>'.e(strip_tags($html)).'</p>';
        }

        $this->sanitizeNodeChildren($root, $dom);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private function sanitizeNodeChildren(DOMNode $parent, DOMDocument $dom): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($child);
                continue;
            }

            if ($child->nodeType !== XML_ELEMENT_NODE || ! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Buang penuh tag berbahaya beserta isinya
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'textarea', 'button'], true)) {
                $parent->removeChild($child);
                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                $this->sanitizeNodeChildren($child, $dom);
                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $this->sanitizeAttributes($child, $tag);
            $this->sanitizeNodeChildren($child, $dom);
        }
    }

    private function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = self::ALLOWED_ATTRIBUTES[$tag] ?? [];
        $attributeNames = [];

        foreach ($element->attributes as $attribute) {
            $attributeNames[] = $attribute->name;
        }

        foreach ($attributeNames as $name) {
            $lower = strtolower($name);
            if (! in_array($lower, $allowed, true)) {
                $element->removeAttribute($name);
                continue;
            }

            if ($tag === 'a' && $lower === 'href') {
                $safeHref = $this->sanitizeUrl($element->getAttribute($name));
                if ($safeHref === null) {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute('href', $safeHref);
                }
                continue;
            }

            if (in_array($lower, ['colspan', 'rowspan', 'start'], true)) {
                $num = (int) $element->getAttribute($name);
                if ($num < 1) {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute($name, (string) $num);
                }
            }
        }

        if ($tag === 'a') {
            $href = $element->getAttribute('href');
            if ($href === '') {
                $element->removeAttribute('target');
                $element->removeAttribute('rel');
            } elseif (preg_match('/^https?:\/\//i', $href) === 1) {
                $element->setAttribute('rel', 'noopener noreferrer');
            } else {
                $element->removeAttribute('target');
                $element->removeAttribute('rel');
            }
        }
    }

    private function sanitizeUrl(string $rawUrl): ?string
    {
        $url = trim(html_entity_decode($rawUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($url === '') {
            return null;
        }

        // Hapus karakter kontrol / spasi tersembunyi untuk mencegah bypass skema seperti "java\tscript:"
        if (preg_match('/[\x00-\x1F\x7F]/', $url) === 1) {
            return null;
        }

        // Path internal relatif atau anchor fragment aman
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }
        if (str_starts_with($url, '#')) {
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https', 'mailto'], true)) {
            return null;
        }

        if (in_array($scheme, ['http', 'https'], true) && empty(parse_url($url, PHP_URL_HOST))) {
            return null;
        }

        return $url;
    }
}
