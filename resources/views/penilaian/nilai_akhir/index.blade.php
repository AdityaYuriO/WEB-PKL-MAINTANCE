@extends('layout.main')

@section('content')
<style>
#nilaiAkhirPage {
    --na-bg: #ffffff;
    --na-muted: #f8fafc;
    --na-border: #e2e8f0;
    --na-border-strong: #cbd5e1;
    --na-text: #0f172a;
    --na-text-body: #334155;
    --na-text-muted: #64748b;
    --na-primary: #2563eb;
    --na-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
    max-width: 100%;
    overflow-x: clip;
}

/* ---- Session Alerts ---- */
#nilaiAkhirPage .na-alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 16px;
    border-radius: 14px;
    margin-bottom: 16px;
    font-size: 13.5px;
    border: 1px solid;
    transition: opacity 0.25s ease;
}
#nilaiAkhirPage .na-alert-success {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
#nilaiAkhirPage .na-alert-error {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}
#nilaiAkhirPage .na-alert-content {
    flex: 1 1 auto;
    min-width: 0;
}
#nilaiAkhirPage .na-alert-close {
    background: transparent;
    border: none;
    color: inherit;
    opacity: 0.65;
    font-size: 18px;
    line-height: 1;
    padding: 2px 6px;
    cursor: pointer;
}
#nilaiAkhirPage .na-alert-close:hover {
    opacity: 1;
}

/* ---- Page Header ---- */
#nilaiAkhirPage .na-header-card {
    background: var(--na-bg);
    border: 1px solid var(--na-border);
    border-radius: 16px;
    box-shadow: var(--na-shadow);
    padding: 18px 20px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#nilaiAkhirPage .na-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#nilaiAkhirPage .na-icon-box {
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
#nilaiAkhirPage .na-title {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--na-text);
    margin: 0;
    line-height: 1.3;
}
#nilaiAkhirPage .na-sub {
    font-size: 13px;
    color: var(--na-text-muted);
    margin: 2px 0 0;
}
#nilaiAkhirPage .na-header-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

/* ---- Summary KPI Grid ---- */
#nilaiAkhirPage .na-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
#nilaiAkhirPage .na-kpi-card {
    background: var(--na-bg);
    border: 1px solid var(--na-border);
    border-radius: 14px;
    padding: 13px 15px;
    box-shadow: var(--na-shadow);
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: left;
    cursor: pointer;
    width: 100%;
    transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease, transform 0.12s ease;
    -webkit-tap-highlight-color: transparent;
}
#nilaiAkhirPage .na-kpi-card:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}
#nilaiAkhirPage .na-kpi-card.is-selected {
    background: #eff6ff;
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
}
#nilaiAkhirPage .na-kpi-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid;
    font-size: 16px;
}
#nilaiAkhirPage .na-kpi-total .na-kpi-icon {
    background: #eff6ff;
    border-color: #dbeafe;
    color: #2563eb;
}
#nilaiAkhirPage .na-kpi-sb .na-kpi-icon {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #16a34a;
}
#nilaiAkhirPage .na-kpi-baik .na-kpi-icon {
    background: #f8fafc;
    border-color: #e2e8f0;
    color: #334155;
}
#nilaiAkhirPage .na-kpi-cukup .na-kpi-icon {
    background: #fffbeb;
    border-color: #fde68a;
    color: #d97706;
}
#nilaiAkhirPage .na-kpi-num {
    font-size: 19px;
    font-weight: 800;
    color: var(--na-text);
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
}
#nilaiAkhirPage .na-kpi-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--na-text-muted);
    margin-top: 2px;
}

