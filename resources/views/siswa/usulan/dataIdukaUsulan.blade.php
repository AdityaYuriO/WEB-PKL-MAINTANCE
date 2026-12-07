@extends('layout.main')

@section('content')
@php
    $totalIduka = $iduka->count();
    $rekomendasiCount = $iduka->filter(fn($item) => (bool) $item->rekomendasi)->count();
    $kuotaTersediaCount = $iduka->filter(fn($item) => (int) ($item->kuota_pkl ?? 0) > 0)->count();
    $kuotaPenuhCount = $iduka->filter(fn($item) => (int) ($item->kuota_pkl ?? 0) <= 0)->count();
@endphp

<style>
#idukaUsulanPage {
    --iu-bg: #ffffff;
    --iu-muted: #f8fafc;
    --iu-border: #e2e8f0;
    --iu-border-strong: #cbd5e1;
    --iu-text: #0f172a;
    --iu-text-muted: #64748b;
    --iu-primary: #2563eb;
    --iu-primary-hover: #1d4ed8;
    --iu-primary-soft: #eff6ff;
    --iu-primary-border: #bfdbfe;
    color: var(--iu-text);
    padding-bottom: 24px;
}

#idukaUsulanPage *,
#idukaUsulanPage *::before,
#idukaUsulanPage *::after {
    box-sizing: border-box;
}

#idukaUsulanPage .iu-shell {
    max-width: 1220px;
    margin: 0 auto;
}

/* Breadcrumb */
#idukaUsulanPage .iu-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 14px;
    font-size: 13px;
    color: var(--iu-text-muted);
}
#idukaUsulanPage .iu-breadcrumb a {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: var(--iu-text-muted);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.15s ease;
}
#idukaUsulanPage .iu-breadcrumb a:hover {
    color: var(--iu-primary);
}
#idukaUsulanPage .iu-bc-sep {
    color: #94a3b8;
    display: inline-flex;
    align-items: center;
}
#idukaUsulanPage .iu-bc-current {
    color: var(--iu-text);
    font-weight: 600;
}

/* Alert Banner */
#idukaUsulanPage .iu-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    border-radius: 12px;
    border: 1px solid #bbf7d0;
    background-color: #f0fdf4;
    color: #166534;
    font-size: 13.5px;
    font-weight: 500;
    margin-bottom: 16px;
}
#idukaUsulanPage .iu-alert-close {
    margin-left: auto;
    background: transparent;
    border: none;
    color: inherit;
    opacity: 0.7;
    cursor: pointer;
    padding: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
}
#idukaUsulanPage .iu-alert-close:hover {
    opacity: 1;
    background-color: rgba(22, 101, 52, 0.08);
}

/* Header Card */
#idukaUsulanPage .iu-header-card {
    background-color: var(--iu-bg);
    border: 1px solid var(--iu-border);
    border-radius: 16px;
    padding: 20px 24px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    margin-bottom: 16px;
}
#idukaUsulanPage .iu-header-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}
#idukaUsulanPage .iu-header-main {
    flex: 1 1 360px;
    min-width: 0;
}
#idukaUsulanPage .iu-title {
    margin: 0 0 4px;
    font-size: 21px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--iu-text);
    line-height: 1.25;
}
#idukaUsulanPage .iu-subtitle {
    margin: 0;
    font-size: 13.5px;
    color: var(--iu-text-muted);
    line-height: 1.5;
}
#idukaUsulanPage .iu-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex-shrink: 0;
}

/* Compact Statistic Cards */
#idukaUsulanPage .iu-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
#idukaUsulanPage .iu-stat-card {
    background-color: var(--iu-bg);
    border: 1px solid var(--iu-border);
    border-radius: 14px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
#idukaUsulanPage .iu-stat-label {
    margin: 0 0 2px;
    font-size: 12px;
    font-weight: 600;
    color: var(--iu-text-muted);
    line-height: 1.3;
}
#idukaUsulanPage .iu-stat-value {
    margin: 0;
    font-size: 21px;
    font-weight: 700;
    color: var(--iu-text);
    line-height: 1.15;
    letter-spacing: -0.02em;
}
#idukaUsulanPage .iu-stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid transparent;
}
#idukaUsulanPage .iu-stat-icon svg {
    width: 18px;
    height: 18px;
}
#idukaUsulanPage .iu-stat-icon.is-blue {
    background-color: #eff6ff;
    border-color: #bfdbfe;
    color: #2563eb;
}
#idukaUsulanPage .iu-stat-icon.is-green {
    background-color: #f0fdf4;
    border-color: #bbf7d0;
    color: #16a34a;
}
#idukaUsulanPage .iu-stat-icon.is-amber {
    background-color: #fffbeb;
    border-color: #fde68a;
    color: #d97706;
}
#idukaUsulanPage .iu-stat-icon.is-slate {
    background-color: #f1f5f9;
    border-color: #e2e8f0;
    color: #475569;
}

