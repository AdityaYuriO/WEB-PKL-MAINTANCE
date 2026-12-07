@extends('layout.main')

@section('content')
<style>
#guruJurnalPage {
    --gj-border: #e2e8f0;
    --gj-text: #0f172a;
    --gj-muted: #64748b;
    --gj-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
}
#guruJurnalPage .gj-card {
    background: #ffffff;
    border: 1px solid var(--gj-border);
    border-radius: 16px;
    box-shadow: var(--gj-shadow);
    margin-bottom: 16px;
    overflow: hidden;
}
#guruJurnalPage .gj-header {
    padding: 18px 20px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    border-bottom: 1px solid #f1f5f9;
}
#guruJurnalPage .gj-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#guruJurnalPage .gj-icon-box {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruJurnalPage .gj-title {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--gj-text);
    margin: 0;
    line-height: 1.3;
}
#guruJurnalPage .gj-sub {
    font-size: 13px;
    color: var(--gj-muted);
    margin: 2px 0 0;
}
#guruJurnalPage .gj-tabs {
    padding: 10px 20px;
    background: #f8fafc;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#guruJurnalPage .gj-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: 9999px;
    border: 1px solid transparent;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
#guruJurnalPage .gj-tab:hover {
    background: #ffffff;
    color: #0f172a;
    border-color: #e2e8f0;
    text-decoration: none;
}
#guruJurnalPage .gj-tab.active {
    background: #ffffff;
    color: #1d4ed8;
    border-color: #bfdbfe;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
}
#guruJurnalPage .gj-tab-count {
    padding: 1px 8px;
    border-radius: 9999px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 11.5px;
    font-weight: 700;
}
#guruJurnalPage .gj-item-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#guruJurnalPage .gj-item-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.08);
}
#guruJurnalPage .gj-avatar {
    width: 34px;
    height: 34px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruJurnalPage .gj-uraian {
    font-size: 13.5px;
    color: #334155;
    line-height: 1.55;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin: 0 0 12px;
}
#guruJurnalPage .gj-meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 9px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 11.5px;
    font-weight: 600;
    color: #475569;
}
#guruJurnalPage .gj-badge-pending {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 9999px;
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #b45309;
    font-size: 11.5px;
    font-weight: 600;
}
#guruJurnalPage .gj-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 32px;
    padding: 0 11px;
    border-radius: 8px;
    border: 1px solid;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    white-space: nowrap;
}
#guruJurnalPage .gj-btn-detail {
    background: #ffffff;
    border-color: #cbd5e1;
    color: #334155;
}
#guruJurnalPage .gj-btn-detail:hover {
    background: #f8fafc;
    border-color: #93c5fd;
    color: #1d4ed8;
}
#guruJurnalPage .gj-btn-approve {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff;
}
#guruJurnalPage .gj-btn-approve:hover {
    background: #15803d;
    border-color: #15803d;
}
#guruJurnalPage .gj-btn-reject {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}
#guruJurnalPage .gj-btn-reject:hover {
    background: #fee2e2;
    border-color: #fca5a5;
    color: #b91c1c;
}
@media (max-width: 767.98px) {
    #guruJurnalPage .gj-header { padding: 15px 16px 12px; }
    #guruJurnalPage .gj-tabs { padding: 10px 14px; }
}
</style>

