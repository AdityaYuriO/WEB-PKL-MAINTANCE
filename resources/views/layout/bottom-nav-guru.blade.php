@php
    $isGuruDashboardActive  = Request::routeIs('guru.dashboard') || Request::is('dashboard/guru*');
    $isGuruJurnalActive     = Request::routeIs('approval.*');
    $isGuruAbsensiActive    = Request::routeIs('konfir.absen.*') || Request::routeIs('iduka.konfirmasi-absen*');
    $isGuruSiswaActive      = Request::routeIs('pembimbing.dashboard');
    $isGuruPenilaianActive  = Request::routeIs('penilaian.*');
    $isGuruNilaiAkhirActive = Request::routeIs('nilai-akhir.*') || Request::routeIs('sertifikat.*');
    $isGuruMonitoringActive = Request::routeIs('monitoring.*');
    $isGuruRekapActive      = Request::routeIs('rekap.absensi.*');
    $isGuruHelpCenterAgent  = auth()->check() && \App\Models\HelpCsAgent::resolveActiveWebAgent(auth()->user()) !== null;
    $isGuruHelpCenterActive = Request::routeIs('cs.help-center.*');
    $isGuruMoreActive       = $isGuruPenilaianActive || $isGuruNilaiAkhirActive || $isGuruMonitoringActive || $isGuruRekapActive || ($isGuruHelpCenterAgent && $isGuruHelpCenterActive);
    $guruNavUnreadCount     = (int) ($navbarHelpUnreadSummary['unread_messages_count'] ?? 0);
    $guruNavUnreadText      = $guruNavUnreadCount > 9 ? '9+' : ($guruNavUnreadCount > 0 ? (string) $guruNavUnreadCount : '');
@endphp

