@extends('layout.main')

@section('content')
<style>
#rekapAbsensiPage {
    --ra-bg: #ffffff;
    --ra-surface: #f8fafc;
    --ra-border: #e2e8f0;
    --ra-border-strong: #cbd5e1;
    --ra-text: #0f172a;
    --ra-body: #334155;
    --ra-muted: #64748b;
    --ra-primary: #2563eb;
    --ra-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 100%;
    overflow-x: clip;
}

/* ---- Page Header ---- */
#rekapAbsensiPage .ra-header-card {
    background: var(--ra-bg);
    border: 1px solid var(--ra-border);
    border-radius: 12px;
    box-shadow: var(--ra-shadow);
    padding: 16px 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#rekapAbsensiPage .ra-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#rekapAbsensiPage .ra-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#rekapAbsensiPage .ra-title {
    font-size: 16.5px;
    font-weight: 600;
    color: var(--ra-text);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
}
#rekapAbsensiPage .ra-sub {
    font-size: 13px;
    color: var(--ra-muted);
    margin: 2px 0 0;
}

/* ---- Main Card Container ---- */
#rekapAbsensiPage .ra-card {
    background: var(--ra-bg);
    border: 1px solid var(--ra-border);
    border-radius: 12px;
    box-shadow: var(--ra-shadow);
    overflow: hidden;
    width: 100%;
}
#rekapAbsensiPage .ra-filter-section {
    padding: 18px 20px;
    border-bottom: 1px solid var(--ra-border);
    background: var(--ra-bg);
}
#rekapAbsensiPage .ra-filter-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}
#rekapAbsensiPage .ra-filter-title {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ra-text);
    margin: 0;
}

/* ---- Filter Grid ---- */
#rekapAbsensiPage .ra-filter-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    align-items: end;
}
#rekapAbsensiPage .ra-filter-grid.is-guru {
    grid-template-columns: minmax(170px, 1fr) minmax(170px, 1fr) auto;
}
#rekapAbsensiPage .ra-field label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: var(--ra-text);
    margin-bottom: 5px;
}
#rekapAbsensiPage .ra-input {
    width: 100%;
    height: 38px;
    padding: 0 11px;
    border: 1px solid var(--ra-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13.5px;
    color: var(--ra-text);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#rekapAbsensiPage .ra-input:focus {
    outline: none;
    border-color: var(--ra-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}

/* Select2 Shadcn Overrides scoped cleanly to #rekapAbsensiPage */
#rekapAbsensiPage .select2-container {
    width: 100% !important;
}
#rekapAbsensiPage .select2-container--default .select2-selection--single {
    height: 38px !important;
    border: 1px solid var(--ra-border-strong) !important;
    border-radius: 8px !important;
    padding: 4px 10px !important;
    display: flex;
    align-items: center;
    background: #ffffff !important;
}
#rekapAbsensiPage .select2-container--default .select2-selection--single .select2-selection__rendered {
    padding-left: 0 !important;
    padding-right: 22px !important;
    line-height: 28px !important;
    font-size: 13.5px;
    color: var(--ra-text) !important;
}
#rekapAbsensiPage .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
    right: 6px !important;
}
#rekapAbsensiPage .select2-container--default.select2-container--disabled .select2-selection--single {
    background: #f8fafc !important;
    opacity: 0.75;
    cursor: not-allowed;
}

/* ---- Filter Action Buttons ---- */
#rekapAbsensiPage .ra-filter-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#rekapAbsensiPage .ra-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 38px;
    padding: 0 15px;
    border-radius: 8px;
    background: #2563eb;
    border: 1px solid #2563eb;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#rekapAbsensiPage .ra-btn-primary:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
}
#rekapAbsensiPage .ra-btn-export {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 38px;
    padding: 0 14px;
    border-radius: 8px;
    background: #16a34a;
    border: 1px solid #16a34a;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#rekapAbsensiPage .ra-btn-export:hover {
    background: #15803d;
    border-color: #15803d;
}
#rekapAbsensiPage .ra-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 38px;
    padding: 0 12px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid var(--ra-border-strong);
    color: var(--ra-body);
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#rekapAbsensiPage .ra-btn-outline:hover {
    background: var(--ra-surface);
    border-color: #94a3b8;
    color: var(--ra-text);
}

/* ---- Results Section Inside #rekap-table ---- */
#rekapAbsensiPage .ra-meta-bar {
    padding: 13px 20px;
    background: var(--ra-surface);
    border-bottom: 1px solid var(--ra-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#rekapAbsensiPage .ra-meta-items {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px 18px;
    font-size: 12.5px;
    color: var(--ra-body);
}
#rekapAbsensiPage .ra-meta-item strong {
    color: var(--ra-muted);
    font-weight: 500;
    margin-right: 4px;
}
#rekapAbsensiPage .ra-search-wrap {
    position: relative;
    width: 230px;
    max-width: 100%;
}
#rekapAbsensiPage .ra-search-wrap svg {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
}
#rekapAbsensiPage .ra-search-input {
    width: 100%;
    height: 34px;
    padding: 0 10px 0 31px;
    border: 1px solid var(--ra-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13px;
    color: var(--ra-text);
}
#rekapAbsensiPage .ra-search-input:focus {
    outline: none;
    border-color: var(--ra-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
}

