@extends('layout.main')

@section('content')
<style>
#guruJurnalHistoryPage {
    --gjh-border: #e2e8f0;
    --gjh-text: #0f172a;
    --gjh-muted: #64748b;
    --gjh-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
}
#guruJurnalHistoryPage .gjh-card {
    background: #ffffff;
    border: 1px solid var(--gjh-border);
    border-radius: 16px;
    box-shadow: var(--gjh-shadow);
    margin-bottom: 16px;
    overflow: hidden;
}
#guruJurnalHistoryPage .gjh-header {
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#guruJurnalHistoryPage .gjh-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#guruJurnalHistoryPage .gjh-icon-box {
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
#guruJurnalHistoryPage .gjh-title {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--gjh-text);
    margin: 0;
    line-height: 1.3;
}
#guruJurnalHistoryPage .gjh-sub {
    font-size: 13px;
    color: var(--gjh-muted);
    margin: 2px 0 0;
}
#guruJurnalHistoryPage .gjh-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
#guruJurnalHistoryPage .gjh-stat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 15px 16px;
    box-shadow: var(--gjh-shadow);
    display: flex;
    align-items: center;
    gap: 12px;
}
#guruJurnalHistoryPage .gjh-stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruJurnalHistoryPage .gjh-stat-num {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
}
#guruJurnalHistoryPage .gjh-stat-label {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    margin-top: 2px;
}
#guruJurnalHistoryPage .gjh-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#guruJurnalHistoryPage .gjh-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}
#guruJurnalHistoryPage .gjh-table thead th {
    background: #f8fafc;
    color: #64748b;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 11px 16px;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}
#guruJurnalHistoryPage .gjh-table tbody td {
    padding: 13px 16px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
#guruJurnalHistoryPage .gjh-table tbody tr:last-child td {
    border-bottom: none;
}
#guruJurnalHistoryPage .gjh-table tbody tr:hover td {
    background: #f8fafc;
}
#guruJurnalHistoryPage .gjh-mobile-list {
    display: none;
    flex-direction: column;
    gap: 10px;
    padding: 14px;
}
#guruJurnalHistoryPage .gjh-mobile-item {
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 13px 14px;
    background: #ffffff;
}
#guruJurnalHistoryPage .gjh-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 9999px;
    border: 1px solid;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}
#guruJurnalHistoryPage .gjh-badge-approved { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
#guruJurnalHistoryPage .gjh-badge-rejected { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
#guruJurnalHistoryPage .gjh-badge-pending  { background: #fffbeb; border-color: #fde68a; color: #b45309; }

@media (max-width: 991.98px) {
    #guruJurnalHistoryPage .gjh-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 767.98px) {
    #guruJurnalHistoryPage .gjh-header { padding: 15px 16px; }
    #guruJurnalHistoryPage .gjh-table-wrap { display: none; }
    #guruJurnalHistoryPage .gjh-mobile-list { display: flex; }
}
</style>