<style>
    .guru-bottom-nav-container {
        position: fixed;
        bottom: calc(14px + env(safe-area-inset-bottom, 0px));
        left: 0;
        right: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1040;
        padding: 0 14px;
        pointer-events: none;
    }

    .guru-bottom-nav {
        pointer-events: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9999px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 4px 6px -4px rgba(15, 23, 42, 0.05);
        padding: 6px 8px;
        width: 100%;
        max-width: 440px;
        gap: 3px;
    }

    .guru-bottom-nav-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 7px 4px 6px;
        border-radius: 9999px;
        text-decoration: none;
        color: #64748b;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s cubic-bezier(0.4, 0, 0.2, 1), color 0.2s ease, transform 0.15s ease;
        position: relative;
        min-width: 0;
        gap: 3px;
        user-select: none;
        -webkit-tap-highlight-color: transparent;
        font-family: inherit;
    }

    .guru-bottom-nav-item:hover {
        color: #1e293b;
        text-decoration: none;
    }

    .guru-bottom-nav-item:active {
        transform: scale(0.96);
    }

    .guru-bottom-nav-item .nav-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        transition: transform 0.2s ease;
    }

    .guru-bottom-nav-item .nav-label {
        font-size: 11px;
        font-weight: 500;
        line-height: 1.15;
        letter-spacing: -0.2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
        transition: color 0.2s ease, font-weight 0.2s ease;
    }

    .guru-bottom-nav-item.active {
        background-color: #eff6ff;
        color: #2563eb;
    }

    .guru-bottom-nav-item.active .nav-icon {
        transform: translateY(-1px);
    }

    .guru-bottom-nav-item.active .nav-label {
        color: #2563eb;
        font-weight: 700;
    }

    /* Active indicator dot on "Lainnya" when current page lives inside drawer */
    .guru-more-dot {
        position: absolute;
        top: 5px;
        right: calc(50% - 14px);
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: #2563eb;
        border: 1.5px solid #ffffff;
    }

    /* ── Bottom Sheet / Drawer Menu Lainnya ──────────────────────────────── */
    .guru-drawer-backdrop {
        position: fixed;
        inset: 0;
        background-color: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        z-index: 1055;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.22s ease, visibility 0.22s ease;
    }

    .guru-drawer-backdrop.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .guru-more-drawer {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1060;
        margin: 0 auto;
        width: 100%;
        max-width: 520px;
        max-height: 82dvh;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-bottom: none;
        border-top-left-radius: 22px;
        border-top-right-radius: 22px;
        box-shadow: 0 -14px 36px -8px rgba(15, 23, 42, 0.16);
        display: flex;
        flex-direction: column;
        transform: translateY(104%);
        visibility: hidden;
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.26s ease;
        padding-bottom: env(safe-area-inset-bottom, 0px);
    }

    .guru-more-drawer.is-open {
        transform: translateY(0);
        visibility: visible;
    }

    .guru-drawer-handle-wrap {
        padding: 10px 0 4px;
        display: flex;
        justify-content: center;
        flex-shrink: 0;
        cursor: grab;
        touch-action: none;
    }

    .guru-drawer-handle {
        width: 40px;
        height: 4px;
        border-radius: 9999px;
        background-color: #cbd5e1;
    }

    .guru-drawer-header {
        padding: 6px 18px 13px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-shrink: 0;
    }

    .guru-drawer-title-wrap {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .guru-drawer-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.015em;
    }

    .guru-drawer-subtitle {
        margin: 0;
        font-size: 12px;
        color: #64748b;
    }

    .guru-drawer-close {
        width: 32px;
        height: 32px;
        border-radius: 9999px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .guru-drawer-close:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .guru-drawer-body {
        padding: 16px 16px calc(22px + env(safe-area-inset-bottom, 0px));
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    .guru-drawer-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px 8px;
        align-items: start;
    }

    @media (min-width: 460px) {
        .guru-drawer-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px 10px;
        }
    }

    @media (max-width: 319.98px) {
        .guru-drawer-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .guru-drawer-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: 7px;
        padding: 10px 6px;
        border-radius: 14px;
        border: 1px solid transparent;
        background-color: transparent;
        text-decoration: none;
        text-align: center;
        color: #0f172a;
        min-height: 92px;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .guru-drawer-item:hover {
        background-color: #f8fafc;
        text-decoration: none;
        color: #0f172a;
    }

    .guru-drawer-item:focus-visible {
        outline: 2px solid #93c5fd;
        outline-offset: 1px;
    }

    .guru-drawer-item:active {
        transform: scale(0.96);
    }

    .guru-drawer-item.active {
        background-color: #eff6ff;
        border-color: #dbeafe;
        color: #1d4ed8;
    }

    .guru-drawer-item-icon {
        position: relative;
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
    }

    .guru-drawer-item:hover .guru-drawer-item-icon {
        background-color: #ffffff;
        border-color: #cbd5e1;
    }

    .guru-drawer-item.active .guru-drawer-item-icon {
        background-color: #ffffff;
        border-color: #93c5fd;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12);
    }

    .guru-drawer-item-title {
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        line-height: 1.3;
        margin: 0;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .guru-drawer-item.active .guru-drawer-item-title {
        color: #1d4ed8;
        font-weight: 700;
    }

    .guru-drawer-active-pill {
        display: inline-flex;
        align-items: center;
        padding: 1px 7px;
        border-radius: 9999px;
        background-color: #2563eb;
        color: #ffffff;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.35;
    }

    /* ── Mobile Floating Pill Navbar & Page Shell (Matches Siswa) ────────── */
    @media (max-width: 1199.98px) {
        body.role-guru #layout-navbar {
            position: fixed !important;
            top: calc(12px + env(safe-area-inset-top, 0px)) !important;
            left: 14px !important;
            right: 14px !important;
            width: calc(100% - 28px) !important;
            max-width: 440px !important;
            margin: 0 auto !important;
            border-radius: 9999px !important;
            background-color: rgba(255, 255, 255, 0.90) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(226, 232, 240, 0.85) !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.85) !important;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 4px 6px -4px rgba(15, 23, 42, 0.03) !important;
            z-index: 1040 !important;
            min-height: 56px !important;
            height: 56px !important;
            padding: 6px 8px 6px 18px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }

        body.role-guru #layout-navbar .navbar-nav-right {
            flex-basis: auto !important;
            flex-grow: 0 !important;
            width: auto !important;
            margin-left: auto !important;
        }

        body.role-guru #layout-navbar .navbar-nav {
            margin-left: auto !important;
            gap: 0 !important;
        }

        body.role-guru .guru-navbar-greeting {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            padding-right: 8px;
        }

        body.role-guru .greeting-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
            letter-spacing: -0.2px;
            max-width: 220px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        body.role-guru .greeting-subtitle {
            font-size: 11px;
            color: #64748b;
            font-weight: 500;
            line-height: 1.2;
            margin-top: 1px;
            letter-spacing: -0.1px;
        }

        body.role-guru #layout-navbar .dropdown-menu {
            border-radius: 14px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12) !important;
            margin-top: 8px !important;
        }

        html body.role-guru .layout-content-navbar .layout-page,
        html body.role-guru .layout-page {
            padding-top: calc(82px + env(safe-area-inset-top, 0px)) !important;
            padding-bottom: calc(92px + env(safe-area-inset-bottom, 0px)) !important;
        }

        body.role-guru #layout-menu,
        body.role-guru .layout-overlay,
        body.role-guru .layout-menu-toggle {
            display: none !important;
        }
    }

    @media (min-width: 1200px) {
        .guru-bottom-nav-container,
        .guru-drawer-backdrop,
        .guru-more-drawer {
            display: none !important;
        }
    }

    @media (max-width: 360px) {
        body.role-guru #layout-navbar {
            left: 8px !important;
            right: 8px !important;
            width: calc(100% - 16px) !important;
            padding: 5px 6px 5px 14px !important;
            min-height: 52px !important;
            height: 52px !important;
            top: calc(8px + env(safe-area-inset-top, 0px)) !important;
        }

        body.role-guru .greeting-title {
            font-size: 13px;
            max-width: 150px;
        }

        body.role-guru .greeting-subtitle {
            font-size: 10px;
        }

        html body.role-guru .layout-content-navbar .layout-page,
        html body.role-guru .layout-page {
            padding-top: calc(72px + env(safe-area-inset-top, 0px)) !important;
        }

        .guru-bottom-nav-container {
            padding: 0 10px;
            bottom: calc(10px + env(safe-area-inset-bottom, 0px));
        }

        .guru-bottom-nav {
            padding: 5px 6px;
            gap: 2px;
        }

        .guru-bottom-nav-item {
            padding: 5px 2px 4px;
            gap: 2px;
        }

        .guru-bottom-nav-item .nav-label {
            font-size: 10px;
        }
    }
