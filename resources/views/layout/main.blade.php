<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <link rel="icon" target="_blank" href="{{ asset('images/logo.png') }}" type="image/png">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="" />
    <meta name="theme-color" content="#0d6efd">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('snet/assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('snet/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('snet/assets/vendor/css/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('snet/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('snet/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('snet/assets/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

    <!-- Helpers -->
    <script src="{{ asset('snet/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('snet/assets/js/config.js') }}"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Custom App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- SweetAlert2 Global Design Override -->
    <link rel="stylesheet" href="{{ asset('css/swal-custom.css') }}?v={{ filemtime(public_path('css/swal-custom.css')) }}">

    <!-- Pusat Pengumuman CSS (Alert Banner & Popup Modal) -->
    <link rel="stylesheet" href="{{ asset('css/announcements.css') }}?v={{ filemtime(public_path('css/announcements.css')) }}">

    @php
        $navbarHelpNotifUser = Auth::user();
        $isStudentHelpCenter = $navbarHelpNotifUser
            && $navbarHelpNotifUser->role === 'siswa'
            && (Request::routeIs('help-center.*') || Request::is('help-center*'));
        $navbarHelpUnreadSummary = [
            'role' => $navbarHelpNotifUser?->role ?? '',
            'is_cs_agent' => false,
            'is_hubin' => $navbarHelpNotifUser?->role === 'hubin',
            'unread_messages_count' => 0,
            'own_cs_unread_count' => 0,
            'hubin_monitoring_unread_count' => 0,
            'badge_text' => null,
        ];
        $shouldEnableHelpNotifClient = false;
        $navbarHelpNotifService = null;

        if ($navbarHelpNotifUser) {
            try {
                $navbarHelpNotifService = app(\App\Services\HelpCenter\HelpWebNotificationService::class);
                $navbarHelpUnreadSummary = $navbarHelpNotifService->buildUnreadSummaryForUser($navbarHelpNotifUser);
                $shouldEnableHelpNotifClient = $navbarHelpNotifUser->role === 'siswa'
                    || $navbarHelpNotifUser->role === 'hubin'
                    || !empty($navbarHelpUnreadSummary['is_cs_agent']);
            } catch (\Throwable $e) {
                $navbarHelpNotifService = null;
                $shouldEnableHelpNotifClient = false;
            }
        }
    @endphp

    @if ($shouldEnableHelpNotifClient && ! $isStudentHelpCenter)
        <link rel="stylesheet" href="{{ asset('css/help-center-notifications.css') }}?v={{ filemtime(public_path('css/help-center-notifications.css')) }}">
    @endif

    @if (auth()->check() && auth()->user()->role === 'siswa')
        @unless ($isStudentHelpCenter)
            <!-- Sidebar Siswa (Desktop Only >= 1200px) -->
            <link rel="stylesheet" href="{{ asset('css/sidebar-siswa.css') }}">
            <link rel="stylesheet" href="{{ asset('css/help-center-fab.css') }}?v={{ filemtime(public_path('css/help-center-fab.css')) }}">
            <script>
                (function () {
                    try {
                        if (window.innerWidth >= 1200 && localStorage.getItem('webpkl_siswa_sidebar_collapsed') === '1') {
                            document.documentElement.classList.add('siswa-sidebar-collapsed');
                        }
                    } catch (e) {}
                })();
            </script>
        @endunless
    @elseif (auth()->check() && auth()->user()->role === 'guru')
        <!-- Sidebar Guru (Desktop Only >= 1200px) -->
        <link rel="stylesheet" href="{{ asset('css/sidebar-guru.css') }}">
        <script>
            (function () {
                try {
                    if (window.innerWidth >= 1200 && localStorage.getItem('webpkl_guru_sidebar_collapsed') === '1') {
                        document.documentElement.classList.add('guru-sidebar-collapsed');
                    }
                } catch (e) {}
            })();
        </script>
    @endif

    <style>
        #layout-navbar .navbar-notif-dropdown {
            display: flex;
            align-items: center;
        }
        #layout-navbar .navbar-notif-btn {
            position: relative;
            width: 36px;
            height: 36px;
            padding: 0 !important;
            border-radius: 9999px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        #layout-navbar .navbar-notif-btn::after {
            display: none !important;
        }
        #layout-navbar .navbar-notif-btn:hover,
        #layout-navbar .navbar-notif-btn[aria-expanded="true"] {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #2563eb;
        }
        #layout-navbar .navbar-notif-btn:focus-visible {
            outline: 2px solid #93c5fd;
            outline-offset: 2px;
        }
        #layout-navbar .navbar-notif-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 9999px;
            background-color: #ef4444;
            border: 2px solid #ffffff;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            line-height: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        #layout-navbar .navbar-nav .nav-item.navbar-notif-dropdown .navbar-notif-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            left: auto;
            width: 360px;
            max-width: calc(100vw - 24px);
            padding: 0 !important;
            margin: 0 !important;
            background-color: #ffffff;
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12), 0 4px 10px rgba(15, 23, 42, 0.05) !important;
            overflow: hidden;
            z-index: 1090;
        }
        #layout-navbar .navbar-notif-header {
            padding: 13px 16px;
            border-bottom: 1px solid #e2e8f0;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        #layout-navbar .navbar-notif-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        #layout-navbar .navbar-notif-count-pill {
            padding: 3px 9px;
            border-radius: 9999px;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        #layout-navbar .navbar-notif-count-pill.is-read {
            background-color: #f1f5f9;
            border-color: #e2e8f0;
            color: #64748b;
        }
        #layout-navbar .navbar-notif-list {
            max-height: 340px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }
        #layout-navbar .navbar-notif-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            background-color: #ffffff;
            text-decoration: none;
            color: inherit;
            transition: background-color 0.15s ease;
        }
        #layout-navbar .navbar-notif-item:last-child {
            border-bottom: none;
        }
        #layout-navbar .navbar-notif-item.is-unread {
            background-color: #eff6ff;
        }
        #layout-navbar a.navbar-notif-item:hover {
            background-color: #f8fafc;
        }
        #layout-navbar a.navbar-notif-item.is-unread:hover {
            background-color: #e0edff;
        }
        #layout-navbar .navbar-notif-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background-color: #f1f5f9;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        #layout-navbar .navbar-notif-item.is-unread .navbar-notif-icon {
            background-color: #dbeafe;
            color: #2563eb;
        }
        #layout-navbar .navbar-notif-content {
            flex: 1;
            min-width: 0;
        }
        #layout-navbar .navbar-notif-item-title {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            margin: 0 0 2px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }
        #layout-navbar .navbar-notif-item-msg {
            margin: 0;
            font-size: 12.5px;
            font-weight: 400;
            color: #475569;
            line-height: 1.45;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        #layout-navbar .navbar-notif-item.is-unread .navbar-notif-item-msg {
            font-weight: 500;
            color: #1e293b;
        }
        #layout-navbar .navbar-notif-meta {
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 11px;
            color: #64748b;
        }
        #layout-navbar .navbar-notif-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            color: #2563eb;
        }
        #layout-navbar .navbar-notif-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background-color: #2563eb;
            flex-shrink: 0;
        }
        #layout-navbar .navbar-notif-empty {
            padding: 28px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            background-color: #ffffff;
        }
        #layout-navbar .navbar-notif-empty-icon {
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        #layout-navbar .navbar-notif-empty-title {
            margin: 0;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
        }
        #layout-navbar .navbar-notif-empty-desc {
            margin: 0;
            font-size: 12px;
            color: #64748b;
            line-height: 1.45;
            max-width: 240px;
        }
        @media (max-width: 1199.98px) {
            body.role-siswa #layout-navbar .navbar-notif-dropdown,
            body.role-guru #layout-navbar .navbar-notif-dropdown {
                margin-right: 8px;
            }
        }
        @media (max-width: 767.98px) {
            #layout-navbar .navbar-nav .nav-item.navbar-notif-dropdown .navbar-notif-menu {
                position: absolute !important;
                top: calc(100% + 8px) !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                min-width: 0 !important;
                max-width: 100% !important;
                margin-top: 0 !important;
                transform: none !important;
            }
            #layout-navbar .navbar-notif-list {
                max-height: 60vh;
            }
        }
    </style>
