@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:920px;margin:0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <a href="{{ route('administrator.gallery.index', ['tab' => 'submissions']) }}" class="small text-muted text-decoration-none d-inline-block mb-1">
                    &larr; Kembali ke Moderasi Gallery PKL
                </a>
                <h1 class="h4 fw-bold mb-1">Edit Pengajuan Gallery Siswa</h1>
                <p class="text-muted small mb-0">
                    Pengirim: <strong>{{ $submission->student_name }}</strong> ({{ $submission->student_class ?: 'Kelas belum tercatat' }})
                </p>
            </div>
            <div>
                @if ($submission->isApproved())
                    <span class="badge bg-label-success">Disetujui</span>
                @elseif ($submission->isRejected())
                    <span class="badge bg-label-danger">Ditolak</span>
                @else
                    <span class="badge bg-label-warning">Menunggu Verifikasi</span>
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

        <div class="card border mb-4">
            <div class="card-body pt-4">
                <form method="POST" action="{{ route('administrator.gallery.submissions.update', $submission) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="180" required
                                value="{{ old('title', $submission->title) }}">
                        </div>
                        <div class="col-md-4">
                            <label for="activity_date" class="form-label fw-semibold">Tanggal Kegiatan <span class="text-danger">*</span></label>
                            <input type="date" id="activity_date" name="activity_date" class="form-control" required
                                value="{{ old('activity_date', $submission->activity_date ? $submission->activity_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                            <textarea id="description" name="description" class="form-control" rows="4" maxlength="2000" required>{{ old('description', $submission->description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Foto Saat Ini</label>
                            <div class="border rounded p-2 bg-light">
                                <img src="{{ $submission->photoUrl() }}" alt="{{ $submission->title }}" class="img-fluid rounded w-100" style="max-height:240px;object-fit:cover;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="photo" class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                            <input type="file" id="photo" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">JPG, PNG, atau WebP, maks. 4 MB.</div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <a href="{{ route('administrator.gallery.index', ['tab' => 'submissions']) }}" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border">
            <div class="card-header border-bottom py-3">
                <h2 class="h6 fw-semibold mb-0">Riwayat Moderasi Pengajuan Ini</h2>
            </div>
            @if ($submission->moderationLogs->isEmpty())
                <div class="card-body text-muted small">Belum ada aktivitas moderasi tercatat.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Tindakan</th>
                                <th>Moderator</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submission->moderationLogs as $log)
                                <tr>
                                    <td class="small text-muted">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td class="small fw-medium">{{ $log->actionLabel() }}</td>
                                    <td class="small">{{ $log->actor_name ?: '-' }}</td>
                                    <td class="small text-muted">{{ $log->reason ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
