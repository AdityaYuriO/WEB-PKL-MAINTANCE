@extends('layout.main')

@section('content')
<style>
#penilaianPage {
    --pn-bg: #ffffff;
    --pn-surface: #f8fafc;
    --pn-border: #e2e8f0;
    --pn-border-strong: #cbd5e1;
    --pn-text: #0f172a;
    --pn-body: #334155;
    --pn-muted: #64748b;
    --pn-primary: #2563eb;
    --pn-primary-hover: #1d4ed8;
    --pn-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 1120px;
    margin-left: auto;
    margin-right: auto;
    overflow-x: clip;
}

/* ---- Alerts ---- */
#penilaianPage .pn-alert {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px 15px;
    border-radius: 12px;
    border: 1px solid;
    margin-bottom: 16px;
    font-size: 13.5px;
    transition: opacity 0.2s ease;
}
#penilaianPage .pn-alert-success {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
#penilaianPage .pn-alert-error {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}
#penilaianPage .pn-alert-body {
    flex: 1 1 auto;
    min-width: 0;
}
#penilaianPage .pn-alert-close {
    background: transparent;
    border: none;
    color: inherit;
    opacity: 0.65;
    font-size: 18px;
    line-height: 1;
    padding: 2px 6px;
    cursor: pointer;
}
#penilaianPage .pn-alert-close:hover {
    opacity: 1;
}

/* ---- Header ---- */
#penilaianPage .pn-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 16px 20px;
    margin-bottom: 16px;
    background: var(--pn-bg);
    border: 1px solid var(--pn-border);
    border-radius: 12px;
    box-shadow: var(--pn-shadow);
}
#penilaianPage .pn-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#penilaianPage .pn-icon-box {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#penilaianPage .pn-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--pn-text);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
}
#penilaianPage .pn-sub {
    font-size: 13px;
    color: var(--pn-muted);
    margin: 2px 0 0;
}
#penilaianPage .pn-header-meta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 9999px;
    background: var(--pn-surface);
    border: 1px solid var(--pn-border);
    color: var(--pn-body);
    font-size: 12px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
}

/* ---- Shadcn Surface Card ---- */
#penilaianPage .pn-card {
    background: var(--pn-bg);
    border: 1px solid var(--pn-border);
    border-radius: 12px;
    box-shadow: var(--pn-shadow);
    margin-bottom: 16px;
    overflow: hidden;
}
#penilaianPage .pn-card-header {
    padding: 14px 20px;
    border-bottom: 1px solid var(--pn-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#penilaianPage .pn-card-title {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--pn-text);
    margin: 0;
    line-height: 1.3;
}
#penilaianPage .pn-card-desc {
    font-size: 12.5px;
    color: var(--pn-muted);
    margin: 2px 0 0;
}
#penilaianPage .pn-card-body {
    padding: 18px 20px;
}
#penilaianPage .pn-card-footer {
    padding: 14px 20px;
    background: var(--pn-surface);
    border-top: 1px solid var(--pn-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

/* ---- Form Controls (Shadcn Style) ---- */
#penilaianPage .pn-label {
    display: block;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--pn-text);
    margin-bottom: 6px;
}
#penilaianPage .pn-label-opt {
    color: var(--pn-muted);
    font-weight: 400;
    margin-left: 3px;
}
#penilaianPage .pn-input,
#penilaianPage .pn-select {
    width: 100%;
    height: 38px;
    padding: 0 11px;
    border: 1px solid var(--pn-border-strong);
    border-radius: 8px;
    background-color: #ffffff;
    font-size: 13.5px;
    color: var(--pn-text);
    line-height: 1.4;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#penilaianPage .pn-select {
    padding-right: 30px;
    cursor: pointer;
}
#penilaianPage .pn-input::placeholder {
    color: #94a3b8;
}
#penilaianPage .pn-input:focus,
#penilaianPage .pn-select:focus {
    outline: none;
    border-color: var(--pn-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#penilaianPage .pn-input[type="number"] {
    font-variant-numeric: tabular-nums;
}

/* ---- Selected Student Grid & Read-only Pill ---- */
#penilaianPage .pn-student-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
    gap: 14px;
    align-items: end;
}
#penilaianPage .pn-student-summary {
    display: flex;
    align-items: center;
    gap: 11px;
    min-height: 38px;
    padding: 7px 12px;
    border-radius: 8px;
    background: var(--pn-surface);
    border: 1px solid var(--pn-border);
}
#penilaianPage .pn-avatar {
    width: 32px;
    height: 32px;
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
#penilaianPage .pn-student-name {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--pn-text);
    line-height: 1.3;
    word-break: break-word;
}
#penilaianPage .pn-student-status {
    font-size: 11.5px;
    color: #1d4ed8;
    font-weight: 500;
}

