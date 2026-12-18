<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>TATA RIKSA K-ONE - Platform PKL Pintar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icons/icon-192x192.png') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
    </style>
    <link rel="stylesheet" href="{{ asset('css/help-center-fab.css') }}?v={{ filemtime(public_path('css/help-center-fab.css')) }}">
</head>
<body class="antialiased text-slate-900 bg-white">

    <!-- Navbar -->
    <header id="landingHeader" class="sticky top-0 w-full z-50 bg-white/95 border-b border-slate-200 transition-shadow duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="#hero" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('images/icons/icon-192x192.png') }}" alt="Logo TATA RIKSA K-ONE" class="h-8 w-8 rounded-lg object-contain flex-shrink-0">
                <span class="text-sm sm:text-base font-bold tracking-tight text-slate-900 truncate">
                    TATA RIKSA K-ONE
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600" aria-label="Navigasi utama">
                <a href="#fitur" class="hover:text-slate-900 transition-colors">Fitur Utama</a>
                <a href="#statistik" class="hover:text-slate-900 transition-colors">Statistik PKL</a>
                <a href="#galeri" class="hover:text-slate-900 transition-colors">Galeri</a>
                <a href="#kontak" class="hover:text-slate-900 transition-colors">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="/login" class="hidden md:inline-flex items-center gap-2 bg-primary-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-sign-in-alt text-xs" aria-hidden="true"></i>
                    <span>Masuk</span>
                </a>
                <button type="button" id="mobileMenuToggle"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors"
                    aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                    <i class="fas fa-bars text-sm" id="mobileMenuIcon" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-4">
            <div class="flex flex-col gap-1">
                <a href="#fitur" class="mobile-nav-link px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900">Fitur Utama</a>
                <a href="#statistik" class="mobile-nav-link px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900">Statistik</a>
                <a href="#galeri" class="mobile-nav-link px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900">Galeri</a>
                <a href="#kontak" class="mobile-nav-link px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900">Kontak</a>
                <div class="pt-2 mt-2 border-t border-slate-100">
                    <a href="/login" class="w-full inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">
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

        <!-- Statistics & Charts -->
        <section id="statistik" class="py-16 sm:py-20 px-4 sm:px-6 bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-wider text-primary-600 mb-2">Data Penyaluran</p>
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-3">Statistik Keikutsertaan PKL</h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Transparansi data penerimaan dan penyaluran siswa SMK di dunia kerja secara aktual.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-3.5 bg-slate-50 border border-slate-200 rounded-xl px-5 py-3.5 self-start md:self-auto">
                        <x-guru-icon-3d name="rekap" size="26" />
                        <div>
                            <div class="text-2xl font-bold text-slate-900 leading-none tabular-nums">2.4k+</div>
                            <div class="text-xs font-medium text-slate-500 mt-1">Total Alumni</div>
                        </div>
                    </div>
                </div>

                <!-- Graphic Chart Card -->
                <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-sm">
                    <div class="w-full h-[290px] sm:h-[360px] relative">
                        <canvas id="pklChart"></canvas>
                    </div>
                </div>
            </div>
        </section>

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
                        <div class="h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl1.jpg') }}" alt="Kegiatan PKL Jurusan PPLG" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">Jurusan PPLG</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl2.jpg') }}" alt="Kegiatan PKL Seni Karawitan" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">Seni Karawitan</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl3.jpg') }}" alt="Kegiatan PKL DPIB" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">DPIB</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl4.jpg') }}" alt="Kegiatan PKL Manajemen" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="px-4 py-3 border-t border-slate-100">
                            <div class="text-sm font-semibold text-slate-900">Manajemen</div>
                        </div>
                    </div>

                    <div class="gallery-item bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="h-44 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/pkl5.jpg') }}" alt="Kegiatan PKL TJKT" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="px-4 py-3 border-t border-slate-100">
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
                    <li><a href="#statistik" class="hover:text-slate-900 transition-colors">Pantau Statistik</a></li>
                    <li><a href="/login" class="hover:text-slate-900 transition-colors font-medium text-primary-600">Portal Login</a></li>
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

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chartEl = document.getElementById('pklChart');
            if (chartEl && typeof Chart !== 'undefined') {
                const ctx = chartEl.getContext('2d');
                Chart.defaults.color = '#64748b';
                Chart.defaults.font.family = "'Inter', sans-serif";

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Jurusan RPL', 'Jurusan Karawitan', 'Jurusan DPIB', 'Jurusan MP', 'Jurusan TKJ', 'Jurusan TKRO'],
                        datasets: [{
                            label: 'Siswa Diterima PKL',
                            data: [120, 85, 110, 95, 130, 105],
                            backgroundColor: '#2563eb',
                            borderColor: '#2563eb',
                            borderWidth: 1,
                            borderRadius: 6
                        },
                        {
                            label: 'Sedang Proses Validasi',
                            data: [15, 8, 12, 5, 20, 10],
                            backgroundColor: '#cbd5e1',
                            borderColor: '#94a3b8',
                            borderWidth: 1,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { boxWidth: 10, usePointStyle: true, color: '#334155' }
                            },
                            tooltip: {
                                backgroundColor: '#ffffff',
                                titleColor: '#0f172a',
                                bodyColor: '#475569',
                                padding: 12,
                                cornerRadius: 8,
                                borderColor: '#e2e8f0',
                                borderWidth: 1
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                border: { display: false }
                            },
                            x: {
                                grid: { display: false },
                                border: { display: false }
                            }
                        }
                    }
                });
            }

            // Sticky header subtle shadow on scroll
            const header = document.getElementById('landingHeader');
            if (header) {
                window.addEventListener('scroll', () => {
                    header.classList.toggle('shadow-sm', window.scrollY > 12);
                }, { passive: true });
            }

            // Mobile menu toggle
            const mobileMenuBtn = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuIcon = document.getElementById('mobileMenuIcon');
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    mobileMenuBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                    if (mobileMenuIcon) {
                        mobileMenuIcon.classList.toggle('fa-bars', isHidden);
                        mobileMenuIcon.classList.toggle('fa-times', !isHidden);
                    }
                });

                document.querySelectorAll('.mobile-nav-link').forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        mobileMenuBtn.setAttribute('aria-expanded', 'false');
                        if (mobileMenuIcon) {
                            mobileMenuIcon.classList.add('fa-bars');
                            mobileMenuIcon.classList.remove('fa-times');
                        }
                    });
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
                        target.scrollIntoView({ behavior: 'smooth' });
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

    @include('layout.help-center-fab', [
        'hcFabIsPublic' => true,
        'hcFabShowBadge' => false,
        'hcFabHref' => route('public.help-center.index', ['from' => 'landing']),
        'hcFabAriaLabel' => 'Buka Pusat Bantuan WebPKL',
    ])
</body>
</html>