</style>

{{-- Mobile Bottom Navigation Pill --}}
<nav class="guru-bottom-nav-container d-xl-none" aria-label="Navigasi Guru">
    <div class="guru-bottom-nav">
        {{-- 1. Dashboard --}}
        <a href="{{ route('guru.dashboard') }}"
           class="guru-bottom-nav-item {{ $isGuruDashboardActive ? 'active' : '' }}"
           title="Dashboard">
            <div class="nav-icon">
                <x-guru-icon-3d name="dashboard" size="20" />
            </div>
            <span class="nav-label">Dashboard</span>
        </a>

        {{-- 2. Konfir Journal --}}
        <a href="{{ route('approval.index') }}"
           class="guru-bottom-nav-item {{ $isGuruJurnalActive ? 'active' : '' }}"
           title="Konfir Journal">
            <div class="nav-icon">
                <x-guru-icon-3d name="jurnal" size="20" />
            </div>
            <span class="nav-label">Jurnal</span>
        </a>

        {{-- 3. Absensi --}}
        <a href="{{ route('konfir.absen.index') }}"
           class="guru-bottom-nav-item {{ $isGuruAbsensiActive ? 'active' : '' }}"
           title="Absensi Siswa">
            <div class="nav-icon">
                <x-guru-icon-3d name="absensi" size="20" />
            </div>
            <span class="nav-label">Absensi</span>
        </a>

        {{-- 4. Siswa Dibimbing --}}
        <a href="{{ route('pembimbing.dashboard') }}"
           class="guru-bottom-nav-item {{ $isGuruSiswaActive ? 'active' : '' }}"
           title="Siswa Dibimbing">
            <div class="nav-icon">
                <x-guru-icon-3d name="siswa" size="20" />
            </div>
            <span class="nav-label">Siswa</span>
        </a>

        {{-- 5. Menu Lainnya --}}
        <button type="button"
                id="guru-more-nav-btn"
                class="guru-bottom-nav-item {{ $isGuruMoreActive ? 'active' : '' }}"
                aria-expanded="false"
                aria-controls="guru-more-drawer"
                title="Menu Lainnya">
            @if ($isGuruHelpCenterAgent)
                <span class="guru-more-unread-badge{{ $guruNavUnreadCount > 0 ? '' : ' is-empty' }}" data-hc-unread-badge="cs" aria-hidden="true">{{ $guruNavUnreadText }}</span>
            @endif
            @if ($isGuruMoreActive && (! $isGuruHelpCenterAgent || $guruNavUnreadCount === 0))
                <span class="guru-more-dot" aria-hidden="true"></span>
            @endif
            <div class="nav-icon">
                <x-guru-icon-3d name="more" size="20" />
            </div>
            <span class="nav-label">Lainnya</span>
        </button>
    </div>
