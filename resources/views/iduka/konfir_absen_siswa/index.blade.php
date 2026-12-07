@extends('layout.main')

@section('content')
<style>
#konfirAbsenPage {
    --ka-bg: #ffffff;
    --ka-muted: #f8fafc;
    --ka-border: #e2e8f0;
    --ka-border-strong: #cbd5e1;
    --ka-text: #0f172a;
    --ka-text-body: #334155;
    --ka-text-muted: #64748b;
    --ka-primary: #2563eb;
    --ka-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
}

/* ---- Page Header Card ---- */
#konfirAbsenPage .ka-header-card {
    background: var(--ka-bg);
    border: 1px solid var(--ka-border);
    border-radius: 16px;
    box-shadow: var(--ka-shadow);
    padding: 18px 20px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#konfirAbsenPage .ka-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#konfirAbsenPage .ka-icon-box {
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
#konfirAbsenPage .ka-title {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--ka-text);
    margin: 0;
    line-height: 1.3;
}
#konfirAbsenPage .ka-sub {
    font-size: 13px;
    color: var(--ka-text-muted);
    margin: 2px 0 0;
}
#konfirAbsenPage .ka-date-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

/* ---- Summary KPI Strip ---- */
#konfirAbsenPage .ka-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
#konfirAbsenPage .ka-kpi-card {
    background: var(--ka-bg);
    border: 1px solid var(--ka-border);
    border-radius: 14px;
    padding: 13px 15px;
    box-shadow: var(--ka-shadow);
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: left;
    cursor: pointer;
    width: 100%;
    transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.12s ease;
    -webkit-tap-highlight-color: transparent;
}
#konfirAbsenPage .ka-kpi-card:hover {
    background-color: #f8fafc;
    border-color: #bfdbfe;
    transform: translateY(-1px);
}
#konfirAbsenPage .ka-kpi-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#konfirAbsenPage .ka-kpi-num {
    font-size: 19px;
    font-weight: 800;
    color: var(--ka-text);
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
}
#konfirAbsenPage .ka-kpi-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--ka-text-muted);
    margin-top: 2px;
}

/* ---- Card & Panel Primitives ---- */
#konfirAbsenPage .ka-panel {
    background: var(--ka-bg);
    border: 1px solid var(--ka-border);
    border-radius: 16px;
    box-shadow: var(--ka-shadow);
    margin-bottom: 16px;
    overflow: hidden;
}
#konfirAbsenPage .ka-panel-header {
    padding: 15px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    background: #ffffff;
}
#konfirAbsenPage .ka-panel-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--ka-text);
    margin: 0;
    line-height: 1.3;
}
#konfirAbsenPage .ka-panel-sub {
    font-size: 12px;
    color: var(--ka-text-muted);
    margin: 2px 0 0;
}
#konfirAbsenPage .ka-panel-body {
    padding: 18px 20px;
}

/* ---- Compact Expandable Dropdown Menu (Menu Konfirmasi) ---- */
#konfirAbsenPage .ka-nav-wrap {
    position: relative;
    width: 100%;
    margin-bottom: 16px;
    z-index: 1030;
}
#konfirAbsenPage .ka-dd {
    position: relative;
    width: 100%;
}
#konfirAbsenPage .ka-dd-trigger {
    width: 100%;
    min-height: 54px;
    padding: 10px 16px;
    background: var(--ka-bg);
    border: 1px solid var(--ka-border);
    border-radius: 16px;
    box-shadow: var(--ka-shadow);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    text-align: left;
    cursor: pointer;
    transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    -webkit-tap-highlight-color: transparent;
}
#konfirAbsenPage .ka-dd-trigger:hover {
    background-color: #f8fafc;
    border-color: var(--ka-border-strong);
}
#konfirAbsenPage .ka-dd.is-open .ka-dd-trigger {
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10), var(--ka-shadow);
}
#konfirAbsenPage .ka-dd-trigger-left {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    flex: 1 1 auto;
}
#konfirAbsenPage .ka-dd-icon-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#konfirAbsenPage .ka-dd-meta {
    min-width: 0;
    display: flex;
    flex-direction: column;
}
#konfirAbsenPage .ka-dd-caption {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    line-height: 1.2;
}
#konfirAbsenPage .ka-dd-active-label {
    font-size: 14px;
    font-weight: 600;
    color: var(--ka-text);
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#konfirAbsenPage .ka-dd-trigger-right {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
#konfirAbsenPage .ka-dd-chevron-box {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #475569;
    transition: transform 0.2s ease, background-color 0.16s ease, color 0.16s ease;
}
#konfirAbsenPage .ka-dd.is-open .ka-dd-chevron-box {
    transform: rotate(180deg);
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
}
#konfirAbsenPage .ka-dd-panel {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    width: 100%;
    z-index: 1035;
    background: #ffffff;
    border: 1px solid var(--ka-border);
    border-radius: 16px;
    box-shadow: 0 14px 32px -6px rgba(15, 23, 42, 0.14), 0 4px 12px -2px rgba(15, 23, 42, 0.06);
    padding: 8px;
    max-height: 70vh;
    overflow-y: auto;
    overflow-x: hidden;
    overscroll-behavior: contain;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(-6px) scale(0.99);
    transform-origin: top center;
    transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
}
#konfirAbsenPage .ka-dd.is-open .ka-dd-panel {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0) scale(1);
}
#konfirAbsenPage #v-pills-tab {
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 100%;
}
#konfirAbsenPage #v-pills-tab .nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    min-height: 44px;
    padding: 9px 12px !important;
    border-radius: 11px !important;
    border: 1px solid transparent;
    background: transparent;
    font-size: 13.5px;
    font-weight: 500;
    color: #334155;
    text-align: left;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#konfirAbsenPage #v-pills-tab .nav-link:hover {
    background-color: #f8fafc;
    border-color: #e2e8f0;
    color: #0f172a;
}
#konfirAbsenPage #v-pills-tab .nav-link.active {
    background-color: #eff6ff !important;
    border-color: #bfdbfe !important;
    color: #1d4ed8 !important;
    font-weight: 600;
}
#konfirAbsenPage .ka-tab-left {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
#konfirAbsenPage .ka-tab-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    flex-shrink: 0;
}
#konfirAbsenPage .ka-tab-right {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
#konfirAbsenPage .ka-dd-check {
    font-size: 15px;
    color: #2563eb;
    opacity: 0;
    transition: opacity 0.15s ease;
}
#konfirAbsenPage #v-pills-tab .nav-link.active .ka-dd-check {
    opacity: 1;
}

/* ---- Override Sneat core.css .tab-content padding so cards align flush 100% ---- */
#konfirAbsenPage #v-pills-tabContent {
    position: relative;
    z-index: 1;
    width: 100% !important;
    max-width: 100% !important;
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}
#konfirAbsenPage #v-pills-tabContent > .tab-pane,
#konfirAbsenPage .ka-panel {
    width: 100%;
}

/* ---- Search & Bulk Action Toolbar ---- */
#konfirAbsenPage .ka-search-box {
    position: relative;
    width: 240px;
    max-width: 100%;
}
#konfirAbsenPage .ka-search-box svg {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
}
#konfirAbsenPage .ka-search-box input {
    width: 100%;
    height: 36px;
    padding: 0 12px 0 34px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    font-size: 13px;
    color: #0f172a;
    background: #ffffff;
}
#konfirAbsenPage .ka-search-box input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#konfirAbsenPage .ka-bulk-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 10px 14px;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    margin-bottom: 14px;
}
#konfirAbsenPage .ka-bulk-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

/* ---- Avatar & Badges ---- */
#konfirAbsenPage .ka-avatar {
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
#konfirAbsenPage .ka-student-name {
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.3;
}
#konfirAbsenPage .ka-student-sub {
    font-size: 11.5px;
    color: #64748b;
    line-height: 1.3;
}

/* ---- Proportional Action Buttons ---- */
#konfirAbsenPage .ka-act-wrap {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
#konfirAbsenPage .ka-act-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 30px;
    min-width: 30px;
    padding: 0 10px;
    border-radius: 8px;
    border: 1px solid;
    font-size: 12px;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#konfirAbsenPage .ka-act-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
#konfirAbsenPage .ka-act-approve {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff;
}
#konfirAbsenPage .ka-act-approve:hover:not(:disabled) {
    background: #15803d;
    border-color: #15803d;
    color: #ffffff;
}
#konfirAbsenPage .ka-act-reject {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}
#konfirAbsenPage .ka-act-reject:hover:not(:disabled) {
    background: #fee2e2;
    border-color: #fca5a5;
    color: #b91c1c;
}
#konfirAbsenPage .ka-act-neutral {
    background: #ffffff;
    border-color: #cbd5e1;
    color: #334155;
}
#konfirAbsenPage .ka-act-neutral:hover:not(:disabled) {
    background: #f8fafc;
    border-color: #93c5fd;
    color: #1d4ed8;
    text-decoration: none;
}

