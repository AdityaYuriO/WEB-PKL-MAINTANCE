@php
    $guruDisplayName = Auth::user()->guru->nama ?? Auth::user()->profile->nama ?? Auth::user()->name;
    $guruRadius = $lokasiSekolah['radius'] ?? 1000;
@endphp

<style>
#guruDashPage {
    --gd-bg: #ffffff;
    --gd-muted: #f8fafc;
    --gd-border: #e2e8f0;
    --gd-border-strong: #cbd5e1;
    --gd-text: #0f172a;
    --gd-text-body: #334155;
    --gd-text-muted: #64748b;
    --gd-text-soft: #94a3b8;
    --gd-primary: #2563eb;
    --gd-radius: 16px;
    --gd-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
}

/* ---- Card Primitive ---- */
#guruDashPage .gd-card {
    background-color: var(--gd-bg);
    border: 1px solid var(--gd-border);
    border-radius: var(--gd-radius);
    box-shadow: var(--gd-shadow);
    margin-bottom: 16px;
    overflow: hidden;
}
#guruDashPage .gd-card-header {
    padding: 14px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    background-color: #ffffff;
}
#guruDashPage .gd-card-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
#guruDashPage .gd-card-title {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--gd-text);
    margin: 0;
    letter-spacing: -0.015em;
}
#guruDashPage .gd-card-body {
    padding: 18px 20px;
}

/* ---- Hero Identity + Attendance Card ---- */
#guruDashPage .gd-hero-top {
    padding: 18px 20px 16px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#guruDashPage .gd-identity {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    flex: 1 1 240px;
}
#guruDashPage .gd-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruDashPage .gd-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    margin: 0 0 3px;
}
#guruDashPage .gd-name {
    font-size: 16.5px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1.3;
    overflow-wrap: break-word;
}
#guruDashPage .gd-clock-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#guruDashPage .gd-clock-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 9999px;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
#guruDashPage .gd-clock-pill svg {
    color: #2563eb;
    flex-shrink: 0;
}

/* ---- Attendance Action Grid (3D Icon on Top + Centered Label) ---- */
#guruDashPage .gd-absen-zone {
    padding: 16px 20px 18px;
}
#guruDashPage .gd-absen-hint {
    font-size: 12.5px;
    color: #64748b;
    margin: 0 0 12px;
}
#guruDashPage .gd-absen-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    align-items: start;
}
#guruDashPage .gd-absen-grid.is-single {
    grid-template-columns: minmax(0, 260px);
    justify-content: center;
}
#guruDashPage .gd-tile-btn {
    width: 100%;
    min-height: 102px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    gap: 8px;
    padding: 12px 8px;
    border-radius: 14px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    text-align: center;
    color: #0f172a;
    transition: transform 0.14s ease, background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#guruDashPage .gd-tile-btn:hover:not(:disabled) {
    background-color: #f8fafc;
    border-color: #e2e8f0;
    transform: translateY(-1px);
}
#guruDashPage .gd-tile-btn:focus-visible {
    outline: 2px solid #93c5fd;
    outline-offset: 1px;
}
#guruDashPage .gd-tile-btn:active:not(:disabled) {
    transform: scale(0.97);
}
#guruDashPage .gd-tile-btn:disabled {
    opacity: 0.72;
    cursor: not-allowed;
}
#guruDashPage .gd-tile-icon {
    width: 52px;
    height: 52px;
    border-radius: 15px;
    border: 1px solid #e2e8f0;
    background-color: #f8fafc;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
}
#guruDashPage .gd-tile-btn-primary .gd-tile-icon {
    background-color: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
}
#guruDashPage .gd-tile-btn-primary:hover:not(:disabled) {
    background-color: #eff6ff;
    border-color: #dbeafe;
}
#guruDashPage .gd-tile-btn-primary:hover:not(:disabled) .gd-tile-icon {
    background-color: #ffffff;
    border-color: #93c5fd;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12);
}
#guruDashPage .gd-tile-btn-warning .gd-tile-icon {
    background-color: #fffbeb;
    border-color: #fde68a;
    color: #b45309;
}
#guruDashPage .gd-tile-btn-warning:hover:not(:disabled) {
    background-color: #fffbeb;
    border-color: #fef3c7;
}
#guruDashPage .gd-tile-btn-warning:hover:not(:disabled) .gd-tile-icon {
    background-color: #ffffff;
    border-color: #fcd34d;
    box-shadow: 0 2px 8px rgba(217, 119, 6, 0.12);
}
#guruDashPage .gd-tile-btn-info .gd-tile-icon {
    background-color: #ecfeff;
    border-color: #a5f3fc;
    color: #0e7490;
}
#guruDashPage .gd-tile-btn-info:hover:not(:disabled) {
    background-color: #ecfeff;
    border-color: #cffafe;
}
#guruDashPage .gd-tile-btn-info:hover:not(:disabled) .gd-tile-icon {
    background-color: #ffffff;
    border-color: #67e8f9;
    box-shadow: 0 2px 8px rgba(6, 182, 212, 0.12);
}
#guruDashPage .gd-tile-btn-neutral .gd-tile-icon {
    background-color: #f8fafc;
    border-color: #e2e8f0;
    color: #334155;
}
#guruDashPage .gd-tile-btn-neutral:hover:not(:disabled) .gd-tile-icon {
    background-color: #ffffff;
    border-color: #cbd5e1;
}
#guruDashPage .gd-tile-btn-done {
    background-color: #f0fdf4;
    border-color: #dcfce7;
    cursor: default;
}
#guruDashPage .gd-tile-btn-done .gd-tile-icon {
    background-color: #ffffff;
    border-color: #bbf7d0;
    color: #15803d;
}
#guruDashPage .gd-tile-text {
    width: 100%;
    min-width: 0;
}
#guruDashPage .gd-tile-title {
    display: block;
    font-size: 12.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.3;
    word-break: break-word;
    overflow-wrap: anywhere;
}
#guruDashPage .gd-tile-btn-done .gd-tile-title {
    color: #15803d;
}
#guruDashPage .gd-tile-sub {
    display: block;
    font-size: 11px;
    font-weight: 400;
    color: #64748b;
    margin-top: 2px;
    line-height: 1.3;
    word-break: break-word;
}