</nav>

{{-- Backdrop Menu Lainnya --}}
<div id="guru-more-backdrop" class="guru-drawer-backdrop d-xl-none" aria-hidden="true"></div>

{{-- Bottom Sheet Drawer: Menu Lainnya --}}
<div id="guru-more-drawer"
     class="guru-more-drawer d-xl-none"
     role="dialog"
     aria-modal="true"
     aria-labelledby="guru-more-drawer-title"
     aria-hidden="true">
    <div class="guru-drawer-handle-wrap" id="guru-drawer-handle">
        <span class="guru-drawer-handle" aria-hidden="true"></span>
    </div>

    <div class="guru-drawer-header">
        <div class="guru-drawer-title-wrap">
            <h6 id="guru-more-drawer-title" class="guru-drawer-title">Menu Lainnya</h6>
            <p class="guru-drawer-subtitle">Akses penilaian, monitoring, dan rekap absensi</p>
        </div>
        <button type="button" id="guru-more-close" class="guru-drawer-close" aria-label="Tutup menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
        </button>
    </div>

    <div class="guru-drawer-body">
        <div class="guru-drawer-grid">
            <a href="{{ route('penilaian.index') }}"
               class="guru-drawer-item {{ $isGuruPenilaianActive ? 'active' : '' }}"
               title="Input nilai indikator siswa bimbingan">
                <span class="guru-drawer-item-icon" aria-hidden="true">
                    <x-guru-icon-3d name="penilaian" size="28" />
                </span>
                <span class="guru-drawer-item-title">Penilaian</span>
                @if ($isGuruPenilaianActive)
                    <span class="guru-drawer-active-pill">Aktif</span>
                @endif
            </a>

            <a href="{{ route('nilai-akhir.index') }}"
               class="guru-drawer-item {{ $isGuruNilaiAkhirActive ? 'active' : '' }}"
               title="Rekap nilai akhir dan cetak sertifikat">
                <span class="guru-drawer-item-icon" aria-hidden="true">
                    <x-guru-icon-3d name="nilai-akhir" size="28" />
                </span>
                <span class="guru-drawer-item-title">Nilai Akhir</span>
                @if ($isGuruNilaiAkhirActive)
                    <span class="guru-drawer-active-pill">Aktif</span>
                @endif
            </a>

            <a href="{{ route('monitoring.index') }}"
               class="guru-drawer-item {{ $isGuruMonitoringActive ? 'active' : '' }}"
               title="Catatan kunjungan &amp; evaluasi IDUKA">
                <span class="guru-drawer-item-icon" aria-hidden="true">
                    <x-guru-icon-3d name="monitoring" size="28" />
                </span>
                <span class="guru-drawer-item-title">Monitoring</span>
                @if ($isGuruMonitoringActive)
                    <span class="guru-drawer-active-pill">Aktif</span>
                @endif
            </a>

            <a href="{{ route('rekap.absensi.index') }}"
               class="guru-drawer-item {{ $isGuruRekapActive ? 'active' : '' }}"
               title="Laporan &amp; export kehadiran siswa">
                <span class="guru-drawer-item-icon" aria-hidden="true">
                    <x-guru-icon-3d name="rekap" size="28" />
                </span>
                <span class="guru-drawer-item-title">Rekap Absensi</span>
                @if ($isGuruRekapActive)
                    <span class="guru-drawer-active-pill">Aktif</span>
                @endif
            </a>

            @if ($isGuruHelpCenterAgent)
                <a href="{{ route('cs.help-center.panel') }}"
                   class="guru-drawer-item {{ $isGuruHelpCenterActive ? 'active' : '' }}"
                   title="Panel CS Help Center">
                    <span class="guru-drawer-item-icon" aria-hidden="true">
                        <x-guru-icon-3d name="help-center" size="28" />
                    </span>
                    <span class="guru-drawer-item-title">Help Center CS</span>
                    <span class="hc-menu-unread-badge{{ $guruNavUnreadCount > 0 ? '' : ' is-empty' }}" data-hc-unread-badge="cs" style="margin-left: auto;">{{ $guruNavUnreadText }}</span>
                    @if ($isGuruHelpCenterActive)
                        <span class="guru-drawer-active-pill">Aktif</span>
                    @endif
                </a>
            @endif
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    var openBtn   = document.getElementById('guru-more-nav-btn');
    var closeBtn  = document.getElementById('guru-more-close');
    var drawer    = document.getElementById('guru-more-drawer');
    var backdrop  = document.getElementById('guru-more-backdrop');
    var handle    = document.getElementById('guru-drawer-handle');

    if (!openBtn || !drawer || !backdrop) return;

    var prevOverflow = '';

    function openDrawer() {
        drawer.classList.add('is-open');
        backdrop.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        backdrop.setAttribute('aria-hidden', 'false');
        openBtn.setAttribute('aria-expanded', 'true');
        prevOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
        drawer.style.transform = '';
        drawer.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        backdrop.setAttribute('aria-hidden', 'true');
        openBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = prevOverflow || '';
    }

    openBtn.addEventListener('click', function () {
        if (drawer.classList.contains('is-open')) {
            closeDrawer();
        } else {
            openDrawer();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeDrawer);
    }

    backdrop.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
            closeDrawer();
        }
    });

    // Swipe-down gesture on handle to dismiss drawer comfortably
    if (handle) {
        var startY = 0;
        var currentDelta = 0;
        var dragging = false;

        handle.addEventListener('touchstart', function (e) {
            if (!drawer.classList.contains('is-open')) return;
            startY = e.touches[0].clientY;
            currentDelta = 0;
            dragging = true;
            drawer.style.transition = 'none';
        }, { passive: true });

        handle.addEventListener('touchmove', function (e) {
            if (!dragging) return;
            var delta = e.touches[0].clientY - startY;
            if (delta > 0) {
                currentDelta = delta;
                drawer.style.transform = 'translateY(' + delta + 'px)';
            }
        }, { passive: true });

        handle.addEventListener('touchend', function () {
            if (!dragging) return;
            dragging = false;
            drawer.style.transition = '';
            if (currentDelta > 70) {
                closeDrawer();
            } else {
                drawer.style.transform = '';
            }
        });
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1200 && drawer.classList.contains('is-open')) {
            closeDrawer();
        }
    });
})();
</script>