/* ---- Summary KPI Strip (Computed from loaded data) ---- */
#rekapAbsensiPage .ra-stats-wrap {
    padding: 14px 20px;
    border-bottom: 1px solid var(--ra-border);
    background: #ffffff;
}
#rekapAbsensiPage .ra-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
}
#rekapAbsensiPage .ra-stat-item {
    border: 1px solid var(--ra-border);
    border-radius: 10px;
    padding: 10px 13px;
    background: var(--ra-surface);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
#rekapAbsensiPage .ra-stat-lbl {
    font-size: 12px;
    font-weight: 500;
    color: var(--ra-muted);
}
#rekapAbsensiPage .ra-stat-val {
    font-size: 17px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    line-height: 1.1;
}
#rekapAbsensiPage .ra-stat-h { color: #15803d; }
#rekapAbsensiPage .ra-stat-s { color: #b45309; }
#rekapAbsensiPage .ra-stat-i { color: #1d4ed8; }
#rekapAbsensiPage .ra-stat-a { color: #dc2626; }

/* ---- Desktop Table (>= 768px) ---- */
#rekapAbsensiPage .ra-desktop-wrap {
    display: none;
}
#rekapAbsensiPage .ra-table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#rekapAbsensiPage .ra-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    margin: 0;
}
#rekapAbsensiPage .ra-table thead th {
    background: var(--ra-surface);
    color: var(--ra-muted);
    font-size: 11.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 11px 14px;
    border-bottom: 1px solid var(--ra-border);
    white-space: nowrap;
}
#rekapAbsensiPage .ra-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.15s ease;
}
#rekapAbsensiPage .ra-table tbody tr:last-child {
    border-bottom: none;
}
#rekapAbsensiPage .ra-table tbody tr:hover {
    background-color: var(--ra-surface);
}
#rekapAbsensiPage .ra-table tbody td {
    padding: 11px 14px;
    color: var(--ra-body);
    vertical-align: middle;
}
#rekapAbsensiPage .ra-avatar {
    width: 30px;
    height: 30px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#rekapAbsensiPage .ra-kelas-chip {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 9999px;
    background: var(--ra-surface);
    border: 1px solid var(--ra-border);
    color: var(--ra-body);
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
}
#rekapAbsensiPage .ra-cnt-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    padding: 3px 8px;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    border: 1px solid;
}
#rekapAbsensiPage .ra-cnt-h { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
#rekapAbsensiPage .ra-cnt-s { background: #fffbeb; border-color: #fde68a; color: #b45309; }
#rekapAbsensiPage .ra-cnt-i { background: #eff6ff; border-color: #dbeafe; color: #1d4ed8; }
#rekapAbsensiPage .ra-cnt-a { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
#rekapAbsensiPage .ra-cnt-zero { background: #f8fafc; border-color: #e2e8f0; color: #94a3b8; font-weight: 600; }

/* ---- Mobile Card List (< 768px) ---- */
#rekapAbsensiPage .ra-mobile-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 13px 14px;
}
#rekapAbsensiPage .ra-mobile-card {
    border: 1px solid var(--ra-border);
    border-radius: 12px;
    padding: 12px 13px;
    background: #ffffff;
}
#rekapAbsensiPage .ra-m-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
}
#rekapAbsensiPage .ra-m-name {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ra-text);
    line-height: 1.3;
    word-break: break-word;
}
#rekapAbsensiPage .ra-m-sub {
    font-size: 11.5px;
    color: var(--ra-muted);
    margin-top: 2px;
}
#rekapAbsensiPage .ra-m-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 6px;
}
#rekapAbsensiPage .ra-m-metric {
    border: 1px solid var(--ra-border);
    border-radius: 8px;
    background: var(--ra-surface);
    padding: 6px 9px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
}
#rekapAbsensiPage .ra-m-lbl {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--ra-muted);
}