/* ---- Toolbar Helper in TP Card ---- */
#penilaianPage .pn-tp-toolbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#penilaianPage .pn-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 11.5px;
    font-weight: 600;
    border: 1px solid;
    white-space: nowrap;
}
#penilaianPage .pn-badge-blue {
    background: #eff6ff;
    border-color: #dbeafe;
    color: #1d4ed8;
}
#penilaianPage .pn-badge-green {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
#penilaianPage .pn-badge-amber {
    background: #fffbeb;
    border-color: #fde68a;
    color: #b45309;
}
#penilaianPage .pn-bulk-select {
    height: 32px;
    padding: 0 26px 0 10px;
    border: 1px solid var(--pn-border-strong);
    border-radius: 7px;
    background: #ffffff;
    font-size: 12px;
    font-weight: 500;
    color: var(--pn-body);
    cursor: pointer;
}
#penilaianPage .pn-bulk-select:focus {
    outline: none;
    border-color: var(--pn-primary);
}

/* ---- Grouped Tujuan Pembelajaran & Indikator Section ---- */
#penilaianPage .pn-tp-section {
    border-bottom: 1px solid var(--pn-border);
    padding: 18px 20px;
}
#penilaianPage .pn-tp-section:last-child {
    border-bottom: none;
}
#penilaianPage .pn-tp-head {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 14px;
}
#penilaianPage .pn-tp-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 26px;
    height: 26px;
    padding: 0 6px;
    border-radius: 6px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    flex-shrink: 0;
}
#penilaianPage .pn-tp-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--pn-text);
    line-height: 1.45;
    margin: 2px 0 0;
}
#penilaianPage .pn-tp-fields {
    display: grid;
    grid-template-columns: 210px 130px minmax(0, 1fr);
    gap: 12px;
    margin-bottom: 14px;
}

/* ---- Indikator List inside TP ---- */
#penilaianPage .pn-ind-box {
    border: 1px solid var(--pn-border);
    border-radius: 10px;
    background: var(--pn-surface);
    overflow: hidden;
}
#penilaianPage .pn-ind-box-head {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 170px;
    gap: 12px;
    padding: 8px 14px;
    border-bottom: 1px solid var(--pn-border);
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--pn-muted);
}
#penilaianPage .pn-ind-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 170px;
    gap: 12px;
    align-items: center;
    padding: 10px 14px;
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
}
#penilaianPage .pn-ind-row:last-child {
    border-bottom: none;
}
#penilaianPage .pn-ind-label-wrap {
    display: flex;
    align-items: baseline;
    gap: 8px;
    min-width: 0;
}
#penilaianPage .pn-ind-code {
    font-size: 12px;
    font-weight: 600;
    color: var(--pn-muted);
    font-variant-numeric: tabular-nums;
    flex-shrink: 0;
}
#penilaianPage .pn-ind-text {
    font-size: 13px;
    color: var(--pn-body);
    line-height: 1.45;
}
#penilaianPage .pn-ind-mobile-lbl {
    display: none;
    font-size: 11.5px;
    font-weight: 500;
    color: var(--pn-muted);
    margin-bottom: 4px;
}
#penilaianPage .pn-ind-control .pn-select {
    height: 34px;
    font-size: 13px;
}

/* ---- Buttons ---- */
#penilaianPage .pn-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 18px;
    border-radius: 8px;
    background: var(--pn-primary);
    border: 1px solid var(--pn-primary);
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#penilaianPage .pn-btn-primary:hover:not(:disabled) {
    background: var(--pn-primary-hover);
    border-color: var(--pn-primary-hover);
}
#penilaianPage .pn-btn-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

/* ---- Loading & Empty States ---- */
#penilaianPage .pn-state-box {
    padding: 40px 20px;
    text-align: center;
    color: var(--pn-muted);
    font-size: 13.5px;
}
#penilaianPage .pn-spinner {
    width: 30px;
    height: 30px;
    border: 2.5px solid #e2e8f0;
    border-top-color: var(--pn-primary);
    border-radius: 50%;
    margin: 0 auto 10px;
    animation: pnSpin 0.75s linear infinite;
}
@keyframes pnSpin {
    to { transform: rotate(360deg); }
}

