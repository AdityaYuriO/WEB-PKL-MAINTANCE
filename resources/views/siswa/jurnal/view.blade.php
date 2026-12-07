<style>
.jrn-detail-view {
    color: #0f172a;
    font-size: 13.5px;
}
.jrn-detail-status-banner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background-color: #f8fafc;
    margin-bottom: 16px;
}
.jrn-detail-status-banner.is-approved {
    background-color: #f0fdf4;
    border-color: #bbf7d0;
}
.jrn-detail-status-banner.is-rejected {
    background-color: #fef2f2;
    border-color: #fecaca;
}
.jrn-detail-status-banner.is-pending {
    background-color: #fffbeb;
    border-color: #fde68a;
}
.jrn-detail-status-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.jrn-detail-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid;
    white-space: nowrap;
}
.jrn-detail-badge.is-approved {
    background-color: #dcfce7;
    border-color: #86efac;
    color: #15803d;
}
.jrn-detail-badge.is-rejected {
    background-color: #fee2e2;
    border-color: #fca5a5;
    color: #b91c1c;
}
.jrn-detail-badge.is-pending {
    background-color: #fef3c7;
    border-color: #fcd34d;
    color: #b45309;
}
.jrn-detail-meta-note {
    font-size: 12px;
    font-weight: 500;
    color: #475569;
    margin: 0;
}
.jrn-detail-reason {
    margin: 0 0 16px;
    padding: 12px 14px;
    border-radius: 10px;
    background-color: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    font-size: 13px;
    display: flex;
    align-items: flex-start;
    gap: 9px;
    line-height: 1.5;
}
.jrn-detail-reason svg {
    flex-shrink: 0;
    margin-top: 2px;
}
.jrn-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}
.jrn-detail-tile {
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    padding: 11px 13px;
    min-width: 0;
}
.jrn-detail-label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    margin-bottom: 4px;
}
.jrn-detail-label svg {
    color: #2563eb;
    flex-shrink: 0;
}
.jrn-detail-val {
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
    overflow-wrap: break-word;
}
.jrn-detail-section {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 15px;
    margin-bottom: 14px;
}
.jrn-detail-section-title {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    margin: 0 0 8px;
}
.jrn-detail-section-title svg {
    color: #2563eb;
    flex-shrink: 0;
}
.jrn-detail-uraian {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.65;
    color: #1e293b;
    overflow-wrap: break-word;
    word-break: normal;
}
.jrn-detail-bool-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 14px;
}
.jrn-detail-bool-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 11px 13px;
    border-radius: 11px;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
}
.jrn-detail-bool-name {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    min-width: 0;
}
.jrn-detail-bool-pill {
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 9999px;
    border: 1px solid;
    flex-shrink: 0;
}
.jrn-detail-bool-pill.is-yes {
    background-color: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
.jrn-detail-bool-pill.is-no {
    background-color: #f1f5f9;
    border-color: #cbd5e1;
    color: #475569;
}
.jrn-detail-photo-wrap {
    text-align: center;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px;
}
.jrn-detail-photo {
    max-height: 240px;
    width: auto;
    max-width: 100%;
    border-radius: 8px;
    cursor: zoom-in;
    object-fit: cover;
    display: inline-block;
}
.jrn-detail-photo-hint {
    margin: 7px 0 0;
    font-size: 11.5px;
    color: #64748b;
}
@media (max-width: 575.98px) {
    .jrn-detail-grid,
    .jrn-detail-bool-row {
        grid-template-columns: 1fr;
    }
}
</style>

@php
    $statusClass = match ($jurnal->status) {
        'approved' => 'is-approved',
        'rejected' => 'is-rejected',
        default    => 'is-pending',
    };
    $startTs = $jurnal->jam_mulai ? strtotime($jurnal->jam_mulai) : false;
    $endTs   = $jurnal->jam_selesai ? strtotime($jurnal->jam_selesai) : false;
    $jamDisplay = ($startTs !== false ? date('H:i', $startTs) : $jurnal->jam_mulai)
        . ' - '
        . ($endTs !== false ? date('H:i', $endTs) : $jurnal->jam_selesai);
@endphp

<div class="jrn-detail-view">
    <div class="jrn-detail-status-banner {{ $statusClass }}">
        <div class="jrn-detail-status-left">
            @if ($jurnal->status === 'rejected')
                <span class="jrn-detail-badge is-rejected">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                    Ditolak
                </span>
            @elseif ($jurnal->status === 'approved')
                <span class="jrn-detail-badge is-approved">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/></svg>
                    Disetujui
                </span>
            @else
                <span class="jrn-detail-badge is-pending">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Menunggu Persetujuan
                </span>
            @endif
        </div>

        @if ($jurnal->status === 'approved' && $jurnal->approved_by)
            <p class="jrn-detail-meta-note">
                Disetujui oleh: <strong>{{ $jurnal->approved_by }}</strong>
                @if ($jurnal->approved_pembimbing_at)
                    · Pembimbing {{ $jurnal->approved_pembimbing_at->locale('id')->isoFormat('D MMM Y') }}
                @endif
                @if ($jurnal->approved_iduka_at)
                    · IDUKA {{ $jurnal->approved_iduka_at->locale('id')->isoFormat('D MMM Y') }}
                @endif
            </p>
        @elseif ($jurnal->created_at)
            <p class="jrn-detail-meta-note">Diisi {{ $jurnal->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</p>
        @endif
    </div>

    @if ($jurnal->status === 'rejected' && $jurnal->rejected_reason)
        <div class="jrn-detail-reason">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <div>
                <strong>Catatan Penolakan:</strong><br>
                {{ $jurnal->rejected_reason }}
            </div>
        </div>
    @endif

    <div class="jrn-detail-grid">
        <div class="jrn-detail-tile">
            <div class="jrn-detail-label">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                Tanggal Kegiatan
            </div>
            <p class="jrn-detail-val">
                {{ \Carbon\Carbon::parse($jurnal->tgl)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
            </p>
        </div>

        <div class="jrn-detail-tile">
            <div class="jrn-detail-label">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Waktu Pelaksanaan
            </div>
            <p class="jrn-detail-val" style="font-variant-numeric: tabular-nums;">
                {{ $jamDisplay }}
            </p>
        </div>
    </div>

    <div class="jrn-detail-section">
        <h6 class="jrn-detail-section-title">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
            Uraian Kegiatan
        </h6>
        <p class="jrn-detail-uraian">{!! nl2br(e($jurnal->uraian)) !!}</p>
    </div>

    <div class="jrn-detail-bool-row">
        <div class="jrn-detail-bool-card">
            <div class="jrn-detail-bool-name">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                <span>Pengetahuan Baru</span>
            </div>
            <span class="jrn-detail-bool-pill {{ $jurnal->is_pengetahuan_baru ? 'is-yes' : 'is-no' }}">
                {{ $jurnal->is_pengetahuan_baru ? 'Ya' : 'Tidak' }}
            </span>
        </div>

        <div class="jrn-detail-bool-card">
            <div class="jrn-detail-bool-name">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                <span>Dalam Mapel Sekolah</span>
            </div>
            <span class="jrn-detail-bool-pill {{ $jurnal->is_dalam_mapel ? 'is-yes' : 'is-no' }}">
                {{ $jurnal->is_dalam_mapel ? 'Ya' : 'Tidak' }}
            </span>
        </div>
    </div>

    @if ($jurnal->foto)
        <div class="jrn-detail-section mb-0">
            <h6 class="jrn-detail-section-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                Dokumentasi Kegiatan
            </h6>
            <div class="jrn-detail-photo-wrap">
                <img src="{{ asset($jurnal->foto) }}" alt="Dokumentasi kegiatan"
                     class="jrn-detail-photo"
                     onclick="showImageModal('{{ asset($jurnal->foto) }}')">
                <p class="jrn-detail-photo-hint">Klik gambar untuk memperbesar</p>
            </div>
        </div>
    @endif
</div>