/* ---- Pagination Footer & Empty States ---- */
#rekapAbsensiPage .ra-footer {
    padding: 12px 20px;
    background: var(--ra-surface);
    border-top: 1px solid var(--ra-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
#rekapAbsensiPage .ra-footer-info {
    font-size: 12.5px;
    color: var(--ra-muted);
    font-variant-numeric: tabular-nums;
}
#rekapAbsensiPage .ra-pg-list {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
    list-style: none;
    margin: 0;
    padding: 0;
}
#rekapAbsensiPage .ra-pg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border-radius: 7px;
    border: 1px solid var(--ra-border);
    background: #ffffff;
    color: var(--ra-body);
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    font-variant-numeric: tabular-nums;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#rekapAbsensiPage .ra-pg-btn svg {
    width: 14px;
    height: 14px;
    display: block;
}
#rekapAbsensiPage .ra-pg-btn:hover:not(:disabled):not(.is-active) {
    background: var(--ra-surface);
    border-color: var(--ra-border-strong);
    color: var(--ra-text);
}
#rekapAbsensiPage .ra-pg-btn.is-active {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
    cursor: default;
}
#rekapAbsensiPage .ra-pg-btn:disabled {
    background: var(--ra-surface);
    color: #cbd5e1;
    cursor: not-allowed;
}
#rekapAbsensiPage .ra-state-box {
    padding: 42px 20px;
    text-align: center;
    color: var(--ra-muted);
    font-size: 13.5px;
}
#rekapAbsensiPage .ra-spinner {
    width: 30px;
    height: 30px;
    border: 2.5px solid #e2e8f0;
    border-top-color: #2563eb;
    border-radius: 50%;
    margin: 0 auto 10px;
    animation: raSpin 0.75s linear infinite;
}
@keyframes raSpin {
    to { transform: rotate(360deg); }
}

/* ---- Responsive Breakpoints ---- */
@media (min-width: 768px) {
    #rekapAbsensiPage .ra-desktop-wrap {
        display: block;
    }
    #rekapAbsensiPage .ra-mobile-list {
        display: none;
    }
}

@media (max-width: 991.98px) {
    #rekapAbsensiPage .ra-filter-grid,
    #rekapAbsensiPage .ra-filter-grid.is-guru {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    #rekapAbsensiPage .ra-filter-actions-wrap {
        grid-column: 1 / -1;
    }
    #rekapAbsensiPage .ra-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767.98px) {
    #rekapAbsensiPage .ra-header-card {
        padding: 14px 15px;
    }
    #rekapAbsensiPage .ra-filter-section {
        padding: 15px;
    }
    #rekapAbsensiPage .ra-filter-grid,
    #rekapAbsensiPage .ra-filter-grid.is-guru {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    #rekapAbsensiPage .ra-filter-actions {
        width: 100%;
    }
    #rekapAbsensiPage .ra-filter-actions .ra-btn-primary,
    #rekapAbsensiPage .ra-filter-actions .ra-btn-export {
        flex: 1 1 auto;
    }
    #rekapAbsensiPage .ra-meta-bar {
        padding: 12px 14px;
    }
    #rekapAbsensiPage .ra-search-wrap {
        width: 100%;
    }
    #rekapAbsensiPage .ra-stats-wrap {
        padding: 12px 14px;
    }
    #rekapAbsensiPage .ra-footer {
        padding: 12px 14px;
        justify-content: center;
    }
    #rekapAbsensiPage .ra-footer-info {
        width: 100%;
        text-align: center;
    }
    #rekapAbsensiPage .ra-pg-btn {
        min-width: 34px;
        height: 34px;
    }
}

