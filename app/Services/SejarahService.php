<?php

namespace App\Services;

use App\Models\SejarahEntry;
use App\Models\SejarahSetting;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SejarahService
{
    public const STORAGE_DIR = 'sejarah';

    /**
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'h2', 'h3', 'h4',
        'p', 'br', 'hr',
        'ul', 'ol', 'li',
        'strong', 'b', 'em', 'i', 'u', 's',
        'blockquote', 'code', 'pre',
        'a',
        'figure', 'figcaption', 'img',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    /**
     * @var array<int, string>
     */
    private const DANGEROUS_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'svg', 'math',
        'form', 'input', 'textarea', 'button', 'select', 'option',
        'link', 'meta', 'base', 'noscript', 'template',
    ];

    /**
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'loading'],
        'th' => ['colspan', 'rowspan'],
        'td' => ['colspan', 'rowspan'],
        'ol' => ['start'],
    ];

    /**
     * @var array<string, string>
     */
    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/jpg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function isValidFilename(string $filename): bool
    {
        if ($filename === '' || $filename !== basename($filename)) {
            return false;
        }

        return preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_\-]{0,120}\.(jpg|jpeg|png|webp)$/i', $filename) === 1;
    }

    public function storePhoto(UploadedFile $file): string
    {
        $mime = strtolower((string) ($file->getMimeType() ?: ''));
        $ext = self::MIME_TO_EXT[$mime] ?? null;

        if ($ext === null) {
            throw new InvalidArgumentException('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
        }

        $filename = 'sejarah_'.now()->format('Ymd_His').'_'.Str::lower(Str::random(16)).'.'.$ext;
        $stored = Storage::disk('public')->putFileAs(self::STORAGE_DIR, $file, $filename);

        if ($stored === false) {
            throw new InvalidArgumentException('Gagal menyimpan file gambar ke penyimpanan.');
        }

        return $filename;
    }

    public function resolveAbsolutePath(string $filename): ?string
    {
        if (! $this->isValidFilename($filename)) {
            return null;
        }

        $disk = Storage::disk('public');
        $baseDir = $disk->path(self::STORAGE_DIR);
        $realBase = realpath($baseDir);
        if ($realBase === false) {
            return null;
        }

        $candidate = $disk->path(self::STORAGE_DIR.'/'.$filename);
        $realCandidate = realpath($candidate);
        if ($realCandidate === false || ! is_file($realCandidate)) {
            return null;
        }

        $normalizedBase = rtrim($realBase, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        if (! str_starts_with($realCandidate, $normalizedBase)) {
            return null;
        }

        return $realCandidate;
    }

    public function isMediaPublished(string $filename): bool
    {
        if (! $this->isValidFilename($filename)) {
            return false;
        }

        if (SejarahSetting::query()->where('preview_image', $filename)->exists()) {
            return true;
        }

        $entries = SejarahEntry::published()
            ->select(['id', 'photos', 'content_html'])
            ->get();

        foreach ($entries as $entry) {
            if ($this->entryReferencesFilename($entry, $filename)) {
                return true;
            }
        }

        return false;
    }

    public function deletePhotoFileIfUnused(string $filename): bool
    {
        if (! $this->isValidFilename($filename)) {
            return false;
        }

        if (SejarahSetting::query()->where('preview_image', $filename)->exists()) {
            return false;
        }

        $entries = SejarahEntry::query()
            ->select(['id', 'photos', 'content_html'])
            ->get();

        foreach ($entries as $entry) {
            if ($this->entryReferencesFilename($entry, $filename)) {
                return false;
            }
        }

        $relativePath = self::STORAGE_DIR.'/'.$filename;
        $disk = Storage::disk('public');
        if ($disk->exists($relativePath)) {
            return (bool) $disk->delete($relativePath);
        }

        return false;
    }

    /**
     * @return array<int, string>
     */
    public function extractMediaFilenamesFromHtml(?string $html): array
    {
        if ($html === null || $html === '') {
            return [];
        }

        $matches = [];
        preg_match_all('#/5374R4H/sejarah/media/([a-zA-Z0-9][a-zA-Z0-9_\-]{0,120}\.(?:jpg|jpeg|png|webp))#i', $html, $matches);
        $found = [];
        foreach ($matches[1] ?? [] as $name) {
            if ($this->isValidFilename($name)) {
                $found[] = $name;
            }
        }

        return array_values(array_unique($found));
    }

    public function sanitizeHtml(?string $rawHtml): string
    {
        $html = trim((string) ($rawHtml ?? ''));
        if ($html === '') {
            return '';
        }

        $html = str_replace(["\r\n", "\r"], "\n", $html);

        $wrapped = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body><div id="sj-root">'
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

        $root = $dom->getElementById('sj-root');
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

    /**
     * @param array<int, mixed> $rows
     * @return array<int, array{name: string, role: string}>
     */
    public function sanitizeTeamMembers(array $rows): array
    {
        $result = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $name = Str::limit(trim((string) ($row['name'] ?? '')), 120, '');
            $role = Str::limit(trim((string) ($row['role'] ?? '')), 120, '');

            if ($name === '') {
                continue;
            }

            $result[] = [
                'name' => $name,
                'role' => $role,
            ];

            if (count($result) >= 100) {
                break;
            }
        }

        return $result;
    }

    public function sanitizeOrganizationUrl(?string $rawUrl): ?string
    {
        $url = trim((string) ($rawUrl ?? ''));
        if ($url === '') {
            return null;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $url) === 1) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        if (empty(parse_url($url, PHP_URL_HOST))) {
            return null;
        }

        return Str::limit($url, 255, '');
    }

    public function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'bagian-sejarah';
        }
        $base = Str::limit($base, 190, '');

        $slug = $base;
        $counter = 2;

        while (
            SejarahEntry::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function nextSortOrder(): int
    {
        return ((int) SejarahEntry::query()->max('sort_order')) + 1;
    }

    public function normalizeSortOrders(): void
    {
        DB::transaction(function (): void {
            $ids = SejarahEntry::query()->ordered()->pluck('id')->all();
            foreach ($ids as $index => $id) {
                SejarahEntry::query()->whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });
    }

    public function moveEntry(SejarahEntry $entry, string $direction): void
    {
        DB::transaction(function () use ($entry, $direction): void {
            $entries = SejarahEntry::query()->ordered()->get(['id', 'sort_order'])->values();
            $currentIndex = $entries->search(fn (SejarahEntry $item) => (int) $item->id === (int) $entry->id);

            if ($currentIndex === false) {
                return;
            }

            $targetIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;
            if ($targetIndex < 0 || $targetIndex >= $entries->count()) {
                return;
            }

            $ids = $entries->pluck('id')->all();
            $tmp = $ids[$currentIndex];
            $ids[$currentIndex] = $ids[$targetIndex];
            $ids[$targetIndex] = $tmp;

            foreach ($ids as $idx => $id) {
                SejarahEntry::query()->whereKey($id)->update(['sort_order' => $idx + 1]);
            }
        });
    }

    /**
     * @param array<int, int|string> $orderedIds
     */
    public function reorder(array $orderedIds): void
    {
        $cleanIds = [];
        foreach ($orderedIds as $id) {
            $intId = (int) $id;
            if ($intId > 0 && ! in_array($intId, $cleanIds, true)) {
                $cleanIds[] = $intId;
            }
        }

        if ($cleanIds === []) {
            return;
        }

        DB::transaction(function () use ($cleanIds): void {
            $existingIds = SejarahEntry::query()->ordered()->pluck('id')->map(fn ($id) => (int) $id)->all();
            $finalOrder = [];

            foreach ($cleanIds as $id) {
                if (in_array($id, $existingIds, true)) {
                    $finalOrder[] = $id;
                }
            }

            foreach ($existingIds as $id) {
                if (! in_array($id, $finalOrder, true)) {
                    $finalOrder[] = $id;
                }
            }

            foreach ($finalOrder as $idx => $id) {
                SejarahEntry::query()->whereKey($id)->update(['sort_order' => $idx + 1]);
            }
        });
    }

    /**
     * @param Collection<int, SejarahEntry> $entries
     * @return array<string, mixed>
     */
    public function buildJsonLd(
        SejarahSetting $setting,
        Collection $entries,
        string $canonicalUrl,
        string $headline,
        ?string $description,
        ?string $ogImageUrl,
        ?\Carbon\CarbonInterface $lastModified
    ): array {
        $graph = [];

        $orgName = trim((string) ($setting->organization_name ?? ''));
        $orgUrl = $this->sanitizeOrganizationUrl($setting->organization_url);
        $orgId = null;

        if ($orgName !== '') {
            $orgId = $canonicalUrl.'#organization';
            $orgNode = [
                '@type' => 'Organization',
                '@id' => $orgId,
                'name' => $orgName,
            ];
            if ($orgUrl !== null) {
                $orgNode['url'] = $orgUrl;
            }
            $graph[] = $orgNode;
        }

        $articleNode = [
            '@type' => 'Article',
            '@id' => $canonicalUrl.'#article',
            'headline' => $headline,
            'url' => $canonicalUrl,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $canonicalUrl,
            ],
            'inLanguage' => 'id-ID',
        ];

        if ($description !== null && trim($description) !== '') {
            $articleNode['description'] = trim($description);
        }

        if ($ogImageUrl !== null && trim($ogImageUrl) !== '') {
            $articleNode['image'] = [$ogImageUrl];
        }

        if ($lastModified !== null) {
            $articleNode['dateModified'] = $lastModified->toAtomString();
        }

        $firstPublished = $entries
            ->map(fn (SejarahEntry $e) => $e->published_at ?? $e->created_at)
            ->filter()
            ->sortBy(fn ($dt) => $dt->timestamp)
            ->first();

        if ($firstPublished !== null) {
            $articleNode['datePublished'] = $firstPublished->toAtomString();
        }

        if ($orgId !== null) {
            $articleNode['publisher'] = ['@id' => $orgId];
            $articleNode['author'] = ['@id' => $orgId];
        }

        $sections = $entries
            ->map(fn (SejarahEntry $e) => $e->categoryLabel())
            ->unique()
            ->values()
            ->all();

        if ($sections !== []) {
            $articleNode['articleSection'] = $sections;
        }

        $graph[] = $articleNode;

        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonicalUrl.'#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Beranda',
                    'item' => url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $headline,
                    'item' => $canonicalUrl,
                ],
            ],
        ];

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    private function entryReferencesFilename(SejarahEntry $entry, string $filename): bool
    {
        $photos = is_array($entry->photos) ? $entry->photos : [];
        foreach ($photos as $photo) {
            if (is_array($photo) && basename((string) ($photo['filename'] ?? '')) === $filename) {
                return true;
            }
        }

        $html = (string) ($entry->content_html ?? '');
        if ($html !== '' && in_array($filename, $this->extractMediaFilenamesFromHtml($html), true)) {
            return true;
        }

        return false;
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

            if (in_array($tag, self::DANGEROUS_TAGS, true)) {
                $parent->removeChild($child);
                continue;
            }

            // Turunkan H1 menjadi H2 agar struktur heading halaman tetap punya satu H1 utama
            if ($tag === 'h1') {
                $replacement = $dom->createElement('h2');
                while ($child->firstChild !== null) {
                    $replacement->appendChild($child->firstChild);
                }
                $parent->replaceChild($replacement, $child);
                $this->sanitizeNodeChildren($replacement, $dom);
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
            if ($tag === 'img' && $child->getAttribute('src') === '') {
                $parent->removeChild($child);
                continue;
            }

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
                $safeHref = $this->sanitizeLinkUrl($element->getAttribute($name));
                if ($safeHref === null) {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute('href', $safeHref);
                }
                continue;
            }

            if ($tag === 'img' && $lower === 'src') {
                $safeSrc = $this->sanitizeImageUrl($element->getAttribute($name));
                if ($safeSrc === null) {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute('src', $safeSrc);
                }
                continue;
            }

            if ($tag === 'a' && $lower === 'target') {
                $targetVal = strtolower(trim($element->getAttribute($name)));
                if ($targetVal !== '_blank') {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute('target', '_blank');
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
            } elseif (preg_match('/^https?:\/\//i', $href) === 1 || $element->getAttribute('target') === '_blank') {
                $element->setAttribute('rel', 'noopener noreferrer');
            } else {
                $element->removeAttribute('target');
                $element->removeAttribute('rel');
            }
        }

        if ($tag === 'img') {
            $element->setAttribute('loading', 'lazy');
            if (! $element->hasAttribute('alt')) {
                $element->setAttribute('alt', '');
            }
        }
    }

    private function sanitizeLinkUrl(string $rawUrl): ?string
    {
        $url = trim(html_entity_decode($rawUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($url === '' || preg_match('/[\x00-\x1F\x7F]/', $url) === 1) {
            return null;
        }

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

    private function sanitizeImageUrl(string $rawUrl): ?string
    {
        $url = trim(html_entity_decode($rawUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($url === '' || preg_match('/[\x00-\x1F\x7F]/', $url) === 1) {
            return null;
        }

        // Jalur media internal aman milik fitur Sejarah
        if (preg_match('#^/5374R4H/sejarah/media/([a-zA-Z0-9][a-zA-Z0-9_\-]{0,120}\.(?:jpg|jpeg|png|webp))$#i', $url) === 1) {
            return $url;
        }
        if (preg_match('#^/storage/sejarah/([a-zA-Z0-9][a-zA-Z0-9_\-]{0,120}\.(?:jpg|jpeg|png|webp))$#i', $url) === 1) {
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }
        if (empty(parse_url($url, PHP_URL_HOST))) {
            return null;
        }

        return $url;
    }
}
