@extends('layout.main')

@section('content')
<style>
#monitoringPage {
    --mon-bg: #ffffff;
    --mon-surface: #f8fafc;
    --mon-border: #e2e8f0;
    --mon-border-strong: #cbd5e1;
    --mon-text: #0f172a;
    --mon-body: #334155;
    --mon-muted: #64748b;
    --mon-primary: #2563eb;
    --mon-primary-hover: #1d4ed8;
    --mon-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 100%;
    overflow-x: clip;
}

/* ---- Session Alerts ---- */
#monitoringPage .mon-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    border-radius: 12px;
    border: 1px solid;
    margin-bottom: 16px;
    font-size: 13.5px;
}
#monitoringPage .mon-alert-success {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
#monitoringPage .mon-alert-error {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

/* ---- Page Header ---- */
#monitoringPage .mon-header-card {
    background: var(--mon-bg);
    border: 1px solid var(--mon-border);
    border-radius: 12px;
    box-shadow: var(--mon-shadow);
    padding: 16px 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#monitoringPage .mon-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#monitoringPage .mon-icon-box {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #ecfeff;
    border: 1px solid #a5f3fc;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#monitoringPage .mon-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--mon-text);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
}
#monitoringPage .mon-sub {
    font-size: 13px;
    color: var(--mon-muted);
    margin: 2px 0 0;
}

/* ---- Buttons (Exempt from global app.css .btn !important overrides) ---- */
#monitoringPage .mon-btn-primary,
.mon-modal .mon-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    background: var(--mon-primary, #2563eb);
    border: 1px solid var(--mon-primary, #2563eb);
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringPage .mon-btn-primary:hover,
.mon-modal .mon-btn-primary:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    color: #ffffff;
    text-decoration: none;
}
#monitoringPage .mon-btn-outline,
.mon-modal .mon-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 13px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringPage .mon-btn-outline:hover,
.mon-modal .mon-btn-outline:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
    text-decoration: none;
}
.mon-modal .mon-btn-danger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 15px;
    border-radius: 8px;
    background: #dc2626;
    border: 1px solid #dc2626;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.mon-modal .mon-btn-danger:hover {
    background: #b91c1c;
    border-color: #b91c1c;
}

/* ---- KPI Stats Grid (Kepsek / Hubin) ---- */
#monitoringPage .mon-kpi-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
#monitoringPage .mon-kpi-card {
    background: var(--mon-bg);
    border: 1px solid var(--mon-border);
    border-radius: 12px;
    box-shadow: var(--mon-shadow);
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 10px;
}
#monitoringPage .mon-kpi-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}
#monitoringPage .mon-kpi-label {
    font-size: 12.5px;
    font-weight: 500;
    color: var(--mon-muted);
    line-height: 1.35;
}
#monitoringPage .mon-kpi-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: var(--mon-surface);
    border: 1px solid var(--mon-border);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#monitoringPage .mon-kpi-bottom {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
}
#monitoringPage .mon-kpi-num {
    font-size: 22px;
    font-weight: 700;
    color: var(--mon-text);
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.02em;
}
#monitoringPage .mon-kpi-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 9px;
    border-radius: 7px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
#monitoringPage .mon-kpi-link:hover {
    background: #fee2e2;
    border-color: #fca5a5;
}