@media (max-width: 1199.98px) {
    #rekapAbsensiPage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>

@php
    $isGuru = auth()->check() && auth()->user()->role === 'guru';
    $isKaprog = auth()->check() && auth()->user()->role === 'kaprog';
@endphp

<div id="rekapAbsensiPage" class="container-xxl flex-grow-1 container-p-y">
    {{-- Page Header --}}
    <div class="ra-header-card">
        <div class="ra-header-left">
            <div class="ra-icon-box" aria-hidden="true">
                <x-guru-icon-3d name="rekap" size="26" />
            </div>
            <div style="min-width:0;">
                <h4 class="ra-title">Rekap Absensi Siswa</h4>
                @if ($isGuru)
                    <p class="ra-sub">Tabel tampil otomatis untuk siswa bimbingan Anda. Gunakan filter untuk mempersempit periode.</p>
                @else
                    <p class="ra-sub">Rekapitulasi kehadiran siswa berdasarkan periode dan kelas</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Unified Filter & Results Card --}}
    <div class="ra-card">
        <div class="ra-filter-section">
            <div class="ra-filter-head">
                <h5 class="ra-filter-title">Filter Rekap &amp; Periode</h5>
            </div>

            <form id="filter-form">
                <div class="ra-filter-grid {{ $isGuru ? 'is-guru' : '' }}">
                    <div class="ra-field">
                        <label for="start_date_input">Tanggal Awal</label>
                        <input type="date" id="start_date_input" name="start_date" class="ra-input"
                            {{ $isGuru ? '' : 'required' }}>
                    </div>

                    <div class="ra-field">
                        <label for="end_date_input">Tanggal Akhir</label>
                        <input type="date" id="end_date_input" name="end_date" class="ra-input"
                            {{ $isGuru ? '' : 'required' }}>
                    </div>

                    @if (!$isGuru)
                        <div class="ra-field" id="jurusan-col" style="{{ $isKaprog ? 'display:none;' : '' }}">
                            <label for="filter-jurusan">Jurusan</label>
                            <select name="konke_id" id="filter-jurusan" class="form-control select2" style="width:100%;">
                                <option value="">Semua Jurusan</option>
                            </select>
                        </div>

                        @if ($isKaprog)
                            <input type="hidden" name="konke_id" value="{{ auth()->user()->konke_id }}">
                        @endif

                        <div class="ra-field">
                            <label for="filter-kelas">Kelas</label>
                            <select name="kelas_id" id="filter-kelas" class="form-control select2" style="width:100%;">
                                <option value="">Semua Kelas</option>
                            </select>
                        </div>

                        <div class="ra-field">
                            <label for="filter-siswa">Siswa</label>
                            <select name="siswa_id" id="filter-siswa" class="form-control select2" style="width:100%;" disabled>
                                <option value="">Semua Siswa</option>
                            </select>
                        </div>
                    @endif

                    <div class="ra-filter-actions-wrap">
                        <div class="ra-filter-actions">
                            <button type="submit" class="ra-btn-primary">
                                <i class="bi bi-funnel" aria-hidden="true"></i>
                                <span>Tampilkan</span>
                            </button>
                            <button type="button" class="ra-btn-export" id="export-perkelas-btn">
                                <i class="bi bi-file-earmark-excel" aria-hidden="true"></i>
                                <span>Export Excel</span>
                            </button>
                            <button type="button" class="ra-btn-outline" id="ra-reset-filter-btn" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                <span>Reset</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Area untuk menampilkan hasil rekap --}}
        <div id="rekap-table">
            @if (!$isGuru)
                <div class="ra-state-box">
                    <div class="d-inline-flex mb-2" aria-hidden="true">
                        <x-guru-icon-3d name="rekap" size="40" />
                    </div>
                    <div style="font-weight:600;color:#0f172a;margin-bottom:3px;">Siap Menampilkan Rekap Absensi</div>
                    <div>Pilih tanggal awal, tanggal akhir, atau filter kelas lalu klik <strong>Tampilkan</strong>.</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const currentRole = "{{ auth()->user()->role ?? '' }}";
const kaprogKonkeId = "{{ auth()->user()->konke_id ?? '' }}";

let raState = {
    rows: [],
    periodText: '',
    jurusanText: '',
    kelasText: '',
    siswaText: '',
    searchQuery: '',
    page: 1,
    perPage: 15
};

function raEscapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function renderTable(responseData) {
    const tableEl = document.getElementById('rekap-table');
    if (!tableEl) return;

    const data = responseData.data || [];
    const extraStudents = responseData.students || [];

    if (data.length === 0 && extraStudents.length === 0) {
        tableEl.innerHTML = `
            <div class="ra-state-box">
                <i class="bi bi-exclamation-circle d-block mb-2" style="font-size:24px;color:#d97706;"></i>
                <div style="font-weight:600;color:#0f172a;margin-bottom:3px;">Tidak ada data ditemukan</div>
                <div>Coba sesuaikan rentang tanggal atau kriteria filter yang dipilih.</div>
            </div>`;
        return;
    }

    let startDate = document.querySelector('input[name="start_date"]')?.value || '';
    let endDate = document.querySelector('input[name="end_date"]')?.value || '';
    if (!startDate && !endDate) {
        startDate = 'Semua';
        endDate = '';
    }
    let periodText = startDate;
    if (endDate) {
        periodText += ' s.d ' + endDate;
    }

    raState.periodText = periodText;
    raState.jurusanText = currentRole === 'guru' ? '' : ($('#filter-jurusan option:selected').text() || '');
    raState.kelasText = currentRole === 'guru' ? '' : ($('#filter-kelas option:selected').text() || '');
    raState.siswaText = currentRole === 'guru' ? '' : ($('#filter-siswa option:selected').text() || '');
    raState.searchQuery = '';
    raState.page = 1;

    const studentsMap = new Map();

    data.forEach(row => {
        const userId = row.user ? row.user.id : 'unknown';

        if (row.counts) {
            studentsMap.set(userId, {
                user: row.user,
                counts: {
                    H: Number(row.counts.H) || 0,
                    S: Number(row.counts.S) || 0,
                    I: Number(row.counts.I) || 0,
                    A: Number(row.counts.A) || 0,
                }
            });
            return;
        }

        if (!studentsMap.has(userId)) {
            studentsMap.set(userId, {
                user: row.user,
                counts: { H: 0, S: 0, I: 0, A: 0 }
            });
        }

        const student = studentsMap.get(userId);
        const status = (row.status ?? '').toLowerCase();
        const statusIzin = (row.jenis_izin ?? '').toLowerCase();

        if (row.jenis_dinas && row.status_dinas === 'disetujui') {
            student.counts.H++;
        } else if (status === 'izin') {
            if (statusIzin.includes('sakit')) {
                student.counts.S++;
            } else {
                student.counts.I++;
            }
        } else if (['tepat_waktu', 'terlambat', 'hadir'].includes(status)) {
            student.counts.H++;
        }
    });

    if (extraStudents && extraStudents.length) {
        extraStudents.forEach(s => {
            const userId = s.id;
            if (!studentsMap.has(userId)) {
                studentsMap.set(userId, {
                    user: s,
                    counts: { H: 0, S: 0, I: 0, A: 0 }
                });
            }
        });
    }

    const normalized = [];
    let no = 1;
    studentsMap.forEach(val => {
        const userName = val.user ? (val.user.name || '-') : '-';
        const userNis = val.user
            ? (val.user.nis ?? (val.user.data_pribadi ? val.user.data_pribadi.nip : '-'))
            : '-';

        let userJurusanOrKelas = '-';
        if (val.user) {
            if (val.user.kelas && val.user.kelas.name_kelas) {
                userJurusanOrKelas = val.user.kelas.name_kelas;
            } else if (val.user.kelas && typeof val.user.kelas === 'string') {
                userJurusanOrKelas = val.user.kelas;
            } else {
                userJurusanOrKelas = val.user.jurusan || '-';
            }
        }

        normalized.push({
            no: no++,
            name: String(userName),
            nis: String(userNis || '-'),
            kelas: String(userJurusanOrKelas || '-'),
            H: val.counts.H,
            S: val.counts.S,
            I: val.counts.I,
            A: val.counts.A
        });
    });

    raState.rows = normalized;
    renderRekapShell();
    renderRekapRows();
}

