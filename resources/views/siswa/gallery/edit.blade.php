@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:780px;margin:0 auto;">
        <div class="mb-4">
            <a href="{{ route('siswa.gallery.index') }}" class="small text-muted text-decoration-none d-inline-block mb-1">
                &larr; Kembali ke Gallery PKL Saya
            </a>
            <h1 class="h4 fw-bold mb-1">Edit Pengajuan Gallery PKL</h1>
            <p class="text-muted small mb-0">
                @if ($submission->isRejected())
                    Setelah disimpan, pengajuan akan dikirim ulang dengan status <strong>Menunggu Verifikasi</strong>.
                @else
                    Perbarui informasi dokumentasi kegiatan selama masih menunggu verifikasi.
                @endif
            </p>
        </div>

        @if ($submission->isRejected() && !empty($submission->rejection_reason))
            <div class="alert alert-danger mb-4">
                <strong>Alasan Penolakan Sebelumnya:</strong> {{ $submission->rejection_reason }}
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

        <div class="card border">
            <div class="card-body pt-4">
                <form method="POST" action="{{ route('siswa.gallery.update', $submission) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Siswa</label>
                            <input type="text" class="form-control bg-light" value="{{ $student->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kelas</label>
                            <input type="text" class="form-control bg-light" value="{{ $submission->student_class ?: 'Belum tercatat' }}" readonly>
                        </div>
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="180" required
                                value="{{ old('title', $submission->title) }}">
                        </div>
                        <div class="col-md-4">
                            <label for="activity_date" class="form-label fw-semibold">Tanggal Kegiatan <span class="text-danger">*</span></label>
                            <input type="date" id="activity_date" name="activity_date" class="form-control" required
                                max="{{ now()->format('Y-m-d') }}"
                                value="{{ old('activity_date', $submission->activity_date ? $submission->activity_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                            <textarea id="description" name="description" class="form-control" rows="4" maxlength="2000" required>{{ old('description', $submission->description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Foto Saat Ini</label>
                            <div class="border rounded p-2 bg-light">
                                <img src="{{ $submission->photoUrl() }}" alt="{{ $submission->title }}" class="img-fluid rounded w-100" style="max-height:220px;object-fit:cover;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="photo" class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                            <input type="file" id="photo" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">Kosongkan jika tetap menggunakan foto sebelumnya. Maks. 4 MB (JPG, PNG, WebP).</div>
                            <img id="editPhotoPreview" src="" alt="Preview foto baru" class="img-fluid rounded mt-2 d-none" style="max-height:160px;object-fit:cover;">
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between gap-2">
                        <a href="{{ route('siswa.gallery.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> {{ $submission->isRejected() ? 'Simpan & Kirim Ulang' : 'Simpan Perubahan' }}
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
    var input = document.getElementById('photo');
    var preview = document.getElementById('editPhotoPreview');
    if (!input || !preview) return;
    input.addEventListener('change', function () {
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
});
</script>
@endpush