</head>

<body class="{{ auth()->check() ? 'role-' . auth()->user()->role : '' }}{{ !empty($isStudentHelpCenter) ? ' hc-student-fullscreen' : '' }}">

@if (auth()->check() && auth()->user()->role == 'siswa')
<div id="pkl-page-loader" aria-hidden="true" aria-label="Memuat halaman">
    <div class="pkl-loader-backdrop"></div>
    <div class="pkl-loader-center" role="status" aria-live="polite">
        <span class="visually-hidden">Memuat halaman...</span>
        <div class="pkl-wandering-eyes">
            <div class="pkl-eye">
                <div class="pkl-eye-pupil"></div>
            </div>
            <div class="pkl-eye">
                <div class="pkl-eye-pupil"></div>
            </div>
        </div>
    </div>
</div>

<style>
#pkl-page-loader {
    --pkl-loader-bg: rgba(248, 250, 252, 0.80);
    --pkl-eye-bg: #ffffff;
    --pkl-eye-border: #cbd5e1;
    --pkl-pupil-bg: #0f172a;
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    pointer-events: all;
    opacity: 0;
    transition: opacity 0.18s ease;
}
#pkl-page-loader.pkl-loader-visible {
    opacity: 1;
}
#pkl-page-loader.pkl-loader-hiding {
    opacity: 0;
    pointer-events: none;
}

@media (prefers-color-scheme: dark) {
    #pkl-page-loader {
        --pkl-loader-bg: rgba(15, 23, 42, 0.78);
        --pkl-eye-bg: #1e293b;
        --pkl-eye-border: #475569;
        --pkl-pupil-bg: #f8fafc;
    }
}
html.dark-style #pkl-page-loader,
[data-bs-theme="dark"] #pkl-page-loader {
    --pkl-loader-bg: rgba(15, 23, 42, 0.78);
    --pkl-eye-bg: #1e293b;
    --pkl-eye-border: #475569;
    --pkl-pupil-bg: #f8fafc;
}

.pkl-loader-backdrop {
    position: absolute;
    inset: 0;
    background-color: var(--pkl-loader-bg);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}