function renderRekapShell() {
    const tableEl = document.getElementById('rekap-table');
    if (!tableEl) return;

    const totalH = raState.rows.reduce((s, r) => s + r.H, 0);
    const totalS = raState.rows.reduce((s, r) => s + r.S, 0);
    const totalI = raState.rows.reduce((s, r) => s + r.I, 0);
    const totalA = raState.rows.reduce((s, r) => s + r.A, 0);

    let metaHtml = `<span class="ra-meta-item"><strong>Periode:</strong>${raEscapeHtml(raState.periodText)}</span>`;
    metaHtml += `<span class="ra-meta-item"><strong>Total Siswa:</strong>${raState.rows.length}</span>`;
    if (currentRole !== 'guru') {
        metaHtml += `<span class="ra-meta-item"><strong>Jurusan:</strong>${raEscapeHtml(raState.jurusanText)}</span>`;
        metaHtml += `<span class="ra-meta-item"><strong>Kelas:</strong>${raEscapeHtml(raState.kelasText)}</span>`;
        metaHtml += `<span class="ra-meta-item"><strong>Siswa:</strong>${raEscapeHtml(raState.siswaText)}</span>`;
    }

    tableEl.innerHTML = `
        <div class="ra-meta-bar">
            <div class="ra-meta-items">${metaHtml}</div>
            <div class="ra-search-wrap">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="raQuickSearch" class="ra-search-input"
                    placeholder="Cari nama, NIS, atau kelas..." autocomplete="off">
            </div>
        </div>

        <div class="ra-stats-wrap">
            <div class="ra-stats-grid">
                <div class="ra-stat-item">
                    <span class="ra-stat-lbl">Total Hadir (H)</span>
                    <span class="ra-stat-val ra-stat-h">${totalH}</span>
                </div>
                <div class="ra-stat-item">
                    <span class="ra-stat-lbl">Total Sakit (S)</span>
                    <span class="ra-stat-val ra-stat-s">${totalS}</span>
                </div>
                <div class="ra-stat-item">
                    <span class="ra-stat-lbl">Total Izin (I)</span>
                    <span class="ra-stat-val ra-stat-i">${totalI}</span>
                </div>
                <div class="ra-stat-item">
                    <span class="ra-stat-lbl">Total Alpha (A)</span>
                    <span class="ra-stat-val ra-stat-a">${totalA}</span>
                </div>
            </div>
        </div>

        <div class="ra-desktop-wrap" id="raDesktopWrap">
            <div class="ra-table-scroll">
                <table class="ra-table">
                    <thead>
                        <tr>
                            <th style="width:52px;" class="text-center">No</th>
                            <th style="min-width:190px;">Nama Siswa</th>
                            <th class="text-center" style="width:115px;">NIS</th>
                            <th class="text-center" style="width:120px;">Kelas</th>
                            <th class="text-center" style="width:95px;">Hadir (H)</th>
                            <th class="text-center" style="width:95px;">Sakit (S)</th>
                            <th class="text-center" style="width:95px;">Izin (I)</th>
                            <th class="text-center" style="width:95px;">Alpha (A)</th>
                        </tr>
                    </thead>
                    <tbody id="raDesktopBody"></tbody>
                </table>
            </div>
        </div>

        <div class="ra-mobile-list" id="raMobileList"></div>

        <div id="raEmptyFilter" class="ra-state-box" style="display:none;">
            <div style="font-weight:600;color:#0f172a;margin-bottom:3px;">Siswa tidak ditemukan</div>
            <div>Tidak ada siswa yang sesuai dengan kata kunci pencarian.</div>
        </div>

        <div class="ra-footer" id="raFooter">
            <div class="ra-footer-info" id="raFooterInfo"></div>
            <nav aria-label="Navigasi halaman rekap" id="raPaginationNav"></nav>
        </div>
    `;

    const quickInput = document.getElementById('raQuickSearch');
    if (quickInput) {
        quickInput.addEventListener('input', function() {
            raState.searchQuery = this.value.trim().toLowerCase();
            raState.page = 1;
            renderRekapRows();
        });
    }
}