/* ---- Quick Access 4-Tile Strip ---- */
#guruDashPage .gd-quick-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
#guruDashPage .gd-quick-tile {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 15px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #0f172a;
    box-shadow: var(--gd-shadow);
    transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.14s ease, box-shadow 0.15s ease;
}
#guruDashPage .gd-quick-tile:hover {
    background-color: #f8fafc;
    border-color: #bfdbfe;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px -6px rgba(15, 23, 42, 0.10);
    text-decoration: none;
    color: #0f172a;
}
#guruDashPage .gd-quick-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruDashPage .gd-quick-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.25;
    margin: 0;
}
#guruDashPage .gd-quick-desc {
    font-size: 11.5px;
    color: #64748b;
    margin: 2px 0 0;
    line-height: 1.3;
}

/* ---- Today Status Grid ---- */
#guruDashPage .gd-today-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
#guruDashPage .gd-today-box {
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 14px;
}
#guruDashPage .gd-today-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruDashPage .gd-today-label {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    margin: 0 0 2px;
}
#guruDashPage .gd-today-status {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px;
}
#guruDashPage .gd-today-time {
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    font-variant-numeric: tabular-nums;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* ---- Location Cards ---- */
#guruDashPage .gd-loc-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 16px;
}
#guruDashPage .gd-loc-grid .gd-card {
    margin-bottom: 0;
    height: 100%;
    display: flex;
    flex-direction: column;
}
#guruDashPage .gd-loc-grid .gd-card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
#guruDashPage .gd-school-panel {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 13px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
#guruDashPage .gd-radius-box {
    background: #eff6ff;
    border: 1px solid #dbeafe;
    border-radius: 10px;
    padding: 10px 13px;
    font-size: 13px;
    color: #1e40af;
    display: flex;
    align-items: center;
    gap: 9px;
}

/* ---- Badges ---- */
#guruDashPage .ui-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 9999px;
    border: 1px solid;
    white-space: nowrap;
    line-height: 1.3;
}
#guruDashPage .ui-badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}
#guruDashPage .ui-badge-success  { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
#guruDashPage .ui-badge-success .ui-badge-dot { background: #22c55e; }
#guruDashPage .ui-badge-warning  { background: #fffbeb; border-color: #fde68a; color: #b45309; }
#guruDashPage .ui-badge-warning .ui-badge-dot { background: #f59e0b; }
#guruDashPage .ui-badge-info     { background: #ecfeff; border-color: #a5f3fc; color: #0e7490; }
#guruDashPage .ui-badge-info .ui-badge-dot { background: #06b6d4; }
#guruDashPage .ui-badge-primary  { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
#guruDashPage .ui-badge-primary .ui-badge-dot { background: #3b82f6; }
#guruDashPage .ui-badge-secondary{ background: #f8fafc; border-color: #e2e8f0; color: #475569; }
#guruDashPage .ui-badge-secondary .ui-badge-dot { background: #94a3b8; }

/* ---- History Table & Mobile List ---- */
#guruDashPage .gd-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#guruDashPage .gd-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}
#guruDashPage .gd-table thead th {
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
#guruDashPage .gd-table tbody td {
    padding: 12px 16px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
#guruDashPage .gd-table tbody tr:last-child td {
    border-bottom: none;
}
#guruDashPage .gd-table tbody tr:hover td {
    background: #f8fafc;
}
#guruDashPage .gd-mobile-hist {
    display: none;
    flex-direction: column;
    gap: 8px;
    padding: 12px 14px;
}
#guruDashPage .gd-hist-item {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 14px;
    background: #ffffff;
}
#guruDashPage .gd-hist-item-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
}
#guruDashPage .gd-hist-item-date {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
}
#guruDashPage .gd-hist-item-times {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    font-size: 12.5px;
    color: #475569;
    font-variant-numeric: tabular-nums;
}
#guruDashPage .gd-hist-item-note {
    margin-top: 6px;
    font-size: 12px;
    color: #64748b;
}
#guruDashPage .gd-empty {
    padding: 30px 16px;
    text-align: center;
    color: #94a3b8;
    font-size: 13px;
}

/* ---- Responsive Breakpoints ---- */
@media (max-width: 991.98px) {
    #guruDashPage .gd-quick-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    #guruDashPage .gd-loc-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    #guruDashPage .gd-hero-top {
        padding: 15px 16px 14px;
    }
    #guruDashPage .gd-absen-zone {
        padding: 14px 14px 16px;
    }
    #guruDashPage .gd-absen-grid {
        gap: 6px;
    }
    #guruDashPage .gd-tile-btn {
        padding: 10px 4px;
        gap: 6px;
    }
    #guruDashPage .gd-tile-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
    }
    #guruDashPage .gd-tile-title {
        font-size: 12px;
    }
    #guruDashPage .gd-tile-sub {
        font-size: 10.5px;
    }
    #guruDashPage .gd-card-header {
        padding: 13px 16px;
    }
    #guruDashPage .gd-card-body {
        padding: 15px 16px;
    }
    #guruDashPage .gd-today-grid {
        grid-template-columns: 1fr;
    }
    #guruDashPage .gd-table-wrap {
        display: none;
    }
    #guruDashPage .gd-mobile-hist {
        display: flex;
    }
}

@media (max-width: 319.98px) {
    #guruDashPage .gd-absen-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 479.98px) {
    #guruDashPage .gd-quick-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }
    #guruDashPage .gd-quick-tile {
        flex-direction: column;
        align-items: flex-start;
        padding: 12px;
        gap: 8px;
    }
    #guruDashPage .gd-quick-icon {
        width: 38px;
        height: 38px;
    }
    #guruDashPage .gd-name {
        font-size: 15px;
    }
}

