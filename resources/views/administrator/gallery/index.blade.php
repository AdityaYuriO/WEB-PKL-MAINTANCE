@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:1240px;margin:0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Moderasi Gallery PKL</h1>
                <p class="text-muted small mb-0">
                    Tinjau pengajuan dokumentasi siswa serta kelola album kegiatan resmi yang tampil di landing page.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('administrator.gallery.albums.create') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus me-1"></i> Buat Album Kegiatan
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
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Menunggu Verifikasi</div>
                        <div class="h4 fw-bold text-warning mb-0 mt-1">{{ $summary['pending'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Kiriman Disetujui</div>
                        <div class="h4 fw-bold text-success mb-0 mt-1">{{ $summary['approved'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Kiriman Ditolak</div>
                        <div class="h4 fw-bold text-danger mb-0 mt-1">{{ $summary['rejected'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Album Resmi (Publik / Total)</div>
                        <div class="h4 fw-bold mb-0 mt-1">{{ $summary['albums_published'] }} / {{ $summary['albums_total'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'submissions' ? 'active' : '' }}" href="{{ route('administrator.gallery.index', ['tab' => 'submissions']) }}">
                    Pengajuan Siswa
                    @if ($summary['pending'] > 0)
                        <span class="badge bg-warning text-dark ms-1">{{ $summary['pending'] }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'albums' ? 'active' : '' }}" href="{{ route('administrator.gallery.index', ['tab' => 'albums']) }}">
                    Album Kegiatan Resmi
                    <span class="badge bg-label-secondary ms-1">{{ $summary['albums_total'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'logs' ? 'active' : '' }}" href="{{ route('administrator.gallery.index', ['tab' => 'logs']) }}">
                    Riwayat Moderasi
                </a>
            </li>
        </ul>

        @if ($activeTab === 'submissions')
            <div class="card border">
                <div class="card-header border-bottom py-3">
                    <form method="GET" action="{{ route('administrator.gallery.index') }}" class="row g-2 align-items-center">
                        <input type="hidden" name="tab" value="submissions">
                        <div class="col-md-5">
                            <input type="text" name="q" class="form-control form-control-sm" value="{{ $search }}" placeholder="Cari judul, nama siswa, atau kelas...">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="approved" {{ $statusFilter === 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                            <a href="{{ route('administrator.gallery.index', ['tab' => 'submissions']) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>

                @if ($submissions->isEmpty())
                    <div class="card-body text-center py-5 text-muted">
                        Belum ada pengajuan gallery siswa yang sesuai filter.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:105px;">Foto</th>
                                    <th>Kegiatan &amp; Deskripsi</th>
                                    <th style="width:170px;">Siswa</th>
                                    <th style="width:120px;">Tanggal</th>
                                    <th style="width:140px;">Status</th>
                                    <th style="width:240px;" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($submissions as $sub)
                                    <tr>
                                        <td>
                                            <button type="button" class="btn p-0 border rounded overflow-hidden js-adm-photo-preview"
                                                data-src="{{ $sub->photoUrl() }}" data-title="{{ $sub->title }}" data-desc="{{ $sub->description }}"
                                                style="width:86px;height:60px;" title="Perbesar foto">
                                                <img src="{{ $sub->photoUrl() }}" alt="{{ $sub->title }}" class="w-100 h-100" style="object-fit:cover;">
                                            </button>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $sub->title }}</div>
                                            <div class="text-muted small" style="max-width:360px;">{{ \Illuminate\Support\Str::limit($sub->description, 110) }}</div>
                                            @if ($sub->isRejected() && !empty($sub->rejection_reason))
                                                <div class="text-danger small mt-1"><strong>Alasan:</strong> {{ $sub->rejection_reason }}</div>
                                            @endif
                                        </td>
                                        <td class="small">
                                            <div class="fw-medium">{{ $sub->student_name }}</div>
                                            <div class="text-muted">{{ $sub->student_class ?: '-' }}</div>
                                        </td>
                                        <td class="small">{{ $sub->activity_date ? $sub->activity_date->format('d/m/Y') : '-' }}</td>
                                        <td>
                                            @if ($sub->isApproved())
                                                <span class="badge bg-label-success">Disetujui</span>
                                            @elseif ($sub->isRejected())
                                                <span class="badge bg-label-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-label-warning">Menunggu</span>
                                            @endif
                                            @if ($sub->moderator && $sub->moderated_at)
                                                <div class="text-muted" style="font-size:0.72rem;">{{ $sub->moderator->name }}<br>{{ $sub->moderated_at->format('d/m/Y H:i') }}</div>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                                @if (!$sub->isApproved())
                                                    <form method="POST" action="{{ route('administrator.gallery.submissions.approve', $sub) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success" title="Setujui & tampilkan di landing page">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-outline-danger js-open-reject-modal"
                                                    data-action="{{ route('administrator.gallery.submissions.reject', $sub) }}"
                                                    data-title="{{ $sub->title }}"
                                                    data-reason="{{ $sub->rejection_reason ?? '' }}">
                                                    Tolak
                                                </button>
                                                <a href="{{ route('administrator.gallery.submissions.edit', $sub) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="bx bx-edit-alt"></i>
                                                </a>
                                                <form method="POST" action="{{ route('administrator.gallery.submissions.destroy', $sub) }}" class="d-inline"
                                                    onsubmit="return confirm('Hapus pengajuan gallery ini secara permanen?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Hapus">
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

                    @if ($submissions->hasPages())
                        <div class="card-footer d-flex justify-content-center">
                            {{ $submissions->links() }}
                        </div>
                    @endif
                @endif
            </div>
        @elseif ($activeTab === 'albums')
            <div class="card border">
                <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h2 class="h6 fw-semibold mb-0">Album Kegiatan Resmi</h2>
                        <div class="text-muted" style="font-size:0.78rem;">Album bawaan (legacy) tetap aman dan file gambar aslinya tidak akan dihapus meskipun album diubah atau dihapus.</div>
                    </div>
                    <a href="{{ route('administrator.gallery.albums.create') }}" class="btn btn-sm btn-primary">
                        <i class="bx bx-plus me-1"></i> Tambah Album
                    </a>
                </div>

                @if ($albums->isEmpty())
                    <div class="card-body text-center py-5 text-muted">Belum ada album kegiatan.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:92px;">Urutan</th>
                                    <th style="width:95px;">Cover</th>
                                    <th>Nama Album</th>
                                    <th style="width:150px;">Periode / Tanggal</th>
                                    <th style="width:90px;">Foto</th>
                                    <th style="width:130px;">Status</th>
                                    <th style="width:240px;" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($albums as $idx => $album)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-1">
                                                <span class="text-muted fw-semibold me-1" style="min-width:18px;">{{ $idx + 1 }}</span>
                                                <form method="POST" action="{{ route('administrator.gallery.albums.move', $album) }}" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="direction" value="up">
                                                    <button type="submit" class="btn btn-icon btn-sm btn-outline-secondary" {{ $idx === 0 ? 'disabled' : '' }}>
                                                        <i class="bx bx-chevron-up"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('administrator.gallery.albums.move', $album) }}" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="direction" value="down">
                                                    <button type="submit" class="btn btn-icon btn-sm btn-outline-secondary" {{ $idx === $albums->count() - 1 ? 'disabled' : '' }}>
                                                        <i class="bx bx-chevron-down"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($album->coverUrl())
                                                <img src="{{ $album->coverUrl() }}" alt="{{ $album->title }}" class="rounded border" style="width:76px;height:52px;object-fit:cover;">
                                            @else
                                                <div class="border rounded bg-light d-flex align-items-center justify-content-center text-muted small" style="width:76px;height:52px;">-</div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">
                                                {{ $album->title }}
                                                @if ($album->is_legacy)
                                                    <span class="badge bg-label-info ms-1" style="font-size:0.68rem;">Album Lama</span>
                                                @endif
                                            </div>
                                            @if (!empty($album->description))
                                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($album->description, 90) }}</div>
                                            @endif
                                        </td>
                                        <td class="small">
                                            @if (!empty($album->period_label))
                                                <div>{{ $album->period_label }}</div>
                                            @endif
                                            @if ($album->event_date)
                                                <div class="text-muted">{{ $album->event_date->format('d/m/Y') }}</div>
                                            @endif
                                            @if (empty($album->period_label) && !$album->event_date)
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="small fw-medium">{{ $album->photos_count }} foto</td>
                                        <td>
                                            @if ($album->status === 'published')
                                                <span class="badge bg-label-success">Publik</span>
                                            @elseif ($album->status === 'archived')
                                                <span class="badge bg-label-secondary">Arsip</span>
                                            @else
                                                <span class="badge bg-label-warning">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                                <a href="{{ route('administrator.gallery.albums.edit', $album) }}" class="btn btn-sm btn-outline-primary" title="Edit & kelola foto">
                                                    <i class="bx bx-edit-alt"></i> Kelola
                                                </a>
                                                @if ($album->status !== 'published')
                                                    <form method="POST" action="{{ route('administrator.gallery.albums.status', $album) }}" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="published">
                                                        <button type="submit" class="btn btn-sm btn-outline-success">Terbit</button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('administrator.gallery.albums.status', $album) }}" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="archived">
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Arsip</button>
                                                    </form>
                                                @endif
                                                <form method="POST" action="{{ route('administrator.gallery.albums.destroy', $album) }}" class="d-inline"
                                                    onsubmit="return confirm('Hapus album ini dari daftar?');">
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
        @else
            <div class="card border">
                <div class="card-header border-bottom py-3">
                    <h2 class="h6 fw-semibold mb-0">Riwayat Moderasi Pengajuan Siswa</h2>
                </div>
                @if ($logs->isEmpty())
                    <div class="card-body text-center py-5 text-muted">Belum ada riwayat moderasi.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:155px;">Waktu</th>
                                    <th style="width:130px;">Tindakan</th>
                                    <th>Judul Gallery</th>
                                    <th style="width:170px;">Siswa</th>
                                    <th style="width:160px;">Moderator</th>
                                    <th>Catatan / Alasan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($logs as $log)
                                    <tr>
                                        <td class="small text-muted">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}</td>
                                        <td>
                                            @if ($log->action === 'approved')
                                                <span class="badge bg-label-success">Disetujui</span>
                                            @elseif ($log->action === 'rejected')
                                                <span class="badge bg-label-danger">Ditolak</span>
                                            @elseif ($log->action === 'deleted')
                                                <span class="badge bg-label-secondary">Dihapus</span>
                                            @else
                                                <span class="badge bg-label-primary">Diubah Admin</span>
                                            @endif
                                        </td>
                                        <td class="fw-medium">{{ $log->submission_title }}</td>
                                        <td class="small">{{ $log->student_name ?: '-' }}</td>
                                        <td class="small">{{ $log->actor_name ?: '-' }}</td>
                                        <td class="small text-muted">{{ $log->reason ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($logs->hasPages())
                        <div class="card-footer d-flex justify-content-center">
                            {{ $logs->links() }}
                        </div>
                    @endif
                @endif
            </div>
        @endif
    </div>
</div>

{{-- Modal Alasan Penolakan --}}
<div class="modal fade" id="rejectGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="rejectGalleryForm" action="" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pengajuan Gallery</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">
                    Pengajuan: <strong id="rejectModalTitle">-</strong>
                </p>
                <label for="rejection_reason" class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="4" minlength="5" maxlength="1000" required
                    placeholder="Jelaskan alasan penolakan agar siswa dapat memperbaiki pengajuannya..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Preview Foto Admin --}}
<div class="modal fade" id="adminPhotoPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adminPreviewTitle">Pratinjau Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <img id="adminPreviewImg" src="" alt="" class="img-fluid rounded mb-3" style="max-height:70vh;object-fit:contain;">
                <p id="adminPreviewDesc" class="text-muted small mb-0 text-start" style="white-space:pre-line;"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var rejectModalEl = document.getElementById('rejectGalleryModal');
    var rejectForm = document.getElementById('rejectGalleryForm');
    var rejectTitle = document.getElementById('rejectModalTitle');
    var rejectReason = document.getElementById('rejection_reason');

    document.querySelectorAll('.js-open-reject-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!rejectModalEl || !rejectForm) return;
            rejectForm.action = btn.getAttribute('data-action') || '';
            if (rejectTitle) rejectTitle.textContent = btn.getAttribute('data-title') || '-';
            if (rejectReason) rejectReason.value = btn.getAttribute('data-reason') || '';
            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(rejectModalEl).show();
            }
        });
    });

    var previewModalEl = document.getElementById('adminPhotoPreviewModal');
    var previewImg = document.getElementById('adminPreviewImg');
    var previewTitle = document.getElementById('adminPreviewTitle');
    var previewDesc = document.getElementById('adminPreviewDesc');

    document.querySelectorAll('.js-adm-photo-preview').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!previewModalEl || !previewImg) return;
            previewImg.src = btn.getAttribute('data-src') || '';
            previewImg.alt = btn.getAttribute('data-title') || '';
            if (previewTitle) previewTitle.textContent = btn.getAttribute('data-title') || 'Pratinjau Foto';
            if (previewDesc) previewDesc.textContent = btn.getAttribute('data-desc') || '';
            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(previewModalEl).show();
            }
        });
    });
});
</script>
@endpush
