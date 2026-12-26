@extends('layout.main')

@section('content')
<style>
    .sj-editor-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 8px;
        background-color: #f8f9fa;
        border: 1px solid #d9dee3;
        border-bottom: 0;
        border-radius: 0.375rem 0.375rem 0 0;
    }
    .sj-editor-toolbar button {
        border: 1px solid #d9dee3;
        background: #fff;
        color: #384551;
        border-radius: 4px;
        padding: 4px 9px;
        font-size: 13px;
        line-height: 1.3;
        cursor: pointer;
    }
    .sj-editor-toolbar button:hover {
        background: #eef2ff;
        border-color: #696cff;
        color: #3b3fda;
    }
    .sj-editor-canvas {
        min-height: 290px;
        padding: 16px 18px;
        border: 1px solid #d9dee3;
        border-radius: 0 0 0.375rem 0.375rem;
        background: #fff;
        font-size: 15px;
        line-height: 1.7;
        outline: none;
        overflow-wrap: break-word;
    }
    .sj-editor-canvas:focus {
        border-color: #696cff;
        box-shadow: 0 0 0 0.15rem rgba(105, 108, 255, 0.15);
    }
    .sj-editor-canvas h2 { font-size: 1.35rem; font-weight: 700; margin: 1.2rem 0 0.5rem; }
    .sj-editor-canvas h3 { font-size: 1.1rem; font-weight: 600; margin: 1rem 0 0.4rem; }
    .sj-editor-canvas blockquote {
        margin: 0.9rem 0;
        padding: 8px 14px;
        border-left: 3px solid #1d4ed8;
        background: #f8fafc;
        color: #475569;
    }
    .sj-editor-canvas img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin: 0.8rem 0;
    }
    .sj-editor-source {
        min-height: 290px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        border-radius: 0 0 0.375rem 0.375rem;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:1040px;margin:0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <a href="{{ route('administrator.sejarah.index') }}" class="small text-muted text-decoration-none d-inline-block mb-1">
                    &larr; Kembali ke Manajemen Sejarah
                </a>
                <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit Bagian Sejarah' : 'Tambah Bagian Sejarah' }}</h1>
            </div>
            @if ($isEdit)
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('administrator.sejarah.preview', ['entry' => $entry->id]) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-show me-1"></i> Preview Bagian
                    </a>
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <form id="sejarahEntryForm" method="POST" enctype="multipart/form-data"
            action="{{ $isEdit ? route('administrator.sejarah.update', $entry) : route('administrator.sejarah.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="card border mb-4">
                <div class="card-header border-bottom py-3">
                    <h2 class="h6 fw-semibold mb-0">Informasi Utama</h2>
                </div>
                <div class="card-body pt-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-semibold">Judul Bagian <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="200" required
                                value="{{ old('title', $entry->title) }}" placeholder="Tulis judul bagian sejarah">
                        </div>
                        <div class="col-md-4">
                            <label for="category" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select id="category" name="category" class="form-select" required>
                                @foreach ($categories as $key => $label)
                                    <option value="{{ $key }}" {{ old('category', $entry->category) === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="period_label" class="form-label fw-semibold">Label Periode / Tahun</label>
                            <input type="text" id="period_label" name="period_label" class="form-control" maxlength="120"
                                value="{{ old('period_label', $entry->period_label) }}" placeholder="Opsional">
                        </div>
                        <div class="col-md-4">
                            <label for="event_date" class="form-label fw-semibold">Tanggal (untuk urutan kronologis)</label>
                            <input type="date" id="event_date" name="event_date" class="form-control"
                                value="{{ old('event_date', $entry->event_date ? $entry->event_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="sort_order" class="form-label fw-semibold">Urutan</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" max="100000"
                                value="{{ old('sort_order', $entry->sort_order) }}">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="draft" {{ old('status', $entry->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $entry->status) === 'published' ? 'selected' : '' }}>Publik</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="excerpt" class="form-label fw-semibold">Ringkasan Singkat</label>
                            <textarea id="excerpt" name="excerpt" class="form-control" rows="2" maxlength="1000" placeholder="Opsional — ditampilkan sebagai pengantar singkat sebelum isi utama">{{ old('excerpt', $entry->excerpt) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-3">
                    <div>
                        <h2 class="h6 fw-semibold mb-0">Isi Cerita / Konten Panjang</h2>
                        <div class="text-muted" style="font-size:0.78rem;">Mendukung heading, paragraf, daftar, kutipan, tautan, dan sisip gambar. HTML disanitasi otomatis di server.</div>
                    </div>
                    <button type="button" id="toggleSourceBtn" class="btn btn-sm btn-outline-secondary">Mode HTML</button>
                </div>
                <div class="card-body pt-3">
                    <div class="sj-editor-toolbar" id="editorToolbar" role="toolbar" aria-label="Toolbar editor sejarah">
                        <button type="button" data-cmd="formatBlock" data-val="H2" title="Heading 2">H2</button>
                        <button type="button" data-cmd="formatBlock" data-val="H3" title="Heading 3">H3</button>
                        <button type="button" data-cmd="formatBlock" data-val="P" title="Paragraf">P</button>
                        <button type="button" data-cmd="bold" title="Tebal"><strong>B</strong></button>
                        <button type="button" data-cmd="italic" title="Miring"><em>I</em></button>
                        <button type="button" data-cmd="underline" title="Garis bawah"><u>U</u></button>
                        <button type="button" data-cmd="insertUnorderedList" title="Daftar bullet">&bull; Daftar</button>
                        <button type="button" data-cmd="insertOrderedList" title="Daftar angka">1. Daftar</button>
                        <button type="button" data-cmd="formatBlock" data-val="BLOCKQUOTE" title="Kutipan">&ldquo; Kutipan</button>
                        <button type="button" id="btnInsertLink" title="Sisipkan tautan">Tautan</button>
                        <button type="button" id="btnInsertImage" title="Unggah &amp; sisipkan gambar ke dalam teks">Sisip Gambar</button>
                        <button type="button" data-cmd="removeFormat" title="Bersihkan format">Reset</button>
                    </div>
                    @php
                        $safeEditorHtml = app(\App\Services\SejarahService::class)->sanitizeHtml((string) old('content_html', $entry->content_html ?? ''));
                    @endphp
                    <div id="editorCanvas" class="sj-editor-canvas" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Editor konten sejarah">{!! $safeEditorHtml !!}</div>
                    <textarea id="contentHtmlInput" name="content_html" class="form-control sj-editor-source d-none" rows="12">{{ $safeEditorHtml }}</textarea>
                    <input type="file" id="inlineImageUploadInput" class="d-none" accept="image/jpeg,image/png,image/webp">
                    <div id="inlineUploadStatus" class="form-text mt-1"></div>
                </div>
            </div>

            <div class="card border mb-4">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <h2 class="h6 fw-semibold mb-0">Tim, Kontributor &amp; Peran</h2>
                        <div class="text-muted" style="font-size:0.78rem;">Opsional — tampil pada bagian ini dan diringkas pada direktori tim halaman publik.</div>
                    </div>
                    <button type="button" id="btnAddTeamRow" class="btn btn-sm btn-outline-primary">
                        <i class="bx bx-plus me-1"></i> Tambah Anggota
                    </button>
                </div>
                <div class="card-body pt-3">
                    @php
                        $teamRows = old('team_members', $entry->normalizedTeamMembers());
                        if (! is_array($teamRows)) {
                            $teamRows = [];
                        }
                    @endphp
                    <div id="teamRowsContainer" class="d-flex flex-column gap-2">
                        @foreach ($teamRows as $idx => $member)
                            <div class="row g-2 align-items-center team-row">
                                <div class="col-md-5">
                                    <input type="text" name="team_members[{{ $idx }}][name]" class="form-control" maxlength="120"
                                        placeholder="Nama lengkap" value="{{ is_array($member) ? ($member['name'] ?? '') : '' }}">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="team_members[{{ $idx }}][role]" class="form-control" maxlength="120"
                                        placeholder="Peran / kontribusi" value="{{ is_array($member) ? ($member['role'] ?? '') : '' }}">
                                </div>
                                <div class="col-md-2 text-end">
                                    <button type="button" class="btn btn-outline-danger btn-sm js-remove-team-row">Hapus</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p id="teamEmptyHint" class="text-muted small mb-0 mt-2 {{ count($teamRows) > 0 ? 'd-none' : '' }}">
                        Belum ada anggota tim yang ditambahkan pada bagian ini.
                    </p>
                </div>
            </div>

            <div class="card border mb-4">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <h2 class="h6 fw-semibold mb-0">Foto Dokumentasi</h2>
                        <div class="text-muted" style="font-size:0.78rem;">Format JPG, PNG, atau WebP (maks. 4 MB per foto).</div>
                    </div>
                    <button type="button" id="btnAddPhotoRow" class="btn btn-sm btn-outline-primary">
                        <i class="bx bx-image-add me-1"></i> Tambah Foto
                    </button>
                </div>
                <div class="card-body pt-3">
                    @php
                        $existingPhotos = $isEdit ? $entry->normalizedPhotos() : [];
                    @endphp
                    @if (!empty($existingPhotos))
                        <div class="mb-4">
                            <div class="fw-semibold small mb-2">Foto Tersimpan</div>
                            <div class="row g-3">
                                @foreach ($existingPhotos as $idx => $photo)
                                    <div class="col-md-6">
                                        <div class="border rounded p-2 h-100 bg-light">
                                            <img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" class="w-100 rounded mb-2" style="height:170px;object-fit:cover;">
                                            <input type="hidden" name="existing_photos[{{ $idx }}][filename]" value="{{ $photo['filename'] }}">
                                            <div class="mb-2">
                                                <input type="text" name="existing_photos[{{ $idx }}][caption]" class="form-control form-control-sm" maxlength="255"
                                                    value="{{ $photo['caption'] }}" placeholder="Keterangan foto (caption)">
                                            </div>
                                            <div class="mb-2">
                                                <input type="text" name="existing_photos[{{ $idx }}][alt]" class="form-control form-control-sm" maxlength="200"
                                                    value="{{ $photo['alt'] }}" placeholder="Teks alternatif (alt untuk SEO &amp; aksesibilitas)">
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="rm_photo_{{ $idx }}" name="existing_photos[{{ $idx }}][remove]" value="1">
                                                <label class="form-check-label small text-danger" for="rm_photo_{{ $idx }}">Hapus foto ini saat disimpan</label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div id="newPhotosContainer" class="d-flex flex-column gap-3"></div>
                    <p id="newPhotoHint" class="text-muted small mb-0 mt-1">
                        Klik "Tambah Foto" untuk mengunggah foto dokumentasi baru.
                    </p>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <a href="{{ route('administrator.sejarah.index') }}" class="btn btn-outline-secondary">Batal</a>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bagian' }}
                    </button>
                </div>
            </div>
        </form>

        @if ($isEdit)
            <div class="mt-4 pt-3 border-top text-end">
                <form method="POST" action="{{ route('administrator.sejarah.destroy', $entry) }}" class="d-inline" onsubmit="return confirm('Hapus bagian sejarah ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bx bx-trash me-1"></i> Hapus Bagian Ini
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('sejarahEntryForm');
    var canvas = document.getElementById('editorCanvas');
    var sourceArea = document.getElementById('contentHtmlInput');
    var toolbar = document.getElementById('editorToolbar');
    var toggleBtn = document.getElementById('toggleSourceBtn');
    var isSourceMode = false;

    function syncCanvasToTextarea() {
        if (!isSourceMode && canvas && sourceArea) {
            sourceArea.value = canvas.innerHTML;
        }
    }

    if (canvas && sourceArea) {
        canvas.addEventListener('input', syncCanvasToTextarea);

        // Pastikan tempel teks tidak membawa style/script liar dari dokumen lain
        canvas.addEventListener('paste', function (e) {
            e.preventDefault();
            var text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
            syncCanvasToTextarea();
        });
    }

    if (toolbar && canvas) {
        toolbar.querySelectorAll('button[data-cmd]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (isSourceMode) return;
                canvas.focus();
                var cmd = btn.getAttribute('data-cmd');
                var val = btn.getAttribute('data-val') || null;
                document.execCommand(cmd, false, val);
                syncCanvasToTextarea();
            });
        });
    }

    var btnLink = document.getElementById('btnInsertLink');
    if (btnLink && canvas) {
        btnLink.addEventListener('click', function () {
            if (isSourceMode) return;
            var url = window.prompt('Masukkan URL tautan (contoh: https://... atau /...):', 'https://');
            if (!url) return;
            url = url.trim();
            if (!/^(https?:\/\/|\/|mailto:|#)/i.test(url)) {
                window.alert('URL harus diawali https://, http://, /, mailto:, atau #.');
                return;
            }
            canvas.focus();
            document.execCommand('createLink', false, url);
            syncCanvasToTextarea();
        });
    }

    var btnImage = document.getElementById('btnInsertImage');
    var inlineInput = document.getElementById('inlineImageUploadInput');
    var uploadStatus = document.getElementById('inlineUploadStatus');

    if (btnImage && inlineInput && canvas) {
        btnImage.addEventListener('click', function () {
            if (isSourceMode) return;
            inlineInput.value = '';
            inlineInput.click();
        });

        inlineInput.addEventListener('change', function () {
            var file = inlineInput.files && inlineInput.files[0];
            if (!file) return;

            var altText = window.prompt('Teks alternatif (deskripsi singkat gambar):', '') || '';
            var fd = new FormData();
            fd.append('image', file);
            fd.append('_token', '{{ csrf_token() }}');

            if (uploadStatus) uploadStatus.textContent = 'Mengunggah gambar...';

            fetch('{{ route('administrator.sejarah.media.upload') }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: fd
            })
            .then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok || !data.ok) {
                        throw new Error((data && data.message) || 'Gagal mengunggah gambar.');
                    }
                    return data;
                });
            })
            .then(function (data) {
                var img = document.createElement('img');
                img.src = data.url;
                img.alt = altText.trim();
                var p = document.createElement('p');
                p.appendChild(img);
                canvas.appendChild(p);
                syncCanvasToTextarea();
                if (uploadStatus) uploadStatus.textContent = 'Gambar berhasil disisipkan.';
            })
            .catch(function (err) {
                if (uploadStatus) uploadStatus.textContent = err.message || 'Gagal mengunggah gambar.';
            });
        });
    }

    if (toggleBtn && canvas && sourceArea) {
        toggleBtn.addEventListener('click', function () {
            if (!isSourceMode) {
                sourceArea.value = canvas.innerHTML;
                canvas.classList.add('d-none');
                sourceArea.classList.remove('d-none');
                toggleBtn.textContent = 'Mode Visual';
                isSourceMode = true;
            } else {
                canvas.innerHTML = sourceArea.value;
                sourceArea.classList.add('d-none');
                canvas.classList.remove('d-none');
                toggleBtn.textContent = 'Mode HTML';
                isSourceMode = false;
            }
        });
    }

    if (form) {
        form.addEventListener('submit', function () {
            syncCanvasToTextarea();
        });
    }

    // Repeater Tim & Kontributor
    var teamContainer = document.getElementById('teamRowsContainer');
    var teamEmpty = document.getElementById('teamEmptyHint');
    var addTeamBtn = document.getElementById('btnAddTeamRow');
    var teamIndex = teamContainer ? teamContainer.querySelectorAll('.team-row').length : 0;

    function updateTeamEmptyHint() {
        if (!teamContainer || !teamEmpty) return;
        teamEmpty.classList.toggle('d-none', teamContainer.querySelectorAll('.team-row').length > 0);
    }

    if (addTeamBtn && teamContainer) {
        addTeamBtn.addEventListener('click', function () {
            var row = document.createElement('div');
            row.className = 'row g-2 align-items-center team-row';
            row.innerHTML =
                '<div class="col-md-5"><input type="text" name="team_members[' + teamIndex + '][name]" class="form-control" maxlength="120" placeholder="Nama lengkap"></div>' +
                '<div class="col-md-5"><input type="text" name="team_members[' + teamIndex + '][role]" class="form-control" maxlength="120" placeholder="Peran / kontribusi"></div>' +
                '<div class="col-md-2 text-end"><button type="button" class="btn btn-outline-danger btn-sm js-remove-team-row">Hapus</button></div>';
            teamContainer.appendChild(row);
            teamIndex++;
            updateTeamEmptyHint();
        });

        teamContainer.addEventListener('click', function (e) {
            var btn = e.target.closest('.js-remove-team-row');
            if (!btn) return;
            var row = btn.closest('.team-row');
            if (row) row.remove();
            updateTeamEmptyHint();
        });
    }

    // Repeater Upload Foto Baru
    var photoContainer = document.getElementById('newPhotosContainer');
    var photoHint = document.getElementById('newPhotoHint');
    var addPhotoBtn = document.getElementById('btnAddPhotoRow');

    function updatePhotoHint() {
        if (!photoContainer || !photoHint) return;
        photoHint.classList.toggle('d-none', photoContainer.children.length > 0);
    }

    if (addPhotoBtn && photoContainer) {
        addPhotoBtn.addEventListener('click', function () {
            var wrap = document.createElement('div');
            wrap.className = 'border rounded p-3 bg-light new-photo-row';
            wrap.innerHTML =
                '<div class="row g-2 align-items-center">' +
                '  <div class="col-md-4">' +
                '    <input type="file" name="new_photos[]" class="form-control form-control-sm js-photo-file" accept="image/jpeg,image/png,image/webp" required>' +
                '    <img src="" alt="" class="img-thumbnail mt-2 d-none js-photo-preview" style="max-height:110px;">' +
                '  </div>' +
                '  <div class="col-md-3">' +
                '    <input type="text" name="new_photo_captions[]" class="form-control form-control-sm" maxlength="255" placeholder="Keterangan foto (caption)">' +
                '  </div>' +
                '  <div class="col-md-3">' +
                '    <input type="text" name="new_photo_alts[]" class="form-control form-control-sm" maxlength="200" placeholder="Teks alternatif (alt)">' +
                '  </div>' +
                '  <div class="col-md-2 text-end">' +
                '    <button type="button" class="btn btn-outline-danger btn-sm js-remove-photo-row">Batal</button>' +
                '  </div>' +
                '</div>';
            photoContainer.appendChild(wrap);
            updatePhotoHint();
        });

        photoContainer.addEventListener('change', function (e) {
            var input = e.target.closest('.js-photo-file');
            if (!input) return;
            var row = input.closest('.new-photo-row');
            var preview = row && row.querySelector('.js-photo-preview');
            if (!preview) return;
            var file = input.files && input.files[0];
            if (!file) {
                preview.classList.add('d-none');
                preview.removeAttribute('src');
                return;
            }
            var reader = new FileReader();
            reader.onload = function (ev) {
                preview.src = ev.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });

        photoContainer.addEventListener('click', function (e) {
            var btn = e.target.closest('.js-remove-photo-row');
            if (!btn) return;
            var row = btn.closest('.new-photo-row');
            if (row) row.remove();
            updatePhotoHint();
        });
    }
});
</script>
@endpush
