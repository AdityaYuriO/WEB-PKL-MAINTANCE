@extends('layout.main')

@section('content')
<style>
    .lde-wrap {
        max-width: 1120px;
        margin: 0 auto;
        padding: 1.25rem 0 2.5rem;
    }

    .lde-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .lde-back {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.85rem;
        color: #52525b;
        text-decoration: none;
        margin-bottom: 0.4rem;
    }

    .lde-back:hover {
        color: #18181b;
    }

    .lde-title {
        font-size: 1.45rem;
        font-weight: 700;
        color: #18181b;
        margin: 0 0 0.25rem;
    }

    .lde-meta {
        font-size: 0.83rem;
        color: #71717a;
        margin: 0;
    }

    .lde-panel {
        background: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 10px;
        overflow: hidden;
    }

    .lde-panel-body {
        padding: 1.25rem;
    }

    .lde-label {
        display: block;
        font-size: 0.84rem;
        font-weight: 600;
        color: #18181b;
        margin-bottom: 0.4rem;
    }

    .lde-input {
        width: 100%;
        padding: 0.58rem 0.78rem;
        font-size: 0.95rem;
        border: 1px solid #d4d4d8;
        border-radius: 7px;
        color: #18181b;
        background: #ffffff;
    }

    .lde-input:focus,
    .lde-textarea:focus {
        outline: none;
        border-color: #18181b;
        box-shadow: 0 0 0 2px rgba(24, 24, 27, 0.08);
    }

    .lde-tabs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin: 1.25rem 0 0.6rem;
    }

    .lde-tab-group {
        display: inline-flex;
        border: 1px solid #d4d4d8;
        border-radius: 7px;
        padding: 2px;
        background: #f4f4f5;
    }

    .lde-tab {
        border: 0;
        background: transparent;
        color: #52525b;
        font-size: 0.83rem;
        font-weight: 500;
        padding: 0.36rem 0.85rem;
        border-radius: 5px;
        cursor: pointer;
    }

    .lde-tab.is-active {
        background: #ffffff;
        color: #18181b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
    }

    .lde-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        padding: 0.5rem;
        background: #f8fafc;
        border: 1px solid #d4d4d8;
        border-bottom: 0;
        border-radius: 7px 7px 0 0;
    }

    .lde-tool-btn {
        border: 1px solid #e4e4e7;
        background: #ffffff;
        color: #27272a;
        font-size: 0.78rem;
        font-weight: 500;
        padding: 0.28rem 0.58rem;
        border-radius: 5px;
        cursor: pointer;
    }

    .lde-tool-btn:hover {
        background: #f4f4f5;
        border-color: #d4d4d8;
    }

    .lde-textarea {
        width: 100%;
        min-height: 460px;
        padding: 0.9rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.88rem;
        line-height: 1.6;
        border: 1px solid #d4d4d8;
        border-radius: 0 0 7px 7px;
        color: #18181b;
        background: #ffffff;
        resize: vertical;
    }

    .lde-preview-box {
        display: none;
        border: 1px solid #d4d4d8;
        border-radius: 7px;
        background: #ffffff;
        color: #111111;
        padding: 2rem;
        min-height: 460px;
    }

    .lde-preview-box.is-active {
        display: block;
    }

    .lde-preview-inner {
        max-width: 740px;
        margin: 0 auto;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        font-size: 15.5px;
        line-height: 1.7;
        color: #111111;
    }

    .lde-preview-inner h1.lde-pv-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 0.45rem;
        color: #09090b;
    }

    .lde-preview-inner .lde-pv-meta {
        font-size: 0.85rem;
        color: #52525b;
        margin: 0 0 1.4rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e4e4e7;
    }

    .lde-preview-inner h2 {
        font-size: 1.2rem;
        font-weight: 700;
        margin: 1.6rem 0 0.6rem;
        color: #09090b;
    }

    .lde-preview-inner h3 {
        font-size: 1.03rem;
        font-weight: 600;
        margin: 1.2rem 0 0.45rem;
        color: #18181b;
    }

    .lde-preview-inner p {
        margin: 0 0 0.9rem;
    }

    .lde-preview-inner ul,
    .lde-preview-inner ol {
        margin: 0 0 1rem;
        padding-left: 1.45rem;
    }

    .lde-preview-inner li {
        margin-bottom: 0.38rem;
    }

    .lde-preview-inner a {
        color: #111111;
        text-decoration: underline;
    }

    .lde-preview-inner table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
    }

    .lde-preview-inner th,
    .lde-preview-inner td {
        border: 1px solid #d4d4d8;
        padding: 7px 9px;
        text-align: left;
    }

    .lde-hint {
        font-size: 0.78rem;
        color: #71717a;
        margin: 0.45rem 0 0;
    }

    .lde-footer-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.95rem 1.25rem;
        background: #f8fafc;
        border-top: 1px solid #e4e4e7;
    }

    .lde-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        font-size: 0.86rem;
        font-weight: 500;
        border-radius: 7px;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
    }

    .lde-btn-primary {
        background: #18181b;
        color: #ffffff;
    }

    .lde-btn-primary:hover {
        background: #27272a;
        color: #ffffff;
    }

    .lde-btn-outline {
        background: #ffffff;
        color: #18181b;
        border-color: #d4d4d8;
    }

    .lde-btn-outline:hover {
        background: #f4f4f5;
        color: #18181b;
    }

    .lde-error-text {
        font-size: 0.82rem;
        color: #dc2626;
        margin-top: 0.35rem;
    }

    html.dark-style .lde-title,
    html.dark-style .lde-label,
    body.dark-mode .lde-title,
    body.dark-mode .lde-label {
        color: #f4f4f5;
    }

    html.dark-style .lde-panel,
    body.dark-mode .lde-panel {
        background: #232333;
        border-color: #3f3f52;
    }

    html.dark-style .lde-footer-bar,
    html.dark-style .lde-toolbar,
    body.dark-mode .lde-footer-bar,
    body.dark-mode .lde-toolbar {
        background: #2b2c40;
        border-color: #3f3f52;
    }

    html.dark-style .lde-input,
    html.dark-style .lde-textarea,
    body.dark-mode .lde-input,
    body.dark-mode .lde-textarea {
        background: #1e1e2d;
        border-color: #3f3f52;
        color: #f4f4f5;
    }

    html.dark-style .lde-btn-outline,
    body.dark-mode .lde-btn-outline {
        background: transparent;
        color: #f4f4f5;
        border-color: #4f4f66;
    }

    @media (max-width: 640px) {
        .lde-preview-box {
            padding: 1.15rem;
        }

        .lde-textarea {
            min-height: 360px;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="lde-wrap">
        <div class="lde-topbar">
            <div>
                <a href="{{ route($routePrefix . 'index') }}" class="lde-back">
                    <i class="bx bx-arrow-back"></i> Kembali ke Daftar Dokumen Legal
                </a>
                <h1 class="lde-title">Edit {{ $document->title }}</h1>
                <p class="lde-meta">
                    Terakhir diperbarui:
                    {{ ($document->published_at ?? $document->updated_at)?->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d F Y, H:i') . ' WIB' ?? '-' }}
                    @if ($document->updater)
                        oleh {{ $document->updater->name }}
                    @endif
                </p>
            </div>
            <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer" class="lde-btn lde-btn-outline">
                <i class="bx bx-link-external"></i>
                Lihat Halaman Publik
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Periksa kembali isian dokumen sebelum diterbitkan.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <form method="POST" action="{{ route($routePrefix . 'update', ['slug' => $document->slug]) }}" class="lde-panel" id="lde-form">
            @csrf
            @method('PUT')

            <div class="lde-panel-body">
                <div>
                    <label for="lde-title-input" class="lde-label">Judul Dokumen</label>
                    <input
                        id="lde-title-input"
                        type="text"
                        name="title"
                        class="lde-input"
                        maxlength="180"
                        value="{{ old('title', $document->title) }}"
                        required
                    >
                    @error('title')
                        <div class="lde-error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="lde-tabs">
                    <div class="lde-tab-group" role="tablist" aria-label="Mode editor">
                        <button type="button" class="lde-tab is-active" id="lde-tab-write" role="tab" aria-selected="true">
                            Editor Markdown
                        </button>
                        <button type="button" class="lde-tab" id="lde-tab-preview" role="tab" aria-selected="false">
                            Pratinjau
                        </button>
                    </div>
                    <span id="lde-preview-status" class="lde-meta"></span>
                </div>

                <div id="lde-editor-pane">
                    <div class="lde-toolbar" role="toolbar" aria-label="Alat format Markdown">
                        <button type="button" class="lde-tool-btn" data-md-prefix="## " data-md-placeholder="Subjudul Bagian">Heading</button>
                        <button type="button" class="lde-tool-btn" data-md-prefix="### " data-md-placeholder="Subjudul Kecil">Subheading</button>
                        <button type="button" class="lde-tool-btn" data-md-wrap="**" data-md-placeholder="teks tebal"><strong>B</strong></button>
                        <button type="button" class="lde-tool-btn" data-md-wrap="*" data-md-placeholder="teks miring"><em>I</em></button>
                        <button type="button" class="lde-tool-btn" data-md-prefix="- " data-md-placeholder="Poin daftar">Daftar</button>
                        <button type="button" class="lde-tool-btn" data-md-prefix="1. " data-md-placeholder="Poin bernomor">Bernomor</button>
                        <button type="button" class="lde-tool-btn" data-md-link="1">Tautan</button>
                    </div>
                    <textarea
                        id="lde-markdown-input"
                        name="content_markdown"
                        class="lde-textarea"
                        maxlength="100000"
                        required
                    >{{ old('content_markdown', $document->content_markdown) }}</textarea>
                    @error('content_markdown')
                        <div class="lde-error-text">{{ $message }}</div>
                    @enderror
                    <p class="lde-hint">
                        Mendukung Markdown dasar (heading <code>##</code>/<code>###</code>, paragraf, daftar, tautan <code>[teks](https://...)</code>, tebal/miring, tabel). Raw HTML dan tautan berbahaya otomatis dibersihkan oleh server saat pratinjau maupun saat diterbitkan.
                    </p>
                </div>

                <div id="lde-preview-pane" class="lde-preview-box" aria-live="polite">
                    <div class="lde-preview-inner">
                        <h1 class="lde-pv-title" id="lde-pv-title">{{ old('title', $document->title) }}</h1>
                        <p class="lde-pv-meta" id="lde-pv-meta">
                            Pratinjau tampilan dokumen publik &middot; Terakhir diperbarui:
                            {{ ($document->published_at ?? $document->updated_at)?->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d F Y') ?? '-' }}
                        </p>
                        <div id="lde-pv-body">{!! $initialPreviewHtml !!}</div>
                    </div>
                </div>
            </div>

            <div class="lde-footer-bar">
                <a href="{{ route($routePrefix . 'index') }}" class="lde-btn lde-btn-outline">Batal</a>
                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                    <button type="button" class="lde-btn lde-btn-outline" id="lde-btn-refresh-preview">
                        <i class="bx bx-show"></i>
                        Pratinjau
                    </button>
                    <button type="submit" class="lde-btn lde-btn-primary">
                        <i class="bx bx-check"></i>
                        Simpan &amp; Terbitkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabWrite = document.getElementById('lde-tab-write');
    const tabPreview = document.getElementById('lde-tab-preview');
    const btnRefreshPreview = document.getElementById('lde-btn-refresh-preview');
    const editorPane = document.getElementById('lde-editor-pane');
    const previewPane = document.getElementById('lde-preview-pane');
    const titleInput = document.getElementById('lde-title-input');
    const textarea = document.getElementById('lde-markdown-input');
    const pvTitle = document.getElementById('lde-pv-title');
    const pvMeta = document.getElementById('lde-pv-meta');
    const pvBody = document.getElementById('lde-pv-body');
    const statusEl = document.getElementById('lde-preview-status');
    const previewUrl = @json(route($routePrefix . 'preview', ['slug' => $document->slug]));
    const csrfToken = @json(csrf_token());

    function showWriteTab() {
        tabWrite.classList.add('is-active');
        tabWrite.setAttribute('aria-selected', 'true');
        tabPreview.classList.remove('is-active');
        tabPreview.setAttribute('aria-selected', 'false');
        editorPane.style.display = '';
        previewPane.classList.remove('is-active');
    }

    async function showPreviewTab() {
        tabPreview.classList.add('is-active');
        tabPreview.setAttribute('aria-selected', 'true');
        tabWrite.classList.remove('is-active');
        tabWrite.setAttribute('aria-selected', 'false');
        editorPane.style.display = 'none';
        previewPane.classList.add('is-active');
        statusEl.textContent = 'Memuat pratinjau...';

        try {
            const response = await fetch(previewUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    title: titleInput.value,
                    content_markdown: textarea.value
                })
            });

            if (!response.ok) {
                throw new Error('Gagal memuat pratinjau');
            }

            const data = await response.json();
            pvTitle.textContent = data.title || titleInput.value;
            pvMeta.textContent = 'Pratinjau tampilan dokumen publik · Tanggal terbit: ' + (data.preview_date || '-');
            pvBody.innerHTML = data.html || '<p><em>Belum ada isi dokumen.</em></p>';
            statusEl.textContent = 'Pratinjau telah disanitasi server.';
        } catch (err) {
            statusEl.textContent = 'Gagal memuat pratinjau. Coba lagi.';
        }
    }

    tabWrite.addEventListener('click', showWriteTab);
    tabPreview.addEventListener('click', showPreviewTab);
    btnRefreshPreview.addEventListener('click', showPreviewTab);

    function insertTextAtCursor(replacement, selectStartOffset, selectEndOffset) {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const value = textarea.value;
        textarea.value = value.slice(0, start) + replacement + value.slice(end);
        textarea.focus();
        textarea.setSelectionRange(start + selectStartOffset, start + selectEndOffset);
    }

    document.querySelectorAll('.lde-tool-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selected = textarea.value.slice(start, end);

            if (button.dataset.mdLink) {
                const label = selected || 'teks tautan';
                const snippet = '[' + label + '](https://example.com)';
                insertTextAtCursor(snippet, label.length + 3, snippet.length - 1);
                return;
            }

            if (button.dataset.mdWrap) {
                const wrap = button.dataset.mdWrap;
                const inner = selected || button.dataset.mdPlaceholder || 'teks';
                const snippet = wrap + inner + wrap;
                insertTextAtCursor(snippet, wrap.length, wrap.length + inner.length);
                return;
            }

            if (button.dataset.mdPrefix) {
                const prefix = button.dataset.mdPrefix;
                const inner = selected || button.dataset.mdPlaceholder || 'teks';
                const needsNewline = start > 0 && textarea.value[start - 1] !== '\n';
                const snippet = (needsNewline ? '\n' : '') + prefix + inner;
                const offset = (needsNewline ? 1 : 0) + prefix.length;
                insertTextAtCursor(snippet, offset, offset + inner.length);
            }
        });
    });
});
</script>
@endsection
