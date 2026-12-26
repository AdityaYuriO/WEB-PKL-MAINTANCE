@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:1080px;margin:0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Gallery PKL Saya</h1>
                <p class="text-muted small mb-0">
                    Bagikan dokumentasi kegiatan PKL kamu. Setiap kiriman akan diverifikasi Administrator terlebih dahulu sebelum tampil di landing page.
                </p>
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
                        <div class="text-muted small">Menunggu Verifikasi</div>
                        <div class="h4 fw-bold text-warning mb-0 mt-1">{{ $summary['pending'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Disetujui</div>
                        <div class="h4 fw-bold text-success mb-0 mt-1">{{ $summary['approved'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Ditolak</div>
                        <div class="h4 fw-bold text-danger mb-0 mt-1">{{ $summary['rejected'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border mb-4">
            <div class="card-header border-bottom py-3">
                <h2 class="h6 fw-semibold mb-0">Kirim Dokumentasi Gallery PKL</h2>
                <div class="text-muted" style="font-size:0.78rem;">Identitas nama dan kelas diambil otomatis dari akun yang sedang login.</div>
            </div>
            <div class="card-body pt-4">
                <form method="POST" action="{{ route('siswa.gallery.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Siswa</label>
                            <input type="text" class="form-control bg-light" value="{{ $student->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kelas</label>
                            <input type="text" class="form-control bg-light" value="{{ $classLabel ?: 'Belum tercatat' }}" readonly>
                        </div>
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="180" required
                                value="{{ old('title') }}" placeholder="Contoh: Praktik instalasi jaringan kantor mitra">
                        </div>
                        <div class="col-md-4">
                            <label for="activity_date" class="form-label fw-semibold">Tanggal Kegiatan <span class="text-danger">*</span></label>
                            <input type="date" id="activity_date" name="activity_date" class="form-control" required
                                max="{{ now()->format('Y-m-d') }}" value="{{ old('activity_date', now()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                            <textarea id="description" name="description" class="form-control" rows="3" maxlength="2000" required
                                placeholder="Ceritakan secara singkat kegiatan PKL yang terdokumentasi...">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-7">
                            <label for="photo" class="form-label fw-semibold">Foto Dokumentasi <span class="text-danger">*</span></label>
                            <input type="file" id="photo" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                            <div class="form-text">Format JPG, PNG, atau WebP. Ukuran maksimal 4 MB.</div>
                            <div id="photoClientError" class="text-danger small mt-1 d-none"></div>
                        </div>
                        <div class="col-md-5">
                            <div id="photoPreviewWrap" class="border rounded p-2 bg-light text-center d-none">
                                <img id="photoPreviewImg" src="" alt="Preview foto kegiatan" class="img-fluid rounded" style="max-height:190px;object-fit:cover;">
                                <div id="photoPreviewMeta" class="small text-muted mt-2"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-send me-1"></i> Kirim untuk Verifikasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border">
            <div class="card-header border-bottom py-3">
                <h2 class="h6 fw-semibold mb-0">Riwayat Pengajuan Saya</h2>
            </div>

            @if ($submissions->isEmpty())
                <div class="card-body text-center py-5 text-muted">
                    Kamu belum pernah mengirim dokumentasi Gallery PKL.
                </div>
            @else
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($submissions as $item)
                            <div class="col-md-6">
                                <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column bg-white">
                                    <div style="height:190px;background:#f4f4f5;overflow:hidden;">
                                        <img src="{{ $item->photoUrl() }}" alt="{{ $item->title }}" class="w-100 h-100" style="object-fit:cover;" loading="lazy">
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            @if ($item->isApproved())
                                                <span class="badge bg-label-success">Disetujui</span>
                                            @elseif ($item->isRejected())
                                                <span class="badge bg-label-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-label-warning">Menunggu Verifikasi</span>
                                            @endif
                                            <span class="small text-muted">{{ $item->activity_date ? $item->activity_date->format('d/m/Y') : '-' }}</span>
                                        </div>

                                        <h3 class="h6 fw-semibold mb-1">{{ $item->title }}</h3>
                                        <p class="small text-muted mb-2" style="white-space:pre-line;">{{ \Illuminate\Support\Str::limit($item->description, 160) }}</p>

                                        @if ($item->isRejected() && !empty($item->rejection_reason))
                                            <div class="alert alert-danger py-2 px-3 small mb-2">
                                                <strong>Alasan Penolakan:</strong> {{ $item->rejection_reason }}
                                            </div>
                                        @endif

                                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                                            <span class="small text-muted">{{ $item->student_class ?: '-' }}</span>
                                            @if (!$item->isApproved())
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('siswa.gallery.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                                        {{ $item->isRejected() ? 'Perbaiki & Kirim Ulang' : 'Edit' }}
                                                    </a>
                                                    <form method="POST" action="{{ route('siswa.gallery.destroy', $item) }}" onsubmit="return confirm('Hapus pengajuan gallery ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="small text-success fw-medium">Tampil di Landing Page</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($submissions->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $submissions->links() }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('photo');
    var wrap = document.getElementById('photoPreviewWrap');
    var img = document.getElementById('photoPreviewImg');
    var meta = document.getElementById('photoPreviewMeta');
    var errEl = document.getElementById('photoClientError');
    if (!input || !wrap || !img || !meta || !errEl) return;

    input.addEventListener('change', function () {
        errEl.classList.add('d-none');
        errEl.textContent = '';

        var file = input.files && input.files[0];
        if (!file) {
            wrap.classList.add('d-none');
            img.removeAttribute('src');
            meta.textContent = '';
            return;
        }

        var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (allowedTypes.indexOf(file.type) === -1) {
            errEl.textContent = 'Format file tidak didukung. Gunakan JPG, PNG, atau WebP.';
            errEl.classList.remove('d-none');
            input.value = '';
            wrap.classList.add('d-none');
            return;
        }

        if (file.size > 4 * 1024 * 1024) {
            errEl.textContent = 'Ukuran foto melebihi batas maksimal 4 MB.';
            errEl.classList.remove('d-none');
            input.value = '';
            wrap.classList.add('d-none');
            return;
        }

        var reader = new FileReader();
        reader.onload = function (ev) {
            img.src = ev.target.result;
            meta.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
            wrap.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endpush