.pkl-loader-center {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.pkl-wandering-eyes,
.pkl-eye,
.pkl-eye-pupil {
    box-sizing: border-box;
}
.pkl-wandering-eyes {
    width: 108px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
}

.pkl-eye {
    width: 46px;
    height: 48px;
    border-radius: 9999px;
    background-color: var(--pkl-eye-bg);
    border: 2px solid var(--pkl-eye-border);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    transform-origin: center center;
    will-change: transform;
    animation: pkl-eye-blink 3.2s ease-in-out infinite;
}

.pkl-eye-pupil {
    width: 16px;
    height: 16px;
    border-radius: 9999px;
    background-color: var(--pkl-pupil-bg);
    will-change: transform;
    animation: pkl-pupil-wander 2.8s cubic-bezier(0.45, 0, 0.25, 1) infinite;
}

@keyframes pkl-pupil-wander {
    0%   { transform: translate(0px, 0px); }
    10%  { transform: translate(8px, -6px); }
    24%  { transform: translate(8px, -6px); }
    35%  { transform: translate(-9px, -2px); }
    49%  { transform: translate(-9px, -2px); }
    60%  { transform: translate(6px, 8px); }
    72%  { transform: translate(-6px, 7px); }
    84%  { transform: translate(0px, 0px); }
    100% { transform: translate(0px, 0px); }
}

@keyframes pkl-eye-blink {
    0%, 42%, 50%, 88%, 96%, 100% {
        transform: scaleY(1);
    }
    46%, 92% {
        transform: scaleY(0.1);
    }
}

@media (prefers-reduced-motion: reduce) {
    .pkl-eye,
    .pkl-eye-pupil {
        animation: none;
    }
}
</style>

<script>
(function() {
    'use strict';

    var loader   = document.getElementById('pkl-page-loader');
    var hideTimer = null;
    var HIDE_DELAY = 180;

    function showLoader() {
        if (!loader) return;
        clearTimeout(hideTimer);
        loader.classList.remove('pkl-loader-hiding');
        loader.style.display = 'block';
        loader.getBoundingClientRect();
        loader.classList.add('pkl-loader-visible');
    }
    function hideLoader() {
        if (!loader) return;
        clearTimeout(hideTimer);
        loader.classList.add('pkl-loader-hiding');
        loader.classList.remove('pkl-loader-visible');
        hideTimer = setTimeout(function() {
            loader.style.display = 'none';
            loader.classList.remove('pkl-loader-hiding');
        }, HIDE_DELAY);
    }

    function isSamePage(href) {
        try {
            var target = new URL(href, window.location.href);
            return target.href === window.location.href;
        } catch (e) { return false; }
    }

    function isInternalLink(href) {
        try {
            var target = new URL(href, window.location.href);
            return target.origin === window.location.origin;
        } catch (e) { return false; }
    }

    function attachLinkInterceptors() {
        document.addEventListener('click', function(e) {
            var el = e.target.closest('a');
            if (!el) return;

            var href = el.getAttribute('href');
            if (!href) return;

            if (href.startsWith('javascript:')) return;
            if (href.charAt(0) === '#') return;
            if (el.getAttribute('target') === '_blank') return;
            if (!isInternalLink(href)) return;

            if (isSamePage(href)) return;

            if (el.hasAttribute('download')) return;
            if (el.hasAttribute('data-bs-toggle')) return;

            setTimeout(function() {
                if (!e.defaultPrevented) {
                    showLoader();
                }
            }, 0);
        }, true);
    }

    function attachFormInterceptors() {
        document.addEventListener('submit', function(e) {
            var form = e.target;
            if (!form || form.tagName !== 'FORM') return;
            if (form.getAttribute('data-no-loader') !== null) return;

            setTimeout(function() {
                if (!e.defaultPrevented) {
                    showLoader();
                }
            }, 0);
        }, true);
    }

    window.addEventListener('pageshow', function() {
        hideLoader();
    });
    if (document.readyState === 'complete') {
        hideLoader();
    } else {
        window.addEventListener('load', hideLoader);
    }

    document.addEventListener('DOMContentLoaded', function() {
        hideLoader();
    });
    window.addEventListener('popstate', function() {
        showLoader();
    });

    attachLinkInterceptors();
    attachFormInterceptors();
})();
</script>
@endif
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @if (auth()->check() && auth()->user()->role === 'siswa')
                @unless (!empty($isStudentHelpCenter))
                    @include('layout.sidebar-siswa')
                @endunless
            @elseif (auth()->check() && auth()->user()->role === 'guru')
                @include('layout.sidebar-guru')
            @else
                <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="#" class="app-brand-link">
                        <span class="app-brand-logo demo">
                            <img src="{{ asset('images/logoo.png') }}" width="40px" height="40px" alt="">
                        </span>
                        <span class="app-brand-text demo fw-bolder ms-2" style="font-size: 18px;">TATA RIKSA
                            K-ONE</span>
                    </a>

                    <button type="button"
                        class="layout-menu-toggle btn btn-sm ms-auto d-flex align-items-center justify-content-center d-lg-none"
                        style="
                            background: black;
                            border: 1px solid rgba(255,255,255,0.1);
                            color: #cbd5e1;
                            width: 44px;
                            height: 44px;
                            border-radius: 6px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            padding: 0;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        "
                        onmouseover="this.style.backgroundColor='rgba(255,255,255,0.08)'; this.style.borderColor='rgba(255,255,255,0.2)'; this.style.color='#f1f5f9';"
                        onmouseout="this.style.backgroundColor='transparent'; this.style.borderColor='rgba(255,255,255,0.1)'; this.style.color='#cbd5e1';">
                        <i class="bx bx-chevron-left" style="font-size: 20px;"></i>
                    </button>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    <!-- Dashboard -->
                    <li class="menu-item {{ Request::routeIs('siswa.dashboard') || (auth()->check() && auth()->user()->role == 'siswa' && Request::is('dashboard/siswa*')) || (auth()->check() && auth()->user()->role == 'administrator' && (Request::routeIs('administrator.dashboard') || Request::is('dashboard/administrator*'))) ? 'active' : '' }}">
                        <a href="@if (auth()->user()->role == 'guru') /dashboard/guru
                        @elseif(auth()->user()->role == 'siswa') /dashboard/siswa
                        @elseif(auth()->user()->role == 'hubin') /dashboard/hubin
                        @elseif(auth()->user()->role == 'kaprog') /dashboard/kaprog
                        @elseif(auth()->user()->role == 'ppkl') /dashboard/ppkl
                        @elseif(auth()->user()->role == 'psekolah') /dashboard/psekolah
                        @elseif(auth()->user()->role == 'iduka') /dashboard/iduka
                        @elseif(auth()->user()->role == 'orangtua') /dashboard/orangtua
                        @elseif(auth()->user()->role == 'persuratan') /dashboard/persuratan
                        @elseif(auth()->user()->role == 'kepsek') /dashboard/kepsek
                        @elseif(auth()->user()->role == 'pendamping') /dashboard/pendamping
                        @elseif(auth()->user()->role == 'administrator') {{ route('administrator.dashboard') }} @endif"
                            class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-circle"></i>
                            <div data-i18n="Analytics">Dashboard</div>
                        </a>
                    </li>

                    @if (!auth()->check() || auth()->user()->role !== 'administrator')
                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Data</span>
                        </li>
                    @endif

                    <!-- Layouts -->
                    @if (in_array(auth()->user()->role, ['hubin', 'psekolah']))
                        <li class="menu-item {{ Request::routeIs('hubin.iduka.index') ? 'active' : '' }}">
                            <a href="{{ route('hubin.iduka.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-building"></i>
                                <div data-i18n="Basic">Data Institusi</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('kelas.index') ? 'active' : '' }}">
                            <a href="{{ route('kelas.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div data-i18n="Basic">Data Siswa</div>
                            </a>
                        </li>

                        <li
                            class="menu-item {{ Request::routeIs('admin.pemantauanGtk', 'admin.gtkKependidikan') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-group"></i>
                                <div data-i18n="Layouts">GTK</div>
                            </a>

                            <ul class="menu-sub">
                                <li class="menu-item {{ Request::routeIs('guru.index') ? 'active' : '' }}">
                                    <a href="{{ route('guru.index') }}" class="menu-link">
                                        <div data-i18n="Without menu">Guru</div>
                                    </a>
                                </li>

                                <li class="menu-item {{ Request::routeIs('tk.index') ? 'active' : '' }}">
                                    <a href="{{ route('tk.index') }}" class="menu-link">
                                        <div data-i18n="Without menu">Tenaga Kependidikan</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'iduka')
                        <li class="menu-item {{ Request::routeIs('iduka.pribadi') ? 'active' : '' }}">
                            <a href="{{ route('iduka.pribadi') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-building"></i>
                                <div data-i18n="Basic">Data Pribadi Institusi</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('data.institusi') ? 'active' : '' }}">
                            <a href="{{ route('data.institusi') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-buildings"></i>
                                <div data-i18n="Basic">Data Institusi / Perusahaan</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('tp.iduka') ? 'active' : '' }}">
                            <a href="{{ route('tp.iduka') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-map-pin"></i>
                                <div data-i18n="Basic">TP</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::is('iduka/pindah-pkl*') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-transfer"></i>
                                <div data-i18n="Pindah PKL">Pindah PKL</div>
                            </a>

                            <ul class="menu-sub">
                                <li
                                    class="menu-item {{ Request::routeIs('iduka.pindah_pkl.index') ? 'active' : '' }}">
                                    <a href="{{ route('iduka.pindah_pkl.index') }}" class="menu-link">
                                        <div data-i18n="Pengajuan Masuk">Pengajuan Masuk</div>
                                    </a>
                                </li>

                                <li
                                    class="menu-item {{ Request::routeIs('iduka.pindah_pkl.riwayat') ? 'active' : '' }}">
                                    <a href="{{ route('iduka.pindah_pkl.riwayat') }}" class="menu-link">
                                        <div data-i18n="Riwayat">Riwayat</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if (in_array(auth()->user()->role, ['iduka', 'guru', 'kaprog', 'hubin']))
                        <li class="menu-item {{ Request::routeIs('approval.index') ? 'active' : '' }}">
                            <a href="{{ route('approval.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-check-circle"></i>
                                <div data-i18n="Basic">Konfir Journal</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('konfir.absen.index') ? 'active' : '' }}">
                            <a href="{{ route('konfir.absen.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-check-square"></i>
                                <div data-i18n="Basic">Absensi</div>
                            </a>
                        </li>

                        <li
                            class="menu-item
{{ Request::routeIs('tujuan-pembelajaran.*') ||
Request::routeIs('indikator.*') ||
Request::routeIs('penilaian.*') ||
Request::routeIs('nilai-akhir.*')
    ? 'active open'
    : '' }}">

                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-bar-chart"></i>
                                <div>Nilai</div>
                            </a>

                            <ul class="menu-sub">

                                {{-- Tujuan Pembelajaran --}}
                                <li
                                    class="menu-item 
    {{ Request::routeIs('tujuan-pembelajaran.*') ? 'active' : '' }}
    {{ !in_array(auth()->user()->role, ['hubin', 'kaprog']) ? 'd-none' : '' }}">

                                    <a href="{{ route('tujuan-pembelajaran.index') }}" class="menu-link">
                                        <div>Tujuan Pembelajaran</div>
                                    </a>

                                </li>

                                {{-- Indikator Penilaian --}}
                                <li
                                    class="menu-item 
    {{ Request::routeIs('indikator.*') ? 'active' : '' }}
    {{ !in_array(auth()->user()->role, ['hubin', 'kaprog']) ? 'd-none' : '' }}">

                                    <a href="{{ route('indikator.index') }}" class="menu-link">
                                        <div>Indikator Penilaian</div>
                                    </a>

                                </li>


                                <li class="menu-item {{ Request::routeIs('penilaian.*') ? 'active' : '' }}">
                                    <a href="{{ route('penilaian.index') }}" class="menu-link">
                                        <div>Penilaian</div>
                                    </a>
                                </li>

                                <li class="menu-item {{ Request::routeIs('nilai-akhir.*') ? 'active' : '' }}">
                                    <a href="{{ route('nilai-akhir.index') }}" class="menu-link">
                                        <div>Nilai Akhir</div>
                                    </a>
                                </li>

                            </ul>
                        </li>
                    @endif


                    @if (in_array(auth()->user()->role, ['guru', 'kaprog']))
                        <li class="menu-item {{ Request::routeIs('pembimbing.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('pembimbing.dashboard') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-group"></i>
                                <div data-i18n="Basic">Siswa Dibimbing</div>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'siswa')
                        <li class="menu-item {{ Request::routeIs('siswa.data_pribadi.create') ? 'active' : '' }}">
                            <a href="{{ route('siswa.data_pribadi.create') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div data-i18n="Basic">Data Pribadi Siswa</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('absensi.index') ? 'active' : '' }}">
                            <a href="{{ route('absensi.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-calendar-check"></i>
                                <div data-i18n="Basic">Absensi</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('jurnal.index') ? 'active' : '' }}">
                            <a href="{{ route('jurnal.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-book"></i>
                                <div data-i18n="Basic">Jurnal</div>
                            </a>
                        </li>
                    @endif

                    @if (in_array(auth()->user()->role, ['kaprog', 'guru', 'hubin', 'kepsek']))
                        <li class="menu-item {{ Request::routeIs('monitoring.index') ? 'active' : '' }}">
                            <a href="{{ route('monitoring.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-search"></i>
                                <div data-i18n="Basic">monitoring</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('rekap.absensi.index') ? 'active' : '' }}">
                            <a href="{{ route('rekap.absensi.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-calendar-event"></i>
                                <div data-i18n="Basic">Rekap Absensi</div>
                            </a>
                        </li>
                    @endif

                    @if (in_array(auth()->user()->role, ['hubin', 'psekolah']))
                        <li class="menu-item {{ Request::routeIs('data.siswa') ? 'active' : '' }}">
                            <a href="{{ route('data.siswa') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div data-i18n="Basic">Data siswa</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('proker.index') ? 'active' : '' }}">
                            <a href="{{ route('proker.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-bookmark"></i>
                                <div data-i18n="Basic">Program Keahlian</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('konke.index') ? 'active' : '' }}">
                            <a href="{{ route('konke.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-bookmark-star"></i>
                                <div data-i18n="Basic">Konsentrasi Keahlian</div>
                            </a>
                        </li>
                    @endif

                    @if (in_array(auth()->user()->role, ['hubin', 'kepsek']))
                        <li class="menu-item {{ Request::routeIs('data-absen.index') ? 'active' : '' }}">
                            <a href="{{ route('data-absen.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-calendar-check"></i>
                                <div data-i18n="Basic">Absensi</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('pembimbing.siswa.index') ? 'active' : '' }}">
                            <a href="{{ route('pembimbing.siswa.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user-voice"></i>
                                <div data-i18n="Basic">Pembimbing</div>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'persuratan')
                        <li
                            class="menu-item {{ Request::routeIs('persuratan.data_pribadi.create') ? 'active' : '' }}">
                            <a href="{{ route('persuratan.data_pribadi.create') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div data-i18n="Basic">Data Pribadi Persuratan</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('pengajuan') ? 'active' : '' }}">
                            <a href="{{ route('persuratan.review') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file-find"></i>
                                <div data-i18n="Basic">Review Pengajuan</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('cetak.iduka.index') ? 'active' : '' }}">
                            <a href="{{ route('cetak.iduka.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-bar-chart"></i>
                                <div data-i18n="Basic">Review Data CP ATP</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('persuratan.suratBalasan') ? 'active' : '' }}">
                            <a href="{{ route('persuratan.suratBalasan') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-mail-send"></i>
                                <div data-i18n="Basic">Review Surat Balasan</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('surat-pengantar.index') ? 'active' : '' }}">
                            <a href="{{ route('surat-pengantar.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div data-i18n="Basic">surat pengantar pkl </div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('persuratan.pindah_pkl.index') ? 'active' : '' }}">
                            <a href="{{ route('persuratan.pindah_pkl.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-transfer"></i>
                                <div data-i18n="Basic">Pindah Pkl </div>
                            </a>
                        </li>
                    @endif

                    @if (in_array(auth()->user()->role, ['iduka']))
                        <li class="menu-item {{ Request::routeIs('review.pengajuan') ? 'active' : '' }}">
                            <a href="{{ route('pengajuan.review') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file-find"></i>
                                <div data-i18n="Basic">Review Pengajuan</div>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'kaprog')
                        <li class="menu-item {{ Request::routeIs('data.iduka') ? 'active' : '' }}">
                            <a href="/data-iduka" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-building"></i>
                                <div data-i18n="Basic">Data Institusi</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('cp.index') ? 'active' : '' }}">
                            <a href="{{ route('cp.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-target-lock"></i>
                                <div data-i18n="Basic">Tujuan Pembelajaran</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('review.usulan') ? 'active' : '' }}">
                            <a href="{{ route('review.usulan') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file-find"></i>
                                <div data-i18n="Basic">Review Usulan</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('kaprog.review.pengajuan') ? 'active' : '' }}">
                            <a href="{{ route('kaprog.review.pengajuan') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file-find"></i>
                                <div data-i18n="Basic">Review Pengajuan</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::is('kaprog/pindah-pkl') ? 'active' : '' }}">
                            <a href="/kaprog/pindah-pkl" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-transfer"></i>
                                <div data-i18n="Basic">Review Pindah Pkl</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('absen.siswa.kaprog') ? 'active' : '' }}">
                            <a href="{{ route('absen.siswa.kaprog') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-calendar-check"></i>
                                <div data-i18n="Basic">Data Absensi</div>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'hubin')
                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Pusat Control</span>
                        </li>

                        <li class="menu-item {{ Request::routeIs('user.siswa', 'user.guru') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-user-plus"></i>
                                <div data-i18n="Layouts">Tambah User</div>
                            </a>

                            <ul class="menu-sub">
                                <li class="menu-item {{ Request::routeIs('user.siswa') ? 'active' : '' }}">
                                    <a href="{{ route('user.siswa') }}" class="menu-link">
                                        <div data-i18n="Without menu">Siswa</div>
                                    </a>
                                </li>

                                <li class="menu-item {{ Request::routeIs('user.guru') ? 'active' : '' }}">
                                    <a href="{{ route('user.guru') }}" class="menu-link">
                                        <div data-i18n="Without menu">GTK</div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="menu-item {{ Request::routeIs('pusatbantuan.index') ? 'active' : '' }}">
                            <a href="{{ route('pusatbantuan.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-help-circle"></i>
                                <div data-i18n="Basic">Pusat Bantuan</div>
                            </a>
                        </li>

                        @php
                            $hubinSidebarBadgeText = $navbarHelpUnreadSummary['badge_text'] ?? null;
                            $hubinSidebarUnread = (int) ($navbarHelpUnreadSummary['unread_messages_count'] ?? 0);
                        @endphp
                        <li class="menu-item {{ Request::routeIs('hubin.help-center.*') ? 'active' : '' }}">
                            <a href="{{ route('hubin.help-center.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-support"></i>
                                <div data-i18n="Basic">Help Center CS</div>
                                <span class="hc-menu-unread-badge{{ $hubinSidebarUnread > 0 ? '' : ' is-empty' }}" data-hc-unread-badge="hubin">{{ $hubinSidebarBadgeText ?? '' }}</span>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('hubin.announcements.*') ? 'active' : '' }}">
                            <a href="{{ route('hubin.announcements.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-broadcast"></i>
                                <div data-i18n="Basic">Pusat Pengumuman</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('hubin.alumni-privacy.*') ? 'active' : '' }}">
                            <a href="{{ route('hubin.alumni-privacy.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-shield-x"></i>
                                <div data-i18n="Basic">Data Pribadi Alumni</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('hubin.legal-documents.*') ? 'active' : '' }}">
                            <a href="{{ route('hubin.legal-documents.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div data-i18n="Basic">Dokumen Legal</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('hubin.iduka.daftar') ? 'active' : '' }}">
                            <a href="{{ route('hubin.iduka.daftar') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-building"></i>
                                <div data-i18n="Basic">Daftar Iduka</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('hubin.daftarcetak') ? 'active' : '' }}">
                            <a href="{{ route('hubin.daftarcetak') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-printer"></i>
                                <div data-i18n="Basic">Daftar Cetak</div>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'pendamping')
                        <li class="menu-item {{ Request::routeIs('pendamping.iduka.index') ? 'active' : '' }}">
                            <a href="{{ route('pendamping.iduka.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-building"></i>
                                <div data-i18n="Basic">Data Institusi</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('pendamping.kelas.index') ? 'active' : '' }}">
                            <a href="{{ route('pendamping.kelas.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div data-i18n="Basic">Data Siswa</div>
                            </a>
                        </li>

                        <li
                            class="menu-item {{ Request::routeIs('admin.pemantauanGtk', 'admin.gtkKependidikan') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-group"></i>
                                <div data-i18n="Layouts">GTK</div>
                            </a>

                            <ul class="menu-sub">
                                <li
                                    class="menu-item {{ Request::routeIs('pendamping.guru.index') ? 'active' : '' }}">
                                    <a href="{{ route('pendamping.guru.index') }}" class="menu-link">
                                        <div data-i18n="Without menu">Guru</div>
                                    </a>
                                </li>

                                <li class="menu-item {{ Request::routeIs('pendamping.tk.index') ? 'active' : '' }}">
                                    <a href="{{ route('pendamping.tk.index') }}" class="menu-link">
                                        <div data-i18n="Without menu">Tenaga Kependidikan</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if (auth()->user()->role == 'kepsek')
                        <li class="menu-item {{ Request::routeIs('kepsek.reviewPengajuanSiswa') ? 'active' : '' }}">
                            <a href="{{ route('kepsek.reviewPengajuanSiswa') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div data-i18n="Basic">Data Pengajuan PKL Siswa</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('kepsek.iduka.index') ? 'active' : '' }}">
                            <a href="{{ route('kepsek.iduka.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-building"></i>
                                <div data-i18n="Basic">Data Institusi</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('kepsek.kelas.index') ? 'active' : '' }}">
                            <a href="{{ route('kepsek.kelas.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div data-i18n="Basic">Data Siswa</div>
                            </a>
                        </li>

                        <li
                            class="menu-item {{ Request::routeIs('admin.pemantauanGtk', 'admin.gtkKependidikan') ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-group"></i>
                                <div data-i18n="Layouts">GTK</div>
                            </a>

                            <ul class="menu-sub">
                                <li class="menu-item {{ Request::routeIs('kepsek.guru.index') ? 'active' : '' }}">
                                    <a href="{{ route('kepsek.guru.index') }}" class="menu-link">
                                        <div data-i18n="Without menu">Guru</div>
                                    </a>
                                </li>

                                <li class="menu-item {{ Request::routeIs('kepsek.tk.index') ? 'active' : '' }}">
                                    <a href="{{ route('kepsek.tk.index') }}" class="menu-link">
                                        <div data-i18n="Without menu">Tenaga Kependidikan</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if (in_array(auth()->user()->role, ['hubin', 'kaprog', 'kepsek']))
                        <li class="menu-item {{ Request::routeIs('laporan.iduka.index') ? 'active' : '' }}">
                            <a href="{{ route('laporan.iduka.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                                <div data-i18n="Basic">Laporan Iduka</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('progres.siswa.index') ? 'active' : '' }}">
                            <a href="{{ route('progres.siswa.index') }}" class="menu-link">
                                <i class="menu-icon bx bx-line-chart"></i>
                                <div data-i18n="Basic">Progres Siswa</div>
                            </a>
                        </li>

                        <li class="menu-item {{ Request::routeIs('jurnal.siswa-belum-isi') ? 'active' : '' }}">
                            <a href="{{ route('jurnal.siswa-belum-isi') }}" class="menu-link">
                                <i class="menu-icon bx bx-error"></i>
                                <div data-i18n="Basic">Siswa Belum Isi Jurnal</div>
                            </a>
                        </li>
                    @endif

                    @if (auth()->check() && auth()->user()->role === 'administrator')
                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Administrasi</span>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.sessions.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.sessions.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-laptop"></i>
                                <div data-i18n="Basic">Manajemen Cache &amp; Session</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.users.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.users.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user-check"></i>
                                <div data-i18n="Basic">Manajemen User</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.announcements.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.announcements.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-broadcast"></i>
                                <div data-i18n="Basic">Pusat Pengumuman</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.alumni-privacy.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.alumni-privacy.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-shield-x"></i>
                                <div data-i18n="Basic">Data Pribadi Alumni</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.legal-documents.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.legal-documents.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div data-i18n="Basic">Dokumen Legal</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.recap-ai.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.recap-ai.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-sparkles"></i>
                                <div data-i18n="Basic">Recap 2026 AI</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.sejarah.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.sejarah.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-book-open"></i>
                                <div data-i18n="Basic">Manajemen Sejarah</div>
                            </a>
                        </li>
                        <li class="menu-item {{ Request::routeIs('administrator.gallery.*') ? 'active' : '' }}">
                            <a href="{{ route('administrator.gallery.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-images"></i>
                                <div data-i18n="Basic">Moderasi Gallery PKL</div>
                            </a>
                        </li>
                    @endif

                    @if (auth()->check() && !in_array(auth()->user()->role, ['hubin', 'guru', 'siswa'], true) && \App\Models\HelpCsAgent::resolveActiveWebAgent(auth()->user()) !== null)
                        @if (auth()->user()->role === 'administrator')
                            <li class="menu-header small text-uppercase">
                                <span class="menu-header-text">Layanan</span>
                            </li>
                        @endif
                        @php
                            $csSidebarBadgeText = $navbarHelpUnreadSummary['badge_text'] ?? null;
                            $csSidebarUnread = (int) ($navbarHelpUnreadSummary['unread_messages_count'] ?? 0);
                        @endphp
                        <li class="menu-item {{ Request::routeIs('cs.help-center.*') ? 'active' : '' }}">
                            <a href="{{ route('cs.help-center.panel') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-support"></i>
                                <div data-i18n="Basic">Help Center – Panel CS</div>
                                <span class="hc-menu-unread-badge{{ $csSidebarUnread > 0 ? '' : ' is-empty' }}" data-hc-unread-badge="cs">{{ $csSidebarBadgeText ?? '' }}</span>
                            </a>
                        </li>
                    @endif
                </ul>
                </aside>
            @endif

            <div class="layout-page">
                @unless (!empty($isStudentHelpCenter))
                <!-- Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <!-- Sidebar menu toggle (All screens) -->
                    @if (!auth()->check() || !in_array(auth()->user()->role, ['siswa', 'guru']))
                        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                                <i class="fas fa-bars" style="font-size:22px; color:#64748b;"></i>
                            </a>
                        </div>
                    @else
                        @php
                            $mobileNavRole = auth()->user()->role;
                            $rawUserName = $mobileNavRole === 'guru'
                                ? (auth()->user()->guru->nama ?? auth()->user()->profile->nama ?? auth()->user()->name)
                                : (auth()->user()->profile->nama ?? auth()->user()->name);
                            $cleanName = trim(preg_replace('/\s+/', ' ', $rawUserName));
                            $nameParts = explode(' ', $cleanName);
                            if (count($nameParts) > 1 && mb_strlen($nameParts[0]) <= 3) {
                                $displayName = $nameParts[0] . ' ' . $nameParts[1];
                            } else {
                                $displayName = $nameParts[0] ?? $cleanName;
                            }
                            $formattedName = ucwords(mb_strtolower($displayName));

                            $hour = (int) now()->format('H');
                            if ($hour >= 5 && $hour < 11) {
                                $initialGreeting = 'Selamat Pagi';
                                $initialIconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sun"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>';
                            } elseif ($hour >= 11 && $hour < 15) {
                                $initialGreeting = 'Selamat Siang';
                                $initialIconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sun-medium"><circle cx="12" cy="12" r="4"/><path d="M12 3v1"/><path d="M12 20v1"/><path d="M3 12h1"/><path d="M20 12h1"/><path d="m18.364 5.636-.707.707"/><path d="m6.343 17.657-.707.707"/><path d="m5.636 5.636.707.707"/><path d="m17.657 17.657.707.707"/></svg>';
                            } elseif ($hour >= 15 && $hour < 18) {
                                $initialGreeting = 'Selamat Sore';
                                $initialIconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sunset"><path d="M12 10V2"/><path d="m4.93 10.93 1.41 1.41"/><path d="M2 18h2"/><path d="M20 18h2"/><path d="m19.07 10.93-1.41 1.41"/><path d="M22 22H2"/><path d="m16 6-4 4-4-4"/><path d="M16 18a4 4 0 0 0-8 0"/></svg>';
                            } else {
                                $initialGreeting = 'Selamat Malam';
                                $initialIconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-moon"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>';
                            }
                        @endphp

                        <div class="{{ $mobileNavRole }}-navbar-greeting d-xl-none me-auto">
                            <div class="d-flex flex-column justify-content-center">
                                <span class="greeting-title" title="{{ $rawUserName }}">
                                    Hallo, {{ $formattedName }}
                                </span>
                                <div class="d-flex align-items-center gap-1 greeting-subtitle">
                                    <span id="siswa-greeting-time">{{ $initialGreeting }}</span>
                                    <span id="siswa-greeting-icon" class="d-inline-flex align-items-center">{!! $initialIconSvg !!}</span>
                                </div>
                            </div>
                        </div>

                        <script>
                            (function updateDeviceGreeting() {
                                const timeEl = document.getElementById('siswa-greeting-time');
                                const iconEl = document.getElementById('siswa-greeting-icon');
                                if (!timeEl || !iconEl) return;

                                const hours = new Date().getHours();
                                let greetingText = 'Selamat Malam';
                                let iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-moon"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>';

                                if (hours >= 5 && hours < 11) {
                                    greetingText = 'Selamat Pagi';
                                    iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sun"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>';
                                } else if (hours >= 11 && hours < 15) {
                                    greetingText = 'Selamat Siang';
                                    iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sun-medium"><circle cx="12" cy="12" r="4"/><path d="M12 3v1"/><path d="M12 20v1"/><path d="M3 12h1"/><path d="M20 12h1"/><path d="m18.364 5.636-.707.707"/><path d="m6.343 17.657-.707.707"/><path d="m5.636 5.636.707.707"/><path d="m17.657 17.657.707.707"/></svg>';
                                } else if (hours >= 15 && hours < 18) {
                                    greetingText = 'Selamat Sore';
                                    iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sunset"><path d="M12 10V2"/><path d="m4.93 10.93 1.41 1.41"/><path d="M2 18h2"/><path d="M20 18h2"/><path d="m19.07 10.93-1.41 1.41"/><path d="M22 22H2"/><path d="m16 6-4 4-4-4"/><path d="M16 18a4 4 0 0 0-8 0"/></svg>';
                                }

                                timeEl.textContent = greetingText;
                                iconEl.innerHTML = iconSvg;
                            })();
                        </script>
                    @endif

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        @php
                            $navbarAuthUser = Auth::user();
                            $unreadNotifCount = 0;
                            $navbarNotifications = collect();

                            if ($navbarAuthUser) {
                                try {
                                    $unreadNotifCount = $navbarAuthUser->unreadNotifications()->count();
                                    $navbarNotifications = $navbarAuthUser->notifications()->latest()->limit(15)->get();
                                } catch (\Throwable $e) {
                                    $unreadNotifCount = 0;
                                    $navbarNotifications = collect();
                                }
                            }

                            $unreadNotifBadge = $unreadNotifCount > 99 ? '99+' : (string) $unreadNotifCount;
                        @endphp

                        <ul class="navbar-nav flex-row align-items-center ms-auto gap-2">

                            <!-- Username text -->
                            <li class="d-none d-md-flex align-items-center"
                                style="color:#64748b;font-size:13.5px;font-weight:500;">
                                <i class="fas fa-user-circle me-2" style="color:#94a3b8;"></i>
                                {{ auth()->user()->profile->nama ?? auth()->user()->name }}
                            </li>

                            <!-- Role badge -->
                            <li class="d-none d-md-flex align-items-center">
                                <span class="badge"
                                    style="background:#eff6ff;color:#2563eb;font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </li>

                            <!-- Notification Bell Dropdown -->
                            <li class="nav-item navbar-dropdown dropdown-notifications navbar-notif-dropdown dropdown">
                                <button type="button"
                                    id="navbar-notif-btn"
                                    class="nav-link navbar-notif-btn dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown"
                                    data-bs-display="static"
                                    data-bs-auto-close="outside"
                                    aria-expanded="false"
                                    aria-label="Notifikasi{{ $unreadNotifCount > 0 ? ' (' . $unreadNotifBadge . ' belum dibaca)' : '' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-bell" aria-hidden="true">
                                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                                    </svg>
                                    <span id="navbar-notif-badge" class="navbar-notif-badge{{ $unreadNotifCount > 0 ? '' : ' d-none' }}">{{ $unreadNotifCount > 0 ? $unreadNotifBadge : '' }}</span>
                                </button>

                                <div class="dropdown-menu dropdown-menu-end navbar-notif-menu">
                                    <div class="navbar-notif-header">
                                        <h6 class="navbar-notif-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                                fill="none" stroke="#2563eb" stroke-width="2.1" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                                            </svg>
                                            <span>Notifikasi</span>
                                        </h6>

                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button"
                                                id="navbar-notif-markall-btn"
                                                class="hc-navbar-markall-btn{{ $unreadNotifCount > 0 ? '' : ' is-hidden' }}">
                                                Tandai dibaca
                                            </button>
                                            <span id="navbar-notif-pill" class="navbar-notif-count-pill{{ $unreadNotifCount > 0 ? '' : ($navbarNotifications->isNotEmpty() ? ' is-read' : ' d-none') }}">
                                                @if ($unreadNotifCount > 0)
                                                    {{ $unreadNotifBadge }} belum dibaca
                                                @elseif ($navbarNotifications->isNotEmpty())
                                                    Semua dibaca
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <div id="navbar-notif-list" class="navbar-notif-list">
                                        @forelse ($navbarNotifications as $notif)
                                            @php
                                                $notifData = is_array($notif->data) ? $notif->data : [];
                                                $notifTitle = $notifData['title'] ?? $notifData['judul'] ?? null;
                                                $notifMessage = $notifData['pesan'] ?? $notifData['message'] ?? $notifData['body'] ?? $notifData['keterangan'] ?? 'Notifikasi baru';
                                                $isHelpCenterNotif = ($notifData['category'] ?? null) === 'help_center'
                                                    || $notif->type === \App\Notifications\HelpCenterNotification::class;
                                                $rawNotifUrl = $notifData['url'] ?? $notifData['link'] ?? $notifData['action_url'] ?? null;
                                                $notifUrl = $isHelpCenterNotif
                                                    ? route('help-center.notifications.open', ['id' => $notif->id], false)
                                                    : $rawNotifUrl;
                                                $isUnread = is_null($notif->read_at);
                                            @endphp

                                            @if (!empty($notifUrl))
                                                <a href="{{ $notifUrl }}" class="navbar-notif-item {{ $isUnread ? 'is-unread' : '' }}" data-notif-id="{{ $notif->id }}">
                                            @else
                                                <div class="navbar-notif-item {{ $isUnread ? 'is-unread' : '' }}" data-notif-id="{{ $notif->id }}">
                                            @endif
                                                <div class="navbar-notif-icon" aria-hidden="true">
                                                    @if ($isUnread)
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                                                        </svg>
                                                    @else
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                                            <path d="m9 11 3 3L22 4" />
                                                        </svg>
                                                    @endif
                                                </div>

                                                <div class="navbar-notif-content">
                                                    @if (!empty($notifTitle))
                                                        <p class="navbar-notif-item-title">{{ $notifTitle }}</p>
                                                    @endif
                                                    <p class="navbar-notif-item-msg">{{ $notifMessage }}</p>
                                                    <div class="navbar-notif-meta">
                                                        @if ($notif->created_at)
                                                            <span title="{{ $notif->created_at->format('d M Y, H:i') }}">
                                                                {{ $notif->created_at->diffForHumans() }}
                                                            </span>
                                                        @endif
                                                        @if ($isUnread)
                                                            <span class="navbar-notif-status">
                                                                <span class="navbar-notif-dot" aria-hidden="true"></span>
                                                                Belum dibaca
                                                            </span>
                                                        @else
                                                            <span>Sudah dibaca</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @if (!empty($notifUrl))
                                                </a>
                                            @else
                                                </div>
                                            @endif
                                        @empty
                                            <div class="navbar-notif-empty">
                                                <div class="navbar-notif-empty-icon" aria-hidden="true">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path d="M8.7 3A6 6 0 0 1 18 8a21.3 21.3 0 0 0 .6 5" />
                                                        <path d="M17 17H3s3-2 3-9a4.67 4.67 0 0 1 .3-1.7" />
                                                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                                                        <path d="m2 2 20 20" />
                                                    </svg>
                                                </div>
                                                <p class="navbar-notif-empty-title">Belum ada notifikasi</p>
                                                <p class="navbar-notif-empty-desc">Pemberitahuan terbaru terkait aktivitas PKL Anda akan tampil di sini.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </li>

                            <!-- User Dropdown -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ Auth::user()->profile_photo ? asset(Auth::user()->profile_photo) : asset('images/default.jpg') }}"
                                            alt="Foto Profil" class="rounded-circle" width="36" height="36"
                                            style="border:2px solid #e2e8f0;object-fit:cover;">
                                    </div>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    <!-- Profile Info -->
                                    <li>
                                        <a class="dropdown-item" href="#" style="pointer-events:none;">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ Auth::user()->profile_photo ? asset(Auth::user()->profile_photo) : asset('images/default.jpg') }}"
                                                    alt="Foto Profil" class="rounded-circle" width="40"
                                                    height="40" style="border:2px solid #e2e8f0;object-fit:cover;">
                                                <div>
                                                    <div class="fw-semibold text-truncate"
                                                        style="max-width:140px;font-size:13.5px;color:#0f172a;"
                                                        title="{{ auth()->user()->profile->nama ?? auth()->user()->name }}">
                                                        {{ auth()->user()->profile->nama ?? auth()->user()->name }}
                                                    </div>
                                                    <div style="font-size:12px;color:#64748b;">
                                                        {{ ucfirst(auth()->user()->role) }}</div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>

                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>

                                    @if (auth()->check() && in_array(auth()->user()->role, ['guru', 'hubin', 'iduka', 'kaprog', 'persuratan']))
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}"
                                                @if (Request::routeIs('profile.edit')) style="background-color:#eff6ff;color:#2563eb;font-weight:600;" @endif>
                                                <i class="fas fa-user-edit me-2" style="width:16px;color:#64748b;"></i>
                                                <span>Profile Saya</span>
                                            </a>
                                        </li>
                                    @elseif (auth()->check() && auth()->user()->role === 'siswa')
                                        <li>
                                            <a class="dropdown-item" href="{{ route('help-center.index') }}"
                                                @if (Request::routeIs('help-center.*')) style="background-color:#eff6ff;color:#2563eb;font-weight:600;" @endif>
                                                <i class="bx bx-help-circle me-2" style="width:16px;color:#64748b;"></i>
                                                <span>Help Center</span>
                                            </a>
                                        </li>
                                    @endif

                                    @if (auth()->check())
                                        <li>
                                            <a class="dropdown-item" href="{{ route('security.index') }}"
                                                @if (Request::routeIs('security.*')) style="background-color:#eff6ff;color:#2563eb;font-weight:600;" @endif>
                                                <i class="fas fa-shield-alt me-2" style="width:16px;color:#64748b;"></i>
                                                <span>Keamanan Akun</span>
                                            </a>
                                        </li>
                                    @endif

                                    <li>
                                        <a class="dropdown-item logout-btn" href="/logout" style="color:#dc2626;">
                                            <i class="fas fa-sign-out-alt me-2" style="width:16px;"></i>
                                            <span>Keluar</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                @endunless

                @php
                    $visibleAnnouncements = ['alerts' => collect(), 'popups' => collect()];
                    if (auth()->check() && empty($isStudentHelpCenter)) {
                        $visibleAnnouncements = app(\App\Services\AnnouncementService::class)->getVisibleForUser(auth()->user());
                    }
                @endphp

                @include('layout.announcements-alerts', ['visibleAnnouncements' => $visibleAnnouncements])

                @yield('content')
            </div>

            <!-- Overlay -->
            <div class="layout-overlay layout-menu-toggle"></div>
        </div>
        <!-- / Layout wrapper -->
    </div>

    <script>
        document.querySelectorAll('.logout-btn').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: "Keluar dari Akun?",
                    text: "Sesi Anda akan diakhiri dan Anda akan diarahkan ke halaman login.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc2626",
                    cancelButtonColor: "#ffffff",
                    confirmButtonText: "Ya, Keluar",
                    cancelButtonText: "Batal",
                    focusCancel: true,
                    reverseButtons: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = this.href;
                    }
                });
            });
        });
    </script>

    <!-- Core JS -->
    <script src="{{ asset('snet/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('snet/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('snet/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('snet/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('snet/assets/vendor/js/menu.js') }}"></script>

    <!-- Vendors JS -->
    <script src="{{ asset('snet/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('snet/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('snet/assets/js/dashboards-analytics.js') }}"></script>

    <!-- GitHub Buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- SweetAlert2 Global Helper -->
    <script src="{{ asset('js/swal-helper.js') }}"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>

    @if (auth()->check() && auth()->user()->role == 'siswa')
        @unless (!empty($isStudentHelpCenter))
            @include('layout.bottom-nav-siswa')
            @include('layout.help-center-fab')
        @endunless
    @elseif (auth()->check() && auth()->user()->role == 'guru')
        @include('layout.bottom-nav-guru')
    @endif

    <script>
        if ("serviceWorker" in navigator) {
            window.addEventListener("load", () => {
                navigator.serviceWorker.register("/service-worker.js")
                    .then(reg => console.log("Service Worker registered:", reg))
                    .catch(err => console.log("SW registration failed:", err));
            });
        }
    </script>

    @if (!empty($shouldEnableHelpNotifClient) && empty($isStudentHelpCenter))
        @php
            $hcNotifShowToast = false;
            if ($navbarHelpNotifUser && $navbarHelpNotifUser->role === 'siswa') {
                $hcNotifShowToast = Request::routeIs('siswa.dashboard') || Request::is('dashboard/siswa*');
            } elseif ($navbarHelpNotifUser) {
                $hcNotifShowToast = Request::routeIs('*.dashboard')
                    || Request::is('dashboard/*')
                    || Request::routeIs('cs.help-center.*')
                    || Request::routeIs('hubin.help-center.*');
            }
            $hcNotifInitialPayload = ($navbarHelpNotifService && $navbarHelpNotifUser)
                ? $navbarHelpNotifService->buildPollPayloadForUser($navbarHelpNotifUser)
                : null;
            $hcNotifBootstrap = [
                'user_id' => (int) ($navbarHelpNotifUser?->id ?? 0),
                'role' => (string) ($navbarHelpNotifUser?->role ?? ''),
                'is_cs_agent' => (bool) ($navbarHelpUnreadSummary['is_cs_agent'] ?? false),
                'show_toast' => $hcNotifShowToast,
                'poll_url' => route('help-center.notifications.poll', [], false),
                'read_all_url' => route('help-center.notifications.read-all', [], false),
                'mark_read_url_template' => route('help-center.notifications.read', ['id' => '__NOTIF_ID__'], false),
                'initial_payload' => $hcNotifInitialPayload,
            ];
        @endphp
        <div id="hc-notif-toast-region" class="hc-notif-toast-region" aria-live="polite" aria-atomic="true"></div>
        <script type="application/json" id="hc-notif-bootstrap">@json($hcNotifBootstrap)</script>
        <script src="{{ asset('js/help-center-notifications.js') }}?v={{ filemtime(public_path('js/help-center-notifications.js')) }}"></script>
    @endif

    @if (!empty($visibleAnnouncements) && ($visibleAnnouncements['alerts']->isNotEmpty() || $visibleAnnouncements['popups']->isNotEmpty()))
        @include('layout.announcements-popups', ['visibleAnnouncements' => $visibleAnnouncements])
        <script src="{{ asset('js/announcements.js') }}?v={{ filemtime(public_path('js/announcements.js')) }}"></script>
    @endif

    @if (auth()->check() && session('biometric_autostart'))
        <script src="{{ asset('js/webauthn-auto-enroll.js') }}?v={{ filemtime(public_path('js/webauthn-auto-enroll.js')) }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (!window.WebAuthnAutoEnroll) return;
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

                var notify = function (icon, title, text) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: icon,
                            title: title,
                            text: text,
                            confirmButtonText: 'OK'
                        });
                    }
                };

                window.WebAuthnAutoEnroll.run({
                    csrfToken: csrfToken,
                    optionsUrl: @json(route('security.biometric.options', [], false)),
                    registerUrl: @json(route('security.biometric.register', [], false)),
                    diagnosticUrl: @json(route('security.biometric.diagnostic', [], false)),
                    flow: 'auto_enroll',
                    showHelpDialog: true,
                    onSuccess: function (msg) {
                        notify('success', 'Berhasil', msg || 'Login biometrik berhasil diaktifkan.');
                    },
                    onError: function () {
                        // Dialog bantuan ringkas (termasuk panduan Android & tombol Coba Lagi) ditangani WebAuthnAutoEnroll
                    }
                });
            });
        </script>
    @endif

    @if (auth()->check())
        <script>
            (function () {
                try {
                    var pendingNip = String(window.sessionStorage.getItem('webpkl_pending_login_nip') || '').trim();
                    var shouldForget = window.sessionStorage.getItem('webpkl_pending_login_forget') === '1';
                    if (pendingNip && pendingNip.length <= 255) {
                        window.localStorage.setItem('webpkl_remembered_nip', pendingNip);
                    } else if (shouldForget) {
                        window.localStorage.removeItem('webpkl_remembered_nip');
                    }
                    window.sessionStorage.removeItem('webpkl_pending_login_nip');
                    window.sessionStorage.removeItem('webpkl_pending_login_forget');
                } catch (e) {}
            })();
        </script>
    @endif

    @stack('scripts')
</body>

</html>