/* ---- Main Monitoring Card (Toolbar + Data + Pagination) ---- */
#monitoringPage .mon-main-card {
    background: var(--mon-bg);
    border: 1px solid var(--mon-border);
    border-radius: 12px;
    box-shadow: var(--mon-shadow);
    overflow: hidden;
    width: 100%;
}
#monitoringPage .mon-toolbar {
    padding: 15px 20px;
    border-bottom: 1px solid var(--mon-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#monitoringPage .mon-toolbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
#monitoringPage .mon-card-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--mon-text);
    margin: 0;
}
#monitoringPage .mon-count-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 9999px;
    background: var(--mon-surface);
    border: 1px solid var(--mon-border);
    color: var(--mon-body);
    font-size: 12px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
}
#monitoringPage .mon-search-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#monitoringPage .mon-search-input-wrap {
    position: relative;
    width: 240px;
    max-width: 100%;
}
#monitoringPage .mon-search-input-wrap svg {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
}
#monitoringPage .mon-search-input {
    width: 100%;
    height: 36px;
    padding: 0 11px 0 33px;
    border: 1px solid var(--mon-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13px;
    color: var(--mon-text);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#monitoringPage .mon-search-input::placeholder {
    color: #94a3b8;
}
#monitoringPage .mon-search-input:focus {
    outline: none;
    border-color: var(--mon-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#monitoringPage .mon-search-btns {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* ---- Desktop Table (>= 768px) ---- */
#monitoringPage .mon-table-wrap {
    display: none;
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#monitoringPage .mon-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    margin: 0;
}
#monitoringPage .mon-table thead th {
    background: var(--mon-surface);
    color: var(--mon-muted);
    font-size: 11.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 11px 14px;
    border-bottom: 1px solid var(--mon-border);
    white-space: nowrap;
}
#monitoringPage .mon-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.15s ease;
}
#monitoringPage .mon-table tbody tr:last-child {
    border-bottom: none;
}
#monitoringPage .mon-table tbody tr:hover {
    background-color: var(--mon-surface);
}
#monitoringPage .mon-table tbody td {
    padding: 12px 14px;
    color: var(--mon-body);
    vertical-align: middle;
}
#monitoringPage .mon-row-num {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--mon-muted);
    font-variant-numeric: tabular-nums;
}
#monitoringPage .mon-cell-primary {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--mon-text);
    line-height: 1.35;
}
#monitoringPage .mon-cell-secondary {
    font-size: 12px;
    color: var(--mon-muted);
    line-height: 1.35;
    margin-top: 2px;
}
#monitoringPage .mon-badge-qty {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 3px 9px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}
#monitoringPage .mon-photo-wrap {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    flex-wrap: wrap;
}
#monitoringPage .mon-photo-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    height: 28px;
    padding: 0 9px;
    border-radius: 7px;
    background: #ffffff;
    border: 1px solid var(--mon-border-strong);
    color: var(--mon-body);
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}
#monitoringPage .mon-photo-btn:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #1d4ed8;
}
#monitoringPage .mon-act-group {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
}
#monitoringPage .mon-act-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border-radius: 7px;
    border: 1px solid var(--mon-border);
    background: #ffffff;
    color: var(--mon-body);
    font-size: 12.5px;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringPage .mon-act-btn:hover {
    background: var(--mon-surface);
    border-color: var(--mon-border-strong);
    color: var(--mon-text);
    text-decoration: none;
}
#monitoringPage .mon-act-edit:hover {
    background: #fffbeb;
    border-color: #fde68a;
    color: #b45309;
}
#monitoringPage .mon-act-delete {
    color: #dc2626;
}
#monitoringPage .mon-act-delete:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

/* ---- Mobile Card List (< 768px) ---- */
#monitoringPage .mon-mobile-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 13px 14px;
}
#monitoringPage .mon-mobile-item {
    border: 1px solid var(--mon-border);
    border-radius: 12px;
    padding: 13px 14px;
    background: #ffffff;
}
#monitoringPage .mon-m-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}
#monitoringPage .mon-m-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-bottom: 9px;
}
#monitoringPage .mon-m-meta-box {
    background: var(--mon-surface);
    border: 1px solid var(--mon-border);
    border-radius: 8px;
    padding: 7px 9px;
}
#monitoringPage .mon-m-label {
    font-size: 11px;
    font-weight: 600;
    color: var(--mon-muted);
    margin-bottom: 2px;
}
#monitoringPage .mon-m-val {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--mon-text);
    line-height: 1.3;
    word-break: break-word;
}
#monitoringPage .mon-m-subval {
    font-size: 11px;
    color: var(--mon-muted);
    line-height: 1.3;
    margin-top: 1px;
}
#monitoringPage .mon-m-note {
    font-size: 12.5px;
    color: var(--mon-body);
    line-height: 1.45;
    margin: 0 0 10px;
    padding: 8px 10px;
    border-radius: 8px;
    background: var(--mon-surface);
    border: 1px solid #f1f5f9;
}
#monitoringPage .mon-m-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    padding-top: 9px;
    border-top: 1px solid #f1f5f9;
}
#monitoringPage .mon-m-foot .mon-act-btn {
    height: 34px;
    padding: 0 10px;
}
#monitoringPage .mon-m-foot .mon-photo-btn {
    height: 32px;
}

/* ---- Empty State & Pagination Footer ---- */
#monitoringPage .mon-empty {
    padding: 40px 20px;
    text-align: center;
    color: var(--mon-muted);
}
#monitoringPage .mon-footer {
    padding: 13px 20px;
    background: var(--mon-surface);
    border-top: 1px solid var(--mon-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#monitoringPage .mon-footer-info {
    font-size: 12.5px;
    color: var(--mon-muted);
    font-variant-numeric: tabular-nums;
}

