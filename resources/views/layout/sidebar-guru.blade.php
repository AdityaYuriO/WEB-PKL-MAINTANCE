@php
    $isDashboardActive = Request::routeIs('guru.dashboard') || Request::is('dashboard/guru*');
    $isJurnalActive    = Request::routeIs('approval.*');
    $isAbsensiActive   = Request::routeIs('konfir.absen.*') || Request::routeIs('iduka.konfirmasi-absen*');
    $isPenilaianActive = Request::routeIs('penilaian.*');
    $isNilaiAkhirActive = Request::routeIs('nilai-akhir.*') || Request::routeIs('sertifikat.*');
    $isNilaiOpen       = $isPenilaianActive || $isNilaiAkhirActive;
    $isSiswaActive     = Request::routeIs('pembimbing.dashboard');
    $isMonitoringActive = Request::routeIs('monitoring.*');
    $isRekapActive     = Request::routeIs('rekap.absensi.*');
    $isGuruHelpCenterAgent = auth()->check() && \App\Models\HelpCsAgent::resolveActiveWebAgent(auth()->user()) !== null;
    $isGuruHelpCenterActive = Request::routeIs('cs.help-center.*');
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu guru-sidebar" aria-label="Navigasi Guru">
    {{-- Sentinel for Sneat snet/assets/js/main.js hover handler so .layout-overlay is never targeted --}}
    <span class="layout-menu-toggle guru-sneat-sentinel" hidden aria-hidden="true"></span>

    {{-- Header Sidebar --}}
    <div class="guru-sidebar-header">
        <a href="{{ route('guru.dashboard') }}"
           class="guru-brand-link"
           data-tooltip="TATA RIKSA K-ONE (Guru)">
            <span class="guru-brand-logo" aria-hidden="true">
                <img src="{{ asset('images/logoo.png') }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';"
                     alt="Logo WebPKL"
                     width="26"
                     height="26">
            </span>
            <span class="guru-brand-meta">
                <span class="guru-brand-title">TATA RIKSA K-ONE</span>
                <span class="guru-brand-sub">
                    <span class="guru-brand-app">WebPKL</span>
                    <span class="guru-role-pill">Guru</span>
                </span>
            </span>
        </a>

        <button type="button"
                id="guru-sidebar-toggle"
                class="guru-sidebar-toggle"
                aria-label="Ciutkan sidebar"
                aria-expanded="true"
                title="Ciutkan sidebar">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2.2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>
    </div>

    {{-- Menu Navigasi (Urutan, route, dan hak akses tetap sama seperti implementasi saat ini) --}}
    <ul class="menu-inner guru-menu-inner">
        {{-- Kategori: Menu Utama --}}
        <li class="guru-nav-group is-first" aria-hidden="true">
            <span class="guru-nav-group-text">Menu Utama</span>
        </li>

        <li class="menu-item {{ $isDashboardActive ? 'active' : '' }}">
            <a href="{{ route('guru.dashboard') }}"
               class="guru-nav-link"
               data-tooltip="Dashboard"
               aria-label="Dashboard">
                <span class="guru-nav-icon" aria-hidden="true">
                    <x-guru-icon-3d name="dashboard" size="20" />
                </span>
                <span class="guru-nav-label">Dashboard</span>
            </a>
        </li>

        {{-- Kategori: Data --}}
        <li class="guru-nav-group is-spaced" aria-hidden="true">
            <span class="guru-nav-group-text">Data</span>
        </li>

        <li class="menu-item {{ $isJurnalActive ? 'active' : '' }}">
            <a href="{{ route('approval.index') }}"
               class="guru-nav-link"
               data-tooltip="Konfir Journal"
               aria-label="Konfir Journal">
                <span class="guru-nav-icon" aria-hidden="true">
                    <x-guru-icon-3d name="jurnal" size="20" />
                </span>
                <span class="guru-nav-label">Konfir Journal</span>
            </a>
        </li>

        <li class="menu-item {{ $isAbsensiActive ? 'active' : '' }}">
            <a href="{{ route('konfir.absen.index') }}"
               class="guru-nav-link"
               data-tooltip="Absensi"
               aria-label="Absensi">
                <span class="guru-nav-icon" aria-hidden="true">
                    <x-guru-icon-3d name="absensi" size="20" />
                </span>
                <span class="guru-nav-label">Absensi</span>
            </a>
        </li>

        {{-- Submenu Nilai --}}
        <li class="menu-item guru-submenu-parent {{ $isNilaiOpen ? 'active open' : '' }}" id="guru-nilai-menu-item">
            <button type="button"
                    id="guru-nilai-toggle"
                    class="guru-nav-link"
                    data-tooltip="Nilai"
                    aria-expanded="{{ $isNilaiOpen ? 'true' : 'false' }}"
                    aria-controls="guru-nilai-submenu">
                <span class="guru-nav-icon" aria-hidden="true">
                    <x-guru-icon-3d name="nilai" size="20" />
                </span>
                <span class="guru-nav-label">Nilai</span>
                <span class="guru-submenu-chevron" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </span>
            </button>

            <ul class="guru-nav-submenu" id="guru-nilai-submenu">
                <li class="menu-item {{ $isPenilaianActive ? 'active' : '' }}">
                    <a href="{{ route('penilaian.index') }}" class="guru-subnav-link">
                        <x-guru-icon-3d name="penilaian" size="16" />
                        <span>Penilaian</span>
                    </a>
                </li>
                <li class="menu-item {{ $isNilaiAkhirActive ? 'active' : '' }}">
                    <a href="{{ route('nilai-akhir.index') }}" class="guru-subnav-link">
                        <x-guru-icon-3d name="nilai-akhir" size="16" />
                        <span>Nilai Akhir</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item {{ $isSiswaActive ? 'active' : '' }}">
            <a href="{{ route('pembimbing.dashboard') }}"
               class="guru-nav-link"
               data-tooltip="Siswa Dibimbing"
               aria-label="Siswa Dibimbing">
                <span class="guru-nav-icon" aria-hidden="true">
                    <x-guru-icon-3d name="siswa" size="20" />
                </span>
                <span class="guru-nav-label">Siswa Dibimbing</span>
            </a>
        </li>

        <li class="menu-item {{ $isMonitoringActive ? 'active' : '' }}">
            <a href="{{ route('monitoring.index') }}"
               class="guru-nav-link"
               data-tooltip="Monitoring"
               aria-label="Monitoring">
                <span class="guru-nav-icon" aria-hidden="true">
                    <x-guru-icon-3d name="monitoring" size="20" />
                </span>
                <span class="guru-nav-label">Monitoring</span>
            </a>
        </li>

        <li class="menu-item {{ $isRekapActive ? 'active' : '' }}">
            <a href="{{ route('rekap.absensi.index') }}"
               class="guru-nav-link"
               data-tooltip="Rekap Absensi"
               aria-label="Rekap Absensi">
                <span class="guru-nav-icon" aria-hidden="true">
                    <x-guru-icon-3d name="rekap" size="20" />
                </span>
                <span class="guru-nav-label">Rekap Absensi</span>
            </a>
        </li>

        @if ($isGuruHelpCenterAgent)
            @php
                $guruHcUnreadCount = (int) ($navbarHelpUnreadSummary['unread_messages_count'] ?? 0);
                $guruHcUnreadText = $guruHcUnreadCount > 9 ? '9+' : ($guruHcUnreadCount > 0 ? (string) $guruHcUnreadCount : '');
            @endphp
            <li class="menu-item {{ $isGuruHelpCenterActive ? 'active' : '' }}">
                <a href="{{ route('cs.help-center.panel') }}"
                   class="guru-nav-link"
                   data-tooltip="Help Center - Panel CS"
                   aria-label="Help Center - Panel CS">
                    <span class="guru-nav-icon" aria-hidden="true">
                        <x-guru-icon-3d name="help-center" size="20" />
                    </span>
                    <span class="guru-nav-label">Help Center CS</span>
                    <span class="hc-menu-unread-badge{{ $guruHcUnreadCount > 0 ? '' : ' is-empty' }}" data-hc-unread-badge="cs">{{ $guruHcUnreadText }}</span>
                </a>
            </li>
        @endif
    </ul>