/* ---- Shadcn/UI Modals: Izin/Sakit & Input Lokasi Manual ---- */
.gd-action-modal .modal-dialog {
    max-width: 480px;
}
.gd-action-modal .modal-content {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    box-shadow: 0 20px 44px -12px rgba(15, 23, 42, 0.20) !important;
    overflow: hidden;
}
.gd-action-modal .modal-header {
    background: #ffffff !important;
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 16px 20px !important;
    align-items: flex-start !important;
    gap: 12px;
}
.gd-action-modal .gd-mhead-wrap {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    min-width: 0;
    flex: 1 1 auto;
}
.gd-action-modal .gd-micon {
    width: 38px;
    height: 38px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid;
}
.gd-action-modal .gd-micon-izin {
    background: #fffbeb;
    border-color: #fde68a;
}
.gd-action-modal .gd-micon-manual {
    background: #eff6ff;
    border-color: #dbeafe;
}
.gd-action-modal .modal-title {
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    margin: 0 !important;
    line-height: 1.3 !important;
}
.gd-action-modal .gd-msub {
    font-size: 12.5px;
    color: #64748b;
    margin: 2px 0 0;
    line-height: 1.4;
}
.gd-action-modal .modal-body {
    padding: 18px 20px !important;
    background: #ffffff;
}
.gd-action-modal .modal-footer {
    background: #f8fafc !important;
    border-top: 1px solid #f1f5f9 !important;
    padding: 12px 20px !important;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
}
.gd-action-modal .gd-field {
    margin-bottom: 14px;
}
.gd-action-modal .gd-field:last-child {
    margin-bottom: 0;
}
.gd-action-modal .gd-mlabel {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 500;
    color: #0f172a;
    margin-bottom: 5px;
}
.gd-action-modal .gd-req {
    color: #dc2626;
    margin-left: 2px;
}
.gd-action-modal .gd-opt {
    font-size: 11.5px;
    font-weight: 400;
    color: #64748b;
}
.gd-action-modal .gd-minput,
.gd-action-modal .gd-mselect {
    width: 100%;
    height: 38px;
    padding: 0 11px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background-color: #ffffff;
    font-size: 13.5px;
    color: #0f172a;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.gd-action-modal .gd-mtextarea {
    width: 100%;
    min-height: 86px;
    padding: 9px 11px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background-color: #ffffff;
    font-size: 13.5px;
    color: #0f172a;
    line-height: 1.5;
    resize: vertical;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.gd-action-modal .gd-minput:focus,
.gd-action-modal .gd-mselect:focus,
.gd-action-modal .gd-mtextarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.gd-action-modal .gd-is-invalid {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.10) !important;
}
.gd-action-modal .gd-mhint {
    font-size: 11.5px;
    color: #64748b;
    margin-top: 4px;
    line-height: 1.4;
}
.gd-action-modal .gd-meta-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 11px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 12px;
    color: #475569;
    margin-bottom: 14px;
    font-variant-numeric: tabular-nums;
}
.gd-action-modal .gd-file-box {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 12px;
    border: 1px dashed #cbd5e1;
    border-radius: 9px;
    background: #f8fafc;
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
.gd-action-modal .gd-file-box:hover {
    border-color: #93c5fd;
    background: #eff6ff;
}
.gd-action-modal .gd-file-native {
    position: absolute;
    inset: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}
.gd-action-modal .gd-file-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.gd-action-modal .gd-file-preview {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 8px;
    padding: 7px 10px;
    border-radius: 8px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    font-size: 12px;
    color: #1e40af;
}
.gd-action-modal .gd-file-clear {
    background: transparent;
    border: none;
    color: #1e40af;
    font-size: 15px;
    line-height: 1;
    padding: 0 4px;
    cursor: pointer;
    opacity: 0.7;
}
.gd-action-modal .gd-file-clear:hover {
    opacity: 1;
}
.gd-action-modal .gd-coord-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.gd-action-modal .gd-dist-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 12px;
    padding: 9px 11px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 12px;
    color: #475569;
    font-variant-numeric: tabular-nums;
}
.gd-action-modal .gd-dist-box.is-valid {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
.gd-action-modal .gd-dist-box.is-far {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}
.gd-action-modal .gd-mbtn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
.gd-action-modal .gd-mbtn-outline:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
}
.gd-action-modal .gd-mbtn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 16px;
    border-radius: 8px;
    background: #2563eb;
    border: 1px solid #2563eb;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
.gd-action-modal .gd-mbtn-primary:hover:not(:disabled) {
    background: #1d4ed8;
    border-color: #1d4ed8;
}
.gd-action-modal .gd-mbtn-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}
@media (max-width: 575.98px) {
    .gd-action-modal .modal-dialog {
        margin: 12px;
        max-width: calc(100vw - 24px);
    }
    .gd-action-modal .modal-header,
    .gd-action-modal .modal-body {
        padding: 15px 16px !important;
    }
    .gd-action-modal .modal-footer {
        padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0px)) !important;
    }
    .gd-action-modal .gd-coord-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .gd-action-modal .modal-footer > button {
        flex: 1 1 0%;
        height: 38px;
    }
}
</style>