/* ---- Main Panel ---- */
#nilaiAkhirPage .na-main-card {
    background: var(--na-bg);
    border: 1px solid var(--na-border);
    border-radius: 16px;
    box-shadow: var(--na-shadow);
    width: 100%;
    overflow: visible;
}
#nilaiAkhirPage .na-toolbar {
    padding: 15px 20px;
    border-bottom: 1px solid #f1f5f9;
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#nilaiAkhirPage .na-toolbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
#nilaiAkhirPage .na-toolbar-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--na-text);
    margin: 0;
}
#nilaiAkhirPage .na-toolbar-count {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 9999px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
}
#nilaiAkhirPage .na-toolbar-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#nilaiAkhirPage .na-filter-select {
    height: 36px;
    padding: 0 30px 0 11px;
    border: 1px solid var(--na-border-strong);
    border-radius: 9px;
    background-color: #ffffff;
    font-size: 13px;
    font-weight: 500;
    color: var(--na-text-body);
    cursor: pointer;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#nilaiAkhirPage .na-filter-select:focus {
    outline: none;
    border-color: var(--na-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#nilaiAkhirPage .na-search-box {
    position: relative;
    width: 240px;
    max-width: 100%;
}
#nilaiAkhirPage .na-search-icon {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
    display: inline-flex;
}
#nilaiAkhirPage .na-search-box input {
    width: 100%;
    height: 36px;
    padding: 0 30px 0 33px;
    border: 1px solid var(--na-border-strong);
    border-radius: 9px;
    background: #ffffff;
    font-size: 13px;
    color: var(--na-text);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#nilaiAkhirPage .na-search-box input:focus {
    outline: none;
    border-color: var(--na-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#nilaiAkhirPage .na-clear-btn {
    position: absolute;
    right: 7px;
    top: 50%;
    transform: translateY(-50%);
    width: 22px;
    height: 22px;
    border-radius: 9999px;
    border: none;
    background: #f1f5f9;
    color: #64748b;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    line-height: 1;
    cursor: pointer;
    padding: 0;
}
#nilaiAkhirPage .na-clear-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
}

/* ---- Desktop & Tablet Table View (>= 768px) ---- */
#nilaiAkhirPage .na-desktop-wrap {
    display: none;
}
#nilaiAkhirPage .na-table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#nilaiAkhirPage .na-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    margin: 0;
}
#nilaiAkhirPage .na-table thead th {
    background: #f8fafc;
    color: #64748b;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 12px 16px;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}
#nilaiAkhirPage .na-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.15s ease;
}
#nilaiAkhirPage .na-table tbody tr:last-child {
    border-bottom: none;
}
#nilaiAkhirPage .na-table tbody tr:hover {
    background-color: #f8fafc;
}
#nilaiAkhirPage .na-table tbody td {
    padding: 13px 16px;
    color: var(--na-text-body);
    vertical-align: middle;
}
#nilaiAkhirPage .na-row-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 26px;
    padding: 0 7px;
    border-radius: 7px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}
#nilaiAkhirPage .na-avatar {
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
#nilaiAkhirPage .na-student-name {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--na-text);
    line-height: 1.35;
}
#nilaiAkhirPage .na-score-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 54px;
    padding: 4px 10px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
    font-size: 13px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}
#nilaiAkhirPage .na-score-final {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 56px;
    padding: 4px 11px;
    border-radius: 8px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #1d4ed8;
    font-size: 13.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

/* ---- Predikat Badges ---- */
#nilaiAkhirPage .na-predikat {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 10px;
    border-radius: 9999px;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
    border: 1px solid;
}
#nilaiAkhirPage .predikat-sb {
    background: #f0fdf4;
    color: #15803d;
    border-color: #bbf7d0;
}
#nilaiAkhirPage .predikat-baik {
    background: #eff6ff;
    color: #1d4ed8;
    border-color: #bfdbfe;
}
#nilaiAkhirPage .predikat-cukup {
    background: #fffbeb;
    color: #b45309;
    border-color: #fde68a;
}
#nilaiAkhirPage .predikat-kurang {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
}

