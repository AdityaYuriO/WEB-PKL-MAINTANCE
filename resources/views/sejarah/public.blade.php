<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seoTitle }}@if (!empty($setting->organization_name)) — {{ $setting->organization_name }}@endif</title>
    @if ($isPreview)
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endif
    @if ($metaDescription !== '')
        <meta name="description" content="{{ $metaDescription }}">
    @endif
    <meta property="og:type" content="article">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $seoTitle }}">
    @if ($metaDescription !== '')
        <meta property="og:description" content="{{ $metaDescription }}">
    @endif
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if (!empty($setting->organization_name))
        <meta property="og:site_name" content="{{ $setting->organization_name }}">
    @endif
    @if ($ogImageUrl)
        <meta property="og:image" content="{{ $ogImageUrl }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $ogImageUrl }}">
    @else
        <meta name="twitter:card" content="summary">
    @endif
    <meta name="twitter:title" content="{{ $seoTitle }}">
    @if ($metaDescription !== '')
        <meta name="twitter:description" content="{{ $metaDescription }}">
    @endif
    @if ($lastModified)
        <meta property="article:modified_time" content="{{ $lastModified->toAtomString() }}">
    @endif
    @if (!$isPreview)
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        :root {
            --bg-paper: #fafaf9;
            --bg-surface: #ffffff;
            --ink-primary: #18181b;
            --ink-secondary: #3f3f46;
            --ink-muted: #71717a;
            --line: #e4e4e7;
            --line-strong: #d4d4d8;
            --accent: #1d4ed8;
            --accent-soft: #eff6ff;
            --font-sans: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --font-serif: "Iowan Old Style", "Palatino Linotype", "Book Antiqua", Georgia, serif;
        }

        html {
            background-color: var(--bg-paper);
            color: var(--ink-primary);
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            background-color: var(--bg-paper);
            color: var(--ink-primary);
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.7;
        }

        a {
            color: var(--accent);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        a:hover {
            color: #1e40af;
        }

        .preview-bar {
            position: sticky;
            top: 0;
            z-index: 40;
            background-color: #18181b;
            color: #f4f4f5;
            border-bottom: 1px solid #27272a;
            padding: 10px 20px;
            font-size: 13px;
        }

        .preview-bar-inner {
            max-width: 920px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .preview-bar a {
            color: #ffffff;
            text-decoration: none;
            border: 1px solid #52525b;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
        }

        .preview-bar a:hover {
            background-color: #27272a;
        }

        .page-shell {
            max-width: 920px;
            margin: 0 auto;
            padding: 28px 20px 80px;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--line);
            font-size: 14px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--ink-muted);
            font-size: 13px;
        }

        .breadcrumb a {
            color: var(--ink-secondary);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: var(--ink-primary);
            text-decoration: underline;
        }

        .topbar-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--ink-secondary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 12px;
            border: 1px solid var(--line-strong);
            border-radius: 999px;
            background-color: var(--bg-surface);
        }

        .topbar-home:hover {
            color: var(--ink-primary);
            border-color: #a1a1aa;
        }

        .hero {
            padding: 48px 0 36px;
            border-bottom: 1px solid var(--line);
        }

        .hero-kicker {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--accent);
            margin: 0 0 12px;
        }

        .hero-title {
            font-family: var(--font-serif);
            font-size: clamp(2rem, 4.4vw, 3.1rem);
            line-height: 1.15;
            letter-spacing: -0.02em;
            font-weight: 700;
            color: var(--ink-primary);
            margin: 0 0 16px;
        }

        .hero-subtitle {
            font-size: clamp(1rem, 1.5vw, 1.15rem);
            line-height: 1.65;
            color: var(--ink-secondary);
            max-width: 68ch;
            margin: 0;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 22px;
            font-size: 13px;
            color: var(--ink-muted);
        }

        .hero-cover {
            margin: 28px 0 0;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--line);
            background-color: var(--bg-surface);
        }

        .hero-cover img {
            display: block;
            width: 100%;
            max-height: 460px;
            object-fit: cover;
        }

        .cat-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 20px 0 8px;
        }

        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--line-strong);
            background-color: var(--bg-surface);
            color: var(--ink-secondary);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease;
        }

        .cat-pill:hover {
            border-color: var(--ink-primary);
            color: var(--ink-primary);
        }

        .cat-pill-count {
            color: var(--ink-muted);
            font-size: 12px;
        }

        .timeline {
            position: relative;
            margin-top: 32px;
            padding-left: 28px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            top: 8px;
            bottom: 8px;
            left: 7px;
            width: 1px;
            background-color: var(--line-strong);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 36px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -28px;
            top: 10px;
            width: 15px;
            height: 15px;
            border-radius: 999px;
            background-color: var(--bg-surface);
            border: 2px solid var(--accent);
        }

        .entry-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 1px 2px rgba(24, 24, 27, 0.04);
        }

        .entry-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 12.5px;
        }

        .entry-time {
            font-weight: 600;
            color: var(--ink-primary);
            font-variant-numeric: tabular-nums;
        }

        .entry-category {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 999px;
            background-color: var(--accent-soft);
            color: var(--accent);
            border: 1px solid #bfdbfe;
            font-weight: 600;
            font-size: 12px;
        }

        .entry-draft-badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 999px;
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
            font-weight: 600;
            font-size: 12px;
        }

        .entry-title {
            font-family: var(--font-serif);
            font-size: clamp(1.4rem, 2.5vw, 1.85rem);
            line-height: 1.25;
            font-weight: 700;
            color: var(--ink-primary);
            margin: 0 0 12px;
        }

        .entry-excerpt {
            font-size: 1rem;
            line-height: 1.65;
            color: var(--ink-secondary);
            margin: 0 0 18px;
            padding-left: 14px;
            border-left: 2px solid var(--line-strong);
        }

        .prose {
            color: #27272a;
            font-size: 1rem;
            line-height: 1.78;
            overflow-wrap: break-word;
        }

        .prose > :first-child {
            margin-top: 0;
        }

        .prose > :last-child {
            margin-bottom: 0;
        }

        .prose h2 {
            font-family: var(--font-serif);
            font-size: 1.35rem;
            line-height: 1.3;
            font-weight: 700;
            color: var(--ink-primary);
            margin: 1.8rem 0 0.65rem;
        }

        .prose h3 {
            font-size: 1.1rem;
            line-height: 1.35;
            font-weight: 600;
            color: var(--ink-primary);
            margin: 1.4rem 0 0.5rem;
        }

        .prose h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--ink-primary);
            margin: 1.2rem 0 0.4rem;
        }

        .prose p {
            margin: 0 0 1rem;
        }

        .prose ul,
        .prose ol {
            margin: 0 0 1rem;
            padding-left: 1.5rem;
        }

        .prose li {
            margin-bottom: 0.35rem;
        }

        .prose blockquote {
            margin: 1.2rem 0;
            padding: 10px 18px;
            border-left: 3px solid var(--accent);
            background-color: var(--bg-paper);
            color: var(--ink-secondary);
            font-style: italic;
            border-radius: 0 8px 8px 0;
        }

        .prose pre {
            margin: 1.1rem 0;
            padding: 14px 16px;
            background-color: #f4f4f5;
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow-x: auto;
            font-size: 13.5px;
            line-height: 1.55;
        }

        .prose code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.9em;
            background-color: #f4f4f5;
            padding: 1px 5px;
            border-radius: 4px;
        }

        .prose pre code {
            background: none;
            padding: 0;
        }

        .prose img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 1.2rem auto;
            border-radius: 10px;
            border: 1px solid var(--line);
        }

        .prose figure {
            margin: 1.3rem 0;
        }

        .prose figcaption {
            margin-top: 8px;
            font-size: 13px;
            color: var(--ink-muted);
            text-align: center;
        }

        .prose table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.2rem 0;
            font-size: 14.5px;
        }

        .prose th,
        .prose td {
            border: 1px solid var(--line);
            padding: 8px 12px;
            text-align: left;
            vertical-align: top;
        }

        .prose th {
            background-color: #f4f4f5;
            font-weight: 600;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 22px;
        }

        .gallery-figure {
            margin: 0;
            background-color: var(--bg-paper);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
        }

        .gallery-btn {
            display: block;
            width: 100%;
            border: 0;
            padding: 0;
            margin: 0;
            background: transparent;
            cursor: zoom-in;
        }

        .gallery-figure img {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
        }

        .gallery-figure figcaption {
            padding: 9px 12px;
            font-size: 12.5px;
            color: var(--ink-secondary);
            border-top: 1px solid var(--line);
            line-height: 1.45;
        }

        .team-block {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
        }

        .team-block-title {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ink-muted);
            margin: 0 0 12px;
        }

        .team-grid {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 10px;
        }

        .team-card {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 13px;
            background-color: var(--bg-paper);
        }

        .team-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--ink-primary);
            margin: 0;
        }

        .team-role {
            font-size: 12.5px;
            color: var(--ink-muted);
            margin: 2px 0 0;
        }

        .directory-section {
            margin-top: 52px;
            padding-top: 32px;
            border-top: 1px solid var(--line);
        }

        .directory-heading {
            font-family: var(--font-serif);
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0 0 18px;
            color: var(--ink-primary);
        }

        .empty-state {
            margin-top: 40px;
            padding: 48px 28px;
            text-align: center;
            background-color: var(--bg-surface);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .empty-state h2 {
            font-family: var(--font-serif);
            font-size: 1.35rem;
            margin: 0 0 8px;
        }

        .empty-state p {
            color: var(--ink-muted);
            font-size: 14.5px;
            margin: 0 0 18px;
        }

        .page-footer {
            margin-top: 64px;
            padding-top: 24px;
            border-top: 1px solid var(--line);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
            color: var(--ink-muted);
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-links a {
            color: var(--ink-secondary);
            text-decoration: none;
        }

        .footer-links a:hover {
            color: var(--ink-primary);
            text-decoration: underline;
        }

        .lightbox {
            position: fixed;
            inset: 0;
            z-index: 90;
            background-color: rgba(9, 9, 11, 0.88);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .lightbox.is-open {
            display: flex;
        }

        .lightbox-inner {
            max-width: 96vw;
            max-height: 92vh;
            text-align: center;
        }

        .lightbox-img {
            max-width: 100%;
            max-height: 82vh;
            object-fit: contain;
            border-radius: 8px;
        }

        .lightbox-caption {
            color: #e4e4e7;
            font-size: 13.5px;
            margin: 10px 0 0;
        }

        .lightbox-close {
            position: fixed;
            top: 16px;
            right: 16px;
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background-color: rgba(24, 24, 27, 0.8);
            color: #ffffff;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        @media (max-width: 640px) {
            .page-shell {
                padding: 20px 16px 56px;
            }
            .hero {
                padding: 32px 0 26px;
            }
            .timeline {
                padding-left: 22px;
            }
            .timeline::before {
                left: 6px;
            }
            .timeline-dot {
                left: -22px;
                width: 13px;
                height: 13px;
            }
            .entry-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    @if ($isPreview)
        <div class="preview-bar" role="status">
            <div class="preview-bar-inner">
                <span>
                    <strong>Mode Preview Administrator</strong>
                    @if ($previewScope === 'entry' && $entries->count() === 1)
                        — Menampilkan satu bagian ({{ $entries->first()->isPublished() ? 'Publik' : 'Draft' }}). Halaman ini tidak diindeks mesin pencari.
                    @else
                        — Menampilkan seluruh bagian (termasuk draft). Halaman ini tidak diindeks mesin pencari.
                    @endif
                </span>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    @if ($previewScope === 'entry' && $entries->count() === 1)
                        <a href="{{ route('administrator.sejarah.edit', $entries->first()) }}">Kembali ke Editor</a>
                    @endif
                    <a href="{{ route('administrator.sejarah.index') }}">Manajemen Sejarah</a>
                </div>
            </div>
        </div>
    @endif

    <div class="page-shell">
        <header>
            <div class="topbar">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $headline }}</span>
                </nav>
                <a class="topbar-home" href="{{ url('/') }}">&larr; Kembali ke Beranda</a>
            </div>

            <div class="hero">
                <p class="hero-kicker">Dokumentasi Perjalanan Proyek</p>
                <h1 class="hero-title">{{ $headline }}</h1>
                @if (!empty($setting->page_subtitle))
                    <p class="hero-subtitle">{{ $setting->page_subtitle }}</p>
                @endif
                <div class="hero-meta">
                    @if (!empty($setting->organization_name))
                        <span>{{ $setting->organization_name }}</span>
                    @endif
                    @if ($entries->isNotEmpty())
                        <span>{{ $entries->count() }} bagian terdokumentasi</span>
                    @endif
                    @if ($lastModified)
                        <span>Diperbarui <time datetime="{{ $lastModified->toAtomString() }}">{{ $lastModified->translatedFormat('d F Y') }}</time></span>
                    @endif
                </div>

                @if ($ogImageUrl)
                    <figure class="hero-cover">
                        <img src="{{ $ogImageUrl }}" alt="{{ $headline }}">
                    </figure>
                @endif
            </div>
        </header>

        <main>
            @if ($entries->isEmpty())
                <section class="empty-state" aria-label="Status konten sejarah">
                    <h2>Belum Ada Catatan yang Dipublikasikan</h2>
                    <p>Dokumentasi sejarah sedang disiapkan dan akan ditampilkan di halaman ini setelah dipublikasikan oleh Administrator.</p>
                    <a href="{{ url('/') }}">Kembali ke halaman utama</a>
                </section>
            @else
                @if ($activeCategories->count() >= 2)
                    <nav class="cat-nav" aria-label="Kategori sejarah">
                        @foreach ($activeCategories as $cat)
                            @php
                                $firstMatch = $entries->firstWhere('category', $cat['key']);
                            @endphp
                            @if ($firstMatch)
                                <a class="cat-pill" href="#bagian-{{ $firstMatch->slug }}">
                                    <span>{{ $cat['label'] }}</span>
                                    <span class="cat-pill-count">{{ $cat['count'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </nav>
                @endif

                <section class="timeline" aria-label="Linimasa perjalanan proyek">
                    @foreach ($entries as $entry)
                        @php
                            $photos = $entry->normalizedPhotos();
                            $members = $entry->normalizedTeamMembers();
                            $timeText = trim((string) ($entry->period_label ?? ''));
                            $dateText = $entry->event_date ? $entry->event_date->translatedFormat('d F Y') : '';
                            $displayTime = $timeText !== '' ? $timeText : $dateText;
                        @endphp
                        <article id="bagian-{{ $entry->slug }}" class="timeline-item" data-category="{{ $entry->category }}">
                            <span class="timeline-dot" aria-hidden="true"></span>
                            <div class="entry-card">
                                <div class="entry-head">
                                    @if ($displayTime !== '')
                                        @if ($entry->event_date)
                                            <time class="entry-time" datetime="{{ $entry->event_date->toDateString() }}">{{ $displayTime }}</time>
                                        @else
                                            <time class="entry-time">{{ $displayTime }}</time>
                                        @endif
                                        @if ($timeText !== '' && $dateText !== '')
                                            <span style="color:var(--ink-muted);">({{ $dateText }})</span>
                                        @endif
                                    @endif
                                    <span class="entry-category">{{ $entry->categoryLabel() }}</span>
                                    @if ($isPreview && !$entry->isPublished())
                                        <span class="entry-draft-badge">Draft</span>
                                    @endif
                                </div>

                                <h2 class="entry-title">{{ $entry->title }}</h2>

                                @if (!empty($entry->excerpt))
                                    <p class="entry-excerpt">{{ $entry->excerpt }}</p>
                                @endif

                                @if (!empty($entry->content_html))
                                    <div class="prose">
                                        {!! $entry->content_html !!}
                                    </div>
                                @endif

                                @if (!empty($photos))
                                    <div class="gallery-grid" aria-label="Foto dokumentasi {{ $entry->title }}">
                                        @foreach ($photos as $photo)
                                            <figure class="gallery-figure">
                                                <button
                                                    type="button"
                                                    class="gallery-btn js-sejarah-zoom"
                                                    data-src="{{ $photo['url'] }}"
                                                    data-alt="{{ $photo['alt'] }}"
                                                    data-caption="{{ $photo['caption'] }}"
                                                    aria-label="Perbesar foto: {{ $photo['alt'] }}">
                                                    <img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" loading="lazy">
                                                </button>
                                                @if ($photo['caption'] !== '')
                                                    <figcaption>{{ $photo['caption'] }}</figcaption>
                                                @endif
                                            </figure>
                                        @endforeach
                                    </div>
                                @endif

                                @if (!empty($members))
                                    <div class="team-block">
                                        <h3 class="team-block-title">Tim &amp; Kontributor</h3>
                                        <ul class="team-grid">
                                            @foreach ($members as $member)
                                                <li class="team-card">
                                                    <p class="team-name">{{ $member['name'] }}</p>
                                                    @if ($member['role'] !== '')
                                                        <p class="team-role">{{ $member['role'] }}</p>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </section>

                @if ($teamDirectory->isNotEmpty())
                    <section class="directory-section" id="daftar-tim" aria-labelledby="daftar-tim-heading">
                        <h2 id="daftar-tim-heading" class="directory-heading">Ringkasan Tim &amp; Kontributor</h2>
                        <ul class="team-grid">
                            @foreach ($teamDirectory as $member)
                                <li class="team-card">
                                    <p class="team-name">{{ $member['name'] }}</p>
                                    @if ($member['role'] !== '')
                                        <p class="team-role">{{ $member['role'] }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endif
        </main>

        <footer class="page-footer">
            <div>
                {{ $headline }}@if (!empty($setting->organization_name)) &middot; {{ $setting->organization_name }}@endif
            </div>
            <div class="footer-links">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('legal.terms') }}">Ketentuan Layanan</a>
                <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
            </div>
        </footer>
    </div>

    <div class="lightbox" id="sejarahLightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto dokumentasi">
        <button type="button" class="lightbox-close" id="sejarahLightboxClose" aria-label="Tutup pratinjau">&times;</button>
        <div class="lightbox-inner">
            <img src="" alt="" class="lightbox-img" id="sejarahLightboxImg">
            <p class="lightbox-caption" id="sejarahLightboxCaption"></p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var lightbox = document.getElementById('sejarahLightbox');
            var imgEl = document.getElementById('sejarahLightboxImg');
            var capEl = document.getElementById('sejarahLightboxCaption');
            var closeBtn = document.getElementById('sejarahLightboxClose');
            if (!lightbox || !imgEl || !capEl || !closeBtn) return;

            function closeLightbox() {
                lightbox.classList.remove('is-open');
                imgEl.setAttribute('src', '');
                imgEl.setAttribute('alt', '');
                capEl.textContent = '';
            }

            document.querySelectorAll('.js-sejarah-zoom').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var src = btn.getAttribute('data-src') || '';
                    if (!src) return;
                    imgEl.setAttribute('src', src);
                    imgEl.setAttribute('alt', btn.getAttribute('data-alt') || '');
                    var caption = btn.getAttribute('data-caption') || '';
                    capEl.textContent = caption;
                    capEl.style.display = caption ? 'block' : 'none';
                    lightbox.classList.add('is-open');
                });
            });

            closeBtn.addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && lightbox.classList.contains('is-open')) closeLightbox();
            });
        });
    </script>
</body>
</html>