function renderRekapRows() {
    const q = raState.searchQuery;
    const filtered = q
        ? raState.rows.filter(r =>
            r.name.toLowerCase().includes(q) ||
            r.nis.toLowerCase().includes(q) ||
            r.kelas.toLowerCase().includes(q)
        )
        : raState.rows;

    const totalFiltered = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / raState.perPage));
    if (raState.page > totalPages) raState.page = totalPages;

    const startIdx = (raState.page - 1) * raState.perPage;
    const pageRows = filtered.slice(startIdx, startIdx + raState.perPage);

    const desktopWrap = document.getElementById('raDesktopWrap');
    const desktopBody = document.getElementById('raDesktopBody');
    const mobileList = document.getElementById('raMobileList');
    const emptyEl = document.getElementById('raEmptyFilter');
    const footerEl = document.getElementById('raFooter');
    const footerInfo = document.getElementById('raFooterInfo');
    const pgNav = document.getElementById('raPaginationNav');

    if (totalFiltered === 0) {
        if (desktopBody) desktopBody.innerHTML = '';
        if (mobileList) mobileList.innerHTML = '';
        if (desktopWrap) desktopWrap.style.display = 'none';
        if (mobileList) mobileList.style.display = 'none';
        if (emptyEl) emptyEl.style.display = 'block';
        if (footerEl) footerEl.style.display = 'none';
        return;
    }

    if (desktopWrap) desktopWrap.style.display = '';
    if (mobileList) mobileList.style.display = '';
    if (emptyEl) emptyEl.style.display = 'none';
    if (footerEl) footerEl.style.display = 'flex';

    let tableHtml = '';
    let mobileHtml = '';

    pageRows.forEach(item => {
        const initial = (item.name.trim().charAt(0) || 'S').toUpperCase();
        const aClass = item.A > 0 ? 'ra-cnt-a' : 'ra-cnt-zero';

        tableHtml += `
            <tr>
                <td class="text-center text-muted" style="font-weight:600;font-variant-numeric:tabular-nums;">${item.no}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <span class="ra-avatar">${raEscapeHtml(initial)}</span>
                        <span style="font-weight:600;color:#0f172a;">${raEscapeHtml(item.name)}</span>
                    </div>
                </td>
                <td class="text-center" style="font-variant-numeric:tabular-nums;color:#475569;">${raEscapeHtml(item.nis)}</td>
                <td class="text-center"><span class="ra-kelas-chip">${raEscapeHtml(item.kelas)}</span></td>
                <td class="text-center"><span class="ra-cnt-pill ra-cnt-h">${item.H}</span></td>
                <td class="text-center"><span class="ra-cnt-pill ra-cnt-s">${item.S}</span></td>
                <td class="text-center"><span class="ra-cnt-pill ra-cnt-i">${item.I}</span></td>
                <td class="text-center"><span class="ra-cnt-pill ${aClass}">${item.A}</span></td>
            </tr>
        `;

        mobileHtml += `
            <div class="ra-mobile-card">
                <div class="ra-m-top">
                    <div class="d-flex align-items-center gap-2" style="min-width:0;flex:1 1 auto;">
                        <span class="ra-avatar">${raEscapeHtml(initial)}</span>
                        <div style="min-width:0;">
                            <div class="ra-m-name">${raEscapeHtml(item.name)}</div>
                            <div class="ra-m-sub">#${item.no} &middot; NIS ${raEscapeHtml(item.nis)}</div>
                        </div>
                    </div>
                    <span class="ra-kelas-chip">${raEscapeHtml(item.kelas)}</span>
                </div>

                <div class="ra-m-grid">
                    <div class="ra-m-metric">
                        <span class="ra-m-lbl">Hadir (H)</span>
                        <span class="ra-cnt-pill ra-cnt-h">${item.H}</span>
                    </div>
                    <div class="ra-m-metric">
                        <span class="ra-m-lbl">Sakit (S)</span>
                        <span class="ra-cnt-pill ra-cnt-s">${item.S}</span>
                    </div>
                    <div class="ra-m-metric">
                        <span class="ra-m-lbl">Izin (I)</span>
                        <span class="ra-cnt-pill ra-cnt-i">${item.I}</span>
                    </div>
                    <div class="ra-m-metric">
                        <span class="ra-m-lbl">Alpha (A)</span>
                        <span class="ra-cnt-pill ${aClass}">${item.A}</span>
                    </div>
                </div>
            </div>
        `;
    });

    if (desktopBody) desktopBody.innerHTML = tableHtml;
    if (mobileList) mobileList.innerHTML = mobileHtml;

    const firstNum = startIdx + 1;
    const lastNum = startIdx + pageRows.length;
    if (footerInfo) {
        footerInfo.innerHTML = `Menampilkan <strong>${firstNum} – ${lastNum}</strong> dari <strong>${totalFiltered}</strong> siswa`;
    }

    if (pgNav) {
        if (totalPages <= 1) {
            pgNav.innerHTML = '';
        } else {
            let pgHtml = '<ul class="ra-pg-list">';
            pgHtml += `<li>
                <button type="button" class="ra-pg-btn" onclick="goRekapPage(${raState.page - 1})"
                    ${raState.page <= 1 ? 'disabled' : ''} aria-label="Sebelumnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
            </li>`;

            for (let p = 1; p <= totalPages; p++) {
                if (totalPages > 7 && Math.abs(p - raState.page) > 1 && p !== 1 && p !== totalPages) {
                    if (p === 2 || p === totalPages - 1) {
                        pgHtml += '<li><span style="padding:0 4px;color:#94a3b8;font-size:12px;">...</span></li>';
                    }
                    continue;
                }
                pgHtml += `<li>
                    <button type="button" class="ra-pg-btn ${p === raState.page ? 'is-active' : ''}"
                        onclick="goRekapPage(${p})" ${p === raState.page ? 'aria-current="page"' : ''}>${p}</button>
                </li>`;
            }

            pgHtml += `<li>
                <button type="button" class="ra-pg-btn" onclick="goRekapPage(${raState.page + 1})"
                    ${raState.page >= totalPages ? 'disabled' : ''} aria-label="Berikutnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </li>`;
            pgHtml += '</ul>';
            pgNav.innerHTML = pgHtml;
        }
    }
}