/* ---- Proportional Action Buttons ---- */
#nilaiAkhirPage .na-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}
#nilaiAkhirPage .na-btn-export {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 32px;
    padding: 0 11px;
    border-radius: 8px;
    background: #2563eb;
    border: 1px solid #2563eb;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#nilaiAkhirPage .na-btn-export:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    color: #ffffff;
    text-decoration: none;
}
#nilaiAkhirPage .na-btn-cetak {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 32px;
    padding: 0 11px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid var(--na-border-strong);
    color: var(--na-text-body);
    font-size: 12px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#nilaiAkhirPage .na-btn-cetak:hover {
    background: #f8fafc;
    border-color: #93c5fd;
    color: #1d4ed8;
}
#nilaiAkhirPage .na-dropdown-menu {
    border: 1px solid var(--na-border);
    border-radius: 12px;
    padding: 6px;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.05);
    font-size: 13px;
    min-width: 190px;
}
#nilaiAkhirPage .na-dropdown-menu .dropdown-item {
    border-radius: 8px;
    padding: 8px 10px;
    font-size: 13px;
    font-weight: 500;
}

/* ---- Mobile Card List View (< 768px) ---- */
#nilaiAkhirPage .na-mobile-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 13px 14px;
}
#nilaiAkhirPage .na-mobile-card {
    background: #ffffff;
    border: 1px solid var(--na-border);
    border-radius: 14px;
    padding: 13px 14px;
}
#nilaiAkhirPage .na-mobile-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 11px;
}
#nilaiAkhirPage .na-mobile-identity {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    flex: 1 1 auto;
}
#nilaiAkhirPage .na-mobile-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--na-text);
    line-height: 1.3;
    word-break: break-word;
}
#nilaiAkhirPage .na-mobile-num {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--na-text-muted);
    margin-top: 1px;
    font-variant-numeric: tabular-nums;
}
#nilaiAkhirPage .na-mobile-scores {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-bottom: 8px;
}
#nilaiAkhirPage .na-metric-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
}
#nilaiAkhirPage .na-metric-label {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--na-text-muted);
}
#nilaiAkhirPage .na-metric-val {
    font-size: 14px;
    font-weight: 700;
    color: var(--na-text);
    font-variant-numeric: tabular-nums;
}
#nilaiAkhirPage .na-mobile-final {
    background: #eff6ff;
    border: 1px solid #dbeafe;
    border-radius: 10px;
    padding: 8px 11px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
#nilaiAkhirPage .na-final-label {
    font-size: 12px;
    font-weight: 600;
    color: #1e40af;
}
#nilaiAkhirPage .na-final-val {
    font-size: 15.5px;
    font-weight: 800;
    color: #1d4ed8;
    font-variant-numeric: tabular-nums;
}
#nilaiAkhirPage .na-mobile-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
}
#nilaiAkhirPage .na-mobile-actions .na-btn-export,
#nilaiAkhirPage .na-mobile-actions .na-btn-cetak {
    width: 100%;
    height: 36px;
    font-size: 12.5px;
}

/* ---- Empty State & Footer ---- */
#nilaiAkhirPage .na-desktop-wrap.is-empty,
#nilaiAkhirPage .na-mobile-list.is-empty {
    display: none !important;
}
#nilaiAkhirPage .na-empty {
    padding: 42px 20px;
    text-align: center;
}
#nilaiAkhirPage .na-empty-title {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--na-text);
    margin: 12px 0 4px;
}
#nilaiAkhirPage .na-empty-sub {
    font-size: 13px;
    color: var(--na-text-muted);
    margin: 0;
}
#nilaiAkhirPage .na-footer {
    padding: 13px 20px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    border-bottom-left-radius: 16px;
    border-bottom-right-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
#nilaiAkhirPage .na-footer-note {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 12.5px;
    color: var(--na-text-muted);
    margin: 0;
}

/* ---- Responsive Breakpoints (Tailwind-aligned 768px / 1024px / 1200px) ---- */
@media (min-width: 768px) {
    #nilaiAkhirPage .na-desktop-wrap {
        display: block;
    }
    #nilaiAkhirPage .na-mobile-list {
        display: none;
    }
}

@media (max-width: 991.98px) {
    #nilaiAkhirPage .na-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
}

@media (max-width: 767.98px) {
    #nilaiAkhirPage .na-header-card {
        padding: 15px 16px;
    }
    #nilaiAkhirPage .na-toolbar {
        padding: 13px 14px;
        flex-direction: column;
        align-items: stretch;
    }
    #nilaiAkhirPage .na-toolbar-left {
        justify-content: space-between;
    }
    #nilaiAkhirPage .na-toolbar-controls {
        width: 100%;
    }
    #nilaiAkhirPage .na-filter-select {
        width: 100%;
    }
    #nilaiAkhirPage .na-search-box {
        width: 100%;
    }
    #nilaiAkhirPage .na-footer {
        padding: 12px 14px;
    }
}