</aside>

<script>
(function () {
    'use strict';

    var STORAGE_KEY = 'webpkl_guru_sidebar_collapsed';
    var COLLAPSED_CLASS = 'guru-sidebar-collapsed';
    var READY_CLASS = 'guru-sidebar-ready';
    var DESKTOP_MIN_WIDTH = 1200;

    var rootEl = document.documentElement;
    var sidebarEl = document.getElementById('layout-menu');
    var toggleBtn = document.getElementById('guru-sidebar-toggle');
    var menuScrollEl = sidebarEl ? sidebarEl.querySelector('.menu-inner') : null;
    var nilaiParent = document.getElementById('guru-nilai-menu-item');
    var nilaiToggle = document.getElementById('guru-nilai-toggle');

    if (!sidebarEl || !toggleBtn) return;

    function isDesktop() {
        return window.innerWidth >= DESKTOP_MIN_WIDTH;
    }

    function isCollapsed() {
        return rootEl.classList.contains(COLLAPSED_CLASS);
    }

    function syncToggleAttributes(collapsed) {
        var label = collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar';
        toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        toggleBtn.setAttribute('aria-label', label);
        toggleBtn.setAttribute('title', label);
    }

    function applySavedState() {
        var saved = false;
        try {
            saved = localStorage.getItem(STORAGE_KEY) === '1';
        } catch (e) {
            saved = false;
        }
        var shouldCollapse = isDesktop() && saved;
        rootEl.classList.toggle(COLLAPSED_CLASS, shouldCollapse);
        syncToggleAttributes(shouldCollapse);
    }

    // Floating portal tooltip on document.body so collapsed tooltips are never clipped
    var tooltipEl = null;
    var activeAnchor = null;

    function ensureTooltipEl() {
        if (tooltipEl) return tooltipEl;
        tooltipEl = document.createElement('div');
        tooltipEl.id = 'guru-sidebar-tooltip';
        tooltipEl.className = 'guru-sidebar-tooltip';
        tooltipEl.setAttribute('role', 'tooltip');
        document.body.appendChild(tooltipEl);
        return tooltipEl;
    }

    function hideTooltip() {
        activeAnchor = null;
        if (tooltipEl) {
            tooltipEl.classList.remove('is-visible');
        }
    }

    function showTooltip(target) {
        if (!isDesktop() || !isCollapsed()) return;
        if (target === nilaiToggle && flyoutEl && flyoutEl.classList.contains('is-open')) return;
        var text = target.getAttribute('data-tooltip');
        if (!text) return;

        var tip = ensureTooltipEl();
        activeAnchor = target;
        tip.textContent = text;

        var rect = target.getBoundingClientRect();
        tip.style.left = (rect.right + 10) + 'px';
        tip.style.top = (rect.top + rect.height / 2) + 'px';
        tip.classList.add('is-visible');
    }

    // Collapsed submenu flyout portal for "Nilai"
    var flyoutEl = null;

    function closeFlyout() {
        if (flyoutEl) {
            flyoutEl.classList.remove('is-open');
        }
    }

    function ensureFlyoutEl() {
        if (flyoutEl) return flyoutEl;
        flyoutEl = document.createElement('div');
        flyoutEl.id = 'guru-collapsed-flyout';
        flyoutEl.className = 'guru-collapsed-flyout';
        flyoutEl.setAttribute('role', 'menu');
        flyoutEl.innerHTML =
            '<div class="guru-collapsed-flyout-head">Nilai</div>' +
            '<a href="{{ route('penilaian.index') }}" class="guru-collapsed-flyout-link {{ $isPenilaianActive ? 'is-active' : '' }}">' +
                '<span>Penilaian</span>' +
            '</a>' +
            '<a href="{{ route('nilai-akhir.index') }}" class="guru-collapsed-flyout-link {{ $isNilaiAkhirActive ? 'is-active' : '' }}">' +
                '<span>Nilai Akhir</span>' +
            '</a>';
        document.body.appendChild(flyoutEl);
        return flyoutEl;
    }

    function toggleFlyout(anchor) {
        var box = ensureFlyoutEl();
        if (box.classList.contains('is-open')) {
            closeFlyout();
            return;
        }
        hideTooltip();
        var rect = anchor.getBoundingClientRect();
        box.style.left = (rect.right + 10) + 'px';
        box.style.top = rect.top + 'px';
        box.classList.add('is-open');
    }

    function setCollapsedState(nextCollapsed) {
        hideTooltip();
        closeFlyout();
        rootEl.classList.toggle(COLLAPSED_CLASS, nextCollapsed);
        syncToggleAttributes(nextCollapsed);

        try {
            localStorage.setItem(STORAGE_KEY, nextCollapsed ? '1' : '0');
        } catch (e) {}

        setTimeout(function () {
            if (window.Helpers && window.Helpers.mainMenu && typeof window.Helpers.mainMenu.update === 'function') {
                window.Helpers.mainMenu.update();
            }
            window.dispatchEvent(new Event('resize'));
        }, 230);
    }

    applySavedState();

    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            rootEl.classList.add(READY_CLASS);
        });
    });

    toggleBtn.addEventListener('click', function (e) {
        e.preventDefault();
        if (!isDesktop()) return;
        setCollapsedState(!isCollapsed());
    });

    if (nilaiToggle && nilaiParent) {
        nilaiToggle.addEventListener('click', function (e) {
            e.preventDefault();
            if (!isDesktop()) return;
            if (isCollapsed()) {
                toggleFlyout(nilaiToggle);
                return;
            }
            var willOpen = !nilaiParent.classList.contains('open');
            nilaiParent.classList.toggle('open', willOpen);
            nilaiToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
    }

    document.addEventListener('click', function (e) {
        if (!flyoutEl || !flyoutEl.classList.contains('is-open')) return;
        if (flyoutEl.contains(e.target) || (nilaiToggle && nilaiToggle.contains(e.target))) return;
        closeFlyout();
    });

    var tooltipTargets = sidebarEl.querySelectorAll('[data-tooltip]');
    tooltipTargets.forEach(function (el) {
        el.addEventListener('mouseenter', function () {
            showTooltip(el);
        });
        el.addEventListener('mouseleave', function () {
            if (activeAnchor === el) hideTooltip();
        });
        el.addEventListener('focusin', function () {
            showTooltip(el);
        });
        el.addEventListener('focusout', function () {
            if (activeAnchor === el) hideTooltip();
        });
    });

    if (menuScrollEl) {
        menuScrollEl.addEventListener('scroll', function () {
            hideTooltip();
            closeFlyout();
        }, { passive: true });
        menuScrollEl.addEventListener('ps-scroll-y', function () {
            hideTooltip();
            closeFlyout();
        });
    }

    window.addEventListener('resize', function () {
        hideTooltip();
        closeFlyout();
        if (!isDesktop()) {
            rootEl.classList.remove(COLLAPSED_CLASS);
        } else {
            applySavedState();
        }
    });
})();
</script>
