@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:1040px;margin:0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <a href="{{ route('administrator.gallery.index', ['tab' => 'albums']) }}" class="small text-muted text-decoration-none d-inline-block mb-1">
                    &larr; Kembali ke Album Kegiatan Resmi
                </a>
                <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Kelola Album Kegiatan' : 'Buat Album Kegiatan' }}</h1>
                @if ($isEdit && $album->is_legacy)
                    <span class="badge bg-label-info mt-2">Album Lama — file gambar bawaan di public/images terlindungi</span>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
            action="{{ $isEdit ? route('administrator.gallery.albums.update', $album) : route('administrator.gallery.albums.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="card border mb-4">
                <div class="card-header border-bottom py-3">
                    <h2 class="h6 fw-semibold mb-0">Informasi Album</h2>
                </div>
                <div class="card-body pt-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-semibold">Nama Album <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="180" required
                                value="{{ old('title', $album->title) }}" placeholder="Contoh: Kunjungan Industri 2026">
                        </div>
                        <div class="col-md-2">
                            <label for="sort_order" class="form-label fw-semibold">Urutan</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" max="100000"
                                value="{{ old('sort_order', $album->sort_order) }}">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="draft" {{ old('status', $album->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $album->status) === 'published' ? 'selected' : '' }}>Publik</option>
                                <option value="archived" {{ old('status', $album->status) === 'archived' ? 'selected' : '' }}>Arsip</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="period_label" class="form-label fw-semibold">Periode Kegiatan</label>
                            <input type="text" id="period_label" name="period_label" class="form-control" maxlength="120"
                                value="{{ old('period_label', $album->period_label) }}" placeholder="Contoh: Januari – Maret 2026">
                        </div>
                        <div class="col-md-6">
                            <label for="event_date" class="form-label fw-semibold">Tanggal Kegiatan (Opsional)</label>
                            <input type="date" id="event_date" name="event_date" class="form-control"
                                value="{{ old('event_date', $album->event_date ? $album->event_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Deskripsi Album</label>
                            <textarea id="description" name="description" class="form-control" rows="3" maxlength="2000"
                                placeholder="Ringkasan kegiatan dalam album ini...">{{ old('description', $album->description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="cover" class="form-label fw-semibold">Foto Cover Album {{ $isEdit ? '(Opsional)' : '' }}</label>
                            <input type="file" id="cover" name="cover" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">JPG, PNG, atau WebP, maks. 4 MB. Jika kosong, foto pertama dalam album menjadi cover.</div>
                        </div>
                        <div class="col-md-6">
                            @if ($isEdit && $album->coverUrl())
                                <div class="border rounded p-2 bg-light d-inline-block">
                                    <img src="{{ $album->coverUrl() }}" alt="{{ $album->title }}" class="rounded" style="max-height:130px;object-fit:cover;">
                                </div>
                            @endif
                        </div>

                        @if (!$isEdit)
                            <div class="col-12 pt-2 border-top">
                                <label for="new_photos" class="form-label fw-semibold">Unggah Foto Album (bisa pilih banyak sekaligus)</label>
                                <input type="file" id="new_photos" name="new_photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                                <div class="form-text">Maksimal 20 foto sekali unggah, masing-masing maks. 4 MB.</div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 d-flex justify-content-between align-items-center gap-2">
                        <a href="{{ route('administrator.gallery.index', ['tab' => 'albums']) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> {{ $isEdit ? 'Simpan Informasi Album' : 'Buat Album' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @if ($isEdit)
            <div class="card border mb-4">
                <div class="card-header border-bottom py-3">
                    <h2 class="h6 fw-semibold mb-0">Tambah Foto ke Album</h2>
                </div>
                <div class="card-body pt-4">
                    <form method="POST" action="{{ route('administrator.gallery.albums.photos.store', $album) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <label for="photos" class="form-label fw-semibold">Pilih Foto (bisa lebih dari satu)</label>
                                <input type="file" id="photos" name="photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple required>
                                <div class="form-text">Format JPG, PNG, atau WebP (maks. 4 MB per foto, maks. 20 foto sekali unggah).</div>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bx bx-upload me-1"></i> Unggah Foto
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border">
                <div class="card-header border-bottom py-3">
                    <h2 class="h6 fw-semibold mb-0">Daftar Foto dalam Album ({{ $album->photos->count() }})</h2>
                </div>

                @if ($album->photos->isEmpty())
                    <div class="card-body text-center py-4 text-muted">Belum ada foto dalam album ini.</div>
                @else
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($album->photos as $idx => $photo)
                                <div class="col-md-6">
                                    <div class="border rounded p-2 h-100 bg-light d-flex flex-column gap-2">
                                        <div class="position-relative rounded overflow-hidden" style="height:185px;background:#e4e4e7;">
                                            <img src="{{ $photo->photoUrl() }}" alt="{{ $photo->alt_text ?: $album->title }}" class="w-100 h-100" style="object-fit:cover;">
                                            @if ($photo->source === 'legacy')
                                                <span class="badge bg-dark position-absolute top-0 start-0 m-2" style="font-size:0.68rem;">File Bawaan</span>
                                            @endif
                                        </div>

                                        <form method="POST" action="{{ route('administrator.gallery.albums.photos.update', [$album, $photo]) }}" class="d-flex flex-column gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="caption" class="form-control form-control-sm" maxlength="255"
                                                value="{{ $photo->caption }}" placeholder="Caption foto">
                                            <input type="text" name="alt_text" class="form-control form-control-sm" maxlength="200"
                                                value="{{ $photo->alt_text }}" placeholder="Teks alternatif (alt)">
                                            <div class="d-flex justify-content-between align-items-center gap-1 flex-wrap">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Simpan Teks</button>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-auto">
                                            <div class="d-flex gap-1">
                                                <form method="POST" action="{{ route('administrator.gallery.albums.photos.move', [$album, $photo]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="direction" value="up">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary" {{ $idx === 0 ? 'disabled' : '' }} title="Geser naik">
                                                        <i class="bx bx-chevron-up"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('administrator.gallery.albums.photos.move', [$album, $photo]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="direction" value="down">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary" {{ $idx === $album->photos->count() - 1 ? 'disabled' : '' }} title="Geser turun">
                                                        <i class="bx bx-chevron-down"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            <form method="POST" action="{{ route('administrator.gallery.albums.photos.destroy', [$album, $photo]) }}"
                                                onsubmit="return confirm('Hapus foto ini dari album?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bx bx-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