/* Search & Filter Toolbar */
#idukaUsulanPage .iu-toolbar-card {
    background-color: var(--iu-bg);
    border: 1px solid var(--iu-border);
    border-radius: 16px;
    padding: 14px 18px;
    margin-bottom: 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
#idukaUsulanPage .iu-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#idukaUsulanPage .iu-search-wrap {
    position: relative;
    flex: 1 1 280px;
    min-width: 0;
}
#idukaUsulanPage .iu-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
    display: inline-flex;
}
#idukaUsulanPage .iu-search-input {
    width: 100%;
    height: 38px;
    padding: 0 36px 0 36px;
    font-size: 13.5px;
    color: var(--iu-text);
    background-color: var(--iu-muted);
    border: 1px solid var(--iu-border);
    border-radius: 10px;
    outline: none;
    transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
}
#idukaUsulanPage .iu-search-input::placeholder {
    color: #94a3b8;
}
#idukaUsulanPage .iu-search-input:focus {
    background-color: #ffffff;
    border-color: var(--iu-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#idukaUsulanPage .iu-search-clear {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: none;
    background: transparent;
    color: #64748b;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
#idukaUsulanPage .iu-search-clear.is-visible {
    display: inline-flex;
}
#idukaUsulanPage .iu-search-clear:hover {
    background-color: #e2e8f0;
    color: var(--iu-text);
}
#idukaUsulanPage .iu-filter-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#idukaUsulanPage .iu-select {
    height: 38px;
    padding: 0 32px 0 12px;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    background-color: #ffffff;
    border: 1px solid var(--iu-border-strong);
    border-radius: 10px;
    outline: none;
    cursor: pointer;
    min-width: 170px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#idukaUsulanPage .iu-select:focus {
    border-color: var(--iu-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#idukaUsulanPage .iu-toolbar-meta {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 12px;
    color: var(--iu-text-muted);
}

/* Buttons & Badges */
#idukaUsulanPage .iu-btn {
    height: 38px;
    padding: 0 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: 1px solid transparent;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    white-space: nowrap;
}
#idukaUsulanPage .iu-btn-sm {
    height: 34px;
    padding: 0 12px;
    border-radius: 8px;
    font-size: 12.5px;
}
#idukaUsulanPage .iu-btn svg {
    width: 15px;
    height: 15px;
    flex-shrink: 0;
}
#idukaUsulanPage .iu-btn-primary {
    background-color: var(--iu-primary);
    border-color: var(--iu-primary);
    color: #ffffff;
}
#idukaUsulanPage .iu-btn-primary:hover {
    background-color: var(--iu-primary-hover);
    border-color: var(--iu-primary-hover);
    color: #ffffff;
}
#idukaUsulanPage .iu-btn-outline {
    background-color: #ffffff;
    border-color: var(--iu-border-strong);
    color: #334155;
}
#idukaUsulanPage .iu-btn-outline:hover {
    background-color: var(--iu-muted);
    border-color: #94a3b8;
    color: var(--iu-text);
}
#idukaUsulanPage .iu-btn-quota {
    background-color: #fef3c7;
    border-color: #fcd34d;
    color: #92400e;
}
#idukaUsulanPage .iu-btn-quota:hover {
    background-color: #fde68a;
    border-color: #f59e0b;
    color: #78350f;
}

#idukaUsulanPage .iu-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 9999px;
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.2;
    border: 1px solid transparent;
    white-space: nowrap;
}
#idukaUsulanPage .iu-badge svg {
    width: 12px;
    height: 12px;
    flex-shrink: 0;
}
#idukaUsulanPage .iu-badge-success {
    background-color: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