/* ---- Modals (Shadcn Style) ---- */
.mon-modal .modal-content {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.16);
    overflow: hidden;
}
.mon-modal .modal-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 15px 18px;
}
.mon-modal .modal-title {
    font-size: 15px;
    font-weight: 600;
    color: #0f172a;
}
.mon-modal .modal-body {
    padding: 18px;
}
.mon-modal .modal-footer {
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    padding: 12px 18px;
}
.mon-modal-img-wrap {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
}
.mon-modal-img-wrap img {
    max-height: 70vh;
    width: auto;
    max-width: 100%;
    border-radius: 8px;
    object-fit: contain;
}
.mon-modal-desktop {
    display: none;
}
.mon-modal-mobile {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.mon-guru-card {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 12px;
    background: #ffffff;
}

/* ---- Responsive Breakpoints ---- */
@media (min-width: 768px) {
    #monitoringPage .mon-table-wrap {
        display: block;
    }
    #monitoringPage .mon-mobile-list {
        display: none;
    }
    .mon-modal-desktop {
        display: block;
    }
    .mon-modal-mobile {
        display: none;
    }
}

@media (max-width: 991.98px) {
    #monitoringPage .mon-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
}

@media (max-width: 767.98px) {
    #monitoringPage .mon-header-card {
        padding: 14px 15px;
    }
    #monitoringPage .mon-header-card .mon-btn-primary {
        width: 100%;
    }
    #monitoringPage .mon-toolbar {
        padding: 13px 14px;
        flex-direction: column;
        align-items: stretch;
    }
    #monitoringPage .mon-toolbar-left {
        justify-content: space-between;
    }
    #monitoringPage .mon-search-form {
        width: 100%;
    }
    #monitoringPage .mon-search-input-wrap {
        width: 100%;
    }
    #monitoringPage .mon-search-btns {
        width: 100%;
    }
    #monitoringPage .mon-search-btns > * {
        flex: 1 1 auto;
    }
    #monitoringPage .mon-footer {
        padding: 12px 14px;
        justify-content: center;
    }
    #monitoringPage .mon-footer-info {
        width: 100%;
        text-align: center;
    }
}