function goRekapPage(pageNum) {
    raState.page = pageNum;
    renderRekapRows();
    const card = document.getElementById('rekap-table');
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

function fetchData() {
    let params = '';
    const form = document.getElementById('filter-form');
    if (form) {
        const fd = new FormData(form);
        params = new URLSearchParams(fd).toString();
    }

    if (currentRole === 'kaprog' && kaprogKonkeId) {
        if (params) params += '&';
        params += 'konke_id=' + encodeURIComponent(kaprogKonkeId);
    }

    const tableEl = document.getElementById('rekap-table');
    if (tableEl) {
        tableEl.innerHTML = `
            <div class="ra-state-box">
                <div class="ra-spinner" role="status" aria-hidden="true"></div>
                <div>Memuat data rekap absensi...</div>
            </div>`;
    }

    fetch(`/rekap-absensi/data?${params}`)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                if (tableEl) {
                    tableEl.innerHTML = `<div class="ra-state-box text-danger">${raEscapeHtml(data.error)}</div>`;
                }
            } else {
                renderTable(data);
            }
        }).catch(err => {
            console.error('fetchData error', err);
            if (tableEl) {
                tableEl.innerHTML = `<div class="ra-state-box text-danger">Terjadi kesalahan saat mengambil data.</div>`;
            }
        });
}

function exportPerKelas() {
    let params = '';
    const form = document.getElementById('filter-form');
    if (form) {
        const fd = new FormData(form);
        params = new URLSearchParams(fd).toString();
    }

    if (currentRole === 'kaprog' && kaprogKonkeId) {
        if (params) params += '&';
        params += 'konke_id=' + encodeURIComponent(kaprogKonkeId);
    }

    window.location = `/rekap-absensi/export-perkelas?${params}`;
}