/* ---- Draft Penilaian: Desktop Table & Mobile Cards ---- */
#penilaianPage .pn-draft-desktop {
    display: none;
}
#penilaianPage .pn-draft-table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#penilaianPage .pn-draft-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    margin: 0;
}
#penilaianPage .pn-draft-table thead th {
    background: var(--pn-surface);
    color: var(--pn-muted);
    font-size: 11.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 11px 16px;
    border-bottom: 1px solid var(--pn-border);
    white-space: nowrap;
}
#penilaianPage .pn-draft-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    color: var(--pn-body);
    vertical-align: middle;
}
#penilaianPage .pn-draft-table tbody tr:last-child td {
    border-bottom: none;
}
#penilaianPage .pn-draft-avg {
    font-size: 12px;
    color: var(--pn-muted);
    margin-top: 4px;
    font-variant-numeric: tabular-nums;
}
#penilaianPage .pn-draft-mobile {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 14px;
}
#penilaianPage .pn-draft-card {
    border: 1px solid var(--pn-border);
    border-radius: 10px;
    padding: 12px 13px;
    background: #ffffff;
}
#penilaianPage .pn-draft-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
}
#penilaianPage .pn-draft-party {
    background: var(--pn-surface);
    border: 1px solid var(--pn-border);
    border-radius: 8px;
    padding: 8px 10px;
}
#penilaianPage .pn-draft-party-lbl {
    font-size: 11px;
    font-weight: 600;
    color: var(--pn-muted);
    margin-bottom: 5px;
}

/* ---- Toast Container ---- */
.pn-toast-wrap {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1080;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.pn-toast-item {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px 15px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    min-width: 240px;
    max-width: calc(100vw - 28px);
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.16);
    color: #ffffff;
    transition: opacity 0.25s ease;
}
.pn-toast-success { background: #16a34a; }
.pn-toast-error   { background: #dc2626; }

/* ---- Responsive Breakpoints ---- */
@media (min-width: 768px) {
    #penilaianPage .pn-draft-desktop {
        display: block;
    }
    #penilaianPage .pn-draft-mobile {
        display: none;
    }
}

@media (max-width: 991.98px) {
    #penilaianPage .pn-tp-fields {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    #penilaianPage .pn-tp-field-desc {
        grid-column: 1 / -1;
    }
}

@media (max-width: 767.98px) {
    #penilaianPage .pn-header {
        padding: 14px 16px;
    }
    #penilaianPage .pn-card-header,
    #penilaianPage .pn-card-body,
    #penilaianPage .pn-card-footer {
        padding: 14px 15px;
    }
    #penilaianPage .pn-student-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    #penilaianPage .pn-tp-section {
        padding: 15px;
    }
    #penilaianPage .pn-tp-fields {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    #penilaianPage .pn-ind-box-head {
        display: none;
    }
    #penilaianPage .pn-ind-row {
        grid-template-columns: 1fr;
        gap: 8px;
        padding: 11px 12px;
    }
    #penilaianPage .pn-ind-mobile-lbl {
        display: block;
    }
    #penilaianPage .pn-card-footer {
        flex-direction: column;
        align-items: stretch;
    }
    #penilaianPage .pn-btn-primary {
        width: 100%;
    }
    #penilaianPage .pn-bulk-select {
        width: 100%;
    }
    #penilaianPage .pn-tp-toolbar-right {
        width: 100%;
        justify-content: space-between;
    }
}

@media (max-width: 1199.98px) {
    #penilaianPage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
    .pn-toast-wrap {
        top: 76px;
        right: 14px;
    }
}
</style>