@media (max-width: 1199.98px) {
    #monitoringPage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>

<div id="monitoringPage" class="container-xxl flex-grow-1 container-p-y">

    {{-- Session Alerts --}}
    @if (session('success'))
        <div class="mon-alert mon-alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span class="flex-grow-1">{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="mon-alert mon-alert-error alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <span class="flex-grow-1">{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="mon-header-card">
        <div class="mon-header-left">
            <div class="mon-icon-box" aria-hidden="true">
                <x-guru-icon-3d name="monitoring" size="26" />
            </div>
            <div style="min-width:0;">
                <h4 class="mon-title">Monitoring IDUKA</h4>
                <p class="mon-sub">Dokumentasi kunjungan pembimbing dan evaluasi tempat PKL</p>
            </div>
        </div>
        @if (in_array(auth()->user()->role, ['kaprog', 'guru']))
            <a href="{{ route('monitoring.create') }}" class="mon-btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Monitoring</span>
            </a>
        @endif
    </div>

    {{-- Ringkasan Statistik (Role Kepsek & Hubin) --}}
    @if (in_array(auth()->user()->role, ['kepsek', 'hubin']))
        <div class="mon-kpi-grid">
            <div class="mon-kpi-card">
                <div class="mon-kpi-top">
                    <span class="mon-kpi-label">Total Monitoring</span>
                    <span class="mon-kpi-icon" aria-hidden="true">
                        <x-guru-icon-3d name="rekap" size="20" />
                    </span>
                </div>
                <div class="mon-kpi-bottom">
                    <span class="mon-kpi-num">{{ $totalMonitoring }}</span>
                </div>
            </div>

            <div class="mon-kpi-card">
                <div class="mon-kpi-top">
                    <span class="mon-kpi-label">Total IDUKA</span>
                    <span class="mon-kpi-icon" aria-hidden="true">
                        <x-guru-icon-3d name="school" size="20" />
                    </span>
                </div>
                <div class="mon-kpi-bottom">
                    <span class="mon-kpi-num">{{ $totalIduka }}</span>
                </div>
            </div>

            <div class="mon-kpi-card">
                <div class="mon-kpi-top">
                    <span class="mon-kpi-label">IDUKA Termonitor</span>
                    <span class="mon-kpi-icon" aria-hidden="true">
                        <x-guru-icon-3d name="checkin" size="20" />
                    </span>
                </div>
                <div class="mon-kpi-bottom">
                    <span class="mon-kpi-num">{{ $totalIdukaWithMonitoring }}</span>
                </div>
            </div>

            <div class="mon-kpi-card">
                <div class="mon-kpi-top">
                    <span class="mon-kpi-label">Belum Termonitor</span>
                    <span class="mon-kpi-icon" aria-hidden="true">
                        <x-guru-icon-3d name="history" size="20" />
                    </span>
                </div>
                <div class="mon-kpi-bottom">
                    <span class="mon-kpi-num">{{ $totalIdukaWithoutMonitoring }}</span>
                </div>
            </div>

            <div class="mon-kpi-card">
                <div class="mon-kpi-top">
                    <span class="mon-kpi-label">Perkiraan Siswa Diterima</span>
                    <span class="mon-kpi-icon" aria-hidden="true">
                        <x-guru-icon-3d name="siswa" size="20" />
                    </span>
                </div>
                <div class="mon-kpi-bottom">
                    <span class="mon-kpi-num">{{ $totalPerkiraanSiswa }}</span>
                </div>
            </div>

            <div class="mon-kpi-card">
                <div class="mon-kpi-top">
                    <span class="mon-kpi-label">Petugas Belum Monitoring</span>
                    <span class="mon-kpi-icon" aria-hidden="true">
                        <x-guru-icon-3d name="teacher" size="20" />
                    </span>
                </div>
                <div class="mon-kpi-bottom">
                    <span class="mon-kpi-num">{{ $guruBelumMonitoring }}</span>
                    <button type="button" class="mon-kpi-link" data-bs-toggle="modal"
                        data-bs-target="#modalBelumMonitoring">
                        <span>Lihat Daftar</span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Unified Data Card (Toolbar Filter + Desktop Table + Mobile Cards + Pagination) --}}
    <div class="mon-main-card">
        <div class="mon-toolbar">
            <div class="mon-toolbar-left">
                <h5 class="mon-card-title">Data Monitoring</h5>
                <span class="mon-count-pill">{{ $monitoring->total() }} Data</span>
            </div>

            <form method="GET" action="{{ route('monitoring.index') }}" class="mon-search-form">
                <div class="mon-search-input-wrap">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="nama_iduka" value="{{ request('nama_iduka') }}"
                        class="mon-search-input" placeholder="Cari nama IDUKA..." autocomplete="off">
                </div>
                <div class="mon-search-btns">
                    <button type="submit" class="mon-btn-primary">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span>Cari</span>
                    </button>
                    <a href="{{ route('monitoring.index') }}" class="mon-btn-outline">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </form>
        </div>

        {{-- Desktop & Tablet Table (>= 768px) --}}
        <div class="mon-table-wrap">
            <table class="mon-table">
                <thead>
                    <tr>
                        <th style="width:52px;" class="text-center">No</th>
                        <th>Pemonitoring</th>
                        <th>Nama IDUKA</th>
                        <th>Saran / Catatan</th>
                        <th class="text-center">Perkiraan Siswa</th>
                        <th class="text-center">Foto</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($monitoring as $index => $item)
                        @php
                            $fotoList = $item->foto ? (json_decode($item->foto, true) ?: []) : [];
                            $namaIdukaItem = $item->iduka->nama ?? '-';
                        @endphp
                        <tr>
                            <td class="text-center">
                                <span class="mon-row-num">{{ $monitoring->firstItem() + $index }}</span>
                            </td>
                            <td>
                                <div class="mon-cell-primary">{{ $item->guru->nama ?? '-' }}</div>
                                <div class="mon-cell-secondary">{{ $item->guru->konke->name_konke ?? '-' }}</div>
                            </td>
                            <td style="max-width:220px;">
                                <div class="mon-cell-primary">{{ $namaIdukaItem }}</div>
                                <div class="mon-cell-secondary">{{ $item->iduka->alamat ?? '-' }}</div>
                            </td>
                            <td style="max-width:240px;">
                                <span style="font-size:13px;line-height:1.45;">
                                    {{ Str::limit($item->saran, 100) ?: '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="mon-badge-qty">{{ $item->perikiraan_siswa_diterima ?? '-' }} siswa</span>
                            </td>
                            <td class="text-center">
                                @if (count($fotoList) > 0)
                                    <div class="mon-photo-wrap">
                                        @foreach ($fotoList as $fIdx => $foto)
                                            <button type="button" class="mon-photo-btn"
                                                data-src="{{ asset($foto) }}"
                                                data-title="{{ $namaIdukaItem }}"
                                                onclick="showImage(this.dataset.src, this.dataset.title)">
                                                <i class="bi bi-image" aria-hidden="true"></i>
                                                <span>{{ count($fotoList) > 1 ? 'Foto ' . ($fIdx + 1) : 'Lihat' }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center" style="font-variant-numeric:tabular-nums;white-space:nowrap;">
                                <span class="mon-cell-secondary" style="margin-top:0;">
                                    {{ \Carbon\Carbon::parse($item->tgl)->format('d-m-Y') }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="mon-act-group">
                                    <a href="{{ route('monitoring.show', $item->id) }}"
                                        class="mon-act-btn" title="Lihat Detail" aria-label="Lihat Detail {{ $namaIdukaItem }}">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    @if (in_array(auth()->user()->role, ['guru', 'kaprog']))
                                        <a href="{{ route('monitoring.edit', $item->id) }}"
                                            class="mon-act-btn mon-act-edit" title="Edit Data" aria-label="Edit {{ $namaIdukaItem }}">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <button type="button" class="mon-act-btn mon-act-delete"
                                            title="Hapus Data" aria-label="Hapus {{ $namaIdukaItem }}"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $namaIdukaItem }}"
                                            onclick="confirmDelete(this.dataset.id, this.dataset.name)">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="mon-empty">
                                <div class="d-inline-flex mb-2" aria-hidden="true">
                                    <x-guru-icon-3d name="monitoring" size="42" />
                                </div>
                                <div style="font-weight:600;color:#0f172a;margin-bottom:3px;">Belum ada data monitoring</div>
                                <div style="font-size:13px;">Data kunjungan monitoring akan tampil di sini setelah ditambahkan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Card List (< 768px) --}}
        <div class="mon-mobile-list">
            @forelse ($monitoring as $index => $item)
                @php
                    $fotoList = $item->foto ? (json_decode($item->foto, true) ?: []) : [];
                    $namaIdukaItem = $item->iduka->nama ?? '-';
                @endphp
                <div class="mon-mobile-item">
                    <div class="mon-m-head">
                        <div style="min-width:0;flex:1 1 auto;">
                            <div class="mon-cell-secondary" style="margin-top:0;margin-bottom:2px;">
                                Monitoring #{{ $monitoring->firstItem() + $index }}
                            </div>
                            <div class="mon-cell-primary">{{ $namaIdukaItem }}</div>
                            <div class="mon-cell-secondary">{{ $item->iduka->alamat ?? '-' }}</div>
                        </div>
                        <span class="mon-badge-qty">{{ $item->perikiraan_siswa_diterima ?? '-' }} siswa</span>
                    </div>

                    <div class="mon-m-grid">
                        <div class="mon-m-meta-box">
                            <div class="mon-m-label">Pemonitoring</div>
                            <div class="mon-m-val">{{ $item->guru->nama ?? '-' }}</div>
                            <div class="mon-m-subval">{{ $item->guru->konke->name_konke ?? '-' }}</div>
                        </div>
                        <div class="mon-m-meta-box">
                            <div class="mon-m-label">Tanggal</div>
                            <div class="mon-m-val" style="font-variant-numeric:tabular-nums;">
                                {{ \Carbon\Carbon::parse($item->tgl)->format('d-m-Y') }}
                            </div>
                        </div>
                    </div>

                    @if ($item->saran)
                        <div class="mon-m-note">
                            <span class="mon-m-label d-block">Saran / Catatan</span>
                            {{ Str::limit($item->saran, 110) }}
                        </div>
                    @endif

                    <div class="mon-m-foot">
                        <div class="mon-photo-wrap">
                            @if (count($fotoList) > 0)
                                @foreach ($fotoList as $fIdx => $foto)
                                    <button type="button" class="mon-photo-btn"
                                        data-src="{{ asset($foto) }}"
                                        data-title="{{ $namaIdukaItem }}"
                                        onclick="showImage(this.dataset.src, this.dataset.title)">
                                        <i class="bi bi-image" aria-hidden="true"></i>
                                        <span>{{ count($fotoList) > 1 ? 'Foto ' . ($fIdx + 1) : 'Foto' }}</span>
                                    </button>
                                @endforeach
                            @else
                                <span style="font-size:12px;color:#94a3b8;">Tanpa foto</span>
                            @endif
                        </div>

                        <div class="mon-act-group">
                            <a href="{{ route('monitoring.show', $item->id) }}"
                                class="mon-act-btn" title="Lihat Detail">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                                <span>Detail</span>
                            </a>
                            @if (in_array(auth()->user()->role, ['guru', 'kaprog']))
                                <a href="{{ route('monitoring.edit', $item->id) }}"
                                    class="mon-act-btn mon-act-edit" title="Edit">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <button type="button" class="mon-act-btn mon-act-delete"
                                    title="Hapus"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $namaIdukaItem }}"
                                    onclick="confirmDelete(this.dataset.id, this.dataset.name)">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="mon-empty">
                    <div class="d-inline-flex mb-2" aria-hidden="true">
                        <x-guru-icon-3d name="monitoring" size="42" />
                    </div>
                    <div style="font-weight:600;color:#0f172a;margin-bottom:3px;">Belum ada data monitoring</div>
                    <div style="font-size:13px;">Data kunjungan monitoring akan tampil di sini setelah ditambahkan.</div>
                </div>
            @endforelse
        </div>

        @if ($monitoring->hasPages())
            <div class="mon-footer">
                <div class="mon-footer-info">
                    Menampilkan <strong>{{ $monitoring->firstItem() }} – {{ $monitoring->lastItem() }}</strong>
                    dari <strong>{{ $monitoring->total() }}</strong> data
                </div>
                <div>
                    {{ $monitoring->appends(request()->query())->onEachSide(1)->links('components.pagination-compact') }}
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Modal Pratinjau Foto --}}
<div class="modal fade mon-modal" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Foto Monitoring</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mon-modal-img-wrap">
                    <img id="modalImage" src="" alt="Foto Monitoring">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="mon-btn-outline" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Daftar Petugas Belum Monitoring --}}