/* ---- Desktop Table Styles ---- */
#konfirAbsenPage .table-responsive {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
}
#konfirAbsenPage .ka-resp-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    margin-bottom: 0;
}
#konfirAbsenPage .ka-resp-table thead th {
    background: #f8fafc !important;
    color: #64748b !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 11px 14px !important;
    border-bottom: 1px solid #e2e8f0 !important;
    white-space: nowrap;
}
#konfirAbsenPage .ka-resp-table tbody td {
    padding: 12px 14px !important;
    border-bottom: 1px solid #f1f5f9 !important;
    color: #334155;
    vertical-align: middle;
}
#konfirAbsenPage .ka-resp-table tbody tr:last-child td {
    border-bottom: none !important;
}
#konfirAbsenPage .ka-resp-table tbody tr:hover td {
    background: #f8fafc;
}

/* ---- Riwayat Filter Grid ---- */
#konfirAbsenPage .ka-filter-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
    gap: 10px;
    align-items: end;
    width: 100%;
    margin-top: 10px;
}
#konfirAbsenPage .ka-filter-field label {
    display: block;
    font-size: 11.5px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 4px;
}

/* ---- Stat Cards in Tab Statistik ---- */
#konfirAbsenPage .ka-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
#konfirAbsenPage .ka-stat-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 14px;
    text-align: center;
}
#konfirAbsenPage .ka-stat-val {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    margin: 8px 0 2px;
    font-variant-numeric: tabular-nums;
}
#konfirAbsenPage .ka-stat-lbl {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    margin: 0;
}

/* ---- Checkboxes ---- */
#konfirAbsenPage .form-check-input {
    width: 1.15em;
    height: 1.15em;
    cursor: pointer;
}
#konfirAbsenPage .form-check-input:checked {
    background-color: #2563eb;
    border-color: #2563eb;
}

/* ---- Toast positioning above mobile bottom nav ---- */
.ka-toast-wrap {
    position: fixed;
    right: 16px;
    bottom: 16px;
    z-index: 1080;
}

/* ---- Tablet & Mobile Breakpoints ---- */
@media (max-width: 991.98px) {
    #konfirAbsenPage .ka-header-card {
        padding: 15px 16px;
    }
    #konfirAbsenPage .ka-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    #konfirAbsenPage .ka-dd-trigger {
        min-height: 52px;
        padding: 9px 14px;
    }
    #konfirAbsenPage .ka-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    #konfirAbsenPage .ka-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 1199.98px) {
    .ka-toast-wrap {
        bottom: calc(84px + env(safe-area-inset-bottom, 0px));
    }
}