document.addEventListener('DOMContentLoaded', function() {
    $('.select2').select2({
        placeholder: '-- pilih --',
        allowClear: true,
        width: '100%'
    });

    const filterForm = document.getElementById('filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            fetchData();
        });
    }

    const exportBtn = document.getElementById('export-perkelas-btn');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportPerKelas();
        });
    }

    const resetBtn = document.getElementById('ra-reset-filter-btn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            const startEl = document.getElementById('start_date_input');
            const endEl = document.getElementById('end_date_input');
            if (startEl) startEl.value = '';
            if (endEl) endEl.value = '';

            if (currentRole === 'guru') {
                fetchData();
                return;
            }

            if (currentRole !== 'kaprog') {
                $('#filter-jurusan').val('').trigger('change.select2');
            }
            populateSelect('#filter-kelas', [], 'name_kelas', 'Semua Kelas');
            populateSelect('#filter-siswa', [], 'name', 'Semua Siswa');
            $('#filter-siswa').attr('disabled', 'disabled');
            loadFilterOptions(currentRole === 'kaprog' && kaprogKonkeId ? { konke_id: kaprogKonkeId } : {});

            const tableEl = document.getElementById('rekap-table');
            if (tableEl) {
                tableEl.innerHTML = `
                    <div class="ra-state-box">
                        <div style="font-weight:600;color:#0f172a;margin-bottom:3px;">Filter direset</div>
                        <div>Pilih tanggal awal, tanggal akhir, atau filter kelas lalu klik <strong>Tampilkan</strong>.</div>
                    </div>`;
            }
        });
    }

    if (currentRole === 'guru') {
        fetchData();
    } else if (currentRole === 'kaprog') {
        if (kaprogKonkeId) {
            $('#filter-jurusan').val(kaprogKonkeId);
            $('#jurusan-col').hide();
        }
        loadFilterOptions({ konke_id: kaprogKonkeId });
    } else {
        loadFilterOptions();
    }

    $('#filter-jurusan').on('change', function() {
        const val = $(this).val();
        populateSelect('#filter-kelas', [], 'name_kelas', 'Semua Kelas');
        populateSelect('#filter-siswa', [], 'name', 'Semua Siswa');
        $('#filter-siswa').attr('disabled', 'disabled');
        const kelasEl = document.getElementById('filter-kelas');
        kelasEl.setAttribute('disabled', 'disabled');
        loadFilterOptions({
            konke_id: val
        }).finally(() => {
            kelasEl.removeAttribute('disabled');
        });
    });

    $('#filter-kelas').on('change', function() {
        const jur = $('#filter-jurusan').val();
        const kelas = $(this).val();
        if (kelas) {
            $('#filter-siswa').removeAttr('disabled');
            loadFilterOptions({
                konke_id: jur,
                kelas_id: kelas
            });
        } else {
            populateSelect('#filter-siswa', [], 'name', 'Semua Siswa');
            $('#filter-siswa').attr('disabled', 'disabled');
        }
    });
});

function populateSelect(selector, items, textField, defaultText) {
    const sel = document.querySelector(selector);
    if (!sel) return;
    const prev = sel.value;
    sel.innerHTML = `<option value="">${defaultText}</option>`;
    items.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.textContent = item[textField];
        sel.appendChild(opt);
    });
    if (prev && sel.querySelector(`option[value="${prev}"]`)) {
        sel.value = prev;
    } else {
        sel.value = '';
    }
    if (typeof $ !== 'undefined' && $(sel).hasClass('select2')) {
        $(sel).trigger('change.select2');
    }
}

function loadFilterOptions(filters = {}) {
    if (!filters.hasOwnProperty('konke_id')) {
        filters.konke_id = $('#filter-jurusan').val() || '';
    }
    if (!filters.hasOwnProperty('kelas_id')) {
        filters.kelas_id = $('#filter-kelas').val() || '';
    }

    let url = '/rekap-absensi/filter-options';
    const clean = {};
    Object.keys(filters).forEach(k => {
        if (filters[k] !== '' && filters[k] !== null && filters[k] !== undefined) {
            clean[k] = filters[k];
        }
    });
    if (Object.keys(clean).length) {
        url += '?' + new URLSearchParams(clean).toString();
    }
    return fetch(url)
        .then(res => res.json())
        .then(data => {
            populateSelect('#filter-jurusan', data.jurusan, 'name_konke', 'Semua Jurusan');
            let kelasList = data.kelas || [];
            if (clean.konke_id) {
                kelasList = kelasList.filter(k => String(k.konke_id) === String(clean.konke_id));
            }
            populateSelect('#filter-kelas', kelasList, 'name_kelas', 'Semua Kelas');

            if (clean.kelas_id) {
                populateSelect('#filter-siswa', data.siswa, 'name', 'Semua Siswa');
                document.getElementById('filter-siswa').removeAttribute('disabled');
            } else {
                populateSelect('#filter-siswa', [], 'name', 'Semua Siswa');
                document.getElementById('filter-siswa').setAttribute('disabled', 'disabled');
            }
            return data;
        }).catch(err => {
            console.error('Error fetching filter options', err);
            throw err;
        });
}
</script>
@endpush