#idukaUsulanPage .iu-badge-blue {
    background-color: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
}
#idukaUsulanPage .iu-badge-warning {
    background-color: #fffbeb;
    border-color: #fde68a;
    color: #b45309;
}
#idukaUsulanPage .iu-badge-neutral {
    background-color: #f1f5f9;
    border-color: #cbd5e1;
    color: #475569;
}

/* Desktop Table Card */
#idukaUsulanPage .iu-list-card {
    background-color: var(--iu-bg);
    border: 1px solid var(--iu-border);
    border-radius: 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    overflow: hidden;
}
#idukaUsulanPage .iu-list-card.is-empty-hidden {
    display: none !important;
}
#idukaUsulanPage .iu-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}
#idukaUsulanPage .iu-table thead th {
    padding: 13px 18px;
    background-color: var(--iu-muted);
    border-bottom: 1px solid var(--iu-border);
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--iu-text-muted);
    white-space: nowrap;
}
#idukaUsulanPage .iu-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.15s ease;
}
#idukaUsulanPage .iu-table tbody tr:last-child {
    border-bottom: none;
}
#idukaUsulanPage .iu-table tbody tr:hover {
    background-color: #f8fafc;
}
#idukaUsulanPage .iu-table tbody tr.is-full {
    background-color: #fafafa;
}
#idukaUsulanPage .iu-table tbody tr.is-full:hover {
    background-color: #f1f5f9;
}
#idukaUsulanPage .iu-table td {
    padding: 15px 18px;
    vertical-align: middle;
    font-size: 13.5px;
}
#idukaUsulanPage .iu-org-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--iu-text);
    line-height: 1.35;
    margin: 0 0 3px;
    overflow-wrap: anywhere;
}
#idukaUsulanPage .iu-org-sub {
    font-size: 12px;
    color: var(--iu-text-muted);
    margin: 0;
    line-height: 1.4;
}
#idukaUsulanPage .iu-address {
    display: flex;
    align-items: flex-start;
    gap: 6px;
    font-size: 13px;
    color: #475569;
    line-height: 1.45;
    max-width: 340px;
    overflow-wrap: anywhere;
}
#idukaUsulanPage .iu-address svg {
    width: 14px;
    height: 14px;
    color: #94a3b8;
    flex-shrink: 0;
    margin-top: 3px;
}
#idukaUsulanPage .iu-quota-stack {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
}
#idukaUsulanPage .iu-period-text {
    font-size: 11.5px;
    color: var(--iu-text-muted);
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
#idukaUsulanPage .iu-period-text svg {
    width: 12px;
    height: 12px;
    color: #94a3b8;
    flex-shrink: 0;
}

/* Mobile Card List */
#idukaUsulanPage .iu-mobile-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
#idukaUsulanPage .iu-mobile-card {
    background-color: var(--iu-bg);
    border: 1px solid var(--iu-border);
    border-radius: 14px;
    padding: 15px 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
#idukaUsulanPage .iu-mobile-card.is-full {
    background-color: #f8fafc;
}
#idukaUsulanPage .iu-mobile-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
}
#idukaUsulanPage .iu-mobile-meta {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-bottom: 12px;
}
#idukaUsulanPage .iu-mobile-badges {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
#idukaUsulanPage .iu-mobile-actions {
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
}
#idukaUsulanPage .iu-mobile-actions .iu-btn {
    width: 100%;
}

/* Empty State */
#idukaUsulanPage .iu-empty {
    padding: 44px 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    background-color: var(--iu-bg);
    border: 1px solid var(--iu-border);
    border-radius: 16px;
}
#idukaUsulanPage .iu-empty-icon {
    width: 50px;
    height: 50px;
    border-radius: 9999px;
    background-color: #f1f5f9;
    border: 1px solid var(--iu-border);
    color: #94a3b8;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
#idukaUsulanPage .iu-empty-title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: var(--iu-text);
}
#idukaUsulanPage .iu-empty-desc {
    margin: 0;
    font-size: 13px;
    color: var(--iu-text-muted);
    max-width: 380px;
    line-height: 1.5;
}