<div id="penilaianPage" class="container-xxl flex-grow-1 container-p-y">

    {{-- ===== ALERTS ===== --}}
    @if(session('success'))
    <div class="pn-alert pn-alert-success" id="alertSuccess" role="alert">
        <i class="bi bi-check-circle-fill" style="font-size:16px;flex-shrink:0;" aria-hidden="true"></i>
        <div class="pn-alert-body"><strong>Berhasil!</strong> {{ session('success') }}</div>
        <button type="button" class="pn-alert-close" onclick="closeAlert('alertSuccess')" aria-label="Tutup">&times;</button>
    </div>
    @endif

    @if(session('error'))
    <div class="pn-alert pn-alert-error" id="alertError" role="alert">
        <i class="bi bi-exclamation-circle-fill" style="font-size:16px;flex-shrink:0;" aria-hidden="true"></i>
        <div class="pn-alert-body"><strong>Gagal!</strong> {{ session('error') }}</div>
        <button type="button" class="pn-alert-close" onclick="closeAlert('alertError')" aria-label="Tutup">&times;</button>
    </div>
    @endif

    @if($errors->any())
    <div class="pn-alert pn-alert-error" id="alertValidation" role="alert">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:16px;flex-shrink:0;" aria-hidden="true"></i>
        <div class="pn-alert-body">
            <strong>Periksa isian form:</strong> {{ $errors->first() }}
        </div>
        <button type="button" class="pn-alert-close" onclick="closeAlert('alertValidation')" aria-label="Tutup">&times;</button>
    </div>
    @endif

    {{-- ===== PAGE HEADER ===== --}}
    <div class="pn-header">
        <div class="pn-header-left">
            <div class="pn-icon-box" aria-hidden="true">
                <x-guru-icon-3d name="penilaian" size="26" />
            </div>
            <div style="min-width:0;">
                <h4 class="pn-title">Input Penilaian Siswa</h4>
                <p class="pn-sub">Penilaian capaian tujuan pembelajaran dan ketercapaian indikator PKL</p>
            </div>
        </div>
        <span class="pn-header-meta">
            <span>{{ $siswa->count() }} Siswa Siap Dinilai</span>
        </span>
    </div>

    <form action="{{ route('penilaian.store') }}" method="POST" id="formPenilaian">
        @csrf

        {{-- ===== SECTION 1: PILIH SISWA ===== --}}
        <div class="pn-card">
            <div class="pn-card-header">
                <div>
                    <h5 class="pn-card-title">Peserta PKL</h5>
                    <p class="pn-card-desc">Pilih siswa untuk memuat aspek tujuan pembelajaran dan indikatornya</p>
                </div>
            </div>
            <div class="pn-card-body">
                <div class="pn-student-grid">
                    <div>
                        <label for="siswaSelect" class="pn-label">Nama Siswa</label>
                        <select name="user_id" id="siswaSelect" class="pn-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswa as $s)
                                <option value="{{ $s->id }}" {{ (string) old('user_id') === (string) $s->id ? 'selected' : '' }}>
                                    {{ $s->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="siswaInfoBox" style="display:none;">
                        <span class="pn-label">Peserta Terpilih</span>
                        <div class="pn-student-summary">
                            <span class="pn-avatar" id="siswaAvatar">S</span>
                            <div style="min-width:0;">
                                <div class="pn-student-name" id="siswaName">-</div>
                                <div class="pn-student-status">Aktif pada form penilaian</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== LOADING STATE ===== --}}
        <div id="loadingSpinner" class="pn-card pn-state-box" style="display:none;">
            <div class="pn-spinner" role="status" aria-hidden="true"></div>
            <div>Memuat daftar tujuan pembelajaran dan indikator...</div>
        </div>

        {{-- ===== SECTION 2: ASPEK & INDIKATOR PENILAIAN ===== --}}
        <div id="tabelIndikator" style="display:none;">
            <div class="pn-card">
                <div class="pn-card-header">
                    <div>
                        <h5 class="pn-card-title">Aspek &amp; Indikator Penilaian</h5>
                        <p class="pn-card-desc">Tentukan penilai, skor (0–100), catatan opsional, dan status ketercapaian indikator</p>
                    </div>
                    <div class="pn-tp-toolbar-right">
                        <select id="bulkJenisSelect" class="pn-bulk-select" aria-label="Terapkan jenis penilai untuk semua aspek">
                            <option value="">Terapkan penilai semua...</option>
                            <option value="guru_pembimbing">Semua: Guru Pembimbing</option>
                            <option value="instruktur_iduka">Semua: Instruktur IDUKA</option>
                        </select>
                        <span class="pn-badge pn-badge-blue" id="badgeJumlah">0 Indikator</span>
                    </div>
                </div>

                <div id="tabelIndikatorBody"></div>

                <div class="pn-card-footer" id="indikatorFooter">
                    <span class="text-muted" style="font-size:12.5px;">
                        Pastikan seluruh kolom penilai, skor, dan ketercapaian sudah terisi sebelum menyimpan.
                    </span>
                    <button type="submit" class="pn-btn-primary" id="btnSubmit">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Penilaian</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- ===== SECTION 3: DRAFT PENILAIAN ===== --}}
    @if(isset($draftData) && count($draftData) > 0)
    <div class="pn-card">
        <div class="pn-card-header">
            <div>
                <h5 class="pn-card-title">Menunggu Penilaian Pihak Lain</h5>
                <p class="pn-card-desc">Siswa yang baru selesai dinilai oleh salah satu pihak (guru atau instruktur IDUKA)</p>
            </div>
            <span class="pn-badge pn-badge-amber">{{ count($draftData) }} Siswa</span>
        </div>

        {{-- Desktop Table (>= 768px) --}}
        <div class="pn-draft-desktop">
            <div class="pn-draft-table-scroll">
                <table class="pn-draft-table">
                    <thead>
                        <tr>
                            <th style="width:56px;" class="text-center">#</th>
                            <th>Nama Siswa</th>
                            <th>Guru Pembimbing</th>
                            <th>Instruktur IDUKA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($draftData as $idx => $draft)
                        @php
                            $draftName = $draft['siswa']->name ?? 'Siswa';
                            $draftInit = strtoupper(mb_substr(trim($draftName), 0, 1)) ?: 'S';
                        @endphp
                        <tr>
                            <td class="text-center" style="color:#64748b;font-weight:600;">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="pn-avatar">{{ $draftInit }}</span>
                                    <span style="font-weight:600;color:#0f172a;">{{ $draftName }}</span>
                                </div>
                            </td>
                            <td>
                                @if($draft['guru']->count())
                                    <span class="pn-badge pn-badge-green">Sudah Dinilai</span>
                                    <div class="pn-draft-avg">Rata-rata: <strong>{{ round($draft['guru']->avg('nilai'), 1) }}</strong></div>
                                @else
                                    <span class="pn-badge pn-badge-amber">Belum Dinilai</span>
                                @endif
                            </td>
                            <td>
                                @if($draft['iduka']->count())
                                    <span class="pn-badge pn-badge-green">Sudah Dinilai</span>
                                    <div class="pn-draft-avg">Rata-rata: <strong>{{ round($draft['iduka']->avg('nilai'), 1) }}</strong></div>
                                @else
                                    <span class="pn-badge pn-badge-amber">Belum Dinilai</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Card List (< 768px) --}}
        <div class="pn-draft-mobile">
            @foreach($draftData as $idx => $draft)
            @php
                $draftName = $draft['siswa']->name ?? 'Siswa';
                $draftInit = strtoupper(mb_substr(trim($draftName), 0, 1)) ?: 'S';
            @endphp
            <div class="pn-draft-card">
                <div class="d-flex align-items-center gap-2">
                    <span class="pn-avatar">{{ $draftInit }}</span>
                    <div style="min-width:0;">
                        <div style="font-size:13.5px;font-weight:600;color:#0f172a;line-height:1.3;">{{ $draftName }}</div>
                        <div style="font-size:11.5px;color:#64748b;">Draft #{{ $idx + 1 }}</div>
                    </div>
                </div>

                <div class="pn-draft-grid">
                    <div class="pn-draft-party">
                        <div class="pn-draft-party-lbl">Guru Pembimbing</div>
                        @if($draft['guru']->count())
                            <span class="pn-badge pn-badge-green">Sudah Dinilai</span>
                            <div class="pn-draft-avg">Rata-rata: <strong>{{ round($draft['guru']->avg('nilai'), 1) }}</strong></div>
                        @else
                            <span class="pn-badge pn-badge-amber">Belum Dinilai</span>
                        @endif
                    </div>

                    <div class="pn-draft-party">
                        <div class="pn-draft-party-lbl">Instruktur IDUKA</div>
                        @if($draft['iduka']->count())
                            <span class="pn-badge pn-badge-green">Sudah Dinilai</span>
                            <div class="pn-draft-avg">Rata-rata: <strong>{{ round($draft['iduka']->avg('nilai'), 1) }}</strong></div>
                        @else
                            <span class="pn-badge pn-badge-amber">Belum Dinilai</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