/* ---- Mobile Responsive Table-to-Card Transformation (< 768px) ---- */
@media (max-width: 767.98px) {
    #konfirAbsenPage .ka-panel-header {
        padding: 14px 15px;
    }
    #konfirAbsenPage .ka-panel-body {
        padding: 13px 14px;
    }
    #konfirAbsenPage .ka-search-box {
        width: 100%;
    }
    #konfirAbsenPage .ka-filter-grid {
        grid-template-columns: 1fr;
    }
    #konfirAbsenPage .table-responsive {
        overflow: visible !important;
    }
    #konfirAbsenPage .ka-resp-table thead {
        display: none;
    }
    #konfirAbsenPage .ka-resp-table,
    #konfirAbsenPage .ka-resp-table tbody,
    #konfirAbsenPage .ka-resp-table tr {
        display: block;
        width: 100%;
    }
    #konfirAbsenPage .ka-resp-table tbody tr {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }
    #konfirAbsenPage .ka-resp-table tbody tr:last-child {
        margin-bottom: 0;
    }
    #konfirAbsenPage .ka-resp-table tbody td:not(.ka-empty-td) {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 7px 0 !important;
        border-bottom: 1px solid #f1f5f9 !important;
        text-align: right;
        white-space: normal !important;
        font-size: 13px;
    }
    #konfirAbsenPage .ka-resp-table tbody td:not(.ka-empty-td):last-child {
        border-bottom: none !important;
        padding-bottom: 0 !important;
        padding-top: 9px !important;
    }
    #konfirAbsenPage .ka-resp-table tbody td[data-label]::before {
        content: attr(data-label);
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        text-align: left;
        flex-shrink: 0;
    }
    #konfirAbsenPage .ka-resp-table tbody td.ka-td-student {
        justify-content: flex-start;
        text-align: left;
        padding-top: 0 !important;
        padding-bottom: 9px !important;
    }
    #konfirAbsenPage .ka-resp-table tbody td.ka-td-student::before {
        display: none;
    }
    #konfirAbsenPage .ka-resp-table tbody td.ka-empty-td {
        display: block;
        text-align: center !important;
        padding: 24px 12px !important;
        border-bottom: none !important;
    }
    #konfirAbsenPage .ka-act-btn {
        height: 34px;
        padding: 0 12px;
    }
    #konfirAbsenPage .ka-bulk-bar {
        flex-direction: column;
        align-items: stretch;
    }
    #konfirAbsenPage .ka-bulk-actions {
        width: 100%;
    }
    #konfirAbsenPage .ka-bulk-actions button {
        flex: 1 1 auto;
        justify-content: center;
    }
}
</style>

    <div id="konfirAbsenPage" class="container-xxl flex-grow-1 container-p-y">
        {{-- Header Modern --}}
        <div class="ka-header-card">
            <div class="ka-header-left">
                <div class="ka-icon-box" aria-hidden="true">
                    <x-guru-icon-3d name="absensi" size="28" />
                </div>
                <div style="min-width:0;">
                    <h4 class="ka-title">Konfirmasi Absensi Siswa</h4>
                    <p class="ka-sub">Pantau kehadiran harian, validasi absensi tertunda, izin, dan dinas luar</p>
                </div>
            </div>
            <span class="ka-date-pill">
                <i class="bi bi-calendar3"></i>
                <span>{{ \Carbon\Carbon::today()->locale('id')->isoFormat('ddd, D MMM Y') }}</span>
            </span>
        </div>

        {{-- Alert Session --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Summary KPI Strip --}}
        <div class="ka-kpi-grid">
            <button type="button" class="ka-kpi-card" onclick="activateKaTab('#v-pills-hari-ini-tab')">
                <span class="ka-kpi-icon" aria-hidden="true">
                    <x-guru-icon-3d name="checkin" size="24" />
                </span>
                <div>
                    <div class="ka-kpi-num">{{ $absensiHariIni->count() }}</div>
                    <div class="ka-kpi-label">Hadir Hari Ini</div>
                </div>
            </button>

            <button type="button" class="ka-kpi-card" onclick="activateKaTab('#v-pills-absen-pending-tab')">
                <span class="ka-kpi-icon" aria-hidden="true">
                    <x-guru-icon-3d name="history" size="24" />
                </span>
                <div>
                    <div class="ka-kpi-num">{{ $absensiPending->count() }}</div>
                    <div class="ka-kpi-label">Absen Pending</div>
                </div>
            </button>

            <button type="button" class="ka-kpi-card" onclick="activateKaTab('#v-pills-perlu-konfirmasi-tab')">
                <span class="ka-kpi-icon" aria-hidden="true">
                    <x-guru-icon-3d name="izin" size="24" />
                </span>
                <div>
                    <div class="ka-kpi-num">{{ $izinPending->count() }}</div>
                    <div class="ka-kpi-label">Izin Menunggu</div>
                </div>
            </button>

            <button type="button" class="ka-kpi-card" onclick="activateKaTab('#v-pills-dinas-pending-tab')">
                <span class="ka-kpi-icon" aria-hidden="true">
                    <x-guru-icon-3d name="location" size="24" />
                </span>
                <div>
                    <div class="ka-kpi-num">{{ $dinasPending->count() }}</div>
                    <div class="ka-kpi-label">Dinas Luar</div>
                </div>
            </button>
        </div>

        {{-- Menu Konfirmasi (Compact Expandable Dropdown, Sejajar Penuh dengan Card Konten) --}}
        <div class="ka-nav-wrap">
            <div class="ka-dd" id="kaMenuDropdown">
                <button type="button" class="ka-dd-trigger" id="kaMenuTrigger"
                    aria-expanded="false" aria-controls="kaMenuPanel" aria-haspopup="true">
                    <span class="ka-dd-trigger-left">
                        <span class="ka-dd-icon-box" id="kaActiveMenuIcon" aria-hidden="true">
                            <x-guru-icon-3d name="checkin" size="20" />
                        </span>
                        <span class="ka-dd-meta">
                            <span class="ka-dd-caption">Menu Konfirmasi</span>
                            <span class="ka-dd-active-label" id="kaActiveMenuLabel">Absensi Hari Ini</span>
                        </span>
                    </span>
                    <span class="ka-dd-trigger-right">
                        <span class="badge d-none" id="kaActiveMenuBadge">0</span>
                        <span class="ka-dd-chevron-box" aria-hidden="true">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </span>
                </button>

                <div class="ka-dd-panel" id="kaMenuPanel">
                    <div class="nav nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active" id="v-pills-hari-ini-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-hari-ini" type="button" role="tab"
                            aria-controls="v-pills-hari-ini" aria-selected="true">
                            <span class="ka-tab-left">
                                <span class="ka-tab-icon" aria-hidden="true"><x-guru-icon-3d name="checkin" size="20" /></span>
                                <span class="ka-tab-text">Absensi Hari Ini</span>
                            </span>
                            <span class="ka-tab-right">
                                <i class="bi bi-check2 ka-dd-check" aria-hidden="true"></i>
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-absen-pending-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-absen-pending" type="button" role="tab"
                            aria-controls="v-pills-absen-pending" aria-selected="false">
                            <span class="ka-tab-left">
                                <span class="ka-tab-icon" aria-hidden="true"><x-guru-icon-3d name="history" size="20" /></span>
                                <span class="ka-tab-text">Absensi Pending</span>
                            </span>
                            <span class="ka-tab-right">
                                <span class="badge bg-warning" id="badge-absen-pending">{{ $absensiPending->count() }}</span>
                                <i class="bi bi-check2 ka-dd-check" aria-hidden="true"></i>
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-perlu-konfirmasi-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-perlu-konfirmasi" type="button" role="tab"
                            aria-controls="v-pills-perlu-konfirmasi" aria-selected="false">
                            <span class="ka-tab-left">
                                <span class="ka-tab-icon" aria-hidden="true"><x-guru-icon-3d name="izin" size="20" /></span>
                                <span class="ka-tab-text">Izin Menunggu</span>
                            </span>
                            <span class="ka-tab-right">
                                <span class="badge bg-danger" id="badge-pending">{{ $izinPending->count() }}</span>
                                <i class="bi bi-check2 ka-dd-check" aria-hidden="true"></i>
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-dinas-pending-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-dinas-pending" type="button" role="tab"
                            aria-controls="v-pills-dinas-pending" aria-selected="false">
                            <span class="ka-tab-left">
                                <span class="ka-tab-icon" aria-hidden="true"><x-guru-icon-3d name="monitoring" size="20" /></span>
                                <span class="ka-tab-text">Dinas Luar</span>
                            </span>
                            <span class="ka-tab-right">
                                <span class="badge bg-primary" id="badge-dinas-pending">{{ $dinasPending->count() }}</span>
                                <i class="bi bi-check2 ka-dd-check" aria-hidden="true"></i>
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-riwayat-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-riwayat" type="button" role="tab"
                            aria-controls="v-pills-riwayat" aria-selected="false">
                            <span class="ka-tab-left">
                                <span class="ka-tab-icon" aria-hidden="true"><x-guru-icon-3d name="rekap" size="20" /></span>
                                <span class="ka-tab-text">Riwayat Absen</span>
                            </span>
                            <span class="ka-tab-right">
                                <i class="bi bi-check2 ka-dd-check" aria-hidden="true"></i>
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-statistik-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-statistik" type="button" role="tab"
                            aria-controls="v-pills-statistik" aria-selected="false">
                            <span class="ka-tab-left">
                                <span class="ka-tab-icon" aria-hidden="true"><x-guru-icon-3d name="dashboard" size="20" /></span>
                                <span class="ka-tab-text">Statistik Kehadiran</span>
                            </span>
                            <span class="ka-tab-right">
                                <i class="bi bi-check2 ka-dd-check" aria-hidden="true"></i>
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-kordinat-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-kordinat" type="button" role="tab"
                            aria-controls="v-pills-kordinat" aria-selected="false">
                            <span class="ka-tab-left">
                                <span class="ka-tab-icon" aria-hidden="true"><x-guru-icon-3d name="location" size="20" /></span>
                                <span class="ka-tab-text">Koordinat / Lokasi</span>
                            </span>
                            <span class="ka-tab-right">
                                <i class="bi bi-check2 ka-dd-check" aria-hidden="true"></i>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konten Utama (Lebar Penuh, Sejajar dengan Menu Konfirmasi) -->
        <div class="tab-content" id="v-pills-tabContent">
                    <!-- 1. Tab Absen Hari Ini -->
                    <div class="tab-pane fade show active" id="v-pills-hari-ini" role="tabpanel"
                        aria-labelledby="v-pills-hari-ini-tab">
                        <div class="ka-panel">
                            <div class="ka-panel-header">
                                <div>
                                    <h5 class="ka-panel-title">Absensi Hari Ini</h5>
                                    <p class="ka-panel-sub">
                                        Tanggal <span id="tanggal-hari-ini">{{ date('d-m-Y') }}</span> &middot; {{ $absensiHariIni->count() }} catatan
                                    </p>
                                </div>
                                <div class="ka-search-box">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                                    </svg>
                                    <input type="text" id="searchHariIni" placeholder="Cari nama siswa..." autocomplete="off">
                                </div>
                            </div>
                            <div class="ka-panel-body">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover ka-resp-table" id="tabel-absen-hari-ini">
                                        <thead>
                                            <tr>
                                                <th>Nama Siswa</th>
                                                <th>Masuk</th>
                                                <th>Pulang</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($absensiHariIni as $absensi)
                                                @php
                                                    $namaSiswa = $absensi->user->name ?? 'Siswa';
                                                    $inisialSiswa = strtoupper(mb_substr(trim($namaSiswa), 0, 1)) ?: 'S';
                                                @endphp
                                                <tr class="ka-hari-ini-row" data-name="{{ strtolower($namaSiswa . ' ' . ($absensi->user->email ?? '')) }}">
                                                    <td class="ka-td-student" data-label="Siswa">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="ka-avatar">{{ $inisialSiswa }}</span>
                                                            <div style="min-width:0;">
                                                                <div class="ka-student-name">{{ $namaSiswa }}</div>
                                                                <div class="ka-student-sub">{{ $absensi->user->email ?? '' }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td data-label="Masuk" style="font-variant-numeric:tabular-nums;">
                                                        @if ($absensi->jam_masuk)
                                                            <span class="badge bg-success">{{ \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') }} WIB</span>
                                                        @elseif ($absensi->status_dinas === 'disetujui')
                                                            <span class="badge bg-primary">
                                                                {{ \Carbon\Carbon::parse($absensi->created_at)->format('d-m-Y H:i') }} WIB
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">-</span>
                                                        @endif
                                                    </td>
                                                    <td data-label="Pulang" style="font-variant-numeric:tabular-nums;">
                                                        @if ($absensi->jam_pulang)
                                                            <span class="badge bg-info">{{ \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i') }} WIB</span>
                                                        @else
                                                            <span class="badge bg-secondary">-</span>
                                                        @endif
                                                    </td>
                                                    <td data-label="Status">
                                                        <span class="badge {{ $absensi->status === 'tepat_waktu'
                                                            ? 'bg-success'
                                                            : ($absensi->status === 'terlambat'
                                                                ? 'bg-warning'
                                                                : ($absensi->status === 'izin'
                                                                    ? 'bg-info'
                                                                    : ($absensi->status === 'ditolak'
                                                                        ? 'bg-danger'
                                                                        : 'bg-secondary'))) }}">
                                                            {{ ucfirst(str_replace('_', ' ', $absensi->status)) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="ka-empty-td text-muted">Belum ada data absensi hari ini</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Tab Absensi Pending -->
                    <div class="tab-pane fade" id="v-pills-absen-pending" role="tabpanel"
                        aria-labelledby="v-pills-absen-pending-tab">
                        <div class="ka-panel">
                            <div class="ka-panel-header">
                                <div>
                                    <h5 class="ka-panel-title">Absensi Menunggu Konfirmasi</h5>
                                    <p class="ka-panel-sub">Setujui atau tolak absensi secara satuan maupun sekaligus</p>
                                </div>
                            </div>
                            <div class="ka-panel-body">
                                <form method="POST" action="{{ route('iduka.konfirmasi-banyak-absen') }}"
                                    id="formKonfirmasiBanyak">
                                    @csrf
                                    <div class="ka-bulk-bar">
                                        <div class="d-flex align-items-center">
                                            <input type="checkbox" id="check-all" class="form-check-input">
                                            <label for="check-all" class="ms-2 mb-0" style="font-size:13px;font-weight:600;color:#334155;cursor:pointer;">Pilih Semua</label>
                                        </div>
                                        <div class="ka-bulk-actions">
                                            <button type="submit" name="status" value="disetujui"
                                                class="btn btn-sm btn-success">
                                                <i class="bi bi-check-lg"></i> Setujui yang Dipilih
                                            </button>
                                            <button type="submit" name="status" value="ditolak"
                                                class="btn btn-sm btn-danger">
                                                <i class="bi bi-x-lg"></i> Tolak yang Dipilih
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-hover ka-resp-table">
                                            <thead>
                                                <tr>
                                                    <th width="44">
                                                        <input type="checkbox" id="check-all-header" class="form-check-input">
                                                    </th>
                                                    <th>Nama Siswa</th>
                                                    <th>Tanggal</th>
                                                    <th>Jenis</th>
                                                    <th>Waktu</th>
                                                    <th>Status Konfirmasi</th>
                                                    <th width="120">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody-absensi-pending">
                                                @forelse($absensiPending as $absensi)
                                                    @php
                                                        $namaPending = $absensi->user->name ?? 'Siswa';
                                                        $inisialPending = strtoupper(mb_substr(trim($namaPending), 0, 1)) ?: 'S';
                                                    @endphp
                                                    <tr id="row-pending-{{ $absensi->id }}">
                                                        <td data-label="Pilih">
                                                            <input type="checkbox" name="absen_ids[]"
                                                                value="{{ $absensi->id }}"
                                                                class="form-check-input absen-check"
                                                                data-id="{{ $absensi->id }}">
                                                        </td>
                                                        <td class="ka-td-student" data-label="Nama Siswa">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <span class="ka-avatar">{{ $inisialPending }}</span>
                                                                <span class="ka-student-name">{{ $namaPending }}</span>
                                                            </div>
                                                        </td>
                                                        <td data-label="Tanggal" style="font-variant-numeric:tabular-nums;">
                                                            {{ \Carbon\Carbon::parse($absensi->tanggal)->format('d-m-Y') }}
                                                        </td>
                                                        <td data-label="Jenis">
                                                            <span class="badge {{ $absensi->jenis === 'masuk' ? 'bg-success' : 'bg-info' }}">
                                                                {{ ucfirst($absensi->jenis) }}
                                                            </span>
                                                        </td>
                                                        <td data-label="Waktu" style="font-variant-numeric:tabular-nums;">
                                                            {{ \Carbon\Carbon::parse($absensi->jam)->format('H:i') }} WIB
                                                        </td>
                                                        <td data-label="Konfirmasi">
                                                            @if ($absensi->dikonfirmasi_oleh)
                                                                <span class="badge bg-info">
                                                                    {{ $absensi->dikonfirmasi_oleh === 'keduanya' ? 'IDUKA & Guru' : ucfirst($absensi->dikonfirmasi_oleh) }}
                                                                </span>
                                                            @else
                                                                <span class="badge bg-warning">Belum dikonfirmasi</span>
                                                            @endif
                                                        </td>
                                                        <td data-label="Aksi">
                                                            <div class="ka-act-wrap">
                                                                <button type="button"
                                                                    class="ka-act-btn ka-act-approve"
                                                                    onclick="konfirmasiAbsensi({{ $absensi->id }}, 'disetujui')"
                                                                    title="Setujui">
                                                                    <i class="bi bi-check-lg"></i>
                                                                    <span class="d-md-none">Setujui</span>
                                                                </button>
                                                                <button type="button"
                                                                    class="ka-act-btn ka-act-reject"
                                                                    onclick="konfirmasiAbsensi({{ $absensi->id }}, 'ditolak')"
                                                                    title="Tolak">
                                                                    <i class="bi bi-x-lg"></i>
                                                                    <span class="d-md-none">Tolak</span>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr id="no-data-pending">
                                                        <td colspan="7" class="ka-empty-td text-muted">
                                                            Tidak ada absensi yang perlu dikonfirmasi
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Tab Dinas Luar Perlu Konfirmasi -->
                    <div class="tab-pane fade" id="v-pills-dinas-pending" role="tabpanel"
                        aria-labelledby="v-pills-dinas-pending-tab">
                        <div class="ka-panel">
                            <div class="ka-panel-header">
                                <div>
                                    <h5 class="ka-panel-title">Dinas Luar Perlu Konfirmasi</h5>
                                    <p class="ka-panel-sub">Verifikasi pengajuan dinas luar siswa PKL</p>
                                </div>
                            </div>
                            <div class="ka-panel-body">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover ka-resp-table">
                                        <thead>
                                            <tr>
                                                <th>Nama Siswa</th>
                                                <th>Tanggal</th>
                                                <th>Jenis Dinas</th>
                                                <th>Alasan</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($dinasPending as $dinas)
                                                @php
                                                    $namaDinas = $dinas->user->name ?? 'Siswa';
                                                    $inisialDinas = strtoupper(mb_substr(trim($namaDinas), 0, 1)) ?: 'S';
                                                @endphp
                                                <tr data-dinas-id="{{ $dinas->id }}">
                                                    <td class="ka-td-student" data-label="Siswa">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="ka-avatar">{{ $inisialDinas }}</span>
                                                            <div style="min-width:0;">
                                                                <div class="ka-student-name">{{ $namaDinas }}</div>
                                                                <div class="ka-student-sub">{{ $dinas->created_at->format('d-m-Y H:i') }} WIB</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td data-label="Tanggal" style="font-variant-numeric:tabular-nums;">{{ $dinas->tanggal->format('d-m-Y') }}</td>
                                                    <td data-label="Jenis Dinas">
                                                        <span class="badge bg-primary">
                                                            {{ ucfirst(str_replace('_', ' ', $dinas->jenis_dinas)) }}
                                                        </span>
                                                    </td>
                                                    <td data-label="Alasan">
                                                        <span class="text-truncate d-inline-block"
                                                            style="max-width: 220px;"
                                                            title="{{ $dinas->keterangan }}">
                                                            {{ $dinas->keterangan }}
                                                        </span>
                                                    </td>
                                                    <td data-label="Status">
                                                        <span class="badge bg-warning">Pending</span>
                                                    </td>
                                                    <td data-label="Aksi">
                                                        <div class="ka-act-wrap">
                                                            <button type="button" class="ka-act-btn ka-act-approve"
                                                                onclick="konfirmasiDinas({{ $dinas->id }}, 'disetujui')"
                                                                title="Setujui">
                                                                <i class="bi bi-check-lg"></i>
                                                                <span class="d-md-none">Setujui</span>
                                                            </button>
                                                            <button type="button" class="ka-act-btn ka-act-reject"
                                                                onclick="konfirmasiDinas({{ $dinas->id }}, 'ditolak')"
                                                                title="Tolak">
                                                                <i class="bi bi-x-lg"></i>
                                                                <span class="d-md-none">Tolak</span>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="ka-empty-td text-muted">Tidak ada dinas luar yang perlu dikonfirmasi</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Tab Izin Perlu Konfirmasi -->
                    <div class="tab-pane fade" id="v-pills-perlu-konfirmasi" role="tabpanel"
                        aria-labelledby="v-pills-perlu-konfirmasi-tab">
                        <div class="ka-panel">
                            <div class="ka-panel-header">
                                <div>
                                    <h5 class="ka-panel-title">Izin Perlu Konfirmasi</h5>
                                    <p class="ka-panel-sub">Tinjau permohonan izin atau sakit beserta lampiran pendukung</p>
                                </div>
                            </div>
                            <div class="ka-panel-body">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover ka-resp-table">
                                        <thead>
                                            <tr>
                                                <th>Nama Siswa</th>
                                                <th>Tanggal</th>
                                                <th>Jenis</th>
                                                <th>Alasan</th>
                                                <th>File</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($izinPending as $izin)
                                                @php
                                                    $namaIzin = $izin->user->name ?? 'Siswa';
                                                    $inisialIzin = strtoupper(mb_substr(trim($namaIzin), 0, 1)) ?: 'S';
                                                @endphp
                                                <tr data-izin-id="{{ $izin->id }}">
                                                    <td class="ka-td-student" data-label="Siswa">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="ka-avatar">{{ $inisialIzin }}</span>
                                                            <div style="min-width:0;">
                                                                <div class="ka-student-name">{{ $namaIzin }}</div>
                                                                <div class="ka-student-sub">{{ $izin->created_at->format('d-m-Y H:i') }} WIB</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td data-label="Tanggal" style="font-variant-numeric:tabular-nums;">
                                                        {{ $izin->tanggal_izin ? $izin->tanggal_izin->format('d-m-Y') : $izin->created_at->format('d-m-Y') }}
                                                    </td>
                                                    <td data-label="Jenis">
                                                        <span class="badge {{ $izin->jenis_izin === 'sakit' ? 'bg-danger' : ($izin->jenis_izin === 'izin' ? 'bg-info' : 'bg-warning') }}">
                                                            {{ ucfirst($izin->jenis_izin) }}
                                                        </span>
                                                    </td>
                                                    <td data-label="Alasan">
                                                        <span class="text-truncate d-inline-block"
                                                            style="max-width: 220px;"
                                                            title="{{ $izin->alasan ?? $izin->keterangan }}">
                                                            {{ $izin->alasan ?? $izin->keterangan }}
                                                        </span>
                                                    </td>
                                                    <td data-label="Lampiran">
                                                        @if ($izin->file_pendukung)
                                                            <a href="{{ Storage::url($izin->file_pendukung) }}"
                                                                target="_blank"
                                                                class="ka-act-btn ka-act-neutral">
                                                                <i class="bi bi-file-earmark"></i> Lihat
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td data-label="Status">
                                                        <span class="badge bg-warning">
                                                            {{ isset($izin->status_label) ? $izin->status_label : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td data-label="Aksi">
                                                        <div class="ka-act-wrap">
                                                            <button type="button" class="ka-act-btn ka-act-approve"
                                                                onclick="konfirmasiIzin({{ $izin->id }}, 'disetujui')"
                                                                title="Setujui">
                                                                <i class="bi bi-check-lg"></i>
                                                                <span class="d-md-none">Setujui</span>
                                                            </button>
                                                            <button type="button" class="ka-act-btn ka-act-reject"
                                                                onclick="konfirmasiIzin({{ $izin->id }}, 'ditolak')"
                                                                title="Tolak">
                                                                <i class="bi bi-x-lg"></i>
                                                                <span class="d-md-none">Tolak</span>
                                                            </button>
                                                            <a href="{{ route('iduka.detail-izin', $izin->id) }}"
                                                                class="ka-act-btn ka-act-neutral"
                                                                title="Detail">
                                                                <i class="bi bi-eye"></i>
                                                                <span class="d-md-none">Detail</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="ka-empty-td text-muted">Tidak ada izin yang perlu dikonfirmasi</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Tab Riwayat Absen -->
                    <div class="tab-pane fade" id="v-pills-riwayat" role="tabpanel"
                        aria-labelledby="v-pills-riwayat-tab">
                        <div class="ka-panel">
                            <div class="ka-panel-header flex-column align-items-stretch">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <h5 class="ka-panel-title">Riwayat Absensi</h5>
                                        <p class="ka-panel-sub">Filter berdasarkan rentang tanggal dan nama siswa</p>
                                    </div>
                                </div>

                                <form id="filterRiwayatForm" class="ka-filter-grid">
                                    <div class="ka-filter-field">
                                        <label for="tanggal_dari">Tanggal Awal</label>
                                        <input type="date" class="form-control form-control-sm"
                                            name="tanggal_dari" id="tanggal_dari">
                                    </div>
                                    <div class="ka-filter-field">
                                        <label for="tanggal_sampai">Tanggal Akhir</label>
                                        <input type="date" class="form-control form-control-sm"
                                            name="tanggal_sampai" id="tanggal_sampai">
                                    </div>
                                    <div class="ka-filter-field">
                                        <label for="filter_siswa_riwayat">Siswa</label>
                                        <select class="form-select form-select-sm"
                                            name="filter_siswa_riwayat" id="filter_siswa_riwayat">
                                            <option value="">Semua Siswa</option>
                                            @foreach ($siswaList as $siswa)
                                                <option value="{{ $siswa->id }}">{{ $siswa->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <button class="btn btn-primary btn-sm w-100" type="submit" style="height:38px;">
                                            <i class="bi bi-funnel"></i> Tampilkan
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="ka-panel-body">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover ka-resp-table">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Nama Siswa</th>
                                                <th>Masuk</th>
                                                <th>Pulang</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="riwayatBody">
                                            <tr>
                                                <td colspan="5" class="ka-empty-td text-muted">Gunakan filter untuk melihat data</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 6. Tab Statistik -->
                    <div class="tab-pane fade" id="v-pills-statistik" role="tabpanel"
                        aria-labelledby="v-pills-statistik-tab">
                        <div class="ka-panel">
                            <div class="ka-panel-header">
                                <div>
                                    <h5 class="ka-panel-title">Statistik Kehadiran Bulan Ini</h5>
                                    <p class="ka-panel-sub">Ringkasan persentase kehadiran, keterlambatan, alpha, dan izin</p>
                                </div>
                            </div>
                            <div class="ka-panel-body">
                                <div class="ka-stat-grid">
                                    <div class="ka-stat-box">
                                        <div class="d-inline-flex"><x-guru-icon-3d name="absensi" size="30" /></div>
                                        <div class="ka-stat-val">{{ $statistik['persentase_kehadiran'] }}%</div>
                                        <p class="ka-stat-lbl">Rata-rata Kehadiran</p>
                                    </div>
                                    <div class="ka-stat-box">
                                        <div class="d-inline-flex"><x-guru-icon-3d name="history" size="30" /></div>
                                        <div class="ka-stat-val">{{ $statistik['terlambat'] }}</div>
                                        <p class="ka-stat-lbl">Total Keterlambatan</p>
                                    </div>
                                    <div class="ka-stat-box">
                                        <div class="d-inline-flex"><i class="bi bi-x-circle text-danger" style="font-size: 26px;"></i></div>
                                        <div class="ka-stat-val">{{ $statistik['alpha'] }}</div>
                                        <p class="ka-stat-lbl">Total Alpha</p>
                                    </div>
                                    <div class="ka-stat-box">
                                        <div class="d-inline-flex"><x-guru-icon-3d name="izin" size="30" /></div>
                                        <div class="ka-stat-val">{{ $statistik['izin'] }}</div>
                                        <p class="ka-stat-lbl">Total Izin</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="ka-panel mb-0">
                                            <div class="ka-panel-header">
                                                <h6 class="ka-panel-title">Statistik per Siswa</h6>
                                            </div>
                                            <div class="ka-panel-body">
                                                <canvas id="chartStatistikSiswa" height="250"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ka-panel mb-0">
                                            <div class="ka-panel-header">
                                                <h6 class="ka-panel-title">Persentase Kehadiran</h6>
                                            </div>
                                            <div class="ka-panel-body">
                                                <canvas id="chartPieKehadiran" height="250"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 7. Tab Koordinat / Lokasi -->
                    <div class="tab-pane fade" id="v-pills-kordinat" role="tabpanel"
                        aria-labelledby="v-pills-kordinat-tab">
                        <div class="ka-panel">
                            <div class="ka-panel-header">
                                <div>
                                    <h5 class="ka-panel-title">Tentukan Titik Koordinat</h5>
                                    <p class="ka-panel-sub">Atur koordinat GPS, radius absensi, dan jam operasional IDUKA</p>
                                </div>
                            </div>
                            <div class="ka-panel-body">
                                <form action="{{ route('iduka.tambah.kordinat') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="iduka_id" class="form-label">Pilih IDUKA</label>
                                        <select name="iduka_id" id="iduka_id" class="form-select select2">
                                            <option value="">-- Pilih IDUKA --</option>
                                            @foreach ($idukas as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ isset($iduka) && $iduka && $iduka->id == $item->id ? 'selected' : '' }}>
                                                    {{ $item->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Latitude</label>
                                            <input type="text" name="latitude" class="form-control"
                                                value="{{ old('latitude', $iduka->latitude ?? '') }}" placeholder="-7.161891">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Longitude</label>
                                            <input type="text" name="longitude" class="form-control"
                                                value="{{ old('longitude', $iduka->longitude ?? '') }}" placeholder="108.328864">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Radius (meter)</label>
                                            <input type="text" name="radius" class="form-control"
                                                value="{{ old('radius', $iduka->radius ?? '') }}" placeholder="100">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="jam_masuk" class="form-label">Jam Masuk (WIB)</label>
                                            <div class="input-group">
                                                <input type="time" class="form-control" id="jam_masuk"
                                                    name="jam_masuk"
                                                    value="{{ old('jam_masuk', $iduka->jam_masuk ?? '08:00') }}">
                                                <span class="input-group-text">WIB</span>
                                            </div>
                                            <div class="form-text">Default: 08:00</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="jam_pulang" class="form-label">Jam Pulang (WIB)</label>
                                            <div class="input-group">
                                                <input type="time" class="form-control" id="jam_pulang"
                                                    name="jam_pulang"
                                                    value="{{ old('jam_pulang', $iduka->jam_pulang ?? '15:00') }}">
                                                <span class="input-group-text">WIB</span>
                                            </div>
                                            <div class="form-text">Default: 15:00</div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Koordinat</button>
                                </form>
                            </div>
                        </div>

                        <!-- Pengaturan Hari Libur -->
                        <div class="ka-panel">
                            <div class="ka-panel-header">
                                <div>
                                    <h5 class="ka-panel-title">Pengaturan Hari Libur</h5>
                                    <p class="ka-panel-sub">Setiap IDUKA dapat memiliki daftar hari libur tersendiri</p>
                                </div>
                            </div>
                            <div class="ka-panel-body">
                                <div class="row g-2 mb-3 align-items-end">
                                    <div class="col-md-7">
                                        <label for="holiday_iduka_id" class="form-label">Pilih IDUKA</label>
                                        <select id="holiday_iduka_id" class="form-select select2">
                                            <option value="">-- Pilih IDUKA --</option>
                                            @foreach ($idukas as $item)
                                                <option value="{{ $item->id }}" {{ isset($iduka) && $iduka && $iduka->id == $item->id ? 'selected' : '' }}>
                                                    {{ $item->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5 text-md-end">
                                        <button id="btnLoadHolidays" class="btn btn-outline-primary btn-sm w-100 w-md-auto" style="height:40px;">
                                            Muat Hari Libur
                                        </button>
                                    </div>
                                </div>

                                <div id="holidayFormContainer" class="mb-4 p-3 rounded-3" style="display:none;background:#f8fafc;border:1px solid #e2e8f0;">
                                    <form id="holidayForm">
                                        @csrf
                                        <input type="hidden" name="iduka_id" id="holiday_form_iduka_id">
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-4">
                                                <label class="form-label">Tanggal</label>
                                                <input type="date" name="date" class="form-control" required>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">Nama (opsional)</label>
                                                <input type="text" name="name" class="form-control" placeholder="Contoh: Hari Raya">
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" name="recurring" id="recurringCheckbox">
                                                    <label class="form-check-label" for="recurringCheckbox" style="font-size:13px;">Ulang setiap tahun</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3 text-end">
                                            <button type="submit" class="btn btn-primary btn-sm">Tambah Hari Libur</button>
                                        </div>
                                    </form>
                                </div>

                                <div id="holidaysList">
                                    <div class="text-center text-muted py-3" style="font-size:13px;">
                                        Klik "Muat Hari Libur" untuk menampilkan daftar.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        </div>
    </div>

    <!-- Modal Detail Izin -->
    <div class="modal fade" id="modalDetailIzin" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border:1px solid #e2e8f0;border-radius:16px;">
                <div class="modal-header" style="background:#ffffff;border-bottom:1px solid #f1f5f9;">
                    <div class="d-flex align-items-center gap-2">
                        <x-guru-icon-3d name="izin" size="22" />
                        <h5 class="modal-title mb-0" style="font-size:15.5px;font-weight:700;color:#0f172a;">Detail Permohonan Izin</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailIzinContent">
                    <!-- Content will be loaded via controller -->
                </div>
                <div class="modal-footer" style="background:#f8fafc;border-top:1px solid #f1f5f9;">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Toast -->
    <div class="ka-toast-wrap">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto" id="toast-title">Notifikasi</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toast-message">
                Pesan notifikasi
            </div>
        </div>
    </div>

    <script>
        function syncKaDropdownTrigger() {
            const activeTab = document.querySelector('#v-pills-tab .nav-link.active');
            const labelEl = document.getElementById('kaActiveMenuLabel');
            const iconEl = document.getElementById('kaActiveMenuIcon');
            const badgeEl = document.getElementById('kaActiveMenuBadge');
            if (!activeTab) return;

            const tabText = activeTab.querySelector('.ka-tab-text');
            if (labelEl && tabText) {
                labelEl.textContent = tabText.textContent.trim();
            }

            const tabIcon = activeTab.querySelector('.ka-tab-icon');
            if (iconEl && tabIcon) {
                iconEl.innerHTML = tabIcon.innerHTML;
            }

            const tabBadge = activeTab.querySelector('.ka-tab-right .badge');
            if (badgeEl) {
                if (tabBadge && tabBadge.style.display !== 'none') {
                    badgeEl.className = tabBadge.className;
                    badgeEl.textContent = tabBadge.textContent.trim();
                } else {
                    badgeEl.className = 'badge d-none';
                    badgeEl.textContent = '';
                }
            }
        }

        function openKaDropdown() {
            const dd = document.getElementById('kaMenuDropdown');
            const trigger = document.getElementById('kaMenuTrigger');
            if (!dd || !trigger) return;
            dd.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
        }

        function closeKaDropdown() {
            const dd = document.getElementById('kaMenuDropdown');
            const trigger = document.getElementById('kaMenuTrigger');
            if (!dd || !trigger) return;
            dd.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
        }

        function toggleKaDropdown() {
            const dd = document.getElementById('kaMenuDropdown');
            if (!dd) return;
            if (dd.classList.contains('is-open')) {
                closeKaDropdown();
            } else {
                openKaDropdown();
            }
        }

        function activateKaTab(tabSelector) {
            const tabEl = document.querySelector(tabSelector);
            if (!tabEl) return;
            if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                bootstrap.Tab.getOrCreateInstance(tabEl).show();
            } else {
                tabEl.click();
            }
            syncKaDropdownTrigger();
            closeKaDropdown();
        }

        // Fungsi untuk konfirmasi absensi individual
        function konfirmasiAbsensi(pendingId, status) {
            if (status === 'ditolak') {
                konfirmasiTolakAbsensi(pendingId);
                return;
            }

            if (!confirm(`Apakah Anda yakin ingin menyetujui absensi ini?`)) {
                return;
            }

            const row = document.getElementById(`row-pending-${pendingId}`);
            if (row) {
                row.style.opacity = '0.5';
            }

            fetch(`{{ route('iduka.konfirmasi-absen.proses', ['id' => ':id']) }}`.replace(':id', pendingId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: status
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast('Berhasil!', data.message, 'success');
                        setTimeout(() => {
                            const currentUrl = window.location.href.split('#')[0];
                            window.location.href = currentUrl + '#v-pills-hari-ini';
                        }, 1500);
                    } else {
                        showToast('Gagal!', data.message || 'Terjadi kesalahan', 'danger');
                        if (row) row.style.opacity = '1';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error!', 'Terjadi kesalahan koneksi: ' + error.message, 'danger');
                    if (row) row.style.opacity = '1';
                });
        }

        // Fungsi untuk konfirmasi izin
        function konfirmasiIzin(izinId, status) {
            if (!izinId) {
                showToast('Error!', 'ID izin tidak ditemukan', 'danger');
                return;
            }

            const actionText = status === 'disetujui' ? 'menyetujui' : 'menolak';

            if (!confirm(`Apakah Anda yakin ingin ${actionText} izin ini?`)) {
                return;
            }

            let catatan = null;
            if (status === 'ditolak') {
                catatan = prompt('Masukkan alasan penolakan:');
                if (catatan === null) return;
                if (catatan.trim() === '') {
                    showToast('Peringatan', 'Alasan penolakan harus diisi!', 'warning');
                    return;
                }
            }

            const row = document.querySelector(`tr[data-izin-id="${izinId}"]`);
            if (row) {
                row.style.opacity = '0.5';
                const buttons = row.querySelectorAll('button');
                buttons.forEach(btn => btn.disabled = true);
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!csrfToken) {
                showToast('Error!', 'CSRF token tidak ditemukan. Silakan refresh halaman.', 'danger');
                if (row) {
                    row.style.opacity = '1';
                    const buttons = row.querySelectorAll('button');
                    buttons.forEach(btn => btn.disabled = false);
                }
                return;
            }

            const url = `{{ route('iduka.konfirmasi-izin', ['id' => 'PLACEHOLDER']) }}`.replace('PLACEHOLDER', izinId);

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        status: status,
                        catatan: catatan
                    })
                })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                        return Promise.reject('Redirecting');
                    }

                    return response.json().then(data => {
                        if (!response.ok) {
                            throw new Error(data.message || 'Terjadi kesalahan');
                        }
                        return data;
                    });
                })
                .then(data => {
                    showToast('Berhasil!', data.message, 'success');
                    setTimeout(() => {
                        const currentUrl = window.location.href.split('#')[0];
                        window.location.href = currentUrl + '#v-pills-hari-ini';
                    }, 1500);
                })
                .catch(error => {
                    if (error === 'Redirecting') return;

                    console.error('Error:', error);
                    showToast('Error!', 'Terjadi kesalahan koneksi: ' + error.message, 'danger');

                    if (row) {
                        row.style.opacity = '1';
                        const buttons = row.querySelectorAll('button');
                        buttons.forEach(btn => btn.disabled = false);
                    }
                });
        }

        // Fungsi untuk konfirmasi dinas
        function konfirmasiDinas(dinasId, status) {
            if (!dinasId) {
                showToast('Error!', 'ID dinas tidak ditemukan', 'danger');
                return;
            }

            const actionText = status === 'disetujui' ? 'menyetujui' : 'menolak';

            if (!confirm(`Apakah Anda yakin ingin ${actionText} dinas luar ini?`)) {
                return;
            }

            let catatan = null;
            if (status === 'ditolak') {
                catatan = prompt('Masukkan alasan penolakan:');
                if (catatan === null) return;
                if (catatan.trim() === '') {
                    showToast('Peringatan', 'Alasan penolakan harus diisi!', 'warning');
                    return;
                }
            }

            const row = document.querySelector(`tr[data-dinas-id="${dinasId}"]`);
            if (row) {
                row.style.opacity = '0.5';
                const buttons = row.querySelectorAll('button');
                buttons.forEach(btn => btn.disabled = true);
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!csrfToken) {
                showToast('Error!', 'CSRF token tidak ditemukan. Silakan refresh halaman.', 'danger');
                if (row) {
                    row.style.opacity = '1';
                    const buttons = row.querySelectorAll('button');
                    buttons.forEach(btn => btn.disabled = false);
                }
                return;
            }

            const url = `{{ route('iduka.konfirmasi-dinas', ['id' => 'PLACEHOLDER']) }}`.replace('PLACEHOLDER', dinasId);

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        status: status,
                        catatan: catatan
                    })
                })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                        return Promise.reject('Redirecting');
                    }

                    return response.json().then(data => {
                        if (!response.ok) {
                            throw new Error(data.message || 'Terjadi kesalahan');
                        }
                        return data;
                    });
                })
                .then(data => {
                    showToast('Berhasil!', data.message, 'success');
                    setTimeout(() => {
                        const currentUrl = window.location.href.split('#')[0];
                        window.location.href = currentUrl + '#v-pills-hari-ini';
                    }, 1500);
                })
                .catch(error => {
                    if (error === 'Redirecting') return;

                    console.error('Error:', error);
                    showToast('Error!', 'Terjadi kesalahan koneksi: ' + error.message, 'danger');

                    if (row) {
                        row.style.opacity = '1';
                        const buttons = row.querySelectorAll('button');
                        buttons.forEach(btn => btn.disabled = false);
                    }
                });
        }

        // Form konfirmasi banyak absensi
        document.getElementById('formKonfirmasiBanyak')?.addEventListener('submit', function(e) {
            e.preventDefault();

            const checkedBoxes = document.querySelectorAll('.absen-check:checked');
            if (checkedBoxes.length === 0) {
                showToast('Peringatan', 'Silakan pilih minimal satu absensi untuk dikonfirmasi', 'warning');
                return false;
            }

            const formData = new FormData();
            const status = document.querySelector('#formKonfirmasiBanyak button[type="submit"][clicked]')?.value ||
                document.querySelector('#formKonfirmasiBanyak button[type="submit"]').value;

            formData.append('status', status);

            checkedBoxes.forEach(checkbox => {
                formData.append('absen_ids[]', checkbox.value);
            });

            if (!confirm(
                    `Apakah Anda yakin ingin ${status === 'disetujui' ? 'menyetujui' : 'menolak'} ${checkedBoxes.length} absensi yang dipilih?`
                )) {
                return false;
            }

            const submitButtons = this.querySelectorAll('button[type="submit"]');
            submitButtons.forEach(btn => {
                btn.disabled = true;
                btn.innerHTML =
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
            });

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => {
                            throw new Error(err.message || `HTTP error! status: ${response.status}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast('Berhasil!', data.message, 'success');
                        setTimeout(() => {
                            const currentUrl = window.location.href.split('#')[0];
                            window.location.href = currentUrl + '#v-pills-hari-ini';
                        }, 1500);
                    } else {
                        showToast('Gagal!', data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error!', 'Terjadi kesalahan: ' + error.message, 'danger');
                })
                .finally(() => {
                    submitButtons.forEach(btn => {
                        btn.disabled = false;
                        if (btn.name === 'status' && btn.value === 'disetujui') {
                            btn.innerHTML = '<i class="bi bi-check-lg"></i> Setujui yang Dipilih';
                        } else if (btn.name === 'status' && btn.value === 'ditolak') {
                            btn.innerHTML = '<i class="bi bi-x-lg"></i> Tolak yang Dipilih';
                        }
                    });
                });
        });

        document.querySelectorAll('#formKonfirmasiBanyak button[type="submit"]').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('#formKonfirmasiBanyak button[type="submit"]').forEach(btn => {
                    btn.removeAttribute('clicked');
                });
                this.setAttribute('clicked', 'true');
            });
        });

        // Fungsi untuk menolak absensi
        function konfirmasiTolakAbsensi(pendingId) {
            const catatan = prompt('Masukkan alasan penolakan:');
            if (catatan === null) return;
            if (catatan.trim() === '') {
                showToast('Peringatan', 'Alasan penolakan harus diisi!', 'warning');
                return;
            }

            const row = document.getElementById(`row-pending-${pendingId}`);
            if (row) row.style.opacity = '0.5';

            fetch(`{{ route('iduka.tolak-absen', ['id' => ':id']) }}`.replace(':id', pendingId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        catatan: catatan
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Berhasil!', data.message, 'success');
                        setTimeout(() => {
                            const currentUrl = window.location.href.split('#')[0];
                            window.location.href = currentUrl + '#v-pills-hari-ini';
                        }, 1500);
                    } else {
                        showToast('Gagal!', data.message, 'danger');
                        if (row) row.style.opacity = '1';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error!', 'Terjadi kesalahan koneksi: ' + error.message, 'danger');
                    if (row) row.style.opacity = '1';
                });
        }

        // Fungsi untuk menampilkan notifikasi toast
        function showToast(title, message, type = 'success') {
            const toastEl = document.getElementById('liveToast');
            const toastTitle = document.getElementById('toast-title');
            const toastMessage = document.getElementById('toast-message');

            toastTitle.textContent = title;
            toastMessage.textContent = message;

            toastEl.className =
                `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;

            const toast = new bootstrap.Toast(toastEl);
            toast.show();

            fetch("{{ route('clear.session') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
        }

        function updatePendingCounter() {
            const badge = document.getElementById('badge-absen-pending');
            if (badge) {
                const currentCount = parseInt(badge.textContent) || 0;
                const newCount = Math.max(0, currentCount - 1);
                badge.textContent = newCount;
                if (newCount === 0) badge.style.display = 'none';
            }
            syncKaDropdownTrigger();
        }

        function updateIzinPendingCounter() {
            const badge = document.getElementById('badge-pending');
            if (badge) {
                const currentCount = parseInt(badge.textContent) || 0;
                const newCount = Math.max(0, currentCount - 1);
                badge.textContent = newCount;
                if (newCount === 0) badge.style.display = 'none';
            }
            syncKaDropdownTrigger();
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Dropdown menu konfirmasi handlers
            const kaMenuDropdown = document.getElementById('kaMenuDropdown');
            const kaMenuTrigger = document.getElementById('kaMenuTrigger');
            if (kaMenuTrigger) {
                kaMenuTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    toggleKaDropdown();
                });
            }

            document.querySelectorAll('#v-pills-tab .nav-link').forEach(tabLink => {
                tabLink.addEventListener('shown.bs.tab', function() {
                    syncKaDropdownTrigger();
                    closeKaDropdown();
                });
                tabLink.addEventListener('click', function() {
                    setTimeout(() => {
                        syncKaDropdownTrigger();
                        closeKaDropdown();
                    }, 30);
                });
            });

            document.addEventListener('click', function(e) {
                if (kaMenuDropdown && !kaMenuDropdown.contains(e.target)) {
                    closeKaDropdown();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && kaMenuDropdown && kaMenuDropdown.classList.contains('is-open')) {
                    closeKaDropdown();
                    if (kaMenuTrigger) kaMenuTrigger.focus();
                }
            });
            // Search client-side Absensi Hari Ini
            const searchHariIni = document.getElementById('searchHariIni');
            if (searchHariIni) {
                searchHariIni.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    document.querySelectorAll('.ka-hari-ini-row').forEach(row => {
                        const txt = row.getAttribute('data-name') || '';
                        row.style.display = (!q || txt.indexOf(q) !== -1) ? '' : 'none';
                    });
                });
            }

            function toggleAll(source) {
                const checkboxes = document.querySelectorAll('.absen-check');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = source.checked;
                });
            }

            const checkAllHeader = document.getElementById('check-all-header');
            if (checkAllHeader) {
                checkAllHeader.addEventListener('change', function() {
                    toggleAll(this);
                    const checkAllOutside = document.getElementById('check-all');
                    if (checkAllOutside) checkAllOutside.checked = this.checked;
                });
            }

            const checkAllOutside = document.getElementById('check-all');
            if (checkAllOutside) {
                checkAllOutside.addEventListener('change', function() {
                    toggleAll(this);
                    const checkAllHeaderEl = document.getElementById('check-all-header');
                    if (checkAllHeaderEl) checkAllHeaderEl.checked = this.checked;
                });
            }

            document.querySelectorAll('.absen-check').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateCheckAllState();
                });
            });

            function updateCheckAllState() {
                const allCheckboxes = document.querySelectorAll('.absen-check');
                const checkedCheckboxes = document.querySelectorAll('.absen-check:checked');
                const checkAllHeaderEl = document.getElementById('check-all-header');
                const checkAllOutsideEl = document.getElementById('check-all');

                if (allCheckboxes.length === 0) return;

                const allChecked = allCheckboxes.length === checkedCheckboxes.length;
                const someChecked = checkedCheckboxes.length > 0;

                if (checkAllHeaderEl) {
                    checkAllHeaderEl.checked = allChecked;
                    checkAllHeaderEl.indeterminate = someChecked && !allChecked;
                }

                if (checkAllOutsideEl) {
                    checkAllOutsideEl.checked = allChecked;
                    checkAllOutsideEl.indeterminate = someChecked && !allChecked;
                }
            }

            function activateTabFromHash() {
                const hash = window.location.hash;
                if (hash) {
                    const tabElement = document.querySelector(`[data-bs-target="${hash}"]`);
                    const tabPane = document.querySelector(hash);

                    if (tabElement && tabPane) {
                        document.querySelectorAll('#v-pills-tab .nav-link').forEach(link => {
                            link.classList.remove('active');
                            link.setAttribute('aria-selected', 'false');
                        });
                        document.querySelectorAll('#v-pills-tabContent .tab-pane').forEach(pane => {
                            pane.classList.remove('show', 'active');
                        });

                        tabElement.classList.add('active');
                        tabElement.setAttribute('aria-selected', 'true');
                        tabPane.classList.add('show', 'active');
                    }
                }
                syncKaDropdownTrigger();
            }

            activateTabFromHash();
            window.addEventListener('hashchange', activateTabFromHash);

            const successMessage = "{{ session('success') }}";
            const errorMessage = "{{ session('error') }}";

            if (successMessage) showToast('Berhasil!', successMessage, 'success');
            if (errorMessage) showToast('Error!', errorMessage, 'danger');

            updateCheckAllState();

            const filterRiwayatForm = document.getElementById('filterRiwayatForm');
            if (filterRiwayatForm) {
                filterRiwayatForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    loadRiwayatData();
                });
            }
        });

        function loadRiwayatData() {
            const tanggalDari = document.getElementById('tanggal_dari').value;
            const tanggalSampai = document.getElementById('tanggal_sampai').value;
            const filterSiswa = document.getElementById('filter_siswa_riwayat').value;

            if (!tanggalDari) {
                showToast('Peringatan', 'Silakan pilih tanggal awal', 'warning');
                return;
            }

            const riwayatBody = document.getElementById('riwayatBody');
            riwayatBody.innerHTML = `
                <tr>
                    <td colspan="5" class="ka-empty-td text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </td>
                </tr>
            `;

            fetch(`{{ route('iduka.get-riwayat-absen') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    tanggal_dari: tanggalDari,
                    tanggal_sampai: tanggalSampai,
                    siswa_id: filterSiswa
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderRiwayatTable(data.data);
                } else {
                    riwayatBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="ka-empty-td text-muted">${data.message || 'Tidak ada data'}</td>
                        </tr>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                riwayatBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="ka-empty-td text-danger">Terjadi kesalahan: ${error.message}</td>
                    </tr>
                `;
            });
        }

        function renderRiwayatTable(data) {
            const riwayatBody = document.getElementById('riwayatBody');

            if (!data || data.length === 0) {
                riwayatBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="ka-empty-td text-muted">Tidak ada data riwayat untuk periode yang dipilih</td>
                    </tr>
                `;
                return;
            }

            let html = '';
            data.forEach(item => {
                const nama = item.nama_siswa || 'Siswa';
                const inisial = nama.trim().charAt(0).toUpperCase() || 'S';
                html += `
                    <tr>
                        <td data-label="Tanggal" style="font-variant-numeric:tabular-nums;">${item.tanggal}</td>
                        <td class="ka-td-student" data-label="Nama Siswa">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ka-avatar">${inisial}</span>
                                <div style="min-width:0;">
                                    <div class="ka-student-name">${nama}</div>
                                    <div class="ka-student-sub">${item.email || ''}</div>
                                </div>
                            </div>
                        </td>
                        <td data-label="Masuk" style="font-variant-numeric:tabular-nums;">
                            ${item.jam_masuk !== '-' ? `<span class="badge bg-success">${item.jam_masuk}</span>` : '<span class="badge bg-secondary">-</span>'}
                        </td>
                        <td data-label="Pulang" style="font-variant-numeric:tabular-nums;">
                            ${item.jam_pulang !== '-' ? `<span class="badge bg-info">${item.jam_pulang}</span>` : '<span class="badge bg-secondary">-</span>'}
                        </td>
                        <td data-label="Status">
                            <span class="badge ${getStatusBadgeClass(item.status)}">
                                ${ucfirst(item.status.replace('_', ' '))}
                            </span>
                        </td>
                    </tr>
                `;
            });

            riwayatBody.innerHTML = html;
        }

        function getStatusBadgeClass(status) {
            switch(status) {
                case 'tepat_waktu': return 'bg-success';
                case 'terlambat': return 'bg-warning';
                case 'izin': return 'bg-info';
                case 'sakit': return 'bg-danger';
                case 'alpha': return 'bg-danger';
                case 'ditolak': return 'bg-danger';
                default: return 'bg-secondary';
            }
        }

        function ucfirst(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    </script>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.select2').each(function() {
                $(this).select2({
                    dropdownParent: $(this).closest('.modal').length ? $(this).closest('.modal') :
                        $(this).parent(),
                    placeholder: "-- Pilih IDUKA --",
                    allowClear: true,
                    width: '100%',
                    dropdownPosition: 'below'
                });
            });

            $('#iduka_id').on('change', function() {
                const idukaId = $(this).val();

                if (idukaId) {
                    $.ajax({
                        url: `/iduka/get-data/${idukaId}`,
                        method: 'GET',
                        success: function(data) {
                            if (data.error) {
                                alert(data.error);
                            } else {
                                $('input[name="latitude"]').val(data.latitude || '');
                                $('input[name="longitude"]').val(data.longitude || '');
                                $('input[name="radius"]').val(data.radius || '');
                                $('input[name="jam_masuk"]').val(data.jam_masuk || '08:00');
                                $('input[name="jam_pulang"]').val(data.jam_pulang || '15:00');
                            }
                        },
                        error: function() {
                            console.error('Gagal mengambil data IDUKA.');
                        }
                    });
                } else {
                    $('input[name="latitude"]').val('');
                    $('input[name="longitude"]').val('');
                    $('input[name="radius"]').val('');
                    $('input[name="jam_masuk"]').val('08:00');
                    $('input[name="jam_pulang"]').val('15:00');
                }
            });

            function loadHolidaysFor(idukaId) {
                if (!idukaId) {
                    $('#holidaysList').html('<div class="text-danger">Pilih IDUKA terlebih dahulu.</div>');
                    return;
                }

                $('#holidaysList').html('<div class="text-center py-3"><div class="spinner-border text-primary" role="status"></div></div>');

                $.get(`/iduka/holidays/${idukaId}`, function(res) {
                    if (!res.success) {
                        $('#holidaysList').html('<div class="text-danger">Gagal memuat data.</div>');
                        return;
                    }

                    const data = res.data;
                    if (!data || data.length === 0) {
                        $('#holidaysList').html('<div class="text-muted">Belum ada hari libur untuk IDUKA ini.</div>');
                        return;
                    }

                    let html = '<div class="table-responsive text-nowrap"><table class="table table-sm ka-resp-table"><thead><tr><th>Tanggal</th><th>Nama</th><th>Ulang</th><th>Aksi</th></tr></thead><tbody>';
                    data.forEach(item => {
                        const tanggal = new Date(item.date).toLocaleDateString('id-ID');
                        html += `<tr><td data-label="Tanggal">${tanggal}</td><td data-label="Nama">${item.name || '-'}</td><td data-label="Berulang">${item.recurring ? 'Ya' : 'Tidak'}</td><td data-label="Aksi"><button class="ka-act-btn ka-act-reject btn-delete-holiday" data-id="${item.id}">Hapus</button></td></tr>`;
                    });
                    html += '</tbody></table></div>';

                    $('#holidaysList').html(html);
                }).fail(function() {
                    $('#holidaysList').html('<div class="text-danger">Gagal memuat data (network).</div>');
                });
            }

            $('#btnLoadHolidays').on('click', function(e) {
                e.preventDefault();
                const idukaId = $('#holiday_iduka_id').val() || $('#iduka_id').val();
                if (!idukaId) {
                    alert('Pilih IDUKA terlebih dahulu');
                    return;
                }

                $('#holiday_form_iduka_id').val(idukaId);
                $('#holidayFormContainer').show();
                loadHolidaysFor(idukaId);
            });

            $('#holidayForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const payload = {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    iduka_id: $('#holiday_form_iduka_id').val(),
                    date: form.find('input[name="date"]').val(),
                    name: form.find('input[name="name"]').val(),
                    recurring: form.find('input[name="recurring"]')[0].checked ? 1 : 0
                };

                $.post('/iduka/holidays', payload, function() {
                    loadHolidaysFor(payload.iduka_id);
                    form[0].reset();
                }).fail(function(xhr) {
                    alert('Gagal menyimpan hari libur: ' + (xhr.responseJSON?.message || 'error'));
                });
            });

            $(document).on('click', '.btn-delete-holiday', function() {
                if (!confirm('Hapus hari libur ini?')) return;
                const id = $(this).data('id');
                const token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: '/iduka/holidays/' + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    success: function() {
                        const idukaId = $('#holiday_iduka_id').val() || $('#iduka_id').val();
                        loadHolidaysFor(idukaId);
                    },
                    error: function() {
                        alert('Gagal menghapus hari libur');
                    }
                });
            });
        });
    </script>
@endpush