@media (max-width: 1199.98px) {
    #nilaiAkhirPage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>

@php
    $totalSiswa = count($data);
    $sbCount = collect($data)->where('predikat', 'Sangat Baik')->count();
    $baikCount = collect($data)->where('predikat', 'Baik')->count();
    $cukupCount = collect($data)->where('predikat', 'Cukup')->count();
@endphp

<div id="nilaiAkhirPage" class="container-xxl flex-grow-1 container-p-y">

    {{-- ===== SESSION ALERTS ===== --}}
    @if(session('success'))
    <div class="na-alert na-alert-success" id="alertSuccess" role="alert">
        <i class="bi bi-check-circle-fill" style="font-size:17px;flex-shrink:0;" aria-hidden="true"></i>
        <div class="na-alert-content"><strong>Berhasil!</strong> {{ session('success') }}</div>
        <button type="button" class="na-alert-close" onclick="closeAlert('alertSuccess')" aria-label="Tutup">&times;</button>
    </div>
    @endif

    @if(session('error'))
    <div class="na-alert na-alert-error" id="alertError" role="alert">
        <i class="bi bi-exclamation-circle-fill" style="font-size:17px;flex-shrink:0;" aria-hidden="true"></i>
        <div class="na-alert-content"><strong>Gagal!</strong> {{ session('error') }}</div>
        <button type="button" class="na-alert-close" onclick="closeAlert('alertError')" aria-label="Tutup">&times;</button>
    </div>
    @endif

    {{-- ===== PAGE HEADER ===== --}}
    <div class="na-header-card">
        <div class="na-header-left">
            <div class="na-icon-box" aria-hidden="true">
                <x-guru-icon-3d name="nilai-akhir" size="28" />
            </div>
            <div style="min-width:0;">
                <h4 class="na-title">Rekap Nilai Akhir Siswa</h4>
                <p class="na-sub">Ringkasan penilaian PKL dari guru pembimbing &amp; instruktur IDUKA</p>
            </div>
        </div>
        <span class="na-header-pill">
            <i class="bi bi-people-fill" aria-hidden="true"></i>
            <span>{{ $totalSiswa }} Siswa Dinilai</span>
        </span>
    </div>

    {{-- ===== SUMMARY KPI CARDS (Clickable Quick Filter) ===== --}}
    <div class="na-kpi-grid">
        <button type="button" class="na-kpi-card na-kpi-total is-selected" data-kpi-predikat="" onclick="selectKpiPredikat('')">
            <span class="na-kpi-icon" aria-hidden="true">
                <x-guru-icon-3d name="siswa" size="22" />
            </span>
            <div>
                <div class="na-kpi-num">{{ $totalSiswa }}</div>
                <div class="na-kpi-label">Total Siswa</div>
            </div>
        </button>

        <button type="button" class="na-kpi-card na-kpi-sb" data-kpi-predikat="Sangat Baik" onclick="selectKpiPredikat('Sangat Baik')">
            <span class="na-kpi-icon" aria-hidden="true">
                <x-guru-icon-3d name="nilai" size="22" />
            </span>
            <div>
                <div class="na-kpi-num">{{ $sbCount }}</div>
                <div class="na-kpi-label">Sangat Baik</div>
            </div>
        </button>

        <button type="button" class="na-kpi-card na-kpi-baik" data-kpi-predikat="Baik" onclick="selectKpiPredikat('Baik')">
            <span class="na-kpi-icon" aria-hidden="true">
                <x-guru-icon-3d name="penilaian" size="22" />
            </span>
            <div>
                <div class="na-kpi-num">{{ $baikCount }}</div>
                <div class="na-kpi-label">Baik</div>
            </div>
        </button>

        <button type="button" class="na-kpi-card na-kpi-cukup" data-kpi-predikat="Cukup" onclick="selectKpiPredikat('Cukup')">
            <span class="na-kpi-icon" aria-hidden="true">
                <x-guru-icon-3d name="rekap" size="22" />
            </span>
            <div>
                <div class="na-kpi-num">{{ $cukupCount }}</div>
                <div class="na-kpi-label">Cukup</div>
            </div>
        </button>
    </div>

    {{-- ===== MAIN CARD (DESKTOP TABLE + MOBILE CARDS) ===== --}}
    <div class="na-main-card">
        <div class="na-toolbar">
            <div class="na-toolbar-left">
                <h5 class="na-toolbar-title">Data Rekap Penilaian</h5>
                @if($totalSiswa > 0)
                    <span class="na-toolbar-count">
                        <span id="visibleCount">{{ $totalSiswa }}</span>&nbsp;/ {{ $totalSiswa }} siswa
                    </span>
                @endif
            </div>

            @if($totalSiswa > 0)
            <div class="na-toolbar-controls">
                <select id="predikatFilter" class="na-filter-select" aria-label="Filter predikat nilai">
                    <option value="">Semua Predikat</option>
                    <option value="Sangat Baik">Sangat Baik</option>
                    <option value="Baik">Baik</option>
                    <option value="Cukup">Cukup</option>
                    <option value="Kurang">Kurang</option>
                </select>

                <div class="na-search-box">
                    <span class="na-search-icon" aria-hidden="true">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" id="searchInput" placeholder="Cari nama siswa..." autocomplete="off">
                    <button type="button" class="na-clear-btn" id="clearSearchBtn" aria-label="Hapus pencarian">&times;</button>
                </div>
            </div>
            @endif
        </div>

        @if($totalSiswa > 0)
            {{-- ===== DESKTOP TABLE (>= 768px) ===== --}}
            <div class="na-desktop-wrap" id="desktopTableWrap">
                <div class="na-table-scroll">
                    <table class="na-table" id="rekapTable">
                        <thead>
                            <tr>
                                <th style="width:56px;" class="text-center">#</th>
                                <th>Nama Siswa</th>
                                <th class="text-center">Nilai Guru</th>
                                <th class="text-center">Nilai IDUKA</th>
                                <th class="text-center">Nilai Akhir</th>
                                <th class="text-center">Predikat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $index => $d)
                                @php
                                    $namaSiswa = $d['nama'] ?? 'Siswa';
                                    $inisial = strtoupper(mb_substr(trim($namaSiswa), 0, 1)) ?: 'S';
                                    $predikat = $d['predikat'];
                                    $predikatClass = match($predikat) {
                                        'Sangat Baik' => 'predikat-sb',
                                        'Baik'        => 'predikat-baik',
                                        'Cukup'       => 'predikat-cukup',
                                        default       => 'predikat-kurang',
                                    };
                                @endphp
                                <tr class="na-row-item"
                                    data-nama="{{ strtolower($namaSiswa) }}"
                                    data-predikat="{{ $predikat }}">
                                    <td class="text-center">
                                        <span class="na-row-num">{{ $index + 1 }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="na-avatar">{{ $inisial }}</span>
                                            <span class="na-student-name siswa-nama">{{ $namaSiswa }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="na-score-pill">{{ number_format($d['nilai_guru'], 1) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="na-score-pill">{{ number_format($d['nilai_iduka'], 1) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="na-score-final">{{ number_format($d['nilai_akhir'], 1) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="na-predikat {{ $predikatClass }}">{{ $predikat }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="na-actions">
                                            <a href="{{ route('penilaian.export', ['id' => $d['id']]) }}"
                                               class="na-btn-export"
                                               title="Export Lembar Penilaian {{ $namaSiswa }}">
                                                <i class="bi bi-download" aria-hidden="true"></i>
                                                <span>Export</span>
                                            </a>
                                            <div class="dropdown d-inline-block">
                                                <button class="na-btn-cetak dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-popper-config='{"strategy":"fixed"}'
                                                    aria-expanded="false">
                                                    <i class="bi bi-printer" aria-hidden="true"></i>
                                                    <span>Cetak</span>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end na-dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                           href="{{ route('sertifikat.preview', ['id' => $d['id']]) }}" target="_blank">
                                                            <i class="bi bi-pencil-square text-warning" aria-hidden="true"></i>
                                                            <span>Preview &amp; Edit</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                           href="{{ route('sertifikat.cetak.pdf', ['id' => $d['id']]) }}" target="_blank">
                                                            <i class="bi bi-file-earmark-pdf text-danger" aria-hidden="true"></i>
                                                            <span>Cetak PDF Langsung</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ===== MOBILE CARD LIST (< 768px) ===== --}}
            <div class="na-mobile-list" id="mobileRekapList">
                @foreach ($data as $index => $d)
                    @php
                        $namaSiswa = $d['nama'] ?? 'Siswa';
                        $inisial = strtoupper(mb_substr(trim($namaSiswa), 0, 1)) ?: 'S';
                        $predikat = $d['predikat'];
                        $predikatClass = match($predikat) {
                            'Sangat Baik' => 'predikat-sb',
                            'Baik'        => 'predikat-baik',
                            'Cukup'       => 'predikat-cukup',
                            default       => 'predikat-kurang',
                        };
                    @endphp
                    <div class="na-mobile-card"
                        data-nama="{{ strtolower($namaSiswa) }}"
                        data-predikat="{{ $predikat }}">
                        <div class="na-mobile-top">
                            <div class="na-mobile-identity">
                                <span class="na-avatar">{{ $inisial }}</span>
                                <div style="min-width:0;">
                                    <div class="na-mobile-name">{{ $namaSiswa }}</div>
                                    <div class="na-mobile-num">Siswa #{{ $index + 1 }}</div>
                                </div>
                            </div>
                            <span class="na-predikat {{ $predikatClass }}">{{ $predikat }}</span>
                        </div>

                        <div class="na-mobile-scores">
                            <div class="na-metric-box">
                                <span class="na-metric-label">Nilai Guru</span>
                                <span class="na-metric-val">{{ number_format($d['nilai_guru'], 1) }}</span>
                            </div>
                            <div class="na-metric-box">
                                <span class="na-metric-label">Nilai IDUKA</span>
                                <span class="na-metric-val">{{ number_format($d['nilai_iduka'], 1) }}</span>
                            </div>
                        </div>

                        <div class="na-mobile-final">
                            <span class="na-final-label">Nilai Akhir</span>
                            <span class="na-final-val">{{ number_format($d['nilai_akhir'], 1) }}</span>
                        </div>

                        <div class="na-mobile-actions">
                            <a href="{{ route('penilaian.export', ['id' => $d['id']]) }}"
                               class="na-btn-export"
                               title="Export Lembar Penilaian {{ $namaSiswa }}">
                                <i class="bi bi-download" aria-hidden="true"></i>
                                <span>Export</span>
                            </a>
                            <div class="dropdown w-100">
                                <button class="na-btn-cetak dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown"
                                    data-bs-popper-config='{"strategy":"fixed"}'
                                    aria-expanded="false">
                                    <i class="bi bi-printer" aria-hidden="true"></i>
                                    <span>Cetak</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end na-dropdown-menu">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                           href="{{ route('sertifikat.preview', ['id' => $d['id']]) }}" target="_blank">
                                            <i class="bi bi-pencil-square text-warning" aria-hidden="true"></i>
                                            <span>Preview &amp; Edit</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                           href="{{ route('sertifikat.cetak.pdf', ['id' => $d['id']]) }}" target="_blank">
                                            <i class="bi bi-file-earmark-pdf text-danger" aria-hidden="true"></i>
                                            <span>Cetak PDF Langsung</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Empty state setelah filter/search --}}
            <div id="emptySearch" style="display:none;" class="na-empty">
                <div class="d-inline-flex" aria-hidden="true">
                    <x-guru-icon-3d name="siswa" size="42" />
                </div>
                <h6 class="na-empty-title">Data tidak ditemukan</h6>
                <p class="na-empty-sub mb-3">Tidak ada siswa yang sesuai dengan kata kunci atau predikat yang dipilih.</p>
                <button type="button" class="na-btn-cetak" onclick="resetNilaiFilters()">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset Filter</span>
                </button>
            </div>

            <div class="na-footer">
                <p class="na-footer-note">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <span>Menampilkan <strong id="footerVisibleCount">{{ $totalSiswa }}</strong> dari <strong>{{ $totalSiswa }}</strong> data siswa yang sudah dinilai oleh kedua pihak.</span>
                </p>
            </div>
        @else
            <div class="na-empty">
                <div class="d-inline-flex" aria-hidden="true">
                    <x-guru-icon-3d name="nilai-akhir" size="48" />
                </div>
                <h6 class="na-empty-title">Belum Ada Data Rekap</h6>
                <p class="na-empty-sub">Data rekap nilai akan muncul setelah penilaian dari guru dan instruktur IDUKA selesai diinput.</p>
            </div>
        @endif
    </div>

</div>

<script>
function closeAlert(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 250);
}
setTimeout(() => ['alertSuccess', 'alertError'].forEach(id => closeAlert(id)), 5000);

function selectKpiPredikat(predikat) {
    const selectEl = document.getElementById('predikatFilter');
    if (selectEl) {
        selectEl.value = predikat;
    }
    filterTable();
}

function resetNilaiFilters() {
    const searchEl = document.getElementById('searchInput');
    const selectEl = document.getElementById('predikatFilter');
    if (searchEl) searchEl.value = '';
    if (selectEl) selectEl.value = '';
    filterTable();
}

function filterTable() {
    const searchEl = document.getElementById('searchInput');
    const selectEl = document.getElementById('predikatFilter');
    const clearBtn = document.getElementById('clearSearchBtn');

    const keyword = searchEl ? searchEl.value.trim().toLowerCase() : '';
    const predikat = selectEl ? selectEl.value.trim() : '';

    if (clearBtn) {
        clearBtn.style.display = keyword ? 'inline-flex' : 'none';
    }

    document.querySelectorAll('.na-kpi-card[data-kpi-predikat]').forEach(btn => {
        const val = btn.getAttribute('data-kpi-predikat') || '';
        btn.classList.toggle('is-selected', val === predikat);
    });

    const tableRows = document.querySelectorAll('#rekapTable tbody tr.na-row-item');
    const mobileCards = document.querySelectorAll('#mobileRekapList .na-mobile-card');
    let visible = 0;

    tableRows.forEach(row => {
        const nama = row.getAttribute('data-nama') || '';
        const rowPred = row.getAttribute('data-predikat') || '';
        const match = (!keyword || nama.indexOf(keyword) !== -1) && (!predikat || rowPred === predikat);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    mobileCards.forEach(card => {
        const nama = card.getAttribute('data-nama') || '';
        const cardPred = card.getAttribute('data-predikat') || '';
        const match = (!keyword || nama.indexOf(keyword) !== -1) && (!predikat || cardPred === predikat);
        card.style.display = match ? '' : 'none';
    });

    const countEl = document.getElementById('visibleCount');
    const footerCountEl = document.getElementById('footerVisibleCount');
    if (countEl) countEl.textContent = visible;
    if (footerCountEl) footerCountEl.textContent = visible;

    const desktopWrap = document.getElementById('desktopTableWrap');
    const mobileList = document.getElementById('mobileRekapList');
    if (desktopWrap) desktopWrap.classList.toggle('is-empty', visible === 0);
    if (mobileList) mobileList.classList.toggle('is-empty', visible === 0);

    const emptySearch = document.getElementById('emptySearch');
    if (emptySearch) {
        emptySearch.style.display = visible === 0 ? 'block' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const searchEl = document.getElementById('searchInput');
    const selectEl = document.getElementById('predikatFilter');
    const clearBtn = document.getElementById('clearSearchBtn');

    if (searchEl) {
        searchEl.addEventListener('input', filterTable);
    }
    if (selectEl) {
        selectEl.addEventListener('change', filterTable);
    }
    if (clearBtn && searchEl) {
        clearBtn.addEventListener('click', function() {
            searchEl.value = '';
            filterTable();
            searchEl.focus();
        });
    }
});
</script>
@endsection
