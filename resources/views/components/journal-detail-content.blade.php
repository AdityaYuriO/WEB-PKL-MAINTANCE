@props([
    'journal',
    'photoUrl' => null,
])

@php
    $studentName = $journal->user->name ?? 'Tidak diketahui';
    $studentInitial = strtoupper(mb_substr(trim($studentName), 0, 1)) ?: 'S';
    $tanggalFormatted = \Carbon\Carbon::parse($journal->tgl)->locale('id')->isoFormat('dddd, D MMMM YYYY');
    $waktuText = ($journal->jam_mulai ?? '-') . ' - ' . ($journal->jam_selesai ?? '-');
@endphp

<style>
    .jd-root {
        display: flex;
        flex-direction: column;
        gap: 14px;
        color: #0f172a;
        font-size: 13.5px;
    }
    .jd-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 14px 16px;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .jd-student {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        flex: 1 1 200px;
    }
    .jd-avatar {
        width: 40px;
        height: 40px;
        border-radius: 9999px;
        background-color: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        font-size: 15px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .jd-student-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin: 0 0 2px;
    }
    .jd-student-name {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }
    .jd-status-group {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
    }
    .jd-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 9999px;
        border: 1px solid;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        line-height: 1.25;
    }
    .jd-status-pill svg {
        width: 13.5px;
        height: 13.5px;
        flex-shrink: 0;
    }
    .jd-status-approved { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
    .jd-status-rejected { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
    .jd-status-pending  { background: #fffbeb; border-color: #fde68a; color: #b45309; }
    .jd-status-by {
        font-size: 11.5px;
        font-weight: 500;
        color: #64748b;
    }

    .jd-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        gap: 14px;
        align-items: start;
    }
    .jd-col {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
    }
    .jd-panel {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .jd-panel-title {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin: 0 0 11px;
    }
    .jd-panel-title svg {
        width: 14px;
        height: 14px;
        color: #2563eb;
        flex-shrink: 0;
    }
    .jd-meta-pair {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 13px;
    }
    .jd-meta-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 9px 11px;
        min-width: 0;
    }
    .jd-meta-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .jd-meta-value {
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.35;
        font-variant-numeric: tabular-nums;
        overflow-wrap: break-word;
    }
    .jd-uraian-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 13px;
        font-size: 13.5px;
        line-height: 1.6;
        color: #1e293b;
        overflow-wrap: anywhere;
        word-break: break-word;
        max-height: 220px;
        overflow-y: auto;
    }
    .jd-flags-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 12px;
    }
    .jd-flag-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 11px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
    }
    .jd-flag-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        line-height: 1.3;
    }
    .jd-chip {
        display: inline-flex;
        align-items: center;
        padding: 2px 9px;
        border-radius: 9999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid;
    }
    .jd-chip-yes { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
    .jd-chip-no  { background: #f8fafc; border-color: #e2e8f0; color: #64748b; }

    .jd-reject-box {
        margin-top: 12px;
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 11px 13px;
    }
    .jd-reject-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #b91c1c;
        margin: 0 0 4px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .jd-reject-text {
        font-size: 13px;
        color: #991b1b;
        margin: 0;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .jd-val-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .jd-val-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 11px;
        border-radius: 10px;
        border: 1px solid;
        font-size: 12.5px;
        font-weight: 600;
    }
    .jd-val-row.is-ok   { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
    .jd-val-row.is-no   { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
    .jd-val-row.is-wait { background: #fffbeb; border-color: #fde68a; color: #b45309; }
    .jd-val-left {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }
    .jd-val-left svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .jd-photo-btn {
        width: 100%;
        padding: 0;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        background-color: #f8fafc;
        cursor: zoom-in;
        display: block;
        position: relative;
        transition: border-color 0.15s ease;
    }
    .jd-photo-btn:hover {
        border-color: #2563eb;
    }
    .jd-photo-btn img {
        width: 100%;
        max-height: 190px;
        object-fit: cover;
        display: block;
    }
    .jd-photo-caption {
        padding: 6px 10px;
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
        background-color: #f8fafc;
        border-top: 1px solid #e2e8f0;
        text-align: center;
    }

    .jd-time-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 7px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }
    .jd-time-row:first-of-type { padding-top: 0; }
    .jd-time-row:last-of-type { border-bottom: none; padding-bottom: 0; }
    .jd-time-k { color: #64748b; font-weight: 500; }
    .jd-time-v { color: #0f172a; font-weight: 600; font-variant-numeric: tabular-nums; text-align: right; }

    @media (max-width: 767.98px) {
        .jd-grid {
            grid-template-columns: 1fr;
        }
        .jd-status-group {
            align-items: flex-start;
        }
        .jd-meta-pair,
        .jd-flags-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="jd-root">
    {{-- Top Student & Status Banner --}}
    <div class="jd-summary">
        <div class="jd-student">
            <span class="jd-avatar" aria-hidden="true">{{ $studentInitial }}</span>
            <div style="min-width:0;">
                <p class="jd-student-label">Nama Siswa</p>
                <p class="jd-student-name">{{ $studentName }}</p>
            </div>
        </div>

        <div class="jd-status-group">
            @if ($journal->status == 'rejected')
                <span class="jd-status-pill jd-status-rejected">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                    Ditolak
                </span>
            @elseif ($journal->status == 'approved')
                <span class="jd-status-pill jd-status-approved">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                    Disetujui
                </span>
                <span class="jd-status-by">
                    Oleh:
                    @if ($journal->approved_pembimbing_at)
                        Pembimbing
                    @elseif ($journal->approved_iduka_at)
                        IDUKA
                    @else
                        Pembimbing
                    @endif
                </span>
            @else
                <span class="jd-status-pill jd-status-pending">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Menunggu Persetujuan
                </span>
            @endif
        </div>
    </div>

    <div class="jd-grid">
        {{-- Left Column: Activity Details --}}
        <div class="jd-col">
            <div class="jd-panel">
                <h6 class="jd-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                    <span>Detail Kegiatan</span>
                </h6>

                <div class="jd-meta-pair">
                    <div class="jd-meta-box">
                        <div class="jd-meta-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                            Tanggal Kegiatan
                        </div>
                        <div class="jd-meta-value">{{ $tanggalFormatted }}</div>
                    </div>

                    <div class="jd-meta-box">
                        <div class="jd-meta-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Waktu Kegiatan
                        </div>
                        <div class="jd-meta-value">{{ $waktuText }}</div>
                    </div>
                </div>

                <div class="jd-meta-label" style="margin-bottom:6px;">Uraian Kegiatan</div>
                <div class="jd-uraian-box">{!! nl2br(e($journal->uraian)) !!}</div>

                <div class="jd-flags-grid">
                    <div class="jd-flag-box">
                        <span class="jd-flag-label">Pengetahuan Baru</span>
                        <span class="jd-chip {{ $journal->is_pengetahuan_baru ? 'jd-chip-yes' : 'jd-chip-no' }}">
                            {{ $journal->is_pengetahuan_baru ? 'Ya' : 'Tidak' }}
                        </span>
                    </div>
                    <div class="jd-flag-box">
                        <span class="jd-flag-label">Mapel Sekolah</span>
                        <span class="jd-chip {{ $journal->is_dalam_mapel ? 'jd-chip-yes' : 'jd-chip-no' }}">
                            {{ $journal->is_dalam_mapel ? 'Ya' : 'Tidak' }}
                        </span>
                    </div>
                </div>

                @if ($journal->rejected_reason)
                    <div class="jd-reject-box">
                        <p class="jd-reject-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                            Alasan Penolakan
                        </p>
                        <p class="jd-reject-text">{{ $journal->rejected_reason }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Validation, Photo & Metadata --}}
        <div class="jd-col">
            <div class="jd-panel">
                <h6 class="jd-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                    <span>Detail Validasi</span>
                </h6>

                <div class="jd-val-list">
                    @if ($journal->status == 'approved')
                        @if ($journal->validasi_pembimbing === 'sudah')
                            <div class="jd-val-row is-ok">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                                    Disetujui Pembimbing
                                </span>
                            </div>
                        @endif
                        @if ($journal->validasi_iduka === 'sudah')
                            <div class="jd-val-row is-ok">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                                    Disetujui IDUKA
                                </span>
                            </div>
                        @endif
                    @else
                        @if ($journal->validasi_pembimbing === 'sudah')
                            <div class="jd-val-row is-ok">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                                    Disetujui Pembimbing
                                </span>
                            </div>
                        @elseif ($journal->validasi_pembimbing === 'ditolak')
                            <div class="jd-val-row is-no">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                                    Ditolak Pembimbing
                                </span>
                            </div>
                        @else
                            <div class="jd-val-row is-wait">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Menunggu Pembimbing
                                </span>
                            </div>
                        @endif

                        @if ($journal->validasi_iduka === 'sudah')
                            <div class="jd-val-row is-ok">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                                    Disetujui IDUKA
                                </span>
                            </div>
                        @elseif ($journal->validasi_iduka === 'ditolak')
                            <div class="jd-val-row is-no">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                                    Ditolak IDUKA
                                </span>
                            </div>
                        @else
                            <div class="jd-val-row is-wait">
                                <span class="jd-val-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Menunggu IDUKA
                                </span>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            @if (!empty($photoUrl))
                <div class="jd-panel">
                    <h6 class="jd-panel-title">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        <span>Dokumentasi Kegiatan</span>
                    </h6>
                    <button type="button" class="jd-photo-btn" onclick="showImageModal('{{ $photoUrl }}')" title="Perbesar foto">
                        <img src="{{ $photoUrl }}" alt="Dokumentasi kegiatan">
                        <div class="jd-photo-caption">Klik gambar untuk memperbesar</div>
                    </button>
                </div>
            @endif

            <div class="jd-panel">
                <h6 class="jd-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    <span>Informasi Tambahan</span>
                </h6>
                <div class="jd-time-row">
                    <span class="jd-time-k">Ditambahkan</span>
                    <span class="jd-time-v">{{ \Carbon\Carbon::parse($journal->created_at)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</span>
                </div>
                @if ($journal->updated_at != $journal->created_at)
                    <div class="jd-time-row">
                        <span class="jd-time-k">Diperbarui</span>
                        <span class="jd-time-v">{{ \Carbon\Carbon::parse($journal->updated_at)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