<div class="modal fade mon-modal" id="modalBelumMonitoring" tabindex="-1"
    aria-labelledby="modalBelumMonitoringLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="modal-title mb-0" id="modalBelumMonitoringLabel">Pembimbing Belum Monitoring</h5>
                    <span class="badge bg-danger">{{ $guruBelumMonitoringData->count() }} Petugas</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @if ($guruBelumMonitoringData->isNotEmpty())
                    <div class="mon-modal-desktop">
                        <div class="table-responsive" style="overflow-x:auto;">
                            <table class="table table-hover mb-0" style="font-size:13.5px;">
                                <thead>
                                    <tr>
                                        <th style="width:52px;">No</th>
                                        <th>Nama</th>
                                        <th>NIP</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($guruBelumMonitoringData as $i => $guru)
                                        <tr>
                                            <td class="text-muted fw-semibold">{{ $i + 1 }}</td>
                                            <td class="fw-semibold" style="color:#0f172a;">{{ $guru->name ?? '-' }}</td>
                                            <td style="font-variant-numeric:tabular-nums;">{{ $guru->nip ?? '-' }}</td>
                                            <td class="text-muted">{{ $guru->email ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mon-modal-mobile">
                        @foreach ($guruBelumMonitoringData as $i => $guru)
                            <div class="mon-guru-card">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <span style="font-size:13.5px;font-weight:600;color:#0f172a;">{{ $guru->name ?? '-' }}</span>
                                    <span style="font-size:11.5px;font-weight:600;color:#64748b;">#{{ $i + 1 }}</span>
                                </div>
                                <div style="font-size:12px;color:#475569;font-variant-numeric:tabular-nums;">
                                    NIP: {{ $guru->nip ?? '-' }}
                                </div>
                                <div style="font-size:12px;color:#64748b;word-break:break-word;">
                                    {{ $guru->email ?? '-' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted" style="font-size:13.5px;">
                        Semua guru/kaprog sudah membuat monitoring.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="mon-btn-outline" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade mon-modal" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2" style="font-size:13.5px;color:#334155;">
                    Apakah Anda yakin ingin menghapus data monitoring untuk <strong id="deleteItemName" style="color:#0f172a;"></strong>?
                </p>
                <p class="mb-0" style="font-size:12.5px;color:#dc2626;">
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="mon-btn-outline" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="mon-btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showImage(imageUrl, title) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('imageModalLabel').textContent = 'Foto Monitoring - ' + title;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('imageModal')).show();
}

function confirmDelete(id, name) {
    document.getElementById('deleteItemName').textContent = name;
    document.getElementById('deleteForm').action = '/monitoring/' + id;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
}
</script>
@endpush