<div id="toastContainer" class="pn-toast-wrap" aria-live="polite"></div>

<script>
function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function closeAlert(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 220);
}
setTimeout(() => ['alertSuccess', 'alertError', 'alertValidation'].forEach(id => closeAlert(id)), 5000);

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const icon = type === 'success'
        ? '<i class="bi bi-check-circle-fill" aria-hidden="true"></i>'
        : '<i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>';

    const toast = document.createElement('div');
    toast.className = `pn-toast-item pn-toast-${type}`;
    toast.innerHTML = `${icon}<span>${escapeHtml(message)}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 250);
    }, 4000);
}

@if(session('success')) showToast(@json(session('success')), 'success'); @endif
@if(session('error'))   showToast(@json(session('error')),   'error');   @endif

const PENILAIAN_OLD_INPUT = @json(session()->getOldInput());

function restorePenilaianOldInput() {
    if (!PENILAIAN_OLD_INPUT || typeof PENILAIAN_OLD_INPUT !== 'object') return;
    const jenisMap = PENILAIAN_OLD_INPUT.jenis_penilaian_tp || {};
    const nilaiMap = PENILAIAN_OLD_INPUT.nilai_tp || {};
    const deskMap  = PENILAIAN_OLD_INPUT.deskripsi_tp || {};
    const ketMap   = PENILAIAN_OLD_INPUT.ketercapaian || {};

    Object.keys(jenisMap).forEach(tpId => {
        const el = document.querySelector(`[name="jenis_penilaian_tp[${tpId}]"]`);
        if (el && jenisMap[tpId] !== null) el.value = jenisMap[tpId];
    });
    Object.keys(nilaiMap).forEach(tpId => {
        const el = document.querySelector(`[name="nilai_tp[${tpId}]"]`);
        if (el && nilaiMap[tpId] !== null) el.value = nilaiMap[tpId];
    });
    Object.keys(deskMap).forEach(tpId => {
        const el = document.querySelector(`[name="deskripsi_tp[${tpId}]"]`);
        if (el && deskMap[tpId] !== null) el.value = deskMap[tpId];
    });
    Object.keys(ketMap).forEach(indId => {
        const el = document.querySelector(`[name="ketercapaian[${indId}]"]`);
        if (el && ketMap[indId] !== null) el.value = ketMap[indId];
    });
}

function loadSiswaIndikator(siswaId, siswaName) {
    const tabelIndikator = document.getElementById('tabelIndikator');
    const tabelBody      = document.getElementById('tabelIndikatorBody');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const siswaInfoBox   = document.getElementById('siswaInfoBox');
    const badgeJumlah    = document.getElementById('badgeJumlah');
    const footerEl       = document.getElementById('indikatorFooter');
    const bulkSelect     = document.getElementById('bulkJenisSelect');

    if (!siswaId) {
        tabelIndikator.style.display = 'none';
        siswaInfoBox.style.display   = 'none';
        loadingSpinner.style.display = 'none';
        return;
    }

    document.getElementById('siswaName').textContent   = siswaName;
    document.getElementById('siswaAvatar').textContent = (siswaName.trim().charAt(0) || 'S').toUpperCase();
    siswaInfoBox.style.display = 'block';

    if (bulkSelect) bulkSelect.value = '';
    tabelIndikator.style.display = 'none';
    loadingSpinner.style.display = 'block';
    tabelBody.innerHTML          = '';

    fetch(`/penilaian/get-indikator/${encodeURIComponent(siswaId)}`)
        .then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(tujuanList => {
            loadingSpinner.style.display = 'none';
            tabelBody.innerHTML = '';

            if (!Array.isArray(tujuanList) || !tujuanList.length) {
                badgeJumlah.textContent = '0 Indikator';
                if (bulkSelect) bulkSelect.style.display = 'none';
                if (footerEl) footerEl.style.display = 'none';
                tabelBody.innerHTML = `
                    <div class="pn-state-box">
                        <div style="font-weight:600;color:#0f172a;margin-bottom:4px;">Belum ada indikator penilaian</div>
                        <div>Kompetensi keahlian siswa ini belum memiliki tujuan pembelajaran atau indikator.</div>
                    </div>`;
                tabelIndikator.style.display = 'block';
                return;
            }

            const totalIndikator = tujuanList.reduce((sum, tp) => sum + (tp.indikator_penilaians?.length || 0), 0);
            badgeJumlah.textContent = `${tujuanList.length} Aspek · ${totalIndikator} Indikator`;
            if (bulkSelect) bulkSelect.style.display = '';
            if (footerEl) footerEl.style.display = 'flex';

            let sectionsHtml = '';

            tujuanList.forEach((tp, tpIndex) => {
                const indikators = tp.indikator_penilaians || [];
                const tpNum = tpIndex + 1;

                let indRowsHtml = '';
                if (indikators.length > 0) {
                    indikators.forEach((indikator, iIdx) => {
                        const selectId = `ket_${tp.id}_${indikator.id}`;
                        indRowsHtml += `
                            <div class="pn-ind-row">
                                <div class="pn-ind-label-wrap">
                                    <span class="pn-ind-code">${tpNum}.${iIdx + 1}</span>
                                    <span class="pn-ind-text">${escapeHtml(indikator.indikator)}</span>
                                </div>
                                <div class="pn-ind-control">
                                    <label for="${selectId}" class="pn-ind-mobile-lbl">Ketercapaian</label>
                                    <select id="${selectId}" name="ketercapaian[${indikator.id}]" class="pn-select" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Ya">Ya</option>
                                        <option value="Tidak">Tidak</option>
                                    </select>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    indRowsHtml = `
                        <div class="pn-ind-row" style="grid-template-columns:1fr;">
                            <span class="text-muted" style="font-size:12.5px;">Tidak ada indikator pada aspek ini.</span>
                        </div>
                    `;
                }

                sectionsHtml += `
                    <section class="pn-tp-section">
                        <div class="pn-tp-head">
                            <span class="pn-tp-num">${tpNum}</span>
                            <h6 class="pn-tp-title">${escapeHtml(tp.tujuan_pembelajaran)}</h6>
                        </div>

                        <div class="pn-tp-fields">
                            <div>
                                <label for="jenis_${tp.id}" class="pn-label">Jenis Penilai</label>
                                <select id="jenis_${tp.id}" name="jenis_penilaian_tp[${tp.id}]" class="pn-select js-jenis-tp" required>
                                    <option value="">-- Pilih Penilai --</option>
                                    <option value="guru_pembimbing">Guru Pembimbing</option>
                                    <option value="instruktur_iduka">Instruktur IDUKA</option>
                                </select>
                            </div>
                            <div>
                                <label for="nilai_${tp.id}" class="pn-label">Nilai (0–100)</label>
                                <input id="nilai_${tp.id}" type="number" name="nilai_tp[${tp.id}]"
                                    class="pn-input" min="0" max="100" step="1" placeholder="0–100" required>
                            </div>
                            <div class="pn-tp-field-desc">
                                <label for="desk_${tp.id}" class="pn-label">
                                    Deskripsi<span class="pn-label-opt">(opsional)</span>
                                </label>
                                <input id="desk_${tp.id}" type="text" name="deskripsi_tp[${tp.id}]"
                                    class="pn-input" placeholder="Catatan singkat capaian siswa">
                            </div>
                        </div>

                        <div class="pn-ind-box">
                            <div class="pn-ind-box-head">
                                <span>Indikator Penilaian</span>
                                <span>Ketercapaian</span>
                            </div>
                            ${indRowsHtml}
                        </div>
                    </section>
                `;
            });

            tabelBody.innerHTML = sectionsHtml;
            restorePenilaianOldInput();
            tabelIndikator.style.display = 'block';
        })
        .catch(err => {
            loadingSpinner.style.display = 'none';
            console.error(err);
            showToast('Gagal memuat data indikator. Coba lagi.', 'error');
        });
}

document.addEventListener('DOMContentLoaded', function() {
    const siswaSelect = document.getElementById('siswaSelect');
    const bulkJenis   = document.getElementById('bulkJenisSelect');
    const formEl      = document.getElementById('formPenilaian');

    if (siswaSelect) {
        siswaSelect.addEventListener('change', function() {
            const name = this.options[this.selectedIndex] ? this.options[this.selectedIndex].text : '';
            loadSiswaIndikator(this.value, name);
        });

        if (siswaSelect.value) {
            const name = siswaSelect.options[siswaSelect.selectedIndex] ? siswaSelect.options[siswaSelect.selectedIndex].text : '';
            loadSiswaIndikator(siswaSelect.value, name);
        }
    }

    if (bulkJenis) {
        bulkJenis.addEventListener('change', function() {
            const val = this.value;
            if (!val) return;
            document.querySelectorAll('.js-jenis-tp').forEach(sel => {
                sel.value = val;
            });
        });
    }

    if (formEl) {
        formEl.addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            if (!btn) return;
            btn.disabled = true;
            btn.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <span>Menyimpan...</span>`;
        });
    }
});
</script>
@endsection
