<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $document->title }} — TATA RIKSA K-ONE (WEBPKL)</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            background-color: #ffffff;
            color: #111111;
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #111111;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 16px;
            line-height: 1.7;
        }

        .doc-shell {
            max-width: 780px;
            margin: 0 auto;
            padding: 40px 20px 64px;
        }

        .doc-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 18px;
            margin-bottom: 32px;
            border-bottom: 1px solid #d4d4d8;
            font-size: 14px;
        }

        .doc-nav a {
            color: #111111;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .doc-nav a:hover {
            color: #3f3f46;
        }

        .doc-brand {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.03em;
            color: #3f3f46;
            margin: 0 0 8px;
        }

        .doc-title {
            font-size: 2rem;
            line-height: 1.25;
            font-weight: 700;
            margin: 0 0 10px;
            color: #09090b;
        }

        .doc-meta {
            font-size: 14px;
            color: #52525b;
            margin: 0 0 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e4e4e7;
        }

        .doc-content h1 {
            font-size: 1.55rem;
            line-height: 1.3;
            font-weight: 700;
            margin: 2rem 0 0.75rem;
            color: #09090b;
        }

        .doc-content h2 {
            font-size: 1.25rem;
            line-height: 1.35;
            font-weight: 700;
            margin: 2rem 0 0.75rem;
            color: #09090b;
        }

        .doc-content h3 {
            font-size: 1.05rem;
            line-height: 1.4;
            font-weight: 600;
            margin: 1.4rem 0 0.5rem;
            color: #18181b;
        }

        .doc-content h4,
        .doc-content h5,
        .doc-content h6 {
            font-size: 1rem;
            font-weight: 600;
            margin: 1.2rem 0 0.4rem;
            color: #18181b;
        }

        .doc-content p {
            margin: 0 0 1rem;
            color: #18181b;
            overflow-wrap: break-word;
        }

        .doc-content ul,
        .doc-content ol {
            margin: 0 0 1.1rem;
            padding-left: 1.5rem;
        }

        .doc-content li {
            margin-bottom: 0.45rem;
            overflow-wrap: break-word;
        }

        .doc-content li > ul,
        .doc-content li > ol {
            margin-top: 0.45rem;
            margin-bottom: 0.45rem;
        }

        .doc-content a {
            color: #111111;
            text-decoration: underline;
            text-underline-offset: 2px;
            overflow-wrap: anywhere;
        }

        .doc-content strong,
        .doc-content b {
            font-weight: 600;
            color: #09090b;
        }

        .doc-content blockquote {
            margin: 1.25rem 0;
            padding: 0.25rem 0 0.25rem 1rem;
            border-left: 3px solid #a1a1aa;
            color: #3f3f46;
        }

        .doc-content code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.9em;
            background-color: #f4f4f5;
            padding: 1px 5px;
            border-radius: 3px;
        }

        .doc-content pre {
            background-color: #f4f4f5;
            padding: 12px 14px;
            overflow-x: auto;
            border: 1px solid #e4e4e7;
            margin: 1rem 0;
        }

        .doc-content pre code {
            background: none;
            padding: 0;
        }

        .doc-content hr {
            border: 0;
            border-top: 1px solid #d4d4d8;
            margin: 2rem 0;
        }

        .doc-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.25rem 0;
            font-size: 0.95rem;
        }

        .doc-content th,
        .doc-content td {
            border: 1px solid #d4d4d8;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }

        .doc-content th {
            font-weight: 600;
            background-color: #f4f4f5;
        }

        .doc-footer {
            margin-top: 48px;
            padding-top: 20px;
            border-top: 1px solid #d4d4d8;
            font-size: 14px;
            color: #52525b;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .doc-footer a {
            color: #111111;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        @media (max-width: 640px) {
            body {
                font-size: 15px;
            }

            .doc-shell {
                padding: 24px 16px 48px;
            }

            .doc-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <main class="doc-shell">
        <nav class="doc-nav" aria-label="Navigasi dokumen">
            <a href="{{ url('/') }}">&larr; Kembali ke Halaman Utama</a>
            <a href="{{ $siblingUrl }}">{{ $sibling->title }}</a>
        </nav>

        <article>
            <header>
                <p class="doc-brand">TATA RIKSA K-ONE (WEBPKL) &middot; SMK Negeri 1 Kawali</p>
                <h1 class="doc-title">{{ $document->title }}</h1>
                <p class="doc-meta">
                    Terakhir diperbarui:
                    @if ($lastUpdated)
                        {{ $lastUpdated->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d F Y') }}
                    @else
                        -
                    @endif
                </p>
            </header>

            <section class="doc-content">
                {!! $renderedHtml !!}
            </section>
        </article>

        <footer class="doc-footer">
            <span>&copy; {{ date('Y') }} TATA RIKSA K-ONE (WEBPKL) &middot; SMK Negeri 1 Kawali</span>
            <a href="{{ url('/') }}">Halaman Utama</a>
        </footer>
    </main>
</body>
</html>
