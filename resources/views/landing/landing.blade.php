<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <title>TATA RIKSA K-ONE - PKL Pintar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="manifest" href="/manifest.json">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet Interactive Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://diagyar.cloud/api/agent.js" data-key="5c5d61a02e66da9802d1d64f30e672c7f035a6f3022a8b802dc3c84bca490bd5"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { 900: '#0f172a', 800: '#1e293b', 700: '#334155' },
                        primary: { 500: '#3b82f6', 600: '#2563eb' }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        html {
            scroll-padding-top: 84px;
        }
        html, body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #ffffff;
            color: #0f172a;
            overflow-x: clip;
        }

        .scrolling-wrapper {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 8px;
            scrollbar-width: none;
            scroll-snap-type: x proximity;
        }
        .scrolling-wrapper::-webkit-scrollbar { display: none; }

        .gallery-item {
            flex: 0 0 280px;
            scroll-snap-align: start;
        }

        @media (max-width: 767px) {
            #gallery-container.scrolling-wrapper {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                overflow-x: visible;
                padding-bottom: 0;
                scroll-snap-type: none;
            }

            #gallery-container .gallery-item {
                flex: none;
                min-width: 0;
                scroll-snap-align: none;
            }

            #gallery-container .gallery-item-media {
                height: auto;
                aspect-ratio: 4 / 3;
            }

            #gallery-container .gallery-item-caption {
                padding: 10px 12px;
            }

            #gallery-container .gallery-item-caption > div:first-child {
                font-size: 0.8125rem;
                line-height: 1.3;
            }
        }

        .clients-slider {
            overflow: hidden;
            position: relative;
            width: 100%;
        }
        .clients-track {
            display: flex;
            gap: 16px;
            width: max-content;
            animation: scrollClients 34s linear infinite;
            align-items: center;
        }
        .clients-slider:hover .clients-track {
            animation-play-state: paused;
        }
        .client-logo {
            flex: 0 0 auto;
            width: 136px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .client-logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        @keyframes scrollClients {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .hero-headline-rotator {
            display: grid;
            align-items: center;
            justify-items: center;
            text-align: center;
            width: 100%;
        }
        .hero-headline-stage-secondary {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }
        .hero-phrase-rotator {
            display: grid;
            align-items: start;
            justify-items: center;
            width: 100%;
        }
        .hero-rotator-item {
            grid-area: 1 / 1;
            width: 100%;
            text-align: center;
            opacity: 0;
            transform: translate3d(0, 12px, 0);
            pointer-events: none;
            will-change: opacity, transform;
            transition:
                opacity 360ms cubic-bezier(0.22, 1, 0.36, 1) 140ms,
                transform 400ms cubic-bezier(0.22, 1, 0.36, 1) 140ms;
        }
        .hero-rotator-item.is-active {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            pointer-events: auto;
            z-index: 2;
        }
        .hero-rotator-item.is-exiting {
            opacity: 0;
            transform: translate3d(0, -10px, 0);
            z-index: 1;
            transition:
                opacity 240ms cubic-bezier(0.4, 0, 0.2, 1) 0ms,
                transform 260ms cubic-bezier(0.4, 0, 0.2, 1) 0ms;
        }
        .hero-rotator-item.is-instant {
            transition: none !important;
        }

        @media (max-width: 767.98px) {
            .hero-headline-rotator {
                justify-items: center;
                text-align: center;
            }
            .hero-headline-stage-secondary {
                align-items: center;
                width: 100%;
            }
            .hero-phrase-rotator {
                justify-items: center;
            }
            .hero-rotator-item {
                width: 100%;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
            .clients-track {
                animation: none !important;
                flex-wrap: wrap;
                width: 100%;
                justify-content: center;
            }
            .hero-rotator-item,
            .hero-rotator-item.is-exiting {
                transform: none !important;
            }
        }
        .landing-nav-glass {
            background-color: rgba(241, 245, 250, 0.70);
            border: 1px solid rgba(255, 255, 255, 0.56);
            backdrop-filter: blur(18px) saturate(145%);
            -webkit-backdrop-filter: blur(18px) saturate(145%);
            box-shadow:
                0 8px 28px rgba(15, 23, 42, 0.16),
                0 1px 2px rgba(15, 23, 42, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.78),
                inset 0 -1px 0 rgba(255, 255, 255, 0.22);
            transition: background-color 220ms ease, border-color 220ms ease, box-shadow 220ms ease;
        }

        .landing-nav-glass.shadow-md {
            background-color: rgba(244, 247, 251, 0.80);
            border-color: rgba(226, 232, 240, 0.78);
            box-shadow:
                0 10px 30px rgba(15, 23, 42, 0.10),
                0 2px 6px rgba(15, 23, 42, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.88),
                inset 0 -1px 0 rgba(255, 255, 255, 0.30);
        }

        .landing-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 6px 0;
            color: #334155;
            font-size: 0.8125rem;
            font-weight: 500;
            line-height: 1;
            white-space: nowrap;
            transition: color 0.15s ease;
        }

        .landing-nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 1.5px;
            background-color: #0f172a;
            border-radius: 9999px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.2s ease;
        }

        .landing-nav-link:hover,
        .landing-nav-link.is-active {
            color: #0f172a;
        }

        .landing-nav-link.is-active::after {
            transform: scaleX(1);
        }

        .mobile-nav-link .mobile-nav-text {
            position: relative;
            display: inline-block;
            padding-bottom: 2px;
        }

        .mobile-nav-link .mobile-nav-text::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 1.5px;
            background-color: #0f172a;
            border-radius: 9999px;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.2s ease;
        }

        .mobile-nav-link.is-active {
            color: #0f172a;
            font-weight: 600;
        }

        .mobile-nav-link.is-active .mobile-nav-text::after {
            transform: scaleX(1);
        }

        .mobile-menu-panel {
            position: absolute;
            top: calc(100% + 0.5rem);
            left: 0.75rem;
            right: 0.75rem;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition:
                opacity 160ms ease 180ms,
                visibility 0s linear 340ms;
        }

        @media (min-width: 640px) {
            .mobile-menu-panel {
                left: 1.5rem;
                right: 1.5rem;
            }
        }

        .mobile-menu-panel.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transition:
                opacity 160ms ease 0s,
                visibility 0s linear 0s;
        }

        .mobile-menu-item {
            opacity: 0;
            transform: translateY(-10px);
            will-change: transform, opacity;
            transition:
                opacity 200ms cubic-bezier(0.4, 0, 1, 1),
                transform 200ms cubic-bezier(0.4, 0, 1, 1),
                background-color 150ms ease,
                color 150ms ease;
        }

        .mobile-menu-item:nth-child(5) { transition-delay: 0ms, 0ms, 0ms, 0ms; }
        .mobile-menu-item:nth-child(4) { transition-delay: 50ms, 50ms, 0ms, 0ms; }
        .mobile-menu-item:nth-child(3) { transition-delay: 85ms, 85ms, 0ms, 0ms; }
        .mobile-menu-item:nth-child(2) { transition-delay: 120ms, 120ms, 0ms, 0ms; }
        .mobile-menu-item:nth-child(1) { transition-delay: 135ms, 135ms, 0ms, 0ms; }

        .mobile-menu-panel.is-open .mobile-menu-item {
            opacity: 1;
            transform: translateY(0);
            transition:
                opacity 240ms cubic-bezier(0.22, 1, 0.36, 1),
                transform 240ms cubic-bezier(0.22, 1, 0.36, 1),
                background-color 150ms ease,
                color 150ms ease;
        }

        .mobile-menu-panel.is-open .mobile-menu-item:nth-child(1) { transition-delay: 0ms, 0ms, 0ms, 0ms; }
        .mobile-menu-panel.is-open .mobile-menu-item:nth-child(2) { transition-delay: 70ms, 70ms, 0ms, 0ms; }
        .mobile-menu-panel.is-open .mobile-menu-item:nth-child(3) { transition-delay: 140ms, 140ms, 0ms, 0ms; }
        .mobile-menu-panel.is-open .mobile-menu-item:nth-child(4) { transition-delay: 210ms, 210ms, 0ms, 0ms; }
        .mobile-menu-panel.is-open .mobile-menu-item:nth-child(5) { transition-delay: 280ms, 280ms, 0ms, 0ms; }

        @if (!empty($showNewYear2027))
        /* Aksen 3D Tahun Baru 2027 + Animasi Air Mancur (Fountain Fireworks) */
        .nav-year-2027-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            perspective: 260px;
            flex-shrink: 0;
            margin-left: 2px;
            line-height: 1;
            transform: translateY(-1px);
            isolation: isolate;
        }

        .nav-year-2027 {
            position: relative;
            z-index: 2;
            display: inline-block;
            font-size: 1.2rem;
            font-weight: 900;
            letter-spacing: 0.025em;
            line-height: 0.95;
            font-variant-numeric: tabular-nums;
            transform-style: preserve-3d;
            animation: navYearFloat 5.6s ease-in-out infinite;
            will-change: transform;
            user-select: none;
        }

        @media (max-width: 375px) {
            .nav-year-2027 {
                font-size: 1.125rem;
                letter-spacing: 0.015em;
            }
        }

        @media (min-width: 640px) {
            .nav-year-2027-wrap {
                margin-left: 4px;
            }
            .nav-year-2027 {
                font-size: 1.28rem;
                letter-spacing: 0.025em;
            }
        }

        @media (min-width: 1024px) {
            .nav-year-2027 {
                font-size: 1.35rem;
                letter-spacing: 0.03em;
            }
        }

        /* Lapisan ekstrusi 3D cerah bernuansa emas amber/champagne tanpa warna gelap/hitam */
        .nav-year-2027::before {
            content: attr(data-text);
            position: relative;
            display: inline-block;
            color: #d97706;
            -webkit-text-stroke: 0.45px rgba(217, 119, 6, 0.55);
            text-shadow:
                0.6px 0.7px 0 #f59e0b,
                1.2px 1.4px 0 #eab308,
                1.8px 2.1px 0 #d99b18,
                2.4px 2.8px 0 #c9860d,
                0 4px 10px rgba(245, 158, 11, 0.32);
        }

        /* Lapisan depan cerah: champagne gold, putih keemasan, & highlight shimmer */
        .nav-year-2027-face {
            position: absolute;
            inset: 0;
            display: inline-block;
            background-image: linear-gradient(
                115deg,
                #eab308 0%,
                #facc15 24%,
                #fef08a 40%,
                #fffdf2 50%,
                #fde047 60%,
                #f59e0b 82%,
                #eab308 100%
            );
            background-size: 250% 100%;
            background-position: 100% 0;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            -webkit-text-stroke: 0.35px rgba(217, 119, 6, 0.42);
            animation: navYearShimmer 4.8s ease-in-out infinite;
            pointer-events: none;
        }

        /* Lapisan partikel air mancur (di belakang angka 2027, tidak menghalangi teks logo) */
        .nav-year-fountain {
            position: absolute;
            inset: -12px -10px -6px -6px;
            z-index: 1;
            pointer-events: none;
            overflow: visible;
        }

        .ny-spark {
            position: absolute;
            bottom: 4px;
            left: var(--ox, 50%);
            width: var(--sz, 4px);
            height: var(--sz, 4px);
            border-radius: 9999px;
            opacity: 0;
            background-color: #fbbf24;
            box-shadow: 0 0 0 0.75px rgba(217, 119, 6, 0.32), 0 0 4px rgba(251, 191, 36, 0.55);
            animation: nyFountainArc var(--dur, 2.6s) cubic-bezier(0.22, 0.61, 0.36, 1) var(--delay, 0s) infinite;
            will-change: transform, opacity;
        }

        .ny-spark.is-white {
            background-color: #fffdf5;
            box-shadow: 0 0 0 1px rgba(245, 158, 11, 0.65), 0 0 4px rgba(253, 224, 71, 0.72);
        }

        @keyframes nyFountainArc {
            0% {
                opacity: 0;
                transform: translate3d(0, 0, 0) scale(0.45);
            }
            10% {
                opacity: 1;
                transform: translate3d(calc(var(--dx) * 0.22), calc(var(--dy) * 0.62), 0) scale(1);
            }
            34% {
                opacity: 0.95;
                transform: translate3d(calc(var(--dx) * 0.68), var(--dy), 0) scale(0.92);
            }
            58% {
                opacity: 0.6;
                transform: translate3d(var(--dx), calc(var(--dy) * 0.52), 0) scale(0.55);
            }
            68%, 100% {
                opacity: 0;
                transform: translate3d(calc(var(--dx) * 1.12), 2px, 0) scale(0.2);
            }
        }

        @keyframes navYearFloat {
            0%, 100% {
                transform: translate3d(0, 0, 0) rotateY(-9deg) rotateX(5deg);
            }
            50% {
                transform: translate3d(0, -2px, 0) rotateY(8deg) rotateX(-2deg);
            }
        }

        @keyframes navYearShimmer {
            0%, 34% {
                background-position: 112% 0;
            }
            66%, 100% {
                background-position: -40% 0;
            }
        }

        @media (max-width: 639.98px) {
            .ny-spark-extra {
                display: none;
            }
            .nav-year-fountain {
                inset: -10px -6px -4px -2px;
            }
        }
        @endif

        @media (prefers-reduced-motion: reduce) {
            .mobile-menu-panel,
            .mobile-menu-panel.is-open,
            .mobile-menu-item,
            .mobile-menu-panel.is-open .mobile-menu-item {
                transform: none;
                transition: none;
                transition-delay: 0s;
            }
            @if (!empty($showNewYear2027))
            .nav-year-2027 {
                animation: none !important;
                transform: rotateY(-8deg) rotateX(5deg) !important;
            }
            .nav-year-2027-face {
                animation: none !important;
                background-position: 50% 0 !important;
            }
            .nav-year-fountain {
                display: none !important;
            }
            @endif
        }

        /* GSAP Landing Motion Layering & Masks (progressive enhancement via .gsap-ready) */
        .gsap-mask-line {
            display: block;
            overflow: hidden;
            padding-bottom: 0.08em;
            margin-bottom: -0.08em;
        }
        .gsap-mask-inner {
            display: block;
            will-change: transform, opacity;
        }
        .gsap-word-mask {
            display: inline-block;
            overflow: hidden;
            vertical-align: bottom;
            padding-bottom: 0.08em;
            margin-bottom: -0.08em;
        }
        .gsap-word-inner {
            display: inline-block;
            will-change: transform, opacity;
        }
        .gsap-eyebrow-line {
            display: inline-block;
            width: 22px;
            height: 1.5px;
            background-color: #2563eb;
            vertical-align: middle;
            margin-right: 8px;
            transform-origin: left center;
            will-change: transform;
        }
        .gsap-ready #heroBgParallax {
            will-change: transform;
        }
        .pkl-map-pin {
            position: relative;
        }
        .pkl-map-pin-pulse {
            position: absolute;
            inset: -5px;
            border-radius: 9999px;
            border: 1.5px solid rgba(37, 99, 235, 0.55);
            pointer-events: none;
            will-change: transform, opacity;
        }
        #galeri.is-gsap-pinned #galleryViewport {
            overflow: hidden;
        }
        #galeri.is-gsap-pinned #gallery-container {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: visible;
            width: max-content;
            gap: 24px;
            padding-bottom: 0;
            scroll-snap-type: none;
            will-change: transform;
        }
        #galeri.is-gsap-pinned .gallery-item {
            flex: 0 0 360px;
        }
        #galeri.is-gsap-pinned .gallery-item-media {
            height: 236px;
        }
        #galeri.is-gsap-pinned .gallery-item-media img {
            transform: scale(1.12);
            will-change: transform;
        }
        #galeri.is-gsap-pinned #galleryProgressWrap {
            display: block;
        }
        @media (prefers-reduced-motion: reduce) {
            .pkl-map-pin-pulse,
            #heroDecorLayer,
            #fiturFlowSvg {
                display: none !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/help-center-fab.css') }}?v={{ filemtime(public_path('css/help-center-fab.css')) }}">
</head>
<body class="antialiased text-slate-900 bg-white">

    <!-- Floating Pill Navbar -->
    <header id="landingHeader" class="fixed top-0 left-0 right-0 w-full z-50 px-3 sm:px-6 pt-3 sm:pt-4 pointer-events-none">
        <div id="landingNavPill" class="landing-nav-glass pointer-events-auto mx-auto w-full max-w-5xl rounded-full shadow-sm h-[52px] sm:h-14 pl-4 pr-2.5 sm:pl-5 lg:pl-7 sm:pr-3.5 flex items-center justify-between gap-2 sm:gap-3 lg:gap-8">
            <a href="#hero" class="flex items-center {{ !empty($showNewYear2027) ? 'gap-1.5 sm:gap-2' : 'gap-2' }} min-w-0 flex-shrink-0">
                <img src="{{ asset('images/icons/icon-192x192.png') }}" alt="Logo TATA RIKSA K-ONE" class="h-7 w-7 rounded-full object-contain flex-shrink-0">
                <span class="text-[13px] sm:text-sm font-bold tracking-tight text-slate-900 whitespace-nowrap leading-none">
                    TATA RIKSA K-ONE
                </span>
                @if (!empty($showNewYear2027))
                <span class="nav-year-2027-wrap" aria-label="2027">
                    <span class="nav-year-fountain" aria-hidden="true">
                        <span class="ny-spark" style="--ox:14%; --dx:-18px; --dy:-22px; --sz:4px; --dur:2.6s; --delay:0s;"></span>
                        <span class="ny-spark is-white" style="--ox:24%; --dx:-11px; --dy:-28px; --sz:3.5px; --dur:2.8s; --delay:0.35s;"></span>
                        <span class="ny-spark" style="--ox:46%; --dx:-6px; --dy:-30px; --sz:3.5px; --dur:2.5s; --delay:0.9s;"></span>
                        <span class="ny-spark is-white" style="--ox:62%; --dx:9px; --dy:-29px; --sz:4px; --dur:2.7s; --delay:0.2s;"></span>
                        <span class="ny-spark" style="--ox:82%; --dx:18px; --dy:-24px; --sz:4px; --dur:2.6s; --delay:0.65s;"></span>
                        <span class="ny-spark is-white" style="--ox:92%; --dx:23px; --dy:-18px; --sz:3px; --dur:2.9s; --delay:1.15s;"></span>
                        <span class="ny-spark ny-spark-extra" style="--ox:34%; --dx:-15px; --dy:-26px; --sz:3px; --dur:3.0s; --delay:1.35s;"></span>
                        <span class="ny-spark ny-spark-extra is-white" style="--ox:54%; --dx:4px; --dy:-32px; --sz:3px; --dur:2.9s; --delay:1.55s;"></span>
                        <span class="ny-spark ny-spark-extra" style="--ox:74%; --dx:15px; --dy:-27px; --sz:3.5px; --dur:3.1s; --delay:1.05s;"></span>
                        <span class="ny-spark ny-spark-extra is-white" style="--ox:88%; --dx:21px; --dy:-23px; --sz:3px; --dur:2.8s; --delay:0.5s;"></span>
                    </span>
                    <span class="nav-year-2027" data-text="2027" aria-hidden="true">
                        <span class="nav-year-2027-face">2027</span>
                    </span>
                </span>
                @endif
            </a>

            <nav class="hidden md:flex items-center justify-center gap-3.5 lg:gap-8" aria-label="Navigasi utama">
                <a href="#fitur" class="landing-nav-link" data-nav-target="#fitur">Fitur Utama</a>
                <a href="#sebaran-pkl" class="landing-nav-link" data-nav-target="#sebaran-pkl">Sebaran PKL</a>
                <a href="#galeri" class="landing-nav-link" data-nav-target="#galeri">Galeri</a>
                <a href="#kontak" class="landing-nav-link" data-nav-target="#kontak">Kontak</a>
            </nav>

            <div class="flex items-center gap-1.5 md:gap-2 flex-shrink-0">
                <button type="button"
                    data-pwa-install-btn
                    data-pwa-variant="navbar-desktop"
                    class="!hidden hidden md:inline-flex items-center justify-center gap-1.5 bg-white/40 hover:bg-white/70 text-slate-800 border border-slate-400/50 px-3 lg:px-3.5 py-2 rounded-full text-[13px] font-medium leading-none whitespace-nowrap transition-colors"
                    aria-hidden="true"
                    aria-label="Download Aplikasi">
                    <i class="fas fa-download text-[11px]" aria-hidden="true"></i>
                    <span>Download<span class="hidden lg:inline"></span></span>
                </button>
                <a href="/login" class="hidden md:inline-flex items-center justify-center gap-1.5 bg-white/35 hover:bg-blue-50/80 text-primary-600 border border-primary-600 px-4 py-2 rounded-full text-sm font-medium leading-none whitespace-nowrap transition-colors">
                    <i class="fas fa-sign-in-alt text-[11px]" aria-hidden="true"></i>
                    <span>Masuk</span>
                </a>
                <button type="button"
                    data-pwa-install-btn
                    data-pwa-variant="navbar-mobile"
                    class="!hidden md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-white/60 bg-white/45 text-slate-800 hover:bg-white/75 transition-colors"
                    aria-hidden="true"
                    aria-label="Download Aplikasi"
                    title="Download Aplikasi">
                    <i class="fas fa-download text-xs" aria-hidden="true"></i>
                </button>
                <button type="button" id="mobileMenuToggle"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-white/60 bg-white/45 text-slate-800 hover:bg-white/75 transition-colors"
                    aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                    <i class="fas fa-bars text-sm" id="mobileMenuIcon" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" aria-hidden="true" class="mobile-menu-panel landing-nav-glass md:hidden mx-auto max-w-5xl rounded-2xl px-3 py-3">
            <div class="flex flex-col gap-0.5">
                <a href="#fitur" class="mobile-menu-item mobile-nav-link px-3 py-2.5 rounded-xl text-[13px] font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900" data-nav-target="#fitur"><span class="mobile-nav-text">Fitur Utama</span></a>
                <a href="#sebaran-pkl" class="mobile-menu-item mobile-nav-link px-3 py-2.5 rounded-xl text-[13px] font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900" data-nav-target="#sebaran-pkl"><span class="mobile-nav-text">Sebaran PKL</span></a>
                <a href="#galeri" class="mobile-menu-item mobile-nav-link px-3 py-2.5 rounded-xl text-[13px] font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900" data-nav-target="#galeri"><span class="mobile-nav-text">Galeri</span></a>
                <a href="#kontak" class="mobile-menu-item mobile-nav-link px-3 py-2.5 rounded-xl text-[13px] font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900" data-nav-target="#kontak"><span class="mobile-nav-text">Kontak</span></a>
                <div class="mobile-menu-item pt-2.5 mt-2 border-t border-slate-100">
                    <a href="/login" class="w-full inline-flex items-center justify-center gap-1.5 bg-white hover:bg-blue-50 text-primary-600 border border-primary-600 px-4 py-2 rounded-full text-sm font-medium transition-colors">
                        <i class="fas fa-sign-in-alt text-xs" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="hero"
            class="relative flex items-center justify-center min-h-[84svh] sm:min-h-[88svh] lg:min-h-[92svh] pt-28 pb-16 sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24 px-4 sm:px-6 bg-slate-900 overflow-hidden">
            <!-- Dedicated GPU parallax photo layer (authentic school image) -->
            <div id="heroBgParallax"
                class="absolute -inset-[8%] bg-cover bg-center bg-no-repeat pointer-events-none"
                style="background-image: url('{{ asset('images/pkl0.jpg') }}');"
                aria-hidden="true"></div>
            <!-- Flat 60% dark overlay for legible white text (no gradient) -->
            <div class="absolute inset-0 bg-black/60 pointer-events-none" aria-hidden="true"></div>

            <!-- Restrained architectural drafting SVG moving independently -->
            <svg id="heroDecorLayer"
                class="absolute inset-0 w-full h-full pointer-events-none select-none z-[1] opacity-70"
                viewBox="0 0 1440 820"
                preserveAspectRatio="xMidYMid slice"
                fill="none"
                aria-hidden="true">
                <line class="hero-decor-line" x1="0" y1="120" x2="1440" y2="120" stroke="rgba(255,255,255,0.06)" stroke-width="1" />
                <line class="hero-decor-line" x1="0" y1="700" x2="1440" y2="700" stroke="rgba(255,255,255,0.06)" stroke-width="1" />
                <path id="heroOrbitOuter"
                    d="M 410,410 A 310,310 0 1,1 1030,410 A 310,310 0 1,1 410,410"
                    stroke="rgba(255,255,255,0.11)"
                    stroke-width="1"
                    stroke-dasharray="4 8" />
                <path id="heroOrbitInner"
                    d="M 270,410 A 450,450 0 1,1 1170,410 A 450,450 0 1,1 270,410"
                    stroke="rgba(255,255,255,0.06)"
                    stroke-width="1" />
                <circle id="heroOrbitNodeA" cx="0" cy="0" r="3.5" fill="rgba(255,255,255,0.72)" />
                <circle id="heroOrbitNodeB" cx="0" cy="0" r="2.5" fill="rgba(147,197,253,0.78)" />
                <rect id="heroFrameMarkTL" x="56" y="138" width="18" height="18" stroke="rgba(255,255,255,0.22)" stroke-width="1" fill="none" />
                <rect id="heroFrameMarkBR" x="1366" y="664" width="18" height="18" stroke="rgba(255,255,255,0.22)" stroke-width="1" fill="none" />
            </svg>

            <div id="heroContentStage" class="relative z-10 w-full max-w-4xl mx-auto text-center">
                <h1 id="heroHeadlineRotator" class="hero-headline-rotator text-center text-[2rem] leading-[1.15] sm:text-5xl sm:leading-[1.12] lg:text-[3.5rem] xl:text-[4rem] font-bold text-white tracking-tight max-w-3xl mx-auto mb-5 sm:mb-6">
                    <span class="hero-rotator-item is-active" data-headline-stage="opening" aria-hidden="false" aria-label="SMK Bisa SMK Hebat!">
                        <span class="gsap-word-mask" aria-hidden="true"><span class="gsap-word-inner js-hero-word">SMK</span></span>
                        <span class="gsap-word-mask" aria-hidden="true"><span class="gsap-word-inner js-hero-word">Bisa</span></span>
                        <span class="gsap-word-mask" aria-hidden="true"><span class="gsap-word-inner js-hero-word">SMK</span></span>
                        <span class="gsap-word-mask" aria-hidden="true"><span class="gsap-word-inner js-hero-word text-white">Hebat!</span></span>
                    </span>
                    <span class="hero-rotator-item hero-headline-stage-secondary" data-headline-stage="dynamic" aria-hidden="true">
                        <span>Kelola PKL Lebih</span>
                        <span class="hero-phrase-rotator text-white">
                            <span class="hero-rotator-item is-active" data-phrase-item aria-hidden="false">Cepat &amp; Mudah</span>
                            <span class="hero-rotator-item" data-phrase-item aria-hidden="true">Praktis &amp; Efisien</span>
                        </span>
                    </span>
                </h1>

                <p id="heroDesc" class="text-center text-[0.9375rem] sm:text-base lg:text-lg text-white/90 leading-[1.7] max-w-md sm:max-w-xl lg:max-w-2xl mx-auto">
                    Platform manajemen Praktik Kerja Lapangan (PKL) yang dirancang khusus untuk SMK Negeri 1 Kawali. Mempermudah siswa, guru, dan industri dalam satu genggaman.
                </p>

                <!-- PWA Install Action (hanya tampil saat install prompt tersedia & belum terinstal) -->
                <div id="heroPwaWrap" class="hidden mt-7 items-center justify-center">
                    <button type="button"
                        data-pwa-install-btn
                        data-pwa-variant="hero"
                        class="!hidden inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-white active:bg-slate-200 text-slate-900 border border-white/80 px-6 py-2.5 rounded-full text-sm font-semibold shadow-sm transition-colors"
                        aria-hidden="true">
                        <i class="fas fa-download text-xs" aria-hidden="true"></i>
                        <span>Download Aplikasi</span>
                    </button>
                </div>

                <!-- Stats Row -->
                <div id="heroStatsRow" class="relative grid grid-cols-3 gap-4 sm:gap-8 max-w-2xl mx-auto mt-10 sm:mt-12 pt-6 sm:pt-7 text-center">
                    <span id="heroStatsRule" class="absolute top-0 left-0 right-0 h-px bg-white/25 origin-left" aria-hidden="true"></span>
                    <div class="js-hero-stat">
                        <div class="text-2xl sm:text-3xl font-bold text-white tabular-nums" data-count-up data-count-target="{{ (int) ($totalSiswaAktif ?? 0) }}">{{ number_format($totalSiswaAktif ?? 0, 0, ',', '.') }}</div>
                        <div class="text-xs sm:text-sm text-white/80 mt-1 leading-snug">Siswa Aktif</div>
                    </div>
                    <div class="js-hero-stat">
                        <div class="text-2xl sm:text-3xl font-bold text-white tabular-nums" data-count-up data-count-target="{{ (int) ($totalMitraAktif ?? 0) }}">{{ number_format($totalMitraAktif ?? 0, 0, ',', '.') }}</div>
                        <div class="text-xs sm:text-sm text-white/80 mt-1 leading-snug">Mitra Industri</div>
                    </div>
                    <div class="js-hero-stat">
                        <div class="text-2xl sm:text-3xl font-bold text-white tabular-nums" data-count-up data-count-target="100" data-count-suffix="%">100%</div>
                        <div class="text-xs sm:text-sm text-white/80 mt-1 leading-snug">Tingkat Penempatan</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="fitur" class="relative py-16 sm:py-20 px-4 sm:px-6 bg-slate-50 border-b border-slate-200 overflow-x-clip">
            <div class="max-w-7xl mx-auto relative">
                <div class="max-w-2xl mb-10 sm:mb-12">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-3">
                        <span class="gsap-mask-line"><span class="gsap-mask-inner js-fitur-line">Fitur Utama</span></span>
                    </h2>
                    <p class="js-fitur-desc text-sm sm:text-base text-slate-600 leading-relaxed">
                        Mendukung otomatisasi penuh dari proses awal pendaftaran hingga evaluasi akhir penempatan industri siswa.
                    </p>
                </div>

                <!-- Scroll-linked interconnected workflow SVG linking the feature modules -->
                <div class="relative">
                    <svg id="fiturFlowSvg"
                        class="hidden lg:block absolute inset-0 w-full h-full pointer-events-none z-0"
                        viewBox="0 0 1200 420"
                        preserveAspectRatio="none"
                        fill="none"
                        aria-hidden="true">
                        <path id="fiturConnectorPath"
                            d="M 190,104 L 600,104 L 1010,104 C 1070,104 1070,210 1010,210 L 190,210 C 130,210 130,316 190,316 L 1010,316"
                            stroke="rgba(37,99,235,0.22)"
                            stroke-width="1.5"
                            stroke-dasharray="5 6" />
                        <circle id="fiturFlowNode" cx="0" cy="0" r="4.5" fill="#2563eb" />
                    </svg>

                    <div id="fiturGrid" class="relative z-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                        <div class="gsap-feature-card bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                            <div class="gsap-feature-icon w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                                <x-guru-icon-3d name="checkin" size="26" />
                            </div>
                            <h3 class="text-base font-semibold text-slate-900 mb-2">Absensi Geolocation</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Sistem kehadiran berbasis lokasi mendeteksi keberadaan siswa di tempat industri secara akurat menggunakan GPS.
                            </p>
                        </div>

                        <div class="gsap-feature-card bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                            <div class="gsap-feature-icon w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                                <x-guru-icon-3d name="jurnal" size="26" />
                            </div>
                            <h3 class="text-base font-semibold text-slate-900 mb-2">Jurnal Digital</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Siswa mengisi aktivitas harian yang langsung direview dan disetujui oleh pembimbing industri dan sekolah.
                            </p>
                        </div>

                        <div class="gsap-feature-card bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                            <div class="gsap-feature-icon w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                                <x-guru-icon-3d name="penilaian" size="26" />
                            </div>
                            <h3 class="text-base font-semibold text-slate-900 mb-2">Manajemen Surat Otomatis</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Cetak surat pengantar, pengajuan, dan permohonan PKL secara otomatis sesuai format resmi sekolah.
                            </p>
                        </div>

                        <div class="gsap-feature-card bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                            <div class="gsap-feature-icon w-11 h-11 rounded-xl bg-cyan-50 border border-cyan-100 flex items-center justify-center mb-4" aria-hidden="true">
                                <x-guru-icon-3d name="monitoring" size="26" />
                            </div>
                            <h3 class="text-base font-semibold text-slate-900 mb-2">Monitor Progres Real-Time</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Guru dan Kepala Program dapat memantau perkembangan nilai dan tingkat kehadiran seluruh siswa PKL kapan saja.
                            </p>
                        </div>

                        <div class="gsap-feature-card bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                            <div class="gsap-feature-icon w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                                <x-guru-icon-3d name="dashboard" size="26" />
                            </div>
                            <h3 class="text-base font-semibold text-slate-900 mb-2">Akses Berlapis Lanjut</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Terpisah berdasarkan role (Siswa, Hubin, Kaprog, Pembimbing, IDUKA) sehingga keamanan dan fokus dashboard terjamin.
                            </p>
                        </div>

                        <div class="gsap-feature-card bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                            <div class="gsap-feature-icon w-11 h-11 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center mb-4" aria-hidden="true">
                                <x-guru-icon-3d name="more" size="26" />
                            </div>
                            <h3 class="text-base font-semibold text-slate-900 mb-2">Antarmuka Responsif</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Desain UI/UX modern yang ringan dan mudah diakses melalui perangkat komputer maupun layar sentuh gawai Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Peta Sebaran PKL Indonesia -->
        <section id="sebaran-pkl" class="py-16 sm:py-20 px-4 sm:px-6 bg-white border-b border-slate-200 overflow-x-clip">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
                    <div class="max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-3">
                            <span class="gsap-mask-line"><span class="gsap-mask-inner js-map-line">Peta Sebaran PKL</span></span>
                        </h2>
                        <p class="js-map-desc text-sm sm:text-base text-slate-600 leading-relaxed">
                            Peta interaktif persebaran lokasi IDUKA tempat siswa aktif melaksanakan Praktik Kerja Lapangan berdasarkan koordinat.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 self-start md:self-auto">
                        <div class="gsap-map-stat inline-flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
                            <span class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-100 text-primary-600 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <i class="fas fa-map-pin text-sm"></i>
                            </span>
                            <div>
                                <div class="text-xl font-bold text-slate-900 leading-none tabular-nums" data-gsap-count="{{ (int) ($pklMapTotalLokasi ?? 0) }}">{{ number_format((int) ($pklMapTotalLokasi ?? 0), 0, ',', '.') }}</div>
                                <div class="text-xs font-medium text-slate-500 mt-1">Titik IDUKA</div>
                            </div>
                        </div>

                        <div class="gsap-map-stat inline-flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
                            <span class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-100 text-primary-600 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <i class="fas fa-users text-sm"></i>
                            </span>
                            <div>
                                <div class="text-xl font-bold text-slate-900 leading-none tabular-nums" data-gsap-count="{{ (int) ($pklMapTotalSiswa ?? 0) }}">{{ number_format((int) ($pklMapTotalSiswa ?? 0), 0, ',', '.') }}</div>
                                <div class="text-xs font-medium text-slate-500 mt-1">Siswa Terpetakan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Map Card -->
                <div id="pklMapCard" class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 px-4 sm:px-5 py-3 bg-slate-50 border-b border-slate-200">
                        <span class="text-xs text-slate-600 font-medium">
                            Arahkan kursor atau klik pin untuk melihat nama IDUKA dan jumlah siswa aktif.
                        </span>
                        @if (!empty($pklMapLocations))
                            <div class="flex items-center gap-2">
                                <button type="button" id="pklMapBtnFocus"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-primary-600 bg-primary-600 hover:bg-blue-700 text-xs font-medium text-white transition-colors">
                                    Reset Tampilan
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="relative w-full h-[340px] sm:h-[440px] lg:h-[480px] bg-slate-100" style="isolation: isolate; z-index: 1;">
                        <div id="pklDistributionMap" class="w-full h-full" role="region" aria-label="Peta interaktif persebaran lokasi PKL di Indonesia"></div>
                        @if (empty($pklMapLocations))
                            <div class="absolute inset-0 flex items-center justify-center bg-slate-50/90 text-sm text-slate-500 px-4 text-center z-[500]">
                                Belum ada lokasi IDUKA dengan koordinat valid yang dapat ditampilkan pada peta.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <style>
            .pkl-map-pin-wrap {
                background: transparent;
                border: none;
            }
            .pkl-map-pin {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 24px;
                height: 24px;
                border-radius: 9999px;
                background-color: #2563eb;
                border: 2.5px solid #ffffff;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.28);
                color: #ffffff;
                font-size: 10px;
                font-weight: 700;
                font-family: 'Inter', sans-serif;
                line-height: 1;
                transition: transform 0.15s ease, background-color 0.15s ease;
            }
            .pkl-map-pin:hover {
                transform: scale(1.16);
                background-color: #1d4ed8;
            }
            .pkl-map-tooltip {
                background-color: #0f172a;
                color: #ffffff;
                border: none;
                border-radius: 8px;
                padding: 6px 10px;
                font-family: 'Inter', sans-serif;
                font-size: 12px;
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.2);
            }
            .pkl-map-tooltip::before {
                border-top-color: #0f172a;
            }
            #pklDistributionMap .leaflet-popup-content-wrapper {
                border-radius: 10px;
                box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
                border: 1px solid #e2e8f0;
                font-family: 'Inter', sans-serif;
            }
            #pklDistributionMap .leaflet-popup-content {
                margin: 12px 14px;
            }
        </style>

        <!-- Clients / Mitra Industri -->
        <section id="clients" class="py-16 sm:py-20 px-4 sm:px-6 bg-slate-50 border-b border-slate-200 overflow-x-clip">
            <div class="max-w-7xl mx-auto">
                <div class="max-w-2xl mb-8">
                    <p class="js-clients-eyebrow flex items-center text-xs font-semibold uppercase tracking-wider text-primary-600 mb-2">
                        <span class="gsap-eyebrow-line js-eyebrow-dash" aria-hidden="true"></span>
                        <span>Kolaborasi Dunia Kerja</span>
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        <span class="gsap-mask-line"><span class="gsap-mask-inner js-clients-line">Mitra Industri Kami</span></span>
                    </h2>
                </div>

                <div class="clients-scroll-shift">
                    <div class="clients-slider">
                    <div class="clients-track">
                        <div class="client-logo"><img src="/images/daihatsu.jpg" alt="Daihatsu" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/inovindo.png" alt="Inovindo" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/oracle.png" alt="Oracle" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/skyline.png" alt="Skyline" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/pptik itb.png" alt="PPTIK ITB" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/logopupr.png" alt="PUPR" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/mikrotikjpeg.jpeg" alt="Mikrotik" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/isi.png" alt="ISI" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/pixy.png" alt="Pixy" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/balai budaya.jpeg" alt="Balai Budaya" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/asn.png" alt="ASN" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/UNY.png" alt="UNY" loading="lazy"></div>
                        <div class="client-logo"><img src="/images/sanggarseni.jpeg" alt="Sanggar Seni" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/daihatsu.jpg" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/inovindo.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/oracle.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/skyline.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/pptik itb.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/logopupr.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/mikrotikjpeg.jpeg" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/isi.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/pixy.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/balai budaya.jpeg" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/asn.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/UNY.png" alt="" loading="lazy"></div>
                        <div class="client-logo" aria-hidden="true"><img src="/images/sanggarseni.jpeg" alt="" loading="lazy"></div>
                    </div>
                </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        @php
            $landingGalleryFeed = $galleryItems ?? [];
        @endphp
        <section id="galeri" class="py-16 sm:py-20 px-4 sm:px-6 bg-white overflow-x-clip">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div class="max-w-2xl">
                        <p class="js-galeri-eyebrow flex items-center text-xs font-semibold uppercase tracking-wider text-primary-600 mb-2">
                            <span class="gsap-eyebrow-line js-eyebrow-dash" aria-hidden="true"></span>
                            <span>Dokumentasi</span>
                        </p>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-2">
                            <span class="gsap-mask-line"><span class="gsap-mask-inner js-galeri-line">Album Kegiatan</span></span>
                        </h2>
                        <p class="js-galeri-desc text-sm sm:text-base text-slate-600">
                            Momen berharga para siswa saat menjalankan tugas di tempat institusi mitra.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('gallery.submit.entry') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-primary-600 bg-white text-primary-700 hover:bg-primary-50 text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap">
                            <i class="fas fa-plus text-[11px]" aria-hidden="true"></i>
                            <span>Tambahkan Gallery PKL</span>
                        </a>
                        <div class="hidden md:flex items-center gap-2">
                            <button type="button" id="scroll-prev"
                                class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 flex items-center justify-center transition-colors"
                                aria-label="Geser galeri ke kiri">
                                <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                            </button>
                            <button type="button" id="scroll-next"
                                class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 flex items-center justify-center transition-colors"
                                aria-label="Geser galeri ke kanan">
                                <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @if (empty($landingGalleryFeed))
                    <div class="border border-slate-200 rounded-xl bg-slate-50 px-6 py-12 text-center text-sm text-slate-500">
                        Belum ada dokumentasi kegiatan yang dipublikasikan.
                    </div>
                @else
                    <div id="galleryViewport" class="relative">
                        <div class="scrolling-wrapper" id="gallery-container">
                            @foreach ($landingGalleryFeed as $idx => $gItem)
                                @php
                                    $isStudentDoc = ($gItem['kind'] ?? 'album') === 'student';
                                    $photoCount = (int) ($gItem['photo_count'] ?? 1);
                                @endphp
                                <button type="button"
                                    class="gallery-item group text-left bg-white border {{ $isStudentDoc ? 'border-emerald-200' : 'border-slate-200' }} rounded-xl overflow-hidden hover:border-slate-300 transition-colors cursor-pointer js-gallery-open"
                                    data-gallery-index="{{ $idx }}"
                                    aria-label="Lihat dokumentasi: {{ $gItem['title'] }}">
                                    <div class="gallery-item-media relative h-44 overflow-hidden bg-slate-100">
                                        <img src="{{ $gItem['cover_url'] }}" alt="{{ $gItem['cover_alt'] ?? $gItem['title'] }}" class="w-full h-full object-cover" loading="lazy">
                                        @if (!$isStudentDoc && $photoCount > 1)
                                            <span class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/75 text-white text-[10px] font-medium">
                                                <i class="far fa-images text-[10px]" aria-hidden="true"></i>{{ $photoCount }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="gallery-item-caption px-4 py-3 border-t {{ $isStudentDoc ? 'border-emerald-100' : 'border-slate-100' }}">
                                        <div class="text-sm font-semibold text-slate-900 line-clamp-1">{{ $gItem['title'] }}</div>
                                        @if ($isStudentDoc)
                                            <div class="mt-0.5 text-[11px] sm:text-xs text-slate-500 line-clamp-1">
                                                {{ $gItem['student_name'] }}@if (!empty($gItem['student_class'])) &middot; {{ $gItem['student_class'] }}@endif
                                            </div>
                                        @elseif (!empty($gItem['date_label']))
                                            <div class="mt-0.5 text-[11px] sm:text-xs text-slate-500 line-clamp-1">{{ $gItem['date_label'] }}</div>
                                        @endif
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div id="galleryProgressWrap" class="hidden mt-5 h-[2px] w-full bg-slate-200 overflow-hidden" aria-hidden="true">
                        <div id="galleryProgressFill" class="h-full w-full bg-primary-600 origin-left" style="transform: scaleX(0);"></div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Lightbox Gallery PKL --}}
        <div id="landingGalleryLightbox"
            class="fixed inset-0 z-[120] hidden items-center justify-center bg-slate-950/85 p-4 backdrop-blur-sm"
            role="dialog" aria-modal="true" aria-labelledby="galleryLbTitle">
            <button type="button" id="galleryLbClose"
                class="fixed top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white border border-white/25 flex items-center justify-center transition-colors"
                aria-label="Tutup preview foto">
                <i class="fas fa-times text-sm" aria-hidden="true"></i>
            </button>
            <div class="relative w-full max-w-4xl bg-white rounded-2xl overflow-hidden shadow-2xl">
                <div class="relative bg-slate-950 flex items-center justify-center min-h-[260px] max-h-[68vh]">
                    <img id="galleryLbImg" src="" alt="" class="w-full max-h-[68vh] object-contain">
                    <button type="button" id="galleryLbPrev"
                        class="hidden absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white border border-white/20 items-center justify-center transition-colors"
                        aria-label="Foto sebelumnya">
                        <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="galleryLbNext"
                        class="hidden absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white border border-white/20 items-center justify-center transition-colors"
                        aria-label="Foto berikutnya">
                        <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                    </button>
                    <span id="galleryLbCounter" class="hidden absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-slate-900/75 text-white text-xs font-medium"></span>
                </div>
                <div class="p-4 sm:p-5 bg-white">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span id="galleryLbBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold"></span>
                        <span id="galleryLbDate" class="text-xs text-slate-500"></span>
                    </div>
                    <h3 id="galleryLbTitle" class="text-base sm:text-lg font-bold text-slate-900"></h3>
                    <p id="galleryLbStudent" class="hidden text-xs sm:text-sm font-medium text-emerald-700 mt-0.5"></p>
                    <p id="galleryLbDesc" class="hidden text-sm text-slate-600 mt-2 leading-relaxed whitespace-pre-line"></p>
                </div>
            </div>
        </div>
        <script type="application/json" id="landingGalleryFeedData">@json($landingGalleryFeed)</script>
    </main>

    <!-- Footer / Contact -->
    <footer id="kontak" class="relative bg-slate-50 pt-14 pb-[calc(2rem+env(safe-area-inset-bottom,0px))] px-4 sm:px-6 overflow-x-clip">
        <span id="footerTopRule" class="block absolute top-0 left-0 right-0 h-px bg-slate-200 origin-left" aria-hidden="true"></span>
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <div class="gsap-footer-col lg:col-span-2">
                <a href="#hero" class="inline-flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/icons/icon-192x192.png') }}" alt="Logo TATA RIKSA K-ONE" class="h-9 w-9 rounded-lg object-contain">
                    <span class="text-lg font-bold tracking-tight text-slate-900">TATA RIKSA K-ONE</span>
                </a>
                <p class="text-slate-600 text-sm leading-relaxed max-w-sm mb-6">
                    Sistem informasi penunjang pengelolaan Praktik Kerja Lapangan untuk SMK. Mewujudkan sinergi pendidikan dan industri yang transparan, mudah, dan profesional.
                </p>
                <div class="flex items-center gap-2.5">
                    <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 flex items-center justify-center hover:border-slate-300 hover:text-slate-900 transition-colors">
                        <i class="fab fa-facebook-f text-xs" aria-hidden="true"></i>
                    </a>
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 flex items-center justify-center hover:border-slate-300 hover:text-slate-900 transition-colors">
                        <i class="fab fa-instagram text-xs" aria-hidden="true"></i>
                    </a>
                    <a href="#" aria-label="YouTube" class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 flex items-center justify-center hover:border-slate-300 hover:text-slate-900 transition-colors">
                        <i class="fab fa-youtube text-xs" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="gsap-footer-col">
                <h4 class="text-slate-900 font-semibold mb-4 text-sm">Navigasi</h4>
                <ul class="space-y-2.5 text-sm text-slate-600">
                    <li><a href="#hero" class="hover:text-slate-900 transition-colors">Beranda</a></li>
                    <li><a href="#fitur" class="hover:text-slate-900 transition-colors">Tentang Sistem</a></li>
                    <li><a href="#sebaran-pkl" class="hover:text-slate-900 transition-colors">Peta Sebaran PKL</a></li>
                    <li><a href="{{ route('sejarah.public') }}" class="hover:text-slate-900 transition-colors">Sejarah</a></li>
                </ul>
            </div>

            <div class="gsap-footer-col">
                <h4 class="text-slate-900 font-semibold mb-4 text-sm">Hubungi Kami</h4>
                <ul class="space-y-3 text-sm text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i class="fas fa-map-marker-alt mt-1 text-primary-600 text-xs flex-shrink-0" aria-hidden="true"></i>
                        <span>JL Talagasari, No. 35, Kawalimukti, Kab. Ciamis, Jawa Barat 46253</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fas fa-phone text-primary-600 text-xs flex-shrink-0" aria-hidden="true"></i>
                        <span>(0265) 791727</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fas fa-envelope text-primary-600 text-xs flex-shrink-0" aria-hidden="true"></i>
                        <span class="break-all">smkn1kawali@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="gsap-footer-bottom max-w-7xl mx-auto pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                &copy; 2026 TATA RIKSA K-ONE. Hak Cipta Dilindungi.
            </div>
            <div class="flex gap-5">
                <a href="{{ route('legal.terms') }}" class="hover:text-slate-900 transition-colors">Ketentuan Layanan</a>
                <a href="{{ route('legal.privacy') }}" class="hover:text-slate-900 transition-colors">Kebijakan Privasi</a>
            </div>
        </div>
    </footer>

    <script type="application/json" id="pklMapLocationsData">@json($pklMapLocations ?? [])</script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mapEl = document.getElementById('pklDistributionMap');
            const dataEl = document.getElementById('pklMapLocationsData');
            const btnFocus = document.getElementById('pklMapBtnFocus');
            let mapInitialized = false;

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, (ch) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                })[ch]);
            }

            function loadLeafletAndInit() {
                if (mapInitialized || !mapEl) return;
                mapInitialized = true;

                const initMap = () => {
                    if (typeof L === 'undefined') return;

                    let locations = [];
                    try {
                        const parsed = JSON.parse(dataEl ? dataEl.textContent : '[]');
                        if (Array.isArray(parsed)) locations = parsed;
                    } catch (e) {
                        locations = [];
                    }

                    const validLocations = locations.filter((loc) => {
                        const lat = Number(loc.lat);
                        const lng = Number(loc.lng);
                        const count = Number(loc.jumlah_siswa || 0);
                        return Number.isFinite(lat) && Number.isFinite(lng) && !(lat === 0 && lng === 0) && count > 0;
                    });

                    // Jangan render peta dengan koordinat dummy jika tidak ada lokasi PKL aktif yang valid
                    if (validLocations.length === 0) return;

                    const map = L.map(mapEl, {
                        scrollWheelZoom: false,
                        minZoom: 4,
                        maxZoom: 18,
                        worldCopyJump: false
                    });

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 18
                    }).addTo(map);

                    const markerGroup = L.featureGroup();
                    const pinMetaList = [];

                    validLocations.forEach((loc) => {
                        const lat = Number(loc.lat);
                        const lng = Number(loc.lng);
                        const count = Number(loc.jumlah_siswa || 0);

                        const safeName = escapeHtml(loc.nama || 'Lokasi IDUKA');
                        const safeAlamat = loc.alamat ? escapeHtml(loc.alamat) : '';
                        const pinSize = count >= 30 ? 28 : (count >= 10 ? 25 : 22);

                        const icon = L.divIcon({
                            className: 'pkl-map-pin-wrap',
                            html: '<span class="pkl-map-pin" style="width:' + pinSize + 'px;height:' + pinSize + 'px;">' + count + '</span>',
                            iconSize: [pinSize, pinSize],
                            iconAnchor: [pinSize / 2, pinSize / 2]
                        });

                        const marker = L.marker([lat, lng], { icon });

                        marker.bindTooltip(
                            '<div style="font-weight:600;margin-bottom:2px;">' + safeName + '</div>' +
                            '<div style="color:#cbd5e1;font-size:11px;">' + count + ' siswa aktif</div>',
                            {
                                direction: 'top',
                                offset: [0, -(pinSize / 2) - 2],
                                className: 'pkl-map-tooltip',
                                opacity: 0.98
                            }
                        );

                        const popupHtml =
                            '<div style="min-width:200px;max-width:260px;">' +
                            '<div style="font-size:13px;font-weight:700;color:#0f172a;line-height:1.35;margin-bottom:6px;">' + safeName + '</div>' +
                            (safeAlamat
                                ? '<div style="font-size:12px;color:#475569;line-height:1.45;margin-bottom:8px;">' + safeAlamat + '</div>'
                                : '<div style="font-size:12px;color:#94a3b8;font-style:italic;margin-bottom:8px;">Alamat belum tercatat</div>') +
                            '<div style="display:inline-flex;align-items:center;gap:6px;padding:3px 9px;border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:11.5px;font-weight:600;">' +
                            count + ' siswa PKL aktif</div>' +
                            '</div>';

                        marker.bindPopup(popupHtml, { maxWidth: 280 });
                        marker.addTo(markerGroup);
                        pinMetaList.push({ marker, count });
                    });

                    markerGroup.addTo(map);

                    // Notify GSAP motion layer without altering Leaflet marker positioning
                    const pinInnerEls = pinMetaList
                        .map((item) => {
                            const wrapEl = item.marker.getElement();
                            return wrapEl ? { el: wrapEl.querySelector('.pkl-map-pin'), count: item.count } : null;
                        })
                        .filter((item) => item && item.el);
                    window.__pklMapPins = pinInnerEls;
                    if (typeof window.__onPklMapMarkersReady === 'function') {
                        window.__onPklMapMarkersReady(pinInnerEls);
                    }

                    const fitToActiveLocations = (animate = false) => {
                        if (markerGroup.getLayers().length === 0) return;
                        const pad = window.innerWidth < 640 ? [32, 32] : [48, 48];
                        map.fitBounds(markerGroup.getBounds(), {
                            padding: pad,
                            maxZoom: 13,
                            animate: animate
                        });
                    };

                    // Fokuskan otomatis ke seluruh pin lokasi PKL aktif tanpa memotong area
                    fitToActiveLocations(false);
                    setTimeout(() => {
                        map.invalidateSize();
                        fitToActiveLocations(false);
                    }, 120);

                    if (btnFocus) {
                        btnFocus.addEventListener('click', () => {
                            fitToActiveLocations(true);
                        });
                    }

                    let lastWidth = window.innerWidth;
                    let resizeTimer = null;
                    window.addEventListener('resize', () => {
                        clearTimeout(resizeTimer);
                        resizeTimer = setTimeout(() => {
                            const currentWidth = window.innerWidth;
                            map.invalidateSize();
                            if (currentWidth !== lastWidth) {
                                lastWidth = currentWidth;
                                fitToActiveLocations(false);
                            }
                        }, 180);
                    });

                    map.on('click', () => {
                        map.scrollWheelZoom.enable();
                    });
                    mapEl.addEventListener('mouseleave', () => {
                        map.scrollWheelZoom.disable();
                    });
                };

                if (typeof L !== 'undefined') {
                    initMap();
                    return;
                }

                const script = document.createElement('script');
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                script.async = true;
                script.onload = initMap;
                document.body.appendChild(script);
            }

            if (mapEl) {
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries) => {
                        if (entries.some((entry) => entry.isIntersecting)) {
                            observer.disconnect();
                            loadLeafletAndInit();
                        }
                    }, { rootMargin: '240px 0px' });
                    observer.observe(mapEl);
                } else {
                    loadLeafletAndInit();
                }
            }

            // Floating pill subtle shadow & active menu underline indicator
            const navPill = document.getElementById('landingNavPill');
            const navLinks = Array.from(document.querySelectorAll('[data-nav-target]'));
            const sectionIds = ['#fitur', '#sebaran-pkl', '#galeri', '#kontak'];
            const trackedSections = sectionIds
                .map((selector) => ({ selector, el: document.querySelector(selector) }))
                .filter((item) => item.el !== null);

            const setActiveNav = (activeSelector) => {
                navLinks.forEach((link) => {
                    const isActive = Boolean(activeSelector) && link.getAttribute('data-nav-target') === activeSelector;
                    link.classList.toggle('is-active', isActive);
                    if (isActive) {
                        link.setAttribute('aria-current', 'true');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            };

            const updateHeaderAndActiveLink = () => {
                if (navPill) {
                    const elevated = window.scrollY > 12;
                    navPill.classList.toggle('shadow-md', elevated);
                    navPill.classList.toggle('shadow-sm', !elevated);
                }

                if (trackedSections.length === 0) return;

                const scrollBottom = window.scrollY + window.innerHeight;
                const docHeight = document.documentElement.scrollHeight;
                if (docHeight - scrollBottom <= 24) {
                    setActiveNav('#kontak');
                    return;
                }

                const probeY = window.scrollY + 130;
                let current = '';
                for (let i = 0; i < trackedSections.length; i++) {
                    const sec = trackedSections[i];
                    const top = sec.el.getBoundingClientRect().top + window.scrollY;
                    if (probeY >= top) {
                        current = sec.selector;
                    }
                }
                setActiveNav(current);
            };

            window.addEventListener('scroll', updateHeaderAndActiveLink, { passive: true });
            window.addEventListener('hashchange', () => {
                if (sectionIds.includes(window.location.hash)) {
                    setActiveNav(window.location.hash);
                } else {
                    updateHeaderAndActiveLink();
                }
            });
            updateHeaderAndActiveLink();

            // Mobile menu toggle
            const mobileMenuBtn = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuIcon = document.getElementById('mobileMenuIcon');
            const landingHeader = document.getElementById('landingHeader');
            const closeMobileMenu = () => {
                if (!mobileMenu || !mobileMenuBtn) return;
                mobileMenu.classList.remove('is-open');
                mobileMenu.setAttribute('aria-hidden', 'true');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
                if (mobileMenuIcon) {
                    mobileMenuIcon.classList.add('fa-bars');
                    mobileMenuIcon.classList.remove('fa-times');
                }
            };

            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', () => {
                    const isOpen = mobileMenu.classList.toggle('is-open');
                    mobileMenu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                    mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    if (mobileMenuIcon) {
                        mobileMenuIcon.classList.toggle('fa-bars', !isOpen);
                        mobileMenuIcon.classList.toggle('fa-times', isOpen);
                    }
                });

                document.querySelectorAll('.mobile-nav-link').forEach((link) => {
                    link.addEventListener('click', closeMobileMenu);
                });

                document.addEventListener('click', (event) => {
                    if (mobileMenu.classList.contains('is-open') && landingHeader && !landingHeader.contains(event.target)) {
                        closeMobileMenu();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
                        closeMobileMenu();
                    }
                });

                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 768 && mobileMenu.classList.contains('is-open')) {
                        closeMobileMenu();
                    }
                });
            }

            // Safe smooth scrolling for hash navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (!href || href === '#') return;
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        if (sectionIds.includes(href)) {
                            setActiveNav(href);
                        } else if (href === '#hero') {
                            setActiveNav('');
                        }
                        const offsetTop = href === '#hero' ? 0 : Math.max(0, target.getBoundingClientRect().top + window.scrollY - 84);
                        window.scrollTo({ top: offsetTop, behavior: 'smooth' });
                    }
                });
            });

            // Horizontal scroll buttons for gallery
            const gallery = document.getElementById('gallery-container');
            const scrollNextBtn = document.getElementById('scroll-next');
            const scrollPrevBtn = document.getElementById('scroll-prev');
            if (scrollNextBtn && scrollPrevBtn && gallery) {
                scrollNextBtn.addEventListener('click', () => {
                    gallery.scrollBy({ left: 300, behavior: 'smooth' });
                });
                scrollPrevBtn.addEventListener('click', () => {
                    gallery.scrollBy({ left: -300, behavior: 'smooth' });
                });
            }

            // Rotating hero headline: full 3-step infinite loop with static prefix in steps 2-3
            const heroRotator = document.getElementById('heroHeadlineRotator');
            if (heroRotator) {
                const openingStage = heroRotator.querySelector('[data-headline-stage="opening"]');
                const dynamicStage = heroRotator.querySelector('[data-headline-stage="dynamic"]');
                const phraseItems = Array.from(heroRotator.querySelectorAll('[data-phrase-item]'));
                const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

                let stepIndex = 0;
                let rotateTimerId = null;
                let phraseResetTimerId = null;

                const swapRotatorItem = (prevEl, nextEl, animate = true) => {
                    if (!prevEl || !nextEl || prevEl === nextEl) return;
                    if (nextEl.classList.contains('is-active') && !prevEl.classList.contains('is-active')) return;

                    if (prevEl._resetTimer) {
                        clearTimeout(prevEl._resetTimer);
                        prevEl._resetTimer = null;
                    }
                    if (nextEl._resetTimer) {
                        clearTimeout(nextEl._resetTimer);
                        nextEl._resetTimer = null;
                    }

                    nextEl.classList.remove('is-exiting');
                    if (!animate) {
                        prevEl.classList.add('is-instant');
                        nextEl.classList.add('is-instant');
                    }

                    prevEl.classList.remove('is-active');
                    prevEl.setAttribute('aria-hidden', 'true');

                    if (animate) {
                        prevEl.classList.add('is-exiting');
                        prevEl._resetTimer = setTimeout(() => {
                            if (!prevEl.classList.contains('is-active')) {
                                prevEl.classList.add('is-instant');
                                prevEl.classList.remove('is-exiting');
                                void prevEl.offsetWidth;
                                prevEl.classList.remove('is-instant');
                            }
                            prevEl._resetTimer = null;
                        }, 300);
                    } else {
                        prevEl.classList.remove('is-exiting');
                    }

                    nextEl.classList.add('is-active');
                    nextEl.setAttribute('aria-hidden', 'false');

                    if (!animate) {
                        void nextEl.offsetWidth;
                        prevEl.classList.remove('is-instant');
                        nextEl.classList.remove('is-instant');
                    }
                };

                const resetPhraseToFirst = () => {
                    if (phraseItems.length < 2) return;
                    const firstPhrase = phraseItems[0];
                    const activePhrase = phraseItems.find((item) => item.classList.contains('is-active'));
                    if (activePhrase && activePhrase !== firstPhrase) {
                        swapRotatorItem(activePhrase, firstPhrase, false);
                    }
                };

                const goToStep = (nextStep, animate = true) => {
                    if (!openingStage || !dynamicStage || phraseItems.length < 2 || nextStep === stepIndex) return;

                    if (phraseResetTimerId) {
                        clearTimeout(phraseResetTimerId);
                        phraseResetTimerId = null;
                    }

                    if (nextStep === 0) {
                        swapRotatorItem(dynamicStage, openingStage, animate);
                        if (animate) {
                            phraseResetTimerId = setTimeout(() => {
                                if (!dynamicStage.classList.contains('is-active')) {
                                    resetPhraseToFirst();
                                }
                                phraseResetTimerId = null;
                            }, 320);
                        } else {
                            resetPhraseToFirst();
                        }
                    } else if (nextStep === 1) {
                        resetPhraseToFirst();
                        swapRotatorItem(openingStage, dynamicStage, animate);
                    } else if (nextStep === 2) {
                        if (stepIndex === 0) {
                            swapRotatorItem(phraseItems[0], phraseItems[1], false);
                            swapRotatorItem(openingStage, dynamicStage, animate);
                        } else {
                            swapRotatorItem(phraseItems[0], phraseItems[1], animate);
                        }
                    }

                    stepIndex = nextStep;
                };

                const stopHeadlineRotation = () => {
                    if (rotateTimerId) {
                        clearTimeout(rotateTimerId);
                        rotateTimerId = null;
                    }
                };

                const scheduleNextTick = (delay) => {
                    stopHeadlineRotation();
                    if (reducedMotionQuery.matches || !openingStage || !dynamicStage) return;

                    rotateTimerId = setTimeout(() => {
                        if (reducedMotionQuery.matches) return;
                        if (document.hidden) {
                            scheduleNextTick(1000);
                            return;
                        }

                        const nextStep = (stepIndex + 1) % 3;
                        goToStep(nextStep, true);
                        scheduleNextTick(3100);
                    }, delay);
                };

                const handleMotionChange = (e) => {
                    if (e.matches) {
                        stopHeadlineRotation();
                        goToStep(0, false);
                    } else {
                        scheduleNextTick(stepIndex === 0 ? 2800 : 3100);
                    }
                };

                if (typeof reducedMotionQuery.addEventListener === 'function') {
                    reducedMotionQuery.addEventListener('change', handleMotionChange);
                }

                scheduleNextTick(2800);
            }

            // Count-up animation for Hero Stats Row triggered once when entering viewport
            const statsRow = document.getElementById('heroStatsRow');
            if (statsRow) {
                const counterElements = Array.from(statsRow.querySelectorAll('[data-count-up]'));
                const statsMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
                const numberFormatter = new Intl.NumberFormat('id-ID');
                const animationDuration = 1750;

                const parseCounterTarget = (el) => {
                    const rawAttr = el.getAttribute('data-count-target');
                    if (rawAttr !== null && rawAttr.trim() !== '') {
                        const parsed = Number(rawAttr);
                        if (Number.isFinite(parsed) && parsed >= 0) {
                            return Math.round(parsed);
                        }
                    }
                    const fallbackDigits = (el.textContent || '').replace(/[^\d]/g, '');
                    if (!fallbackDigits) return null;
                    const fallbackNum = Number(fallbackDigits);
                    return Number.isFinite(fallbackNum) ? Math.round(fallbackNum) : null;
                };

                const formatCounterText = (value, suffix) => {
                    return numberFormatter.format(value) + (suffix || '');
                };

                const counters = counterElements
                    .map((el) => {
                        const target = parseCounterTarget(el);
                        if (target === null) return null;
                        return {
                            el,
                            target,
                            suffix: el.getAttribute('data-count-suffix') || '',
                            lastRendered: null,
                        };
                    })
                    .filter(Boolean);

                let hasAnimatedStats = false;
                let statsRafId = null;
                let statsObserver = null;

                const setAllCounters = (useZero) => {
                    counters.forEach((item) => {
                        const value = useZero ? 0 : item.target;
                        const text = formatCounterText(value, item.suffix);
                        item.el.textContent = text;
                        item.lastRendered = value;
                    });
                };

                const runStatsCountUp = () => {
                    if (hasAnimatedStats || !counters.length) return;
                    hasAnimatedStats = true;

                    if (statsObserver) {
                        statsObserver.disconnect();
                        statsObserver = null;
                    }

                    if (statsMotionQuery.matches) {
                        setAllCounters(false);
                        return;
                    }

                    const startTime = performance.now();
                    const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

                    const step = (now) => {
                        if (statsMotionQuery.matches) {
                            setAllCounters(false);
                            statsRafId = null;
                            return;
                        }

                        const elapsed = now - startTime;
                        const progress = Math.min(elapsed / animationDuration, 1);
                        const eased = easeOutCubic(progress);

                        counters.forEach((item) => {
                            const currentVal = progress >= 1
                                ? item.target
                                : Math.round(item.target * eased);
                            if (currentVal !== item.lastRendered) {
                                item.el.textContent = formatCounterText(currentVal, item.suffix);
                                item.lastRendered = currentVal;
                            }
                        });

                        if (progress < 1) {
                            statsRafId = requestAnimationFrame(step);
                        } else {
                            statsRafId = null;
                        }
                    };

                    statsRafId = requestAnimationFrame(step);
                };

                if (counters.length) {
                    if (statsMotionQuery.matches) {
                        hasAnimatedStats = true;
                        setAllCounters(false);
                    } else {
                        setAllCounters(true);

                        if ('IntersectionObserver' in window) {
                            statsObserver = new IntersectionObserver((entries) => {
                                if (entries.some((entry) => entry.isIntersecting)) {
                                    runStatsCountUp();
                                }
                            }, { threshold: 0.15 });
                            statsObserver.observe(statsRow);
                        } else {
                            runStatsCountUp();
                        }
                    }

                    if (typeof statsMotionQuery.addEventListener === 'function') {
                        statsMotionQuery.addEventListener('change', (e) => {
                            if (e.matches) {
                                if (statsRafId) {
                                    cancelAnimationFrame(statsRafId);
                                    statsRafId = null;
                                }
                                hasAnimatedStats = true;
                                if (statsObserver) {
                                    statsObserver.disconnect();
                                    statsObserver = null;
                                }
                                setAllCounters(false);
                            }
                        });
                    }
                }
            }
        });
    </script>

    <script>
        (function () {
            'use strict';

            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function () {
                    navigator.serviceWorker.register('/serviceworker.js').catch(function () {
                        // Biarkan diam jika browser atau konteks menolak registrasi SW
                    });
                });
            }

            var installButtons = Array.prototype.slice.call(document.querySelectorAll('[data-pwa-install-btn]'));
            var heroPwaWrap = document.getElementById('heroPwaWrap');

            var deferredPrompt = null;
            var installedInSession = false;

            var displayModeQueries = window.matchMedia
                ? [
                    window.matchMedia('(display-mode: standalone)'),
                    window.matchMedia('(display-mode: minimal-ui)'),
                    window.matchMedia('(display-mode: fullscreen)')
                ]
                : [];

            function isAppInstalled() {
                if (installedInSession || window.navigator.standalone === true) {
                    return true;
                }

                for (var i = 0; i < displayModeQueries.length; i++) {
                    if (displayModeQueries[i] && displayModeQueries[i].matches) {
                        return true;
                    }
                }

                return false;
            }

            function syncInstallUi() {
                var canShow = !isAppInstalled() && deferredPrompt !== null;

                installButtons.forEach(function (btn) {
                    if (canShow) {
                        btn.classList.remove('!hidden');
                        btn.removeAttribute('aria-hidden');
                    } else {
                        btn.classList.add('!hidden');
                        btn.setAttribute('aria-hidden', 'true');
                    }
                });

                if (heroPwaWrap) {
                    if (canShow) {
                        heroPwaWrap.classList.remove('hidden');
                        heroPwaWrap.classList.add('flex');
                    } else {
                        heroPwaWrap.classList.add('hidden');
                        heroPwaWrap.classList.remove('flex');
                    }
                }
            }

            window.addEventListener('beforeinstallprompt', function (event) {
                event.preventDefault();
                if (isAppInstalled()) {
                    deferredPrompt = null;
                    syncInstallUi();
                    return;
                }
                deferredPrompt = event;
                syncInstallUi();
            });

            window.addEventListener('appinstalled', function () {
                deferredPrompt = null;
                installedInSession = true;
                syncInstallUi();
            });

            displayModeQueries.forEach(function (mq) {
                if (!mq) return;
                if (typeof mq.addEventListener === 'function') {
                    mq.addEventListener('change', function () {
                        if (isAppInstalled()) {
                            deferredPrompt = null;
                        }
                        syncInstallUi();
                    });
                } else if (typeof mq.addListener === 'function') {
                    mq.addListener(function () {
                        if (isAppInstalled()) {
                            deferredPrompt = null;
                        }
                        syncInstallUi();
                    });
                }
            });

            installButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (isAppInstalled() || !deferredPrompt) {
                        deferredPrompt = null;
                        syncInstallUi();
                        return;
                    }

                    var promptEvent = deferredPrompt;
                    deferredPrompt = null;
                    syncInstallUi();

                    try {
                        var result = promptEvent.prompt();
                        if (result && typeof result.catch === 'function') {
                            result.catch(function () {});
                        }
                        if (promptEvent.userChoice && typeof promptEvent.userChoice.then === 'function') {
                            promptEvent.userChoice.then(function (choice) {
                                if (choice && choice.outcome === 'accepted') {
                                    installedInSession = true;
                                }
                                syncInstallUi();
                            }).catch(function () {
                                syncInstallUi();
                            });
                        }
                    } catch (e) {
                        syncInstallUi();
                    }
                });
            });

            syncInstallUi();
        })();
    </script>

    <!-- GSAP Motion Engine (Core + ScrollTrigger + MotionPathPlugin) -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/MotionPathPlugin.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            'use strict';

            var motionQuery = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
            var reducedMotion = Boolean(motionQuery && motionQuery.matches);
            var rootEl = document.documentElement;
            var mainCtx = null;
            var mm = null;
            var ambientTweens = [];
            var mapPinsAnimated = false;
            var galleryPinST = null;

            function registerAmbient(tw) {
                if (tw) ambientTweens.push(tw);
                return tw;
            }

            function syncAmbientVisibility() {
                var hidden = document.hidden || (motionQuery && motionQuery.matches);
                ambientTweens.forEach(function (tw) {
                    if (!tw) return;
                    if (hidden) {
                        if (tw.pause) tw.pause();
                    } else {
                        if (tw.play) tw.play();
                    }
                });
            }

            function cleanupMotion() {
                ambientTweens.forEach(function (tw) {
                    if (tw && typeof tw.kill === 'function') tw.kill();
                });
                ambientTweens = [];
                if (galleryPinST) {
                    galleryPinST.kill();
                    galleryPinST = null;
                }
                if (mm) {
                    mm.revert();
                    mm = null;
                }
                if (mainCtx) {
                    mainCtx.revert();
                    mainCtx = null;
                }
                var galeriSec = document.getElementById('galeri');
                if (galeriSec) galeriSec.classList.remove('is-gsap-pinned');
                rootEl.classList.remove('gsap-ready');
            }

            function animateLeafletPins(pins) {
                if (mapPinsAnimated || reducedMotion || typeof window.gsap === 'undefined' || !Array.isArray(pins) || !pins.length) {
                    return;
                }
                mapPinsAnimated = true;
                var gsap = window.gsap;

                var ordered = pins.slice().sort(function (a, b) {
                    return b.count - a.count;
                });
                var els = ordered.map(function (item) { return item.el; });

                gsap.fromTo(els,
                    { scale: 0, y: -16, opacity: 0 },
                    {
                        scale: 1,
                        y: 0,
                        opacity: 1,
                        duration: 0.55,
                        stagger: Math.min(0.055, 1.1 / els.length),
                        ease: 'back.out(1.75)',
                        clearProps: 'transform,opacity'
                    }
                );

                // Autonomous radar pulse on top hub pin (strictly transform + opacity)
                var topPin = ordered[0] && ordered[0].el;
                if (topPin && !topPin.querySelector('.pkl-map-pin-pulse')) {
                    var ring = document.createElement('span');
                    ring.className = 'pkl-map-pin-pulse';
                    ring.setAttribute('aria-hidden', 'true');
                    topPin.appendChild(ring);
                    registerAmbient(gsap.fromTo(ring,
                        { scale: 0.85, opacity: 0.72 },
                        { scale: 2.05, opacity: 0, duration: 2.1, repeat: -1, ease: 'power1.out' }
                    ));
                }
            }

            window.__onPklMapMarkersReady = function (pins) {
                animateLeafletPins(pins);
            };

            // Sync desktop prev/next gallery buttons when #galeri is pinned by ScrollTrigger
            var galNext = document.getElementById('scroll-next');
            var galPrev = document.getElementById('scroll-prev');
            function stepPinnedGallery(dir, evt) {
                var galeriSec = document.getElementById('galeri');
                if (!galleryPinST || !galeriSec || !galeriSec.classList.contains('is-gsap-pinned')) {
                    return;
                }
                evt.preventDefault();
                evt.stopImmediatePropagation();
                var span = Math.max(1, galleryPinST.end - galleryPinST.start);
                var currentY = window.scrollY;
                var targetY = Math.max(galleryPinST.start, Math.min(galleryPinST.end, currentY + dir * (span / 3)));
                window.scrollTo({ top: targetY, behavior: 'smooth' });
            }
            if (galNext) galNext.addEventListener('click', function (e) { stepPinnedGallery(1, e); }, true);
            if (galPrev) galPrev.addEventListener('click', function (e) { stepPinnedGallery(-1, e); }, true);

            function initMotion() {
                cleanupMotion();
                if (reducedMotion || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
                    return;
                }

                var gsap = window.gsap;
                var ScrollTrigger = window.ScrollTrigger;
                var hasMotionPath = typeof window.MotionPathPlugin !== 'undefined';
                if (hasMotionPath) {
                    gsap.registerPlugin(ScrollTrigger, window.MotionPathPlugin);
                } else {
                    gsap.registerPlugin(ScrollTrigger);
                }

                rootEl.classList.add('gsap-ready');
                var numFmt = new Intl.NumberFormat('id-ID');

                mainCtx = gsap.context(function () {
                    // =============================================================
                    // 1) HERO CHOREOGRAPHY + AUTONOMOUS ORBIT + SUBTLE PARALLAX
                    // =============================================================
                    var heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
                    heroTl
                        .from('#heroBgParallax', { scale: 1.18, duration: 1.35, ease: 'power2.out' }, 0)
                        .from('.hero-decor-line', { scaleX: 0, transformOrigin: 'center center', duration: 1.1, stagger: 0.12, ease: 'power3.inOut' }, 0.08)
                        .from('#heroOrbitOuter, #heroOrbitInner', { scale: 0.88, opacity: 0, transformOrigin: '50% 50%', duration: 1.2, stagger: 0.14, ease: 'power2.out' }, 0.12)
                        .from('.js-hero-word', {
                            yPercent: 112,
                            opacity: 0,
                            duration: 0.78,
                            stagger: 0.085,
                            ease: 'power4.out',
                            clearProps: 'transform,opacity'
                        }, 0.18)
                        .from('#heroDesc', { y: 20, opacity: 0, duration: 0.72, clearProps: 'transform,opacity' }, 0.42)
                        .from('#heroStatsRule', { scaleX: 0, duration: 0.85, ease: 'power3.inOut' }, 0.56)
                        .from('.js-hero-stat', { y: 18, opacity: 0, duration: 0.62, stagger: 0.09, clearProps: 'transform,opacity' }, 0.66)
                        .from('#heroFrameMarkTL, #heroFrameMarkBR', { scale: 0, opacity: 0, transformOrigin: '50% 50%', duration: 0.55, stagger: 0.12, ease: 'back.out(1.6)' }, 0.7);

                    // Autonomous orbital drafting motion (keeps running when stopped)
                    if (hasMotionPath && document.getElementById('heroOrbitOuter') && document.getElementById('heroOrbitNodeA')) {
                        registerAmbient(gsap.to('#heroOrbitNodeA', {
                            duration: 24,
                            repeat: -1,
                            ease: 'none',
                            motionPath: { path: '#heroOrbitOuter', align: '#heroOrbitOuter', alignOrigin: [0.5, 0.5] }
                        }));
                    }
                    if (hasMotionPath && document.getElementById('heroOrbitInner') && document.getElementById('heroOrbitNodeB')) {
                        registerAmbient(gsap.to('#heroOrbitNodeB', {
                            duration: 34,
                            repeat: -1,
                            ease: 'none',
                            motionPath: { path: '#heroOrbitInner', align: '#heroOrbitInner', alignOrigin: [0.5, 0.5], start: 0.5, end: -0.5 }
                        }));
                    }
                    registerAmbient(gsap.to('#heroOrbitOuter', { rotation: 360, transformOrigin: '50% 50%', duration: 96, repeat: -1, ease: 'none' }));

                    // Hero scroll-driven parallax depth (strictly separate prop yPercent from intro scale)
                    gsap.to('#heroBgParallax', {
                        yPercent: 14,
                        ease: 'none',
                        scrollTrigger: { trigger: '#hero', start: 'top top', end: 'bottom top', scrub: 0.6 }
                    });
                    gsap.to('#heroContentStage', {
                        y: 44,
                        opacity: 0.18,
                        ease: 'none',
                        scrollTrigger: { trigger: '#hero', start: 'top top', end: 'bottom top', scrub: 0.6 }
                    });
                    gsap.to('#heroDecorLayer', {
                        yPercent: -8,
                        ease: 'none',
                        scrollTrigger: { trigger: '#hero', start: 'top top', end: 'bottom top', scrub: 0.8 }
                    });

                    // =============================================================
                    // 2) FITUR — SHUTTER CARDS + INTERCONNECTED MOTION PATH
                    // =============================================================
                    gsap.timeline({
                        scrollTrigger: { trigger: '#fitur', start: 'top 78%', once: true }
                    })
                        .from('.js-fitur-line', { yPercent: 108, duration: 0.72, ease: 'power4.out' })
                        .from('.js-fitur-desc', { y: 14, opacity: 0, duration: 0.6, ease: 'power2.out' }, 0.12);

                    var fiturCards = gsap.utils.toArray('.gsap-feature-card');
                    fiturCards.forEach(function (card, idx) {
                        var fromX = (idx % 3 === 0) ? -22 : ((idx % 3 === 2) ? 22 : 0);
                        gsap.fromTo(card,
                            { clipPath: 'inset(0% 0% 100% 0%)', x: fromX, opacity: 0.25 },
                            {
                                clipPath: 'inset(0% 0% 0% 0%)',
                                x: 0,
                                opacity: 1,
                                duration: 0.75,
                                delay: (idx % 3) * 0.08 + Math.floor(idx / 3) * 0.12,
                                ease: 'power3.out',
                                clearProps: 'clipPath,transform',
                                scrollTrigger: { trigger: '#fiturGrid', start: 'top 80%', once: true }
                            }
                        );
                    });

                    // Subtle independent hover float on feature 3D icons
                    gsap.utils.toArray('.gsap-feature-icon').forEach(function (iconBox, i) {
                        registerAmbient(gsap.to(iconBox, {
                            y: -3.5,
                            duration: 2.4 + (i * 0.25),
                            repeat: -1,
                            yoyo: true,
                            ease: 'sine.inOut',
                            delay: i * 0.18
                        }));
                    });

                    // Scroll-linked connector line + autonomous travelling pulse node
                    var connPath = document.getElementById('fiturConnectorPath');
                    if (connPath) {
                        var pathLen = connPath.getTotalLength ? connPath.getTotalLength() : 2000;
                        gsap.fromTo(connPath,
                            { strokeDashoffset: pathLen },
                            {
                                strokeDashoffset: 0,
                                ease: 'none',
                                scrollTrigger: { trigger: '#fiturGrid', start: 'top 85%', end: 'bottom 55%', scrub: 0.7 }
                            }
                        );
                        if (hasMotionPath && document.getElementById('fiturFlowNode')) {
                            registerAmbient(gsap.to('#fiturFlowNode', {
                                duration: 9,
                                repeat: -1,
                                ease: 'power1.inOut',
                                motionPath: { path: '#fiturConnectorPath', align: '#fiturConnectorPath', alignOrigin: [0.5, 0.5] }
                            }));
                        }
                    }

                    // =============================================================
                    // 3) PETA SEBARAN PKL — CURTAIN MASK + DYNAMIC COUNTS + PINS
                    // =============================================================
                    gsap.timeline({
                        scrollTrigger: { trigger: '#sebaran-pkl', start: 'top 78%', once: true }
                    })
                        .from('.js-map-line', { yPercent: 108, duration: 0.72, ease: 'power4.out' })
                        .from('.js-map-desc', { y: 14, opacity: 0, duration: 0.58, ease: 'power2.out' }, 0.1)
                        .from('.gsap-map-stat', { x: 24, opacity: 0, duration: 0.62, stagger: 0.1, ease: 'power3.out' }, 0.14);

                    gsap.fromTo('#pklMapCard',
                        { clipPath: 'inset(14% 0% 0% 0%)', y: 26, opacity: 0.4 },
                        {
                            clipPath: 'inset(0% 0% 0% 0%)',
                            y: 0,
                            opacity: 1,
                            duration: 0.9,
                            ease: 'power3.out',
                            clearProps: 'clipPath,transform',
                            scrollTrigger: { trigger: '#pklMapCard', start: 'top 84%', once: true }
                        }
                    );

                    document.querySelectorAll('[data-gsap-count]').forEach(function (el) {
                        var target = Number(el.getAttribute('data-gsap-count') || 0);
                        var proxy = { val: 0 };
                        el.textContent = '0';
                        ScrollTrigger.create({
                            trigger: el,
                            start: 'top 88%',
                            once: true,
                            onEnter: function () {
                                gsap.to(proxy, {
                                    val: target,
                                    duration: target > 100 ? 1.4 : 0.95,
                                    ease: 'power2.out',
                                    onUpdate: function () {
                                        el.textContent = numFmt.format(Math.round(proxy.val));
                                    }
                                });
                            }
                        });
                    });

                    // If Leaflet finished before GSAP loaded, trigger pins now
                    if (Array.isArray(window.__pklMapPins) && window.__pklMapPins.length) {
                        animateLeafletPins(window.__pklMapPins);
                    }

                    // =============================================================
                    // 4) MITRA INDUSTRI — SCROLL-DRIVEN HORIZONTAL TENSION
                    // =============================================================
                    gsap.timeline({
                        scrollTrigger: { trigger: '#clients', start: 'top 80%', once: true }
                    })
                        .from('#clients .js-eyebrow-dash', { scaleX: 0, duration: 0.5, ease: 'power3.out' })
                        .from('.js-clients-line', { yPercent: 108, duration: 0.72, ease: 'power4.out' }, 0.08);

                    gsap.fromTo('.clients-scroll-shift',
                        { xPercent: -3 },
                        {
                            xPercent: 3,
                            ease: 'none',
                            scrollTrigger: { trigger: '#clients', start: 'top bottom', end: 'bottom top', scrub: 0.8 }
                        }
                    );

                    // =============================================================
                    // 5) ALBUM KEGIATAN HEADER
                    // =============================================================
                    gsap.timeline({
                        scrollTrigger: { trigger: '#galeri', start: 'top 78%', once: true }
                    })
                        .from('#galeri .js-eyebrow-dash', { scaleX: 0, duration: 0.5, ease: 'power3.out' })
                        .from('.js-galeri-line', { yPercent: 108, duration: 0.72, ease: 'power4.out' }, 0.08)
                        .from('.js-galeri-desc', { y: 14, opacity: 0, duration: 0.58, ease: 'power2.out' }, 0.16);

                    // =============================================================
                    // 6) FOOTER — ARCHITECTURAL RULE DRAW & EDITORIAL CADENCE
                    // =============================================================
                    gsap.timeline({
                        scrollTrigger: { trigger: '#kontak', start: 'top 86%', once: true }
                    })
                        .from('#footerTopRule', { scaleX: 0, duration: 0.85, ease: 'power3.inOut' })
                        .from('.gsap-footer-col', { x: -18, opacity: 0, duration: 0.65, stagger: 0.1, ease: 'power3.out', clearProps: 'transform,opacity' }, 0.16)
                        .from('.gsap-footer-bottom', { y: 14, opacity: 0, duration: 0.55, ease: 'power2.out', clearProps: 'transform,opacity' }, 0.36);
                });

                // Responsive MatchMedia: ONE short pinned horizontal gallery stage on Desktop (>= 1024px)
                mm = gsap.matchMedia();
                mm.add('(min-width: 1024px)', function () {
                    var galeriSec = document.getElementById('galeri');
                    var viewport = document.getElementById('galleryViewport');
                    var track = document.getElementById('gallery-container');
                    var progFill = document.getElementById('galleryProgressFill');
                    if (!galeriSec || !viewport || !track) return;

                    galeriSec.classList.add('is-gsap-pinned');
                    var getShift = function () {
                        return Math.max(0, track.scrollWidth - viewport.clientWidth);
                    };

                    var pinTl = gsap.timeline({ defaults: { ease: 'none' } });
                    pinTl.to(track, { x: function () { return -getShift(); }, ease: 'none' }, 0);
                    if (progFill) {
                        pinTl.to(progFill, { scaleX: 1, ease: 'none' }, 0);
                    }
                    pinTl.fromTo(track.querySelectorAll('.gallery-item-media img'), { xPercent: 3 }, { xPercent: -3, ease: 'none' }, 0);

                    galleryPinST = ScrollTrigger.create({
                        trigger: galeriSec,
                        start: 'top top+=72',
                        end: function () {
                            return '+=' + Math.max(360, Math.round(getShift() * 1.15));
                        },
                        pin: true,
                        scrub: 0.65,
                        invalidateOnRefresh: true,
                        anticipatePin: 1,
                        animation: pinTl
                    });

                    // Subtle aperture entrance for desktop album cards before pinning begins
                    gsap.from(track.querySelectorAll('.gallery-item'), {
                        clipPath: 'inset(100% 0% 0% 0%)',
                        duration: 0.85,
                        stagger: 0.08,
                        ease: 'power3.out',
                        clearProps: 'clipPath',
                        scrollTrigger: { trigger: galeriSec, start: 'top 80%', once: true }
                    });

                    return function () {
                        galeriSec.classList.remove('is-gsap-pinned');
                        galleryPinST = null;
                    };
                });

                mm.add('(max-width: 1023.98px)', function () {
                    var cards = gsap.utils.toArray('#gallery-container .gallery-item');
                    cards.forEach(function (card, idx) {
                        var img = card.querySelector('.gallery-item-media img');
                        gsap.fromTo(card,
                            { clipPath: 'inset(100% 0% 0% 0%)', opacity: 0.3 },
                            {
                                clipPath: 'inset(0% 0% 0% 0%)',
                                opacity: 1,
                                duration: 0.72,
                                delay: (idx % 2) * 0.08,
                                ease: 'power3.out',
                                clearProps: 'clipPath,opacity',
                                scrollTrigger: { trigger: card, start: 'top 88%', once: true }
                            }
                        );
                        if (img) {
                            gsap.fromTo(img,
                                { scale: 1.09 },
                                {
                                    scale: 1,
                                    duration: 0.9,
                                    ease: 'power2.out',
                                    clearProps: 'transform',
                                    scrollTrigger: { trigger: card, start: 'top 88%', once: true }
                                }
                            );
                        }
                    });
                });

                // Subtle column depth offset on desktop feature grid
                mm.add('(min-width: 1024px)', function () {
                    var midCols = document.querySelectorAll('#fiturGrid > .gsap-feature-card:nth-child(3n+2)');
                    if (midCols.length) {
                        gsap.fromTo(midCols,
                            { y: 18 },
                            {
                                y: -14,
                                ease: 'none',
                                scrollTrigger: { trigger: '#fiturGrid', start: 'top bottom', end: 'bottom top', scrub: 0.8 }
                            }
                        );
                    }
                });

                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(function () { ScrollTrigger.refresh(); });
                }
                window.addEventListener('load', function () { ScrollTrigger.refresh(); }, { once: true });
            }

            document.addEventListener('visibilitychange', syncAmbientVisibility);
            if (motionQuery && typeof motionQuery.addEventListener === 'function') {
                motionQuery.addEventListener('change', function (e) {
                    reducedMotion = e.matches;
                    if (reducedMotion) cleanupMotion();
                    else initMotion();
                });
            }

            var tries = 0;
            function boot() {
                if (reducedMotion) return;
                if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
                    initMotion();
                    return;
                }
                if (tries < 20) {
                    tries++;
                    window.setTimeout(boot, 80);
                }
            }
            boot();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dataEl = document.getElementById('landingGalleryFeedData');
            var modal = document.getElementById('landingGalleryLightbox');
            var imgEl = document.getElementById('galleryLbImg');
            var prevBtn = document.getElementById('galleryLbPrev');
            var nextBtn = document.getElementById('galleryLbNext');
            var closeBtn = document.getElementById('galleryLbClose');
            var counterEl = document.getElementById('galleryLbCounter');
            var badgeEl = document.getElementById('galleryLbBadge');
            var dateEl = document.getElementById('galleryLbDate');
            var titleEl = document.getElementById('galleryLbTitle');
            var studentEl = document.getElementById('galleryLbStudent');
            var descEl = document.getElementById('galleryLbDesc');
            if (!dataEl || !modal || !imgEl) return;

            var items = [];
            try {
                var parsed = JSON.parse(dataEl.textContent || '[]');
                if (Array.isArray(parsed)) items = parsed;
            } catch (e) {
                items = [];
            }

            var currentItem = null;
            var currentPhotoIdx = 0;

            function renderPhoto() {
                if (!currentItem || !Array.isArray(currentItem.photos) || !currentItem.photos.length) return;
                var photos = currentItem.photos;
                if (currentPhotoIdx < 0) currentPhotoIdx = photos.length - 1;
                if (currentPhotoIdx >= photos.length) currentPhotoIdx = 0;

                var photo = photos[currentPhotoIdx];
                imgEl.src = photo.url || currentItem.cover_url || '';
                imgEl.alt = photo.alt || currentItem.title || '';

                var hasMulti = photos.length > 1;
                if (prevBtn) {
                    prevBtn.classList.toggle('hidden', !hasMulti);
                    prevBtn.classList.toggle('flex', hasMulti);
                }
                if (nextBtn) {
                    nextBtn.classList.toggle('hidden', !hasMulti);
                    nextBtn.classList.toggle('flex', hasMulti);
                }
                if (counterEl) {
                    counterEl.classList.toggle('hidden', !hasMulti);
                    counterEl.textContent = (currentPhotoIdx + 1) + ' / ' + photos.length;
                }

                if (descEl) {
                    var captionText = (photo.caption && photo.caption.trim()) ? photo.caption.trim() : (currentItem.description || '').trim();
                    descEl.textContent = captionText;
                    descEl.classList.toggle('hidden', !captionText);
                }
            }

            function openLightbox(itemIdx) {
                var item = items[itemIdx];
                if (!item) return;
                currentItem = item;
                currentPhotoIdx = 0;

                var isStudent = item.kind === 'student';
                if (badgeEl) {
                    badgeEl.textContent = isStudent ? 'Dokumentasi Siswa' : 'Album Resmi';
                    badgeEl.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold ' +
                        (isStudent ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-800 border border-slate-200');
                }
                if (dateEl) dateEl.textContent = item.date_label || '';
                if (titleEl) titleEl.textContent = item.title || '';
                if (studentEl) {
                    var stuText = isStudent ? (item.student_name || '') + (item.student_class ? ' · ' + item.student_class : '') : '';
                    studentEl.textContent = stuText;
                    studentEl.classList.toggle('hidden', !stuText);
                }

                renderPhoto();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                imgEl.removeAttribute('src');
                document.body.style.overflow = '';
                currentItem = null;
            }

            document.querySelectorAll('.js-gallery-open').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var idx = Number(btn.getAttribute('data-gallery-index'));
                    if (Number.isInteger(idx)) openLightbox(idx);
                });
            });

            if (prevBtn) prevBtn.addEventListener('click', function () { currentPhotoIdx--; renderPhoto(); });
            if (nextBtn) nextBtn.addEventListener('click', function () { currentPhotoIdx++; renderPhoto(); });
            if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeLightbox();
            });
            document.addEventListener('keydown', function (e) {
                if (!currentItem) return;
                if (e.key === 'Escape') closeLightbox();
                else if (e.key === 'ArrowLeft' && currentItem.photos.length > 1) { currentPhotoIdx--; renderPhoto(); }
                else if (e.key === 'ArrowRight' && currentItem.photos.length > 1) { currentPhotoIdx++; renderPhoto(); }
            });
        });
    </script>

    @include('layout.help-center-fab', [
        'hcFabIsPublic' => true,
        'hcFabShowBadge' => false,
        'hcFabHref' => route('public.help-center.index', ['from' => 'landing']),
        'hcFabAriaLabel' => 'Buka Pusat Bantuan WebPKL',
    ])
</body>
</html>