<div id="guruDashPage" class="container-xxl flex-grow-1 container-p-y">

    {{-- 1. Hero Identity + Attendance Action Card --}}
    <div class="gd-card">
        <div class="gd-hero-top">
            <div class="gd-identity">
                <div class="gd-icon-box" aria-hidden="true">
                    <x-guru-icon-3d name="teacher" size="30" />
                </div>
                <div style="min-width:0;flex:1;">
                    <p class="gd-label">GURU PEMBIMBING PKL</p>
                    <p class="gd-name">{{ $guruDisplayName }}</p>
                </div>
            </div>

            <div class="gd-clock-wrap">
                <span class="gd-clock-pill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>
                    </svg>
                    <span>{{ \Carbon\Carbon::today()->locale('id')->isoFormat('ddd, D MMM Y') }}</span>
                </span>
                <span class="gd-clock-pill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span id="guruLiveClock">{{ now()->format('H:i:s') }}</span>
                </span>
            </div>
        </div>

        <div class="gd-absen-zone">

            @if (!$sudahAbsen)
                <div class="gd-absen-grid">
                    <button type="button" id="absenMasukBtn" class="gd-tile-btn gd-tile-btn-primary">
                        <span class="gd-tile-icon" aria-hidden="true">
                            <x-guru-icon-3d name="checkin" size="28" />
                        </span>
                        <span class="gd-tile-text">
                            <span class="gd-tile-title">Absen Masuk</span>
                        </span>
                    </button>

                    <button type="button" id="izinBtn" class="gd-tile-btn gd-tile-btn-warning">
                        <span class="gd-tile-icon" aria-hidden="true">
                            <x-guru-icon-3d name="izin" size="28" />
                        </span>
                        <span class="gd-tile-text">
                            <span class="gd-tile-title">Ajukan Izin / Sakit</span>
                        </span>
                    </button>

                    <button type="button" id="manualLocationBtn" class="gd-tile-btn gd-tile-btn-neutral">
                        <span class="gd-tile-icon" aria-hidden="true">
                            <x-guru-icon-3d name="manual" size="28" />
                        </span>
                        <span class="gd-tile-text">
                            <span class="gd-tile-title">Input Manual</span>
                        </span>
                    </button>
                </div>
            @elseif($statusHariIni === 'hadir' && !$sudahPulang)
                <div class="gd-absen-grid is-single">
                    <button type="button" id="absenPulangBtn"
                            class="gd-tile-btn gd-tile-btn-info"
                            data-absensi-id="{{ $todayAbsensi->id }}">
                        <span class="gd-tile-icon" aria-hidden="true">
                            <x-guru-icon-3d name="checkout" size="28" />
                        </span>
                        <span class="gd-tile-text">
                            <span class="gd-tile-title">Absen Pulang</span>
                        </span>
                    </button>
                </div>
            @else
                <div class="gd-absen-grid is-single">
                    <div class="gd-tile-btn gd-tile-btn-done">
                        <span class="gd-tile-icon" aria-hidden="true">
                            <x-guru-icon-3d name="absensi" size="28" />
                        </span>
                        <span class="gd-tile-text">
                            <span class="gd-tile-title">Absensi Hari Ini Selesai</span>
                            <span class="gd-tile-sub">Status tercatat: {{ ucfirst($statusHariIni ?? 'Hadir') }}</span>
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- 2. Status Absensi Hari Ini --}}
    <div class="gd-card">
        <div class="gd-card-header">
            <div class="gd-card-header-left">
                <x-guru-icon-3d name="absensi" size="22" />
                <h6 class="gd-card-title">Status Absensi Hari Ini</h6>
            </div>
            <span class="ui-badge ui-badge-primary">
                <span class="ui-badge-dot"></span>
                {{ \Carbon\Carbon::today()->locale('id')->isoFormat('D MMMM Y') }}
            </span>
        </div>
        <div class="gd-card-body">
            <div class="gd-today-grid">
                <div id="statusAbsensiMasuk" class="gd-today-box">
                    <div class="gd-today-icon" aria-hidden="true">
                        <x-guru-icon-3d name="{{ $sudahAbsen ? 'checkin' : 'izin' }}" size="28" />
                    </div>
                    <div style="min-width:0;flex:1;">
                        <p class="gd-today-label">Absen Masuk</p>
                        @if ($sudahAbsen)
                            <p class="gd-today-status">Sudah Absen Masuk</p>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="ui-badge ui-badge-success">
                                    <span class="ui-badge-dot"></span>
                                    {{ ucfirst($statusHariIni) }}
                                </span>
                                @if ($todayAbsensi && $todayAbsensi->jam_masuk)
                                    <span class="gd-today-time">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                        </svg>
                                        {{ $todayAbsensi->jam_masuk }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <p class="gd-today-status">Belum Absen Masuk</p>
                            <span class="ui-badge ui-badge-warning">
                                <span class="ui-badge-dot"></span>
                                Menunggu absensi
                            </span>
                        @endif
                    </div>
                </div>

                <div id="statusAbsensiPulang" class="gd-today-box">
                    <div class="gd-today-icon" aria-hidden="true">
                        <x-guru-icon-3d name="{{ $sudahPulang ? 'checkout' : 'history' }}" size="28" />
                    </div>
                    <div style="min-width:0;flex:1;">
                        <p class="gd-today-label">Absen Pulang</p>
                        @if ($sudahPulang)
                            <p class="gd-today-status">Sudah Absen Pulang</p>
                            <span class="gd-today-time">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                </svg>
                                {{ $todayAbsensi->jam_pulang }}
                            </span>
                        @elseif($statusHariIni === 'hadir')
                            <p class="gd-today-status">Belum Absen Pulang</p>
                            <span class="ui-badge ui-badge-warning">
                                <span class="ui-badge-dot"></span>
                                Silakan absen pulang nanti
                            </span>
                        @else
                            <p class="gd-today-status">Tidak Perlu Absen Pulang</p>
                            <span class="ui-badge ui-badge-secondary">
                                <span class="ui-badge-dot"></span>
                                Status: {{ ucfirst($statusHariIni ?? '-') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Lokasi Anda Saat Ini & Lokasi Sekolah --}}
    <div class="gd-loc-grid">
        <div class="gd-card">
            <div class="gd-card-header">
                <div class="gd-card-header-left">
                    <x-guru-icon-3d name="location" size="22" />
                    <h6 class="gd-card-title">Lokasi Anda Saat Ini</h6>
                </div>
            </div>
            <div class="gd-card-body">
                <div id="lokasiInfo" class="text-center py-3">
                    <div style="display:inline-flex;margin-bottom:10px;" aria-hidden="true">
                        <x-guru-icon-3d name="location" size="46" />
                    </div>
                    <p style="font-size:13px;color:#64748b;margin:0;">
                        Klik tombol <strong>Absen Masuk</strong> untuk mendeteksi koordinat lokasi Anda.
                    </p>
                </div>
            </div>
        </div>

        <div class="gd-card">
            <div class="gd-card-header">
                <div class="gd-card-header-left">
                    <x-guru-icon-3d name="school" size="22" />
                    <h6 class="gd-card-title">Lokasi Sekolah</h6>
                </div>
            </div>
            <div class="gd-card-body">
                <div class="gd-school-panel">
                    <div style="width:44px;height:44px;border-radius:11px;background:#ffffff;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;flex-shrink:0;" aria-hidden="true">
                        <x-guru-icon-3d name="school" size="28" />
                    </div>
                    <div style="min-width:0;">
                        <div style="font-size:14px;font-weight:700;color:#0f172a;">SMKN 1 Kawali</div>
                        <div style="font-size:12.5px;color:#64748b;">Jl. Talagasari No. 35, Kawali</div>
                    </div>
                </div>
                <div class="gd-radius-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
                    </svg>
                    <span>Radius absensi yang diizinkan: <strong>{{ $guruRadius }} meter</strong> dari titik sekolah.</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Riwayat Absensi Guru --}}
    <div class="gd-card">
        <div class="gd-card-header">
            <div class="gd-card-header-left">
                <x-guru-icon-3d name="history" size="22" />
                <h6 class="gd-card-title">Riwayat Absensi Saya</h6>
            </div>
            <span class="ui-badge ui-badge-secondary">
                <span class="ui-badge-dot"></span>
                7 Hari Terakhir
            </span>
        </div>

        {{-- Desktop Table --}}
        <div class="gd-table-wrap">
            <table class="gd-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody id="riwayatAbsensi">
                    @forelse ($riwayatAbsensi as $absensi)
                        @php
                            $badgeClass = match($absensi->status) {
                                'hadir' => 'ui-badge-success',
                                'sakit' => 'ui-badge-warning',
                                'izin'  => 'ui-badge-info',
                                default => 'ui-badge-secondary',
                            };
                        @endphp
                        <tr>
                            <td style="font-weight:600;color:#0f172a;font-variant-numeric:tabular-nums;">
                                {{ \Carbon\Carbon::parse($absensi->tanggal)->format('d/m/Y') }}
                            </td>
                            <td style="font-variant-numeric:tabular-nums;">{{ $absensi->jam_masuk ?? '-' }}</td>
                            <td style="font-variant-numeric:tabular-nums;">{{ $absensi->jam_pulang ?? '-' }}</td>
                            <td>
                                <span class="ui-badge {{ $badgeClass }}">
                                    <span class="ui-badge-dot"></span>
                                    {{ ucfirst($absensi->status) }}
                                </span>
                            </td>
                            <td style="font-variant-numeric:tabular-nums;">
                                @if ($absensi->latitude && $absensi->longitude)
                                    {{ number_format($absensi->jarak, 2) }} m dari sekolah
                                @else
                                    -
                                @endif
                            </td>
                            <td style="color:#64748b;">{{ $absensi->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="gd-empty">Belum ada riwayat absensi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Card List --}}
        <div class="gd-mobile-hist">
            @forelse ($riwayatAbsensi as $absensi)
                @php
                    $badgeClass = match($absensi->status) {
                        'hadir' => 'ui-badge-success',
                        'sakit' => 'ui-badge-warning',
                        'izin'  => 'ui-badge-info',
                        default => 'ui-badge-secondary',
                    };
                @endphp
                <div class="gd-hist-item">
                    <div class="gd-hist-item-top">
                        <span class="gd-hist-item-date">{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d/m/Y') }}</span>
                        <span class="ui-badge {{ $badgeClass }}">
                            <span class="ui-badge-dot"></span>
                            {{ ucfirst($absensi->status) }}
                        </span>
                    </div>
                    <div class="gd-hist-item-times">
                        <span>Masuk: <strong>{{ $absensi->jam_masuk ?? '-' }}</strong></span>
                        <span>Pulang: <strong>{{ $absensi->jam_pulang ?? '-' }}</strong></span>
                        @if ($absensi->latitude && $absensi->longitude)
                            <span>Jarak: <strong>{{ number_format($absensi->jarak, 1) }} m</strong></span>
                        @endif
                    </div>
                    @if (!empty($absensi->keterangan))
                        <div class="gd-hist-item-note">{{ $absensi->keterangan }}</div>
                    @endif
                </div>
            @empty
                <div class="gd-empty">Belum ada riwayat absensi</div>
            @endforelse
        </div>
    </div>

    {{-- Modal untuk Izin/Sakit --}}
    <div class="modal fade gd-action-modal" id="izinModal" tabindex="-1" aria-labelledby="izinModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="gd-mhead-wrap">
                        <span class="gd-micon gd-micon-izin" aria-hidden="true">
                            <x-guru-icon-3d name="izin" size="22" />
                        </span>
                        <div style="min-width:0;">
                            <h5 class="modal-title" id="izinModalLabel">Pengajuan Izin / Sakit</h5>
                            <p class="gd-msub">Ajukan keterangan ketidakhadiran untuk hari ini</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="gd-meta-strip">
                        <span>Tanggal Pengajuan</span>
                        <strong style="color:#0f172a;">{{ \Carbon\Carbon::today()->locale('id')->isoFormat('ddd, D MMM Y') }}</strong>
                    </div>

                    <form id="izinForm">
                        <div class="gd-field">
                            <label for="statusIzin" class="gd-mlabel">
                                <span>Status Absensi<span class="gd-req">*</span></span>
                            </label>
                            <select class="gd-mselect" id="statusIzin" required>
                                <option value="" selected disabled>Pilih status kehadiran...</option>
                                <option value="sakit">Sakit</option>
                                <option value="izin">Izin</option>
                                <option value="alpha">Alpha</option>
                            </select>
                        </div>

                        <div class="gd-field">
                            <label for="alasanIzin" class="gd-mlabel">
                                <span>Alasan<span class="gd-req">*</span></span>
                            </label>
                            <textarea class="gd-mtextarea" id="alasanIzin" rows="3" required
                                placeholder="Tuliskan alasan izin atau sakit dengan jelas..."></textarea>
                        </div>

                        <div class="gd-field">
                            <label for="buktiFile" class="gd-mlabel">
                                <span>Upload Bukti Pendukung</span>
                                <span class="gd-opt">Opsional</span>
                            </label>
                            <div class="gd-file-box">
                                <span class="gd-file-icon" aria-hidden="true">
                                    <i class="bi bi-paperclip"></i>
                                </span>
                                <div style="min-width:0;flex:1;">
                                    <div style="font-size:13px;font-weight:500;color:#0f172a;" id="buktiFileLabelText">
                                        Pilih file surat atau foto bukti
                                    </div>
                                    <div style="font-size:11.5px;color:#64748b;">
                                        Format PDF, JPG, JPEG, PNG (Maks. 2MB)
                                    </div>
                                </div>
                                <input type="file" class="gd-file-native" id="buktiFile" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="gd-file-preview" id="buktiFilePreview">
                                <span class="text-truncate" id="buktiFileName" style="font-weight:500;"></span>
                                <button type="button" class="gd-file-clear" id="clearBuktiFile" aria-label="Hapus file">&times;</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gd-mbtn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="gd-mbtn-primary" id="submitIzin">
                        <i class="bi bi-send" aria-hidden="true"></i>
                        <span>Kirim Pengajuan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal untuk Input Lokasi Manual --}}
    <div class="modal fade gd-action-modal" id="manualLocationModal" tabindex="-1" aria-labelledby="manualLocationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="gd-mhead-wrap">
                        <span class="gd-micon gd-micon-manual" aria-hidden="true">
                            <x-guru-icon-3d name="manual" size="22" />
                        </span>
                        <div style="min-width:0;">
                            <h5 class="modal-title" id="manualLocationModalLabel">Input Lokasi Manual</h5>
                            <p class="gd-msub">Masukkan koordinat posisi Anda secara manual untuk absensi masuk</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="gd-meta-strip">
                        <span>Batas Radius Sekolah</span>
                        <strong style="color:#0f172a;">Maks. {{ $guruRadius }} meter</strong>
                    </div>

                    <div class="gd-coord-grid">
                        <div class="gd-field" style="margin-bottom:0;">
                            <label for="manualLat" class="gd-mlabel">
                                <span>Latitude<span class="gd-req">*</span></span>
                            </label>
                            <input type="text" class="gd-minput" id="manualLat"
                                inputmode="decimal" placeholder="-7.161891" style="font-variant-numeric:tabular-nums;">
                        </div>

                        <div class="gd-field" style="margin-bottom:0;">
                            <label for="manualLng" class="gd-mlabel">
                                <span>Longitude<span class="gd-req">*</span></span>
                            </label>
                            <input type="text" class="gd-minput" id="manualLng"
                                inputmode="decimal" placeholder="108.328864" style="font-variant-numeric:tabular-nums;">
                        </div>
                    </div>
                    <p class="gd-mhint mb-0">
                        Gunakan format desimal (tanda titik untuk desimal, mis. <code>-7.161891</code> dan <code>108.328864</code>).
                    </p>

                    <div class="gd-dist-box" id="manualDistancePreview">
                        <span>Perkiraan jarak ke titik sekolah</span>
                        <strong id="manualDistanceValue">—</strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gd-mbtn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="gd-mbtn-primary" id="submitManualLocation">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Lokasi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 2500
        });
    </script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Live clock
    var clockEl = document.getElementById('guruLiveClock');
    if (clockEl) {
        setInterval(function () {
            var now = new Date();
            clockEl.textContent =
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0') + ':' +
                String(now.getSeconds()).padStart(2, '0');
        }, 1000);
    }

    var sekolahLat = {{ $lokasiSekolah['latitude'] ?? -7.161891 }};
    var sekolahLng = {{ $lokasiSekolah['longitude'] ?? 108.328864 }};
    var radiusAbsensi = {{ $lokasiSekolah['radius'] ?? 1000 }};

    var izinModal = null;
    var manualLocationModal = null;

    try {
        var izinModalEl = document.getElementById('izinModal');
        var manualModalEl = document.getElementById('manualLocationModal');
        if (izinModalEl && typeof bootstrap !== 'undefined') {
            izinModal = new bootstrap.Modal(izinModalEl);
        }
        if (manualModalEl && typeof bootstrap !== 'undefined') {
            manualLocationModal = new bootstrap.Modal(manualModalEl);
        }
    } catch (error) {
        console.error('Error inisialisasi modal:', error);
    }

    function hitungJarak(lat1, lon1, lat2, lon2) {
        var R = 6371e3;
        var rad = Math.PI / 180;
        var phi1 = lat1 * rad;
        var phi2 = lat2 * rad;
        var deltaPhi = (lat2 - lat1) * rad;
        var deltaLambda = (lon2 - lon1) * rad;
        var a = Math.sin(deltaPhi / 2) * Math.sin(deltaPhi / 2) +
            Math.cos(phi1) * Math.cos(phi2) *
            Math.sin(deltaLambda / 2) * Math.sin(deltaLambda / 2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    var absenMasukBtn = document.getElementById('absenMasukBtn');
    var absenMasukOriginalHtml = absenMasukBtn ? absenMasukBtn.innerHTML : '';
    var absenPulangBtn = document.getElementById('absenPulangBtn');
    var absenPulangOriginalHtml = absenPulangBtn ? absenPulangBtn.innerHTML : '';

    function resetButton(btnId, html) {
        var btn = document.getElementById(btnId);
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = html;
        }
    }

    function simpanAbsensiKeDatabase(data) {
        if (typeof Swal === 'undefined') {
            alert('SweetAlert2 belum dimuat');
            return;
        }

        Swal.fire({
            title: 'Menyimpan data...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: function () {
                Swal.showLoading();
            }
        });

        var csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            Swal.close();
            Swal.fire('Error', 'CSRF token tidak ditemukan', 'error');
            return;
        }

        fetch('/absensi-guru', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('HTTP error ' + response.status);
            }
            return response.json();
        })
        .then(function (result) {
            Swal.close();
            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Absensi Berhasil!',
                    text: result.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(function () {
                    location.reload();
                });
            } else {
                throw new Error(result.message || 'Gagal menyimpan');
            }
        })
        .catch(function (error) {
            Swal.close();
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: error.message || 'Terjadi kesalahan saat menyimpan data'
            });
            resetButton('absenMasukBtn', absenMasukOriginalHtml);
        });
    }

    function lakukanAbsensiDenganLokasi() {
        if (!absenMasukBtn) return;

        var isLocalhost = location.hostname === 'localhost' ||
            location.hostname === '127.0.0.1' ||
            location.hostname.indexOf('localhost') > -1;

        if (location.protocol !== 'https:' && !isLocalhost) {
            Swal.fire({
                icon: 'warning',
                title: 'Gunakan Input Manual',
                html: 'Geolocation memerlukan koneksi HTTPS.<br>Silakan gunakan tombol <strong>"Input Manual"</strong>.',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!navigator.geolocation) {
            Swal.fire({
                icon: 'error',
                title: 'Browser Tidak Mendukung',
                html: 'Browser Anda tidak mendukung geolocation.<br>Silakan gunakan tombol <strong>"Input Manual"</strong>.'
            });
            return;
        }

        absenMasukBtn.disabled = true;
        absenMasukBtn.innerHTML = '<span class="gd-tile-icon" aria-hidden="true"><span class="spinner-border spinner-border-sm"></span></span><span class="gd-tile-text"><span class="gd-tile-title">Mendeteksi lokasi...</span><span class="gd-tile-sub">Mohon tunggu</span></span>';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;
                var jarak = hitungJarak(latitude, longitude, sekolahLat, sekolahLng);

                var lokasiInfo = document.getElementById('lokasiInfo');
                if (lokasiInfo) {
                    lokasiInfo.innerHTML =
                        '<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px;text-align:left;">' +
                        '<div style="font-size:13.5px;font-weight:700;color:#15803d;margin-bottom:6px;">Lokasi Terdeteksi</div>' +
                        '<div style="font-size:12.5px;color:#334155;font-variant-numeric:tabular-nums;">Latitude: <strong>' + latitude.toFixed(6) + '</strong></div>' +
                        '<div style="font-size:12.5px;color:#334155;font-variant-numeric:tabular-nums;">Longitude: <strong>' + longitude.toFixed(6) + '</strong></div>' +
                        '<div style="font-size:12.5px;color:#15803d;margin-top:4px;font-variant-numeric:tabular-nums;">Jarak: <strong>' + jarak.toFixed(2) + ' meter</strong></div>' +
                        '</div>';
                }

                if (jarak <= radiusAbsensi) {
                    var now = new Date();
                    var jamMasuk = String(now.getHours()).padStart(2, '0') + ':' +
                        String(now.getMinutes()).padStart(2, '0') + ':' +
                        String(now.getSeconds()).padStart(2, '0');
                    var tanggal = now.getFullYear() + '-' +
                        String(now.getMonth() + 1).padStart(2, '0') + '-' +
                        String(now.getDate()).padStart(2, '0');

                    simpanAbsensiKeDatabase({
                        latitude: latitude,
                        longitude: longitude,
                        jarak: jarak,
                        status: 'hadir',
                        jam_masuk: jamMasuk,
                        keterangan: 'Absen masuk berbasis lokasi',
                        tanggal: tanggal
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Di Luar Radius',
                        text: 'Anda berada ' + jarak.toFixed(2) + ' meter dari sekolah (max: ' + radiusAbsensi + 'm)'
                    });
                    resetButton('absenMasukBtn', absenMasukOriginalHtml);
                }
            },
            function (error) {
                var errorMsg = 'Tidak dapat mendeteksi lokasi';
                if (error.code === 1) {
                    errorMsg = 'Anda menolak izin lokasi. Silakan gunakan "Input Manual".';
                } else if (error.code === 2) {
                    errorMsg = 'Lokasi tidak tersedia. Silakan gunakan "Input Manual".';
                } else if (error.code === 3) {
                    errorMsg = 'Timeout. Silakan coba lagi atau gunakan "Input Manual".';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error Lokasi',
                    text: errorMsg
                });
                resetButton('absenMasukBtn', absenMasukOriginalHtml);
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }

    function lakukanAbsenPulang() {
        if (!absenPulangBtn) return;

        var absensiId = absenPulangBtn.getAttribute('data-absensi-id');
        if (!absensiId) {
            Swal.fire('Error', 'ID absensi tidak ditemukan', 'error');
            return;
        }

        absenPulangBtn.disabled = true;
        absenPulangBtn.innerHTML = '<span class="gd-tile-icon" aria-hidden="true"><span class="spinner-border spinner-border-sm"></span></span><span class="gd-tile-text"><span class="gd-tile-title">Menyimpan...</span><span class="gd-tile-sub">Mohon tunggu</span></span>';

        var now = new Date();
        var jamPulang = String(now.getHours()).padStart(2, '0') + ':' +
            String(now.getMinutes()).padStart(2, '0') + ':' +
            String(now.getSeconds()).padStart(2, '0');
        var csrfToken = document.querySelector('meta[name="csrf-token"]');

        fetch('/absensi-guru/' + absensiId + '/pulang', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ jam_pulang: jamPulang })
        })
        .then(function (response) {
            return response.json();
        })
        .then(function (result) {
            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Absen pulang berhasil',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function () {
                    location.reload();
                });
            } else {
                throw new Error(result.message);
            }
        })
        .catch(function (error) {
            Swal.fire('Error', error.message || 'Gagal menyimpan', 'error');
            resetButton('absenPulangBtn', absenPulangOriginalHtml);
        });
    }

    if (absenMasukBtn) {
        absenMasukBtn.addEventListener('click', function (e) {
            e.preventDefault();
            lakukanAbsensiDenganLokasi();
        });
    }

    if (absenPulangBtn) {
        absenPulangBtn.addEventListener('click', function (e) {
            e.preventDefault();
            lakukanAbsenPulang();
        });
    }

    var izinBtn = document.getElementById('izinBtn');
    if (izinBtn) {
        izinBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (izinModal) izinModal.show();
        });
    }

    var manualLatInput = document.getElementById('manualLat');
    var manualLngInput = document.getElementById('manualLng');
    var distPreviewBox = document.getElementById('manualDistancePreview');
    var distPreviewVal = document.getElementById('manualDistanceValue');

    function updateManualDistancePreview() {
        if (!manualLatInput || !manualLngInput || !distPreviewBox || !distPreviewVal) return;
        var lat = parseFloat(manualLatInput.value);
        var lng = parseFloat(manualLngInput.value);
        distPreviewBox.classList.remove('is-valid', 'is-far');

        if (isNaN(lat) || isNaN(lng)) {
            distPreviewVal.textContent = '—';
            return;
        }
        var d = hitungJarak(lat, lng, sekolahLat, sekolahLng);
        var formatted = Math.round(d).toLocaleString('id-ID') + ' m';
        if (d <= radiusAbsensi) {
            distPreviewBox.classList.add('is-valid');
            distPreviewVal.textContent = formatted + ' (Dalam radius)';
        } else {
            distPreviewBox.classList.add('is-far');
            distPreviewVal.textContent = formatted + ' (Melebihi ' + radiusAbsensi + 'm)';
        }
    }

    if (manualLatInput) {
        manualLatInput.addEventListener('input', function () {
            manualLatInput.classList.remove('gd-is-invalid');
            updateManualDistancePreview();
        });
    }
    if (manualLngInput) {
        manualLngInput.addEventListener('input', function () {
            manualLngInput.classList.remove('gd-is-invalid');
            updateManualDistancePreview();
        });
    }

    var manualLocationBtn = document.getElementById('manualLocationBtn');
    if (manualLocationBtn) {
        manualLocationBtn.addEventListener('click', function (e) {
            e.preventDefault();
            updateManualDistancePreview();
            if (manualLocationModal) manualLocationModal.show();
        });
    }

    var submitManualBtn = document.getElementById('submitManualLocation');
    if (submitManualBtn) {
        submitManualBtn.addEventListener('click', function (e) {
            e.preventDefault();
            var lat = parseFloat(document.getElementById('manualLat').value);
            var lng = parseFloat(document.getElementById('manualLng').value);

            if (isNaN(lat) || isNaN(lng)) {
                if (manualLatInput && isNaN(lat)) manualLatInput.classList.add('gd-is-invalid');
                if (manualLngInput && isNaN(lng)) manualLngInput.classList.add('gd-is-invalid');
                Swal.fire('Error', 'Masukkan koordinat yang valid', 'error');
                return;
            }

            var jarak = hitungJarak(lat, lng, sekolahLat, sekolahLng);
            if (jarak <= radiusAbsensi) {
                var now = new Date();
                var jamMasuk = String(now.getHours()).padStart(2, '0') + ':' +
                    String(now.getMinutes()).padStart(2, '0') + ':' +
                    String(now.getSeconds()).padStart(2, '0');
                var tanggal = now.getFullYear() + '-' +
                    String(now.getMonth() + 1).padStart(2, '0') + '-' +
                    String(now.getDate()).padStart(2, '0');

                if (manualLocationModal) manualLocationModal.hide();
                simpanAbsensiKeDatabase({
                    latitude: lat,
                    longitude: lng,
                    jarak: jarak,
                    status: 'hadir',
                    jam_masuk: jamMasuk,
                    keterangan: 'Absen masuk dengan input manual',
                    tanggal: tanggal
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Di Luar Radius',
                    text: 'Jarak ' + jarak.toFixed(2) + ' meter dari sekolah (max: ' + radiusAbsensi + 'm)'
                });
            }
        });
    }

    var statusIzinEl = document.getElementById('statusIzin');
    var alasanIzinEl = document.getElementById('alasanIzin');
    var buktiFileEl = document.getElementById('buktiFile');
    var buktiPreviewEl = document.getElementById('buktiFilePreview');
    var buktiFileNameEl = document.getElementById('buktiFileName');
    var clearBuktiBtn = document.getElementById('clearBuktiFile');

    function resetBuktiPreview() {
        if (buktiFileEl) buktiFileEl.value = '';
        if (buktiPreviewEl) buktiPreviewEl.style.display = 'none';
        if (buktiFileNameEl) buktiFileNameEl.textContent = '';
    }

    if (buktiFileEl) {
        buktiFileEl.addEventListener('change', function () {
            var file = this.files && this.files[0];
            if (!file) {
                resetBuktiPreview();
                return;
            }
            var sizeLabel = file.size >= 1048576
                ? (file.size / 1048576).toFixed(2) + ' MB'
                : Math.max(1, Math.round(file.size / 1024)) + ' KB';
            if (buktiFileNameEl) buktiFileNameEl.textContent = file.name + ' (' + sizeLabel + ')';
            if (buktiPreviewEl) buktiPreviewEl.style.display = 'flex';
        });
    }
    if (clearBuktiBtn) {
        clearBuktiBtn.addEventListener('click', function () {
            resetBuktiPreview();
        });
    }
    if (statusIzinEl) {
        statusIzinEl.addEventListener('change', function () {
            statusIzinEl.classList.remove('gd-is-invalid');
        });
    }
    if (alasanIzinEl) {
        alasanIzinEl.addEventListener('input', function () {
            alasanIzinEl.classList.remove('gd-is-invalid');
        });
    }

    var submitIzinBtn = document.getElementById('submitIzin');
    var submitIzinOriginalHtml = submitIzinBtn ? submitIzinBtn.innerHTML : '';
    if (submitIzinBtn) {
        submitIzinBtn.addEventListener('click', function (e) {
            e.preventDefault();
            var statusIzin = document.getElementById('statusIzin').value;
            var alasanIzin = document.getElementById('alasanIzin').value;
            var buktiFile = document.getElementById('buktiFile').files[0];

            if (!statusIzin || !alasanIzin) {
                if (statusIzinEl && !statusIzin) statusIzinEl.classList.add('gd-is-invalid');
                if (alasanIzinEl && !alasanIzin) alasanIzinEl.classList.add('gd-is-invalid');
                Swal.fire('Error', 'Lengkapi form terlebih dahulu', 'warning');
                return;
            }

            submitIzinBtn.disabled = true;
            submitIzinBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Mengirim...</span>';

            var formData = new FormData();
            formData.append('status', statusIzin);
            formData.append('alasan', alasanIzin);

            var now = new Date();
            var tanggal = now.getFullYear() + '-' +
                String(now.getMonth() + 1).padStart(2, '0') + '-' +
                String(now.getDate()).padStart(2, '0');
            formData.append('tanggal', tanggal);
            formData.append('keterangan', 'Absen ' + statusIzin);
            if (buktiFile) {
                formData.append('bukti_file', buktiFile);
            }

            Swal.fire({
                title: 'Mengirim...',
                allowOutsideClick: false,
                didOpen: function () {
                    Swal.showLoading();
                }
            });

            var csrfToken = document.querySelector('meta[name="csrf-token"]');
            fetch('/absensi-guru', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function (response) {
                return response.json();
            })
            .then(function (result) {
                Swal.close();
                if (result.success) {
                    if (izinModal) izinModal.hide();
                    document.getElementById('izinForm').reset();
                    resetBuktiPreview();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data izin berhasil disimpan',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function () {
                        location.reload();
                    });
                } else {
                    throw new Error(result.message);
                }
            })
            .catch(function (error) {
                Swal.close();
                submitIzinBtn.disabled = false;
                submitIzinBtn.innerHTML = submitIzinOriginalHtml;
                Swal.fire('Error', error.message || 'Gagal mengirim data', 'error');
            });
        });
    }
});
</script>
@endpush