<div id="guruJurnalPage" class="container-xxl flex-grow-1 container-p-y">
    <div class="gj-card">
        <div class="gj-header">
            <div class="gj-header-left">
                <div class="gj-icon-box" aria-hidden="true">
                    <x-guru-icon-3d name="jurnal" size="28" />
                </div>
                <div style="min-width:0;">
                    <h4 class="gj-title">Persetujuan Jurnal</h4>
                    <p class="gj-sub">
                        {{ Auth::user()->role === 'kaprog' ? 'Kepala Program' : 'Guru Pembimbing' }} &middot; Daftar jurnal yang membutuhkan persetujuan
                    </p>
                </div>
            </div>
        </div>

        <div class="gj-tabs">
            <a class="gj-tab {{ Request::routeIs('approval.index') ? 'active' : '' }}"
               href="{{ route('approval.index') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
                <span>Menunggu Persetujuan</span>
                <span class="gj-tab-count">{{ $jurnals->total() }}</span>
            </a>
            <a class="gj-tab {{ Request::routeIs('approval.riwayat') ? 'active' : '' }}"
               href="{{ route('approval.riwayat') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>
                </svg>
                <span>Riwayat</span>
            </a>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="gj-card">
        <div class="p-3 p-md-4">
            @if ($jurnals->count() > 0)
                <div class="row g-3">
                    @foreach ($jurnals as $jurnal)
                        @php $studentName = $jurnal->user ? $jurnal->user->name : 'User tidak ditemukan'; @endphp
                        <div class="col-12 col-md-6 col-xl-4">
                            <div class="gj-item-card">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <span class="gj-avatar">{{ strtoupper(mb_substr($studentName, 0, 1)) }}</span>
                                        <div style="min-width:0;">
                                            <div style="font-size:13.5px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                {{ $studentName }}
                                            </div>
                                            <div style="font-size:11.5px;color:#64748b;">
                                                {{ \Carbon\Carbon::parse($jurnal->tgl)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <p class="gj-uraian">
                                    {{ Str::limit($jurnal->uraian, 120) }}
                                </p>

                                <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                                    <span class="gj-meta-chip">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                        </svg>
                                        {{ $jurnal->jam_mulai }} - {{ $jurnal->jam_selesai }}
                                    </span>
                                    @if ($jurnal->foto)
                                        <span class="gj-meta-chip" style="background:#f0f9ff;border-color:#bae6fd;color:#0369a1;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                            </svg>
                                            Dengan foto
                                        </span>
                                    @endif
                                    <span class="gj-badge-pending">Menunggu</span>
                                </div>

                                <div class="mt-auto pt-3 d-flex align-items-center gap-2 flex-wrap" style="border-top:1px solid #f1f5f9;">
                                    <button type="button" class="gj-btn gj-btn-detail view-detail" data-id="{{ $jurnal->id }}">
                                        Detail
                                    </button>

                                    <form action="{{ route('approval.approve', $jurnal->id) }}" method="POST" class="d-inline approve-form m-0">
                                        @csrf
                                        <button type="submit" class="gj-btn gj-btn-approve"
                                            onclick="return confirmApproval('{{ addslashes($studentName) }}')">
                                            Setujui
                                        </button>
                                    </form>

                                    <button type="button" class="gj-btn gj-btn-reject" data-bs-toggle="modal"
                                        data-bs-target="#rejectModal{{ $jurnal->id }}">
                                        Tolak
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Tolak -->
                        <div class="modal fade" id="rejectModal{{ $jurnal->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border:1px solid #e2e8f0;border-radius:16px;">
                                    <div class="modal-header" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                                        <h5 class="modal-title" style="font-size:16px;font-weight:700;color:#0f172a;">Alasan Penolakan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('approval.reject', $jurnal->id) }}" method="POST" class="reject-form">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="rejected_reason" rows="3"
                                                    placeholder="Masukkan alasan penolakan..." required></textarea>
                                                <div class="invalid-feedback">
                                                    Alasan penolakan wajib diisi.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer" style="background:#f8fafc;border-top:1px solid #e2e8f0;">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Tolak Jurnal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $jurnals->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div style="display:inline-flex;margin-bottom:12px;" aria-hidden="true">
                        <x-guru-icon-3d name="jurnal" size="52" />
                    </div>
                    <h5 style="font-size:15.5px;font-weight:700;color:#0f172a;">Tidak ada jurnal yang perlu disetujui</h5>
                    <p style="font-size:13px;color:#64748b;margin-bottom:16px;">Semua jurnal siswa bimbingan telah diproses.</p>
                    <a href="{{ route('approval.riwayat') }}" class="btn btn-primary btn-sm">
                        Lihat Riwayat Persetujuan
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Detail Jurnal -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border:1px solid #e2e8f0;border-radius:16px;">
                <div class="modal-header" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <h5 class="modal-title" style="font-size:16px;font-weight:700;color:#0f172a;">Detail Jurnal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <!-- Konten akan diisi oleh JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk menampilkan gambar -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:1px solid #e2e8f0;border-radius:16px;">
                <div class="modal-header" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <h5 class="modal-title" style="font-size:16px;font-weight:700;color:#0f172a;">Foto Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Foto Kegiatan" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmApproval(userName) {
        return confirm(`Apakah Anda yakin ingin menyetujui jurnal dari ${userName}?`);
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }

    document.addEventListener('DOMContentLoaded', function() {
        let activeModal = null;

        document.querySelectorAll('.view-detail').forEach(button => {
            button.addEventListener('click', function() {
                const jurnalId = this.getAttribute('data-id');
                const modalBody = document.getElementById('modalBody');
                const modalElement = document.getElementById('detailModal');

                if (activeModal) {
                    activeModal.hide();
                }

                modalBody.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted small">Memuat detail jurnal...</p>
                    </div>
                `;

                modalElement.removeAttribute('aria-hidden');
                modalElement.setAttribute('aria-modal', 'true');

                activeModal = new bootstrap.Modal(modalElement);
                activeModal.show();

                fetch(`/approval/${jurnalId}/detail`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken()
                        },
                        credentials: 'same-origin'
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            modalBody.innerHTML = data.data;
                            initializeModalEvents();
                        } else {
                            throw new Error(data.message || 'Gagal memuat detail jurnal');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        modalBody.innerHTML = `
                            <div class="alert alert-danger m-3">
                                <strong>Error:</strong> ${error.message}
                                <div class="mt-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="retryFetch(${jurnalId})">
                                        Coba Lagi
                                    </button>
                                </div>
                            </div>
                        `;
                    });
            });
        });

        document.getElementById('detailModal').addEventListener('hidden.bs.modal', function() {
            this.setAttribute('aria-hidden', 'true');
            this.removeAttribute('aria-modal');
            activeModal = null;
        });

        const approveForms = document.querySelectorAll('.approve-form');
        approveForms.forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Proses...';
            });
        });

        const rejectForms = document.querySelectorAll('.reject-form');
        rejectForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const textarea = this.querySelector('textarea[name="rejected_reason"]');
                if (!textarea.value.trim()) {
                    e.preventDefault();
                    textarea.classList.add('is-invalid');
                    return false;
                }

                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Proses...';
            });
        });

        document.querySelectorAll('textarea[name="rejected_reason"]').forEach(textarea => {
            textarea.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
        });

        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(alert => {
                try {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                } catch (e) {}
            });
        }, 5000);
    });

    function retryFetch(jurnalId) {
        const modalBody = document.getElementById('modalBody');
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted small">Memuat ulang detail jurnal...</p>
            </div>
        `;

        fetch(`/approval/${jurnalId}/detail`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    modalBody.innerHTML = data.data;
                    initializeModalEvents();
                } else {
                    throw new Error(data.message || 'Gagal memuat detail jurnal');
                }
            })
            .catch(error => {
                modalBody.innerHTML = `
                    <div class="alert alert-danger m-3">
                        <strong>Error:</strong> ${error.message}
                        <div class="mt-3">
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="retryFetch(${jurnalId})">Coba Lagi</button>
                            <button type="button" class="btn btn-secondary btn-sm ms-2" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                `;
            });
    }

    function initializeModalEvents() {
        document.querySelectorAll('#detailModal img[onclick^="showImageModal"]').forEach(img => {
            img.addEventListener('click', function() {
                showImageModal(this.src);
            });
        });
    }

    function showImageModal(src) {
        const imageModal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');

        imageModal.removeAttribute('aria-hidden');
        imageModal.setAttribute('aria-modal', 'true');
        modalImage.src = src;

        const modal = new bootstrap.Modal(imageModal);
        modal.show();

        imageModal.addEventListener('hidden.bs.modal', function() {
            this.setAttribute('aria-hidden', 'true');
            this.removeAttribute('aria-modal');
            modalImage.src = '';
        }, { once: true });
    }
</script>
@endsection
