<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <title>TATA RIKSA K-ONE - Platform PKL Pintar</title>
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

            #gallery-container .gallery-item-caption > div {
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
            width: 100%;
        }
        .hero-headline-stage-secondary {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .hero-phrase-rotator {
            display: grid;
            align-items: start;
            justify-items: start;
            width: 100%;
        }
        .hero-rotator-item {
            grid-area: 1 / 1;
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
        .landing-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 6px 0;
            color: #475569;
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

        @media (prefers-reduced-motion: reduce) {
            .mobile-menu-panel,
            .mobile-menu-panel.is-open,
            .mobile-menu-item,
            .mobile-menu-panel.is-open .mobile-menu-item {
                transform: none;
                transition: none;
                transition-delay: 0s;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/help-center-fab.css') }}?v={{ filemtime(public_path('css/help-center-fab.css')) }}">
</head>
<body class="antialiased text-slate-900 bg-white">

    <!-- Floating Pill Navbar -->
    <header id="landingHeader" class="sticky top-0 w-full z-50 px-3 sm:px-6 pt-3 sm:pt-4 pointer-events-none">
        <div id="landingNavPill" class="pointer-events-auto mx-auto w-full max-w-5xl bg-white border border-slate-200 rounded-full shadow-sm transition-shadow duration-200 h-[52px] sm:h-14 pl-4 pr-2.5 sm:pl-7 sm:pr-3.5 flex items-center justify-between gap-4 sm:gap-8">
            <a href="#hero" class="flex items-center gap-2 min-w-0 flex-shrink-0">
                <img src="{{ asset('images/icons/icon-192x192.png') }}" alt="Logo TATA RIKSA K-ONE" class="h-7 w-7 rounded-full object-contain flex-shrink-0">
                <span class="text-[13px] sm:text-sm font-bold tracking-tight text-slate-900 whitespace-nowrap leading-none">
                    TATA RIKSA K-ONE
                </span>
            </a>

            <nav class="hidden md:flex items-center justify-center gap-5 lg:gap-8" aria-label="Navigasi utama">
                <a href="#fitur" class="landing-nav-link" data-nav-target="#fitur">Fitur Utama</a>
                <a href="#sebaran-pkl" class="landing-nav-link" data-nav-target="#sebaran-pkl">Sebaran PKL</a>
                <a href="#galeri" class="landing-nav-link" data-nav-target="#galeri">Galeri</a>
                <a href="#kontak" class="landing-nav-link" data-nav-target="#kontak">Kontak</a>
            </nav>

            <div class="flex items-center gap-1.5 md:gap-2 flex-shrink-0">
                <button type="button"
                    data-pwa-install-btn
                    data-pwa-variant="navbar-desktop"
                    class="!hidden hidden md:inline-flex items-center justify-center gap-1.5 bg-transparent hover:bg-slate-50 text-slate-700 border border-slate-300 px-3 lg:px-3.5 py-2 rounded-full text-[13px] font-medium leading-none whitespace-nowrap transition-colors"
                    aria-hidden="true"
                    aria-label="Download Aplikasi">
                    <i class="fas fa-download text-[11px]" aria-hidden="true"></i>
                    <span>Download<span class="hidden lg:inline"></span></span>
                </button>
                <a href="/login" class="hidden md:inline-flex items-center justify-center gap-1.5 bg-transparent hover:bg-blue-50 text-primary-600 border border-primary-600 px-4 py-2 rounded-full text-sm font-medium leading-none whitespace-nowrap transition-colors">
                    <i class="fas fa-sign-in-alt text-[11px]" aria-hidden="true"></i>
                    <span>Masuk</span>
                </a>
                <button type="button"
                    data-pwa-install-btn
                    data-pwa-variant="navbar-mobile"
                    class="!hidden md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-slate-200 bg-transparent text-slate-700 hover:bg-slate-50 transition-colors"
                    aria-hidden="true"
                    aria-label="Download Aplikasi"
                    title="Download Aplikasi">
                    <i class="fas fa-download text-xs" aria-hidden="true"></i>
                </button>
                <button type="button" id="mobileMenuToggle"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition-colors"
                    aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                    <i class="fas fa-bars text-sm" id="mobileMenuIcon" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" aria-hidden="true" class="mobile-menu-panel md:hidden mx-auto max-w-5xl bg-white border border-slate-200 rounded-2xl shadow-lg px-3 py-3">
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
        <section id="hero" class="bg-white border-b border-slate-200 pt-10 pb-12 sm:pt-14 sm:pb-14 lg:py-16 px-4 sm:px-6">
            <div class="max-w-7xl mx-auto grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-6">

                    <h1 id="heroHeadlineRotator" class="hero-headline-rotator text-center md:text-left text-[1.875rem] leading-[1.2] sm:text-4xl sm:leading-tight lg:text-[2.625rem] xl:text-5xl font-bold text-slate-900 tracking-tight max-w-lg mx-auto md:max-w-none md:mx-0 mb-4">
                        <span class="hero-rotator-item is-active" data-headline-stage="opening" aria-hidden="false">
                            SMK Bisa <span class="text-primary-600">SMK Hebat!</span>
                        </span>
                        <span class="hero-rotator-item hero-headline-stage-secondary" data-headline-stage="dynamic" aria-hidden="true">
                            <span>Kelola PKL Lebih</span>
                            <span class="hero-phrase-rotator text-primary-600">
                                <span class="hero-rotator-item is-active" data-phrase-item aria-hidden="false">Cepat &amp; Mudah</span>
                                <span class="hero-rotator-item" data-phrase-item aria-hidden="true">Praktis &amp; Efisien</span>
                            </span>
                        </span>
                    </h1>

                    <p class="text-center md:text-left text-[0.9375rem] sm:text-base text-slate-600 leading-[1.7] md:leading-relaxed max-w-md sm:max-w-lg md:max-w-xl mx-auto md:mx-0">
                        Platform manajemen Praktik Kerja Lapangan (PKL) yang dirancang khusus untuk SMK Negeri 1 Kawali. Mempermudah siswa, guru, dan industri dalam satu genggaman.
                    </p>

                    <!-- PWA Install Action (hanya tampil saat install prompt tersedia & belum terinstal) -->
                    <div id="heroPwaWrap" class="hidden mt-6 items-center justify-center md:justify-start">
                        <button type="button"
                            data-pwa-install-btn
                            data-pwa-variant="hero"
                            class="!hidden inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-800 border border-slate-200 px-5 py-2.5 rounded-full text-sm font-semibold shadow-sm transition-colors"
                            aria-hidden="true">
                            <i class="fas fa-download text-xs" aria-hidden="true"></i>
                            <span>Download Aplikasi</span>
                        </button>
                    </div>

                    <!-- Stats Row -->
                    <div id="heroStatsRow" class="grid grid-cols-3 gap-3 sm:gap-6 mt-7 sm:mt-8 pt-6 border-t border-slate-200 text-center md:text-left">
                        <div>
                            <div class="text-xl sm:text-2xl font-bold text-slate-900 tabular-nums" data-count-up data-count-target="{{ (int) ($totalSiswaAktif ?? 0) }}">{{ number_format($totalSiswaAktif ?? 0, 0, ',', '.') }}</div>
                            <div class="text-xs sm:text-sm text-slate-500 mt-0.5 leading-snug">Siswa Aktif</div>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-bold text-slate-900 tabular-nums" data-count-up data-count-target="{{ (int) ($totalMitraAktif ?? 0) }}">{{ number_format($totalMitraAktif ?? 0, 0, ',', '.') }}</div>
                            <div class="text-xs sm:text-sm text-slate-500 mt-0.5 leading-snug">Mitra Industri</div>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-bold text-slate-900 tabular-nums" data-count-up data-count-target="100" data-count-suffix="%">100%</div>
                            <div class="text-xs sm:text-sm text-slate-500 mt-0.5 leading-snug">Tingkat Penempatan</div>
                        </div>
                    </div>
                </div>

                <!-- Right Authentic School / PKL Visual -->
                <div class="hidden md:block lg:col-span-6">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-2 sm:p-2.5 shadow-sm">
                        <div class="rounded-xl overflow-hidden bg-slate-100 aspect-[16/10]">
                            <img src="{{ asset('images/pkl0.jpg') }}"
                                alt="Peserta Praktik Kerja Lapangan SMK Negeri 1 Kawali bersama pembimbing"
                                class="w-full h-full object-cover"
                                loading="eager">
                        </div>
                        <div class="flex items-center justify-between gap-3 px-2.5 pt-2.5 pb-1">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <img src="{{ asset('images/smk.png') }}" alt="Lambang SMKN 1 Kawali" class="h-7 w-7 object-contain flex-shrink-0">
                                <div class="min-w-0">
                                    <div class="text-xs sm:text-sm font-semibold text-slate-900 truncate">SMK Negeri 1 Kawali</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="fitur" class="py-16 sm:py-20 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
            <div class="max-w-7xl mx-auto">
                <div class="max-w-2xl mb-10 sm:mb-12">
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-600 mb-2">Fitur Platform</p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-3">Fitur Utama Platform</h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Mendukung otomatisasi penuh dari proses awal pendaftaran hingga evaluasi akhir penempatan industri siswa.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                            <x-guru-icon-3d name="checkin" size="26" />
                        </div>
                        <h3 class="text-base font-semibold text-slate-900 mb-2">Absensi Geolocation</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Sistem kehadiran berbasis lokasi mendeteksi keberadaan siswa di tempat industri secara akurat menggunakan GPS.
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                            <x-guru-icon-3d name="jurnal" size="26" />
                        </div>
                        <h3 class="text-base font-semibold text-slate-900 mb-2">Jurnal Digital</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Siswa mengisi aktivitas harian yang langsung direview dan disetujui oleh pembimbing industri dan sekolah.
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                            <x-guru-icon-3d name="penilaian" size="26" />
                        </div>
                        <h3 class="text-base font-semibold text-slate-900 mb-2">Manajemen Surat Otomatis</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Cetak surat pengantar, pengajuan, dan permohonan PKL secara otomatis sesuai format resmi sekolah.
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                        <div class="w-11 h-11 rounded-xl bg-cyan-50 border border-cyan-100 flex items-center justify-center mb-4" aria-hidden="true">
                            <x-guru-icon-3d name="monitoring" size="26" />
                        </div>
                        <h3 class="text-base font-semibold text-slate-900 mb-2">Monitor Progres Real-Time</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Guru dan Kepala Program dapat memantau perkembangan nilai dan tingkat kehadiran seluruh siswa PKL kapan saja.
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-4" aria-hidden="true">
                            <x-guru-icon-3d name="dashboard" size="26" />
                        </div>
                        <h3 class="text-base font-semibold text-slate-900 mb-2">Akses Berlapis Lanjut</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Terpisah berdasarkan role (Siswa, Hubin, Kaprog, Pembimbing, IDUKA) sehingga keamanan dan fokus dashboard terjamin.
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 transition-colors">
                        <div class="w-11 h-11 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center mb-4" aria-hidden="true">
                            <x-guru-icon-3d name="more" size="26" />
                        </div>
                        <h3 class="text-base font-semibold text-slate-900 mb-2">Antarmuka Responsif</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Desain UI/UX modern yang ringan dan mudah diakses melalui perangkat komputer maupun layar sentuh gawai Anda.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Peta Sebaran PKL Indonesia -->
        <section id="sebaran-pkl" class="py-16 sm:py-20 px-4 sm:px-6 bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-wider text-primary-600 mb-2">Persebaran Lokasi</p>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-3">Peta Sebaran PKL Indonesia</h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Peta interaktif persebaran lokasi IDUKA tempat siswa aktif melaksanakan Praktik Kerja Lapangan berdasarkan koordinat resmi di database.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 self-start md:self-auto">
                        <div class="inline-flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
                            <span class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-100 text-primary-600 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <i class="fas fa-map-pin text-sm"></i>
                            </span>
                            <div>
                                <div class="text-xl font-bold text-slate-900 leading-none tabular-nums">{{ number_format((int) ($pklMapTotalLokasi ?? 0), 0, ',', '.') }}</div>
                                <div class="text-xs font-medium text-slate-500 mt-1">Titik IDUKA</div>
                            </div>
                        </div>

                        <div class="inline-flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
                            <span class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-100 text-primary-600 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <i class="fas fa-users text-sm"></i>
                            </span>
                            <div>
                                <div class="text-xl font-bold text-slate-900 leading-none tabular-nums">{{ number_format((int) ($pklMapTotalSiswa ?? 0), 0, ',', '.') }}</div>
                                <div class="text-xs font-medium text-slate-500 mt-1">Siswa Terpetakan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Map Card -->
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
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
        <section id="clients" class="py-16 sm:py-20 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
            <div class="max-w-7xl mx-auto">
                <div class="max-w-2xl mb-8">
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-600 mb-2">Kolaborasi Dunia Kerja</p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Mitra Industri Kami</h2>
                </div>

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
        </section>

        <!-- Gallery Section -->
        <section id="galeri" class="py-16 sm:py-20 px-4 sm:px-6 bg-white">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-wider text-primary-600 mb-2">Dokumentasi</p>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-2">Album Kegiatan</h2>
                        <p class="text-sm sm:text-base text-slate-600">
                            Momen berharga para siswa saat menjalankan tugas di tempat institusi mitra.
                        </p>
                    </div>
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

                <div class="scrolling-wrapper" id="gallery-container">
                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="gallery-item-media h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl1.jpg') }}" alt="Kegiatan PKL Jurusan PPLG" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="gallery-item-caption px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">Jurusan PPLG</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="gallery-item-media h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl2.jpg') }}" alt="Kegiatan PKL Seni Karawitan" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="gallery-item-caption px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">Seni Karawitan</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="gallery-item-media h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl3.jpg') }}" alt="Kegiatan PKL DPIB" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="gallery-item-caption px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">DPIB</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="gallery-item-media h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl4.jpg') }}" alt="Kegiatan PKL Manajemen" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="gallery-item-caption px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">Manajemen</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="gallery-item-media h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl5.jpg') }}" alt="Kegiatan PKL TJKT" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="gallery-item-caption px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">TJKT</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer / Contact -->
    <footer id="kontak" class="bg-slate-50 border-t border-slate-200 pt-14 pb-[calc(2rem+env(safe-area-inset-bottom,0px))] px-4 sm:px-6">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <div class="lg:col-span-2">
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

            <div>
                <h4 class="text-slate-900 font-semibold mb-4 text-sm">Navigasi</h4>
                <ul class="space-y-2.5 text-sm text-slate-600">
                    <li><a href="#hero" class="hover:text-slate-900 transition-colors">Beranda</a></li>
                    <li><a href="#fitur" class="hover:text-slate-900 transition-colors">Tentang Sistem</a></li>
                    <li><a href="#sebaran-pkl" class="hover:text-slate-900 transition-colors">Peta Sebaran PKL</a></li>
                </ul>
            </div>

            <div>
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

        <div class="max-w-7xl mx-auto pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                &copy; 2026 TATA RIKSA K-ONE. Hak Cipta Dilindungi.
            </div>
            <div class="flex gap-5">
                <a href="#" class="hover:text-slate-900 transition-colors">Ketentuan Layanan</a>
                <a href="#" class="hover:text-slate-900 transition-colors">Kebijakan Privasi</a>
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
                    });

                    markerGroup.addTo(map);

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

    @include('layout.help-center-fab', [
        'hcFabIsPublic' => true,
        'hcFabShowBadge' => false,
        'hcFabHref' => route('public.help-center.index', ['from' => 'landing']),
        'hcFabAriaLabel' => 'Buka Pusat Bantuan WebPKL',
    ])
</body>
</html>