/* Responsive Breakpoints */
@media (max-width: 991.98px) {
    #idukaUsulanPage .iu-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767.98px) {
    #idukaUsulanPage .iu-header-card {
        padding: 16px;
        border-radius: 14px;
    }
    #idukaUsulanPage .iu-title {
        font-size: 18.5px;
    }
    #idukaUsulanPage .iu-header-actions {
        width: 100%;
    }
    #idukaUsulanPage .iu-header-actions .iu-btn {
        flex: 1;
    }
    #idukaUsulanPage .iu-stat-card {
        padding: 12px 13px;
    }
    #idukaUsulanPage .iu-stat-value {
        font-size: 19px;
    }
    #idukaUsulanPage .iu-toolbar-card {
        padding: 12px 14px;
        border-radius: 14px;
    }
    #idukaUsulanPage .iu-filter-controls {
        width: 100%;
    }
    #idukaUsulanPage .iu-select {
        flex: 1;
        min-width: 0;
    }
}
</style>

<div id="idukaUsulanPage" class="container-xxl flex-grow-1 container-p-y">
    <div class="iu-shell">
        {{-- Breadcrumb --}}
        <nav class="iu-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('siswa.dashboard') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                </svg>
                <span>Dashboard</span>
            </a>
            <span class="iu-bc-sep" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </span>
            <span class="iu-bc-current">Usulan IDUKA</span>
        </nav>

        @if (session()->has('success'))
            <div class="iu-alert alert-dismissible fade show" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                     stroke-linejoin="round" style="flex-shrink:0;" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>
                </svg>
                <span>{{ session('success') }}</span>
                <button type="button" class="iu-alert-close" data-bs-dismiss="alert" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- Page Header --}}
        <header class="iu-header-card">
            <div class="iu-header-row">
                <div class="iu-header-main">
                    <h1 class="iu-title">Usulan IDUKA</h1>
                    <p class="iu-subtitle">
                        Daftar institusi / perusahaan PKL yang tersedia untuk diajukan, atau buat usulan tempat PKL baru.
                    </p>
                </div>

                <div class="iu-header-actions">
                    <a href="{{ route('siswa.dashboard') }}" class="iu-btn iu-btn-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                        <span>Kembali</span>
                    </a>
                    <a href="{{ route('usulan.index') }}" class="iu-btn iu-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        <span>Buat Usulan</span>
                    </a>
                </div>
            </div>
        </header>

        {{-- Compact Statistic Cards (Computed from Real Data) --}}
        <section class="iu-stats-grid" aria-label="Ringkasan Data IDUKA">
            <div class="iu-stat-card">
                <div>
                    <p class="iu-stat-label">Total IDUKA</p>
                    <p class="iu-stat-value">{{ $totalIduka }}</p>
                </div>
                <div class="iu-stat-icon is-blue" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg>
                </div>
            </div>

            <div class="iu-stat-card">
                <div>
                    <p class="iu-stat-label">Rekomendasi</p>
                    <p class="iu-stat-value">{{ $rekomendasiCount }}</p>
                </div>
                <div class="iu-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                </div>
            </div>

            <div class="iu-stat-card">
                <div>
                    <p class="iu-stat-label">Kuota Tersedia</p>
                    <p class="iu-stat-value">{{ $kuotaTersediaCount }}</p>
                </div>
                <div class="iu-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>

            <div class="iu-stat-card">
                <div>
                    <p class="iu-stat-label">Kuota Penuh</p>
                    <p class="iu-stat-value">{{ $kuotaPenuhCount }}</p>
                </div>
                <div class="iu-stat-icon is-slate" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" x2="19.07" y1="4.93" y2="19.07"/></svg>
                </div>
            </div>
        </section>

        @if ($iduka->isEmpty())
            <div class="iu-empty">
                <div class="iu-empty-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg>
                </div>
                <h2 class="iu-empty-title">Belum Ada Data IDUKA</h2>
                <p class="iu-empty-desc">
                    Belum ada data institusi atau perusahaan yang tersedia saat ini. Anda tetap dapat mengajukan usulan institusi baru.
                </p>
                <a href="{{ route('usulan.index') }}" class="iu-btn iu-btn-primary mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    <span>Buat Usulan</span>
                </a>
            </div>
        @else
            {{-- Search & Filter Bar --}}
            <div class="iu-toolbar-card">
                <div class="iu-toolbar">
                    <div class="iu-search-wrap">
                        <span class="iu-search-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </span>
                        <input type="text"
                               id="searchInput"
                               class="iu-search-input"
                               placeholder="Cari nama institusi, bidang industri, atau alamat..."
                               aria-label="Cari Institusi atau Perusahaan">
                        <button type="button" class="iu-search-clear" id="btnClearSearch" aria-label="Hapus kata kunci">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>

                    <div class="iu-filter-controls">
                        <select class="iu-select" id="filterIduka" aria-label="Filter kategori IDUKA">
                            <option value="all">Semua Kategori</option>
                            <option value="rekomendasi">Rekomendasi</option>
                            <option value="ajuan">Ajuan</option>
                        </select>

                        <button type="button" class="iu-btn iu-btn-outline iu-btn-sm" id="btnResetFilter" style="display: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                            <span>Reset</span>
                        </button>
                    </div>
                </div>

                <div class="iu-toolbar-meta">
                    <span id="iuFilterCount">Menampilkan {{ $totalIduka }} dari {{ $totalIduka }} IDUKA</span>
                    <span>Pilih institusi lalu klik Detail untuk mengajukan PKL.</span>
                </div>
            </div>

            {{-- Desktop Data Table --}}
            <div class="iu-list-card d-none d-lg-block">
                <table class="iu-table" id="idukaDesktopTable">
                    <thead>
                        <tr>
                            <th>Institusi / Perusahaan</th>
                            <th>Alamat</th>
                            <th>Kategori</th>
                            <th>Kuota &amp; Periode</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($iduka as $i)
                            @php
                                $kuota = (int) ($i->kuota_pkl ?? 0);
                                $isRekomendasi = (bool) $i->rekomendasi;
                                $awalRaw = $i->tanggal_awal ? \Carbon\Carbon::parse($i->tanggal_awal)->format('Y-m-d') : '';
                                $akhirRaw = $i->tanggal_akhir ? \Carbon\Carbon::parse($i->tanggal_akhir)->format('Y-m-d') : '';
                                $periodeDisplay = null;
                                if ($i->tanggal_awal && $i->tanggal_akhir) {
                                    $periodeDisplay = \Carbon\Carbon::parse($i->tanggal_awal)->translatedFormat('d M Y')
                                        . ' â€“ '
                                        . \Carbon\Carbon::parse($i->tanggal_akhir)->translatedFormat('d M Y');
                                }
                            @endphp
                            <tr class="iu-record {{ $kuota <= 0 ? 'is-full' : '' }}"
                                data-nama="{{ strtolower($i->nama ?? '') }}"
                                data-alamat="{{ strtolower($i->alamat ?? '') }}"
                                data-bidang="{{ strtolower($i->bidang_industri ?? '') }}"
                                data-rekomendasi="{{ $isRekomendasi ? 'rekomendasi' : 'ajuan' }}">
                                <td>
                                    <p class="iu-org-name">{{ $i->nama }}</p>
                                    @if (!empty($i->bidang_industri))
                                        <p class="iu-org-sub">{{ $i->bidang_industri }}</p>
                                    @endif
                                </td>
                                <td>
                                    <div class="iu-address">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span>{{ $i->alamat ?: '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($isRekomendasi)
                                        <span class="iu-badge iu-badge-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                            <span>Rekomendasi</span>
                                        </span>
                                    @else
                                        <span class="iu-badge iu-badge-blue">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/></svg>
                                            <span>Ajuan</span>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="iu-quota-stack">
                                        @if ($kuota <= 0)
                                            <span class="iu-badge iu-badge-warning">Kuota Penuh</span>
                                        @else
                                            <span class="iu-badge iu-badge-neutral">{{ $kuota }} Kuota</span>
                                        @endif

                                        @if ($periodeDisplay)
                                            <span class="iu-period-text">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                                                <span>{{ $periodeDisplay }}</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    @if ($kuota <= 0)
                                        <button type="button"
                                                class="iu-btn iu-btn-sm iu-btn-quota btn-kuota-penuh"
                                                data-nama="{{ $i->nama }}">
                                            <span>Kuota Penuh</span>
                                        </button>
                                    @else
                                        <button type="button"
                                                class="iu-btn iu-btn-sm iu-btn-primary btn-detail"
                                                data-id="{{ $i->id }}"
                                                data-url="{{ route('detail.datausulan', $i->id) }}"
                                                data-awal="{{ $awalRaw }}"
                                                data-akhir="{{ $akhirRaw }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                            <span>Detail</span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="iu-mobile-list d-lg-none" id="idukaMobileList">
                @foreach ($iduka as $i)
                    @php
                        $kuota = (int) ($i->kuota_pkl ?? 0);
                        $isRekomendasi = (bool) $i->rekomendasi;
                        $awalRaw = $i->tanggal_awal ? \Carbon\Carbon::parse($i->tanggal_awal)->format('Y-m-d') : '';
                        $akhirRaw = $i->tanggal_akhir ? \Carbon\Carbon::parse($i->tanggal_akhir)->format('Y-m-d') : '';
                        $periodeDisplay = null;
                        if ($i->tanggal_awal && $i->tanggal_akhir) {
                            $periodeDisplay = \Carbon\Carbon::parse($i->tanggal_awal)->translatedFormat('d M Y')
                                . ' â€“ '
                                . \Carbon\Carbon::parse($i->tanggal_akhir)->translatedFormat('d M Y');
                        }
                    @endphp
                    <article class="iu-mobile-card iu-record {{ $kuota <= 0 ? 'is-full' : '' }}"
                             data-nama="{{ strtolower($i->nama ?? '') }}"
                             data-alamat="{{ strtolower($i->alamat ?? '') }}"
                             data-bidang="{{ strtolower($i->bidang_industri ?? '') }}"
                             data-rekomendasi="{{ $isRekomendasi ? 'rekomendasi' : 'ajuan' }}">
                        <div class="iu-mobile-head">
                            <div style="min-width: 0; flex: 1;">
                                <h2 class="iu-org-name">{{ $i->nama }}</h2>
                                @if (!empty($i->bidang_industri))
                                    <p class="iu-org-sub">{{ $i->bidang_industri }}</p>
                                @endif
                            </div>

                            @if ($isRekomendasi)
                                <span class="iu-badge iu-badge-success">Rekomendasi</span>
                            @else
                                <span class="iu-badge iu-badge-blue">Ajuan</span>
                            @endif
                        </div>

                        <div class="iu-mobile-meta">
                            <div class="iu-address">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>{{ $i->alamat ?: '-' }}</span>
                            </div>

                            <div class="iu-mobile-badges">
                                @if ($kuota <= 0)
                                    <span class="iu-badge iu-badge-warning">Kuota Penuh</span>
                                @else
                                    <span class="iu-badge iu-badge-neutral">{{ $kuota }} Kuota Tersedia</span>
                                @endif

                                @if ($periodeDisplay)
                                    <span class="iu-period-text">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                                        <span>{{ $periodeDisplay }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="iu-mobile-actions">
                            @if ($kuota <= 0)
                                <button type="button"
                                        class="iu-btn iu-btn-quota btn-kuota-penuh"
                                        data-nama="{{ $i->nama }}">
                                    <span>Kuota Penuh</span>
                                </button>
                            @else
                                <button type="button"
                                        class="iu-btn iu-btn-primary btn-detail"
                                        data-id="{{ $i->id }}"
                                        data-url="{{ route('detail.datausulan', $i->id) }}"
                                        data-awal="{{ $awalRaw }}"
                                        data-akhir="{{ $akhirRaw }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Detail Institusi</span>
                                </button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- No Search/Filter Result Empty State --}}
            <div class="iu-empty mt-3" id="iuFilterEmpty" style="display: none;">
                <div class="iu-empty-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M8 11h6"/></svg>
                </div>
                <p class="iu-empty-title">Tidak ada IDUKA yang sesuai</p>
                <p class="iu-empty-desc">Coba ubah kata kunci pencarian atau pilih kategori filter lainnya.</p>
                <button type="button" class="iu-btn iu-btn-outline iu-btn-sm" id="btnResetEmptyFilter">
                    <span>Tampilkan Semua</span>
                </button>
            </div>
        @endif
    </div>
</div>

@include('iduka.dataiduka.createiduka')

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const totalCount = {{ (int) $totalIduka }};
        const searchInput = document.getElementById('searchInput');
        const btnClearSearch = document.getElementById('btnClearSearch');
        const filterSelect = document.getElementById('filterIduka');
        const btnResetFilter = document.getElementById('btnResetFilter');
        const btnResetEmptyFilter = document.getElementById('btnResetEmptyFilter');
        const filterCountEl = document.getElementById('iuFilterCount');
        const filterEmptyEl = document.getElementById('iuFilterEmpty');
        const desktopRecords = document.querySelectorAll('#idukaDesktopTable .iu-record');
        const mobileRecords = document.querySelectorAll('#idukaMobileList .iu-record');
        const desktopCard = document.querySelector('#idukaUsulanPage .iu-list-card');

        function parseLocalDate(str) {
            if (!str) return null;
            const parts = str.slice(0, 10).split('-').map(Number);
            if (parts.length !== 3 || parts.some(isNaN)) return null;
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }

        function updateFilterView() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            const category = filterSelect?.value || 'all';
            let visibleCount = 0;

            if (btnClearSearch) {
                btnClearSearch.classList.toggle('is-visible', query.length > 0);
            }
            if (btnResetFilter) {
                btnResetFilter.style.display = (query.length > 0 || category !== 'all') ? 'inline-flex' : 'none';
            }

            const applyMatch = (record) => {
                const nama = record.getAttribute('data-nama') || '';
                const alamat = record.getAttribute('data-alamat') || '';
                const bidang = record.getAttribute('data-bidang') || '';
                const rekomendasi = record.getAttribute('data-rekomendasi') || '';

                const matchesSearch = query === ''
                    || nama.includes(query)
                    || alamat.includes(query)
                    || bidang.includes(query);
                const matchesCategory = category === 'all' || rekomendasi === category;
                const matched = matchesSearch && matchesCategory;

                record.style.display = matched ? '' : 'none';
                return matched;
            };

            desktopRecords.forEach(record => {
                if (applyMatch(record)) visibleCount++;
            });

            let mobileVisible = 0;
            mobileRecords.forEach(record => {
                if (applyMatch(record)) mobileVisible++;
            });

            const effectiveCount = desktopRecords.length ? visibleCount : mobileVisible;
            if (filterCountEl) {
                filterCountEl.textContent = `Menampilkan ${effectiveCount} dari ${totalCount} IDUKA`;
            }
            if (filterEmptyEl) {
                filterEmptyEl.style.display = effectiveCount === 0 ? 'flex' : 'none';
            }
            if (desktopCard) {
                desktopCard.classList.toggle('is-empty-hidden', effectiveCount === 0);
            }
        }

        function resetFilters() {
            if (searchInput) searchInput.value = '';
            if (filterSelect) filterSelect.value = 'all';
            updateFilterView();
        }

        if (searchInput) {
            searchInput.addEventListener('input', updateFilterView);
        }
        if (btnClearSearch) {
            btnClearSearch.addEventListener('click', function() {
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
                updateFilterView();
            });
        }
        if (filterSelect) {
            filterSelect.addEventListener('change', updateFilterView);
        }
        if (btnResetFilter) {
            btnResetFilter.addEventListener('click', resetFilters);
        }
        if (btnResetEmptyFilter) {
            btnResetEmptyFilter.addEventListener('click', resetFilters);
        }

        // Detail button handler (preserve registration period validation)
        document.querySelectorAll("#idukaUsulanPage .btn-detail").forEach(button => {
            button.addEventListener("click", function() {
                const awal = this.dataset.awal;
                const akhir = this.dataset.akhir;
                const url = this.dataset.url;

                if (!awal || !akhir) {
                    window.location.href = url;
                    return;
                }

                const startDate = parseLocalDate(awal);
                const endDate = parseLocalDate(akhir);
                const now = new Date();
                const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());

                if (!startDate || !endDate || (today >= startDate && today <= endDate)) {
                    window.location.href = url;
                } else if (window.Swal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Institusi Ditutup',
                        text: 'Maaf, waktu pendaftaran belum dimulai atau sudah melebihi tenggat waktu.',
                        confirmButtonColor: '#2563eb'
                    });
                }
            });
        });

        // Kuota penuh button handler
        document.querySelectorAll("#idukaUsulanPage .btn-kuota-penuh").forEach(button => {
            button.addEventListener("click", function() {
                const nama = this.getAttribute("data-nama") || 'Institusi ini';
                if (window.Swal) {
                    Swal.fire({
                        icon: "info",
                        title: "Kuota Penuh",
                        text: `Maaf, pendaftaran ke institusi "${nama}" sudah penuh.`,
                        confirmButtonColor: "#2563eb"
                    });
                }
            });
        });

        // Preserved delete-btn confirmation support
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                if (!window.Swal) return;

                Swal.fire({
                    title: "Apakah kamu yakin?",
                    text: "Data ini tidak bisa dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#2563eb",
                    cancelButtonColor: "#ffffff",
                    confirmButtonText: "Ya, Hapus!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.closest('.delete-form')?.submit();
                    }
                });
            });
        });
    });
</script>
@endsection