<div id="guruJurnalHistoryPage" class="container-xxl flex-grow-1 container-p-y">
    {{-- Header --}}
    <div class="gjh-card">
        <div class="gjh-header">
            <div class="gjh-header-left">
                <div class="gjh-icon-box" aria-hidden="true">
                    <x-guru-icon-3d name="jurnal" size="28" />
                </div>
                <div style="min-width:0;">
                    <h4 class="gjh-title">Riwayat Konfirmasi Jurnal</h4>
                    <p class="gjh-sub">
                        @if (auth()->user()->role === 'guru')
                            Daftar jurnal yang telah dikonfirmasi sebagai Pembimbing
                        @elseif(auth()->user()->role === 'iduka')
                            Daftar jurnal yang telah dikonfirmasi sebagai IDUKA
                        @else
                            Daftar jurnal yang telah dikonfirmasi
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('approval.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Persetujuan
            </a>
        </div>
    </div>

    @if ($jurnals->isEmpty())
        <div class="gjh-card">
            <div class="text-center py-5 px-3">
                <div style="display:inline-flex;margin-bottom:12px;" aria-hidden="true">
                    <x-guru-icon-3d name="jurnal" size="52" />
                </div>
                <h5 style="font-size:15.5px;font-weight:700;color:#0f172a;">Belum Ada Riwayat Konfirmasi</h5>
                <p style="font-size:13px;color:#64748b;margin-bottom:16px;">
                    @if (auth()->user()->role === 'guru')
                        Belum ada jurnal yang dikonfirmasi sebagai pembimbing.
                    @elseif(auth()->user()->role === 'iduka')
                        Belum ada jurnal yang dikonfirmasi sebagai IDUKA.
                    @else
                        Belum ada jurnal yang telah dikonfirmasi.
                    @endif
                </p>
                <a href="{{ route('approval.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali ke Approval
                </a>
            </div>
        </div>
    @else
        {{-- Stats Cards --}}
        <div class="gjh-stats-grid">
            <div class="gjh-stat-card">
                <div class="gjh-stat-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                </div>
                <div>
                    <div class="gjh-stat-num">{{ $jurnals->where('status', 'approved')->count() }}</div>
                    <div class="gjh-stat-label">Disetujui</div>
                </div>
            </div>

            <div class="gjh-stat-card">
                <div class="gjh-stat-icon" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;">
                    <i class="bi bi-x-circle-fill fs-5"></i>
                </div>
                <div>
                    <div class="gjh-stat-num">{{ $jurnals->where('status', 'rejected')->count() }}</div>
                    <div class="gjh-stat-label">Ditolak</div>
                </div>
            </div>

            <div class="gjh-stat-card">
                <div class="gjh-stat-icon" style="background:#fffbeb;border:1px solid #fde68a;color:#d97706;">
                    <i class="bi bi-clock-fill fs-5"></i>
                </div>
                <div>
                    <div class="gjh-stat-num">0</div>
                    <div class="gjh-stat-label">Menunggu</div>
                </div>
            </div>

            <div class="gjh-stat-card">
                <div class="gjh-stat-icon" style="background:#eff6ff;border:1px solid #dbeafe;color:#2563eb;">
                    <i class="bi bi-journal-text fs-5"></i>
                </div>
                <div>
                    <div class="gjh-stat-num">{{ $jurnals->total() }}</div>
                    <div class="gjh-stat-label">Total Riwayat</div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="gjh-card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="card-title mb-0" style="font-size:15px;font-weight:700;color:#0f172a;">
                        @if (auth()->user()->role === 'guru')
                            Riwayat Konfirmasi sebagai Pembimbing
                        @elseif(auth()->user()->role === 'iduka')
                            Riwayat Konfirmasi sebagai IDUKA
                        @else
                            Daftar Riwayat Jurnal
                        @endif
                    </h5>
                    <small style="color:#64748b;">Riwayat lengkap konfirmasi jurnal</small>
                </div>
                <span class="badge bg-primary">
                    {{ $jurnals->count() }} dari {{ $jurnals->total() }} jurnal
                </span>
            </div>

            {{-- Desktop Table --}}
            <div class="gjh-table-wrap">
                <table class="gjh-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Diperbarui</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jurnals as $journal)
                            <tr>
                                <td style="color:#94a3b8;font-weight:600;">
                                    {{ ($jurnals->currentPage() - 1) * $jurnals->perPage() + $loop->iteration }}
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#0f172a;">
                                        {{ \Carbon\Carbon::parse($journal->tgl)->locale('id')->isoFormat('D MMM YYYY') }}
                                    </div>
                                    <small style="color:#64748b;">
                                        {{ \Carbon\Carbon::parse($journal->tgl)->locale('id')->isoFormat('dddd') }}
                                    </small>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#0f172a;">
                                        {{ $journal->user->name ?? 'Tidak diketahui' }}
                                    </div>
                                    <small style="color:#64748b;">Siswa</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary" style="font-variant-numeric:tabular-nums;">
                                        {{ $journal->jam_mulai }} - {{ $journal->jam_selesai }}
                                    </span>
                                </td>
                                <td>
                                    @if ($journal->status === 'rejected')
                                        <span class="gjh-badge gjh-badge-rejected">Ditolak</span>
                                    @elseif ($journal->status === 'approved')
                                        <span class="gjh-badge gjh-badge-approved">Disetujui</span>
                                        @if ($journal->approved_by)
                                            <div style="font-size:11.5px;color:#15803d;margin-top:3px;">
                                                Oleh: {{ $journal->approved_by }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="gjh-badge gjh-badge-pending">Menunggu</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-size:12.5px;font-weight:600;color:#0f172a;">
                                        {{ \Carbon\Carbon::parse($journal->updated_at)->locale('id')->isoFormat('D MMM YYYY') }}
                                    </div>
                                    <small style="color:#64748b;">
                                        {{ \Carbon\Carbon::parse($journal->updated_at)->diffForHumans() }}
                                    </small>
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="showJournalDetail('{{ $journal->id }}')"
                                        data-bs-toggle="modal"
                                        data-bs-target="#journalDetailModal"
                                        data-journal-id="{{ $journal->id }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="gjh-mobile-list">
                @foreach ($jurnals as $journal)
                    <div class="gjh-mobile-item">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div style="min-width:0;">
                                <div style="font-size:14px;font-weight:700;color:#0f172a;">
                                    {{ $journal->user->name ?? 'Tidak diketahui' }}
                                </div>
                                <div style="font-size:12px;color:#64748b;">
                                    {{ \Carbon\Carbon::parse($journal->tgl)->locale('id')->isoFormat('dddd, D MMM YYYY') }}
                                </div>
                            </div>
                            @if ($journal->status === 'rejected')
                                <span class="gjh-badge gjh-badge-rejected">Ditolak</span>
                            @elseif ($journal->status === 'approved')
                                <span class="gjh-badge gjh-badge-approved">Disetujui</span>
                            @else
                                <span class="gjh-badge gjh-badge-pending">Menunggu</span>
                            @endif
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2 pt-2" style="border-top:1px solid #f1f5f9;">
                            <span style="font-size:12px;color:#64748b;font-variant-numeric:tabular-nums;">
                                {{ $journal->jam_mulai }} - {{ $journal->jam_selesai }}
                            </span>
                            <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                onclick="showJournalDetail('{{ $journal->id }}')"
                                data-bs-toggle="modal"
                                data-bs-target="#journalDetailModal">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($jurnals->hasPages())
                <div class="px-3 py-3 px-md-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-3" style="background:#f8fafc;">
                    <div class="text-muted" style="font-size:12.5px;font-variant-numeric:tabular-nums;">
                        Menampilkan <strong style="color:#0f172a;">{{ $jurnals->firstItem() }}</strong> -
                        <strong style="color:#0f172a;">{{ $jurnals->lastItem() }}</strong> dari
                        <strong style="color:#0f172a;">{{ $jurnals->total() }}</strong> hasil
                    </div>
                    <div>
                        {{ $jurnals->onEachSide(1)->links('components.pagination-compact') }}
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Modal Detail Jurnal -->
    <div class="modal fade" id="journalDetailModal" tabindex="-1" aria-labelledby="journalDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width:780px;">
            <div class="modal-content" style="border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 20px 44px -12px rgba(15,23,42,0.18);">
                <div class="modal-header" style="background:#ffffff;border-bottom:1px solid #f1f5f9;padding:16px 20px;">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div style="width:40px;height:40px;border-radius:11px;background:#eff6ff;border:1px solid #dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0;" aria-hidden="true">
                            <x-guru-icon-3d name="jurnal" size="24" />
                        </div>
                        <div class="min-w-0">
                            <h5 class="modal-title mb-0" id="journalDetailModalLabel" style="font-size:15.5px;font-weight:700;color:#0f172a;">
                                Detail Jurnal
                            </h5>
                            <p class="mb-0 text-muted" style="font-size:12px;">Informasi kegiatan harian dan status validasi</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding:18px 20px;background:#ffffff;">
                    <div id="journalDetailContent">
                        <div class="d-flex justify-content-center align-items-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background:#f8fafc;border-top:1px solid #f1f5f9;padding:12px 20px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Foto Dokumentasi -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border:1px solid #e2e8f0;border-radius:16px;">
                <div class="modal-header" style="background:#f8fafc;border-bottom:1px solid #f1f5f9;padding:14px 18px;">
                    <h5 class="modal-title mb-0" style="font-size:15px;font-weight:700;color:#0f172a;">Dokumentasi Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-3">
                    <img id="modalImage" src="" alt="Dokumentasi Kegiatan" class="img-fluid rounded" style="max-height:75vh;object-fit:contain;">
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showImageModal(src) {
        var modalImage = document.getElementById('modalImage');
        var imageModalEl = document.getElementById('imageModal');
        if (!modalImage || !imageModalEl) return;
        modalImage.src = src;
        bootstrap.Modal.getOrCreateInstance(imageModalEl).show();
    }

    function showJournalDetail(id) {
        document.getElementById('journalDetailContent').innerHTML = `
            <div class="d-flex justify-content-center align-items-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;

        fetch(`/approval/${id}/detail`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('journalDetailContent').innerHTML = data.data;
                } else {
                    throw new Error(data.message || 'Gagal memuat detail jurnal');
                }
            })
            .catch(error => {
                document.getElementById('journalDetailContent').innerHTML = `
                    <div class="alert alert-danger m-2" role="alert">
                        <strong>Terjadi Kesalahan:</strong> ${error.message}
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="showJournalDetail('${id}')">
                                Coba Lagi
                            </button>
                        </div>
                    </div>
                `;
            });
    }
</script>
@endpush
@endsection
