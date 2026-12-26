@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:1180px;margin:0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Manajemen Sejarah</h1>
                <p class="text-muted small mb-0">
                    Kelola konten kronologis, foto dokumentasi, tim kontributor, dan metadata SEO untuk halaman Sejarah Tata Riksa K-One.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('administrator.sejarah.preview') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-show me-1"></i> Preview Lengkap
                </a>
                <a href="{{ route('sejarah.public') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-link-external me-1"></i> Buka Halaman Publik
                </a>
                <a href="{{ route('administrator.sejarah.create') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus me-1"></i> Tambah Bagian
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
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

        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Total Bagian</div>
                        <div class="h4 fw-bold mb-0 mt-1">{{ $summary['total'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Dipublikasikan</div>
                        <div class="h4 fw-bold text-success mb-0 mt-1">{{ $summary['published'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Draft</div>
                        <div class="h4 fw-bold text-warning mb-0 mt-1">{{ $summary['draft'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-3">
                <div>
                    <h2 class="h6 fw-semibold mb-0">Daftar Bagian Timeline</h2>
                    <div class="text-muted" style="font-size:0.78rem;">Gunakan tombol panah atau seret baris untuk mengatur urutan tampil kronologis.</div>
                </div>
                <span id="reorderFeedback" class="small text-muted"></span>
            </div>

            @if ($entries->isEmpty())
                <div class="card-body text-center py-5">
                    <p class="text-muted mb-3">Belum ada bagian sejarah yang ditambahkan.</p>
                    <a href="{{ route('administrator.sejarah.create') }}" class="btn btn-primary btn-sm">
                        <i class="bx bx-plus me-1"></i> Buat Bagian Pertama
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:92px;">Urutan</th>
                                <th>Judul &amp; Kategori</th>
                                <th style="width:165px;">Periode / Tanggal</th>
                                <th style="width:110px;">Status</th>
                                <th style="width:110px;">Lampiran</th>
                                <th style="width:240px;" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="sejarahSortableBody">
                            @foreach ($entries as $idx => $entry)
                                <tr data-entry-id="{{ $entry->id }}" draggable="true" style="cursor:grab;">
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="text-muted fw-semibold me-1" style="min-width:20px;">{{ $idx + 1 }}</span>
                                            <form method="POST" action="{{ route('administrator.sejarah.move', $entry) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" class="btn btn-icon btn-sm btn-outline-secondary" title="Naikkan" {{ $idx === 0 ? 'disabled' : '' }}>
                                                    <i class="bx bx-chevron-up"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('administrator.sejarah.move', $entry) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" class="btn btn-icon btn-sm btn-outline-secondary" title="Turunkan" {{ $idx === $entries->count() - 1 ? 'disabled' : '' }}>
                                                    <i class="bx bx-chevron-down"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $entry->title }}</div>
                                        <div class="text-muted" style="font-size:0.78rem;">{{ $entry->categoryLabel() }}</div>
                                    </td>
                                    <td class="small">
                                        @if (!empty($entry->period_label))
                                            <div class="fw-medium">{{ $entry->period_label }}</div>
                                        @endif
                                        @if ($entry->event_date)
                                            <div class="text-muted">{{ $entry->event_date->format('d/m/Y') }}</div>
                                        @endif
                                        @if (empty($entry->period_label) && !$entry->event_date)
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($entry->isPublished())
                                            <span class="badge bg-label-success">Publik</span>
                                        @else
                                            <span class="badge bg-label-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">
                                        <div>{{ count($entry->normalizedPhotos()) }} foto</div>
                                        <div>{{ count($entry->normalizedTeamMembers()) }} tim</div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                            <a href="{{ route('administrator.sejarah.preview', ['entry' => $entry->id]) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Preview">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            <a href="{{ route('administrator.sejarah.edit', $entry) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bx bx-edit-alt"></i>
                                            </a>
                                            <form method="POST" action="{{ route('administrator.sejarah.toggle-status', $entry) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $entry->isPublished() ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $entry->isPublished() ? 'Jadikan Draft' : 'Publikasikan' }}">
                                                    {{ $entry->isPublished() ? 'Draft' : 'Terbit' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('administrator.sejarah.destroy', $entry) }}" class="d-inline" onsubmit="return confirm('Hapus bagian sejarah ini beserta foto yang tidak terpakai di bagian lain?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card border">
            <div class="card-header border-bottom py-3">
                <h2 class="h6 fw-semibold mb-0">Pengaturan Halaman &amp; SEO</h2>
                <div class="text-muted" style="font-size:0.78rem;">
                    Atur judul utama, deskripsi meta, gambar preview Open Graph, dan informasi organisasi untuk Schema.org. Kosongkan jika belum diperlukan.
                </div>
            </div>
            <div class="card-body pt-4">
                <form method="POST" action="{{ route('administrator.sejarah.settings.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="page_title" class="form-label fw-semibold">Judul Halaman Utama <span class="text-danger">*</span></label>
                            <input type="text" id="page_title" name="page_title" class="form-control" maxlength="200" required
                                value="{{ old('page_title', $setting->page_title ?: \App\Models\SejarahSetting::DEFAULT_PAGE_TITLE) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="seo_title" class="form-label fw-semibold">SEO Title</label>
                            <input type="text" id="seo_title" name="seo_title" class="form-control" maxlength="200"
                                value="{{ old('seo_title', $setting->seo_title) }}" placeholder="Opsional — default mengikuti Judul Halaman">
                        </div>
                        <div class="col-12">
                            <label for="page_subtitle" class="form-label fw-semibold">Subjudul / Pengantar Halaman</label>
                            <textarea id="page_subtitle" name="page_subtitle" class="form-control" rows="2" maxlength="1000" placeholder="Pengantar singkat di bawah judul utama">{{ old('page_subtitle', $setting->page_subtitle) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="meta_description" class="form-label fw-semibold">Meta Description</label>
                            <textarea id="meta_description" name="meta_description" class="form-control" rows="2" maxlength="320" placeholder="Ringkasan untuk mesin pencari &amp; preview link (disarankan 120–160 karakter)">{{ old('meta_description', $setting->meta_description) }}</textarea>
                            <div class="form-text"><span id="metaDescCount">{{ mb_strlen((string) old('meta_description', $setting->meta_description ?? '')) }}</span> / 320 karakter</div>
                        </div>
                        <div class="col-md-6">
                            <label for="organization_name" class="form-label fw-semibold">Nama Organisasi / Sekolah</label>
                            <input type="text" id="organization_name" name="organization_name" class="form-control" maxlength="180"
                                value="{{ old('organization_name', $setting->organization_name) }}" placeholder="Opsional — untuk metadata publisher &amp; Schema.org">
                        </div>
                        <div class="col-md-6">
                            <label for="organization_url" class="form-label fw-semibold">URL Resmi Organisasi</label>
                            <input type="url" id="organization_url" name="organization_url" class="form-control" maxlength="255"
                                value="{{ old('organization_url', $setting->organization_url) }}" placeholder="https://contoh.sch.id">
                        </div>
                        <div class="col-md-6">
                            <label for="preview_image" class="form-label fw-semibold">Gambar Preview / Open Graph</label>
                            <input type="file" id="preview_image" name="preview_image" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">Format JPG, PNG, atau WebP (maks. 4 MB). Digunakan sebagai gambar sampul dan preview link media sosial.</div>
                            @if ($setting->previewImageUrl())
                                <div class="mt-3 p-2 border rounded d-inline-flex flex-column gap-2 bg-light">
                                    <img src="{{ $setting->previewImageUrl() }}" alt="Preview SEO saat ini" style="max-width:260px;max-height:150px;object-fit:cover;border-radius:6px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remove_preview_image" name="remove_preview_image" value="1">
                                        <label class="form-check-label small text-danger" for="remove_preview_image">Hapus gambar preview saat ini</label>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted small fw-semibold mb-2">Simulasi Tampilan Hasil Pencarian</div>
                                <div id="seoPreviewTitle" style="color:#1a0dab;font-size:1.02rem;line-height:1.3;font-weight:500;">
                                    {{ old('seo_title', $setting->seo_title) ?: old('page_title', $setting->page_title ?: \App\Models\SejarahSetting::DEFAULT_PAGE_TITLE) }}
                                </div>
                                <div class="text-success small my-1" style="font-size:0.78rem;word-break:break-all;">{{ route('sejarah.public') }}</div>
                                <div id="seoPreviewDesc" class="text-muted small" style="line-height:1.45;">
                                    {{ old('meta_description', $setting->meta_description) ?: old('page_subtitle', $setting->page_subtitle) ?: 'Belum ada meta description.' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="text-muted small">
                            Sitemap XML: <a href="{{ route('sitemap.xml') }}" target="_blank" rel="noopener">{{ route('sitemap.xml') }}</a>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> Simpan Pengaturan SEO
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var pageTitle = document.getElementById('page_title');
    var seoTitle = document.getElementById('seo_title');
    var metaDesc = document.getElementById('meta_description');
    var pageSubtitle = document.getElementById('page_subtitle');
    var previewTitle = document.getElementById('seoPreviewTitle');
    var previewDesc = document.getElementById('seoPreviewDesc');
    var metaCount = document.getElementById('metaDescCount');

    function updateSeoPreview() {
        if (previewTitle) {
            var t = (seoTitle && seoTitle.value.trim()) || (pageTitle && pageTitle.value.trim()) || 'Sejarah Tata Riksa K-One';
            previewTitle.textContent = t;
        }
        if (previewDesc) {
            var d = (metaDesc && metaDesc.value.trim()) || (pageSubtitle && pageSubtitle.value.trim()) || 'Belum ada meta description.';
            previewDesc.textContent = d;
        }
        if (metaCount && metaDesc) {
            metaCount.textContent = String(metaDesc.value.length);
        }
    }

    [pageTitle, seoTitle, metaDesc, pageSubtitle].forEach(function (el) {
        if (el) el.addEventListener('input', updateSeoPreview);
    });

    // Drag-and-drop reorder untuk tabel timeline
    var tbody = document.getElementById('sejarahSortableBody');
    var feedback = document.getElementById('reorderFeedback');
    if (!tbody) return;

    var draggedRow = null;
    tbody.addEventListener('dragstart', function (e) {
        var tr = e.target.closest('tr[data-entry-id]');
        if (!tr) return;
        draggedRow = tr;
        tr.style.opacity = '0.5';
        e.dataTransfer.effectAllowed = 'move';
    });

    tbody.addEventListener('dragend', function () {
        if (draggedRow) {
            draggedRow.style.opacity = '';
            draggedRow = null;
        }
    });

    tbody.addEventListener('dragover', function (e) {
        e.preventDefault();
        if (!draggedRow) return;
        var target = e.target.closest('tr[data-entry-id]');
        if (!target || target === draggedRow) return;
        var rect = target.getBoundingClientRect();
        var after = (e.clientY - rect.top) > (rect.height / 2);
        tbody.insertBefore(draggedRow, after ? target.nextSibling : target);
    });

    tbody.addEventListener('drop', function (e) {
        e.preventDefault();
        var ids = Array.from(tbody.querySelectorAll('tr[data-entry-id]')).map(function (row) {
            return Number(row.getAttribute('data-entry-id'));
        }).filter(function (n) { return n > 0; });

        if (!ids.length) return;
        if (feedback) feedback.textContent = 'Menyimpan urutan...';

        fetch('{{ route('administrator.sejarah.reorder') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ordered_ids: ids })
        })
        .then(function (res) {
            if (!res.ok) throw new Error('Gagal');
            return res.json();
        })
        .then(function () {
            if (feedback) feedback.textContent = 'Urutan tersimpan.';
            window.location.reload();
        })
        .catch(function () {
            if (feedback) feedback.textContent = 'Gagal menyimpan urutan.';
        });
    });
});
</script>
@endpush
