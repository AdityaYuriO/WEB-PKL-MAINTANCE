@extends('layout.main')

@section('content')
@php
    $adminUser = Auth::user();
    $resolvedCsAgent = $activeCsAgent ?? \App\Models\HelpCsAgent::resolveActiveWebAgent($adminUser);
    $availabilityLabels = [
        'online' => 'Online',
        'busy' => 'Sibuk',
        'offline' => 'Offline',
    ];
    $availabilityTone = [
        'online' => 'is-online',
        'busy' => 'is-busy',
        'offline' => 'is-offline',
    ];
@endphp

<div id="adm-dashboard-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #adm-dashboard-page {
            --adm-bg: #ffffff;
            --adm-surface: #f8fafc;
            --adm-border: #e2e8f0;
            --adm-text: #0f172a;
            --adm-text-muted: #64748b;
            --adm-accent: #2563eb;
            --adm-accent-soft: #eff6ff;
            --adm-accent-border: #bfdbfe;
            --adm-radius: 14px;
            --adm-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
        }

        html.dark-style #adm-dashboard-page,
        [data-bs-theme="dark"] #adm-dashboard-page {
            --adm-bg: #1e293b;
            --adm-surface: #0f172a;
            --adm-border: #334155;
            --adm-text: #f8fafc;
            --adm-text-muted: #94a3b8;
            --adm-accent: #60a5fa;
            --adm-accent-soft: rgba(59, 130, 246, 0.14);
            --adm-accent-border: rgba(96, 165, 250, 0.35);
            --adm-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
        }

        #adm-dashboard-page .adm-card {
            background-color: var(--adm-bg);
            border: 1px solid var(--adm-border);
            border-radius: var(--adm-radius);
            box-shadow: var(--adm-shadow);
        }

        #adm-dashboard-page .adm-hero {
            padding: 1.5rem;
            margin-bottom: 1.25rem;
        }

        #adm-dashboard-page .adm-hero-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        #adm-dashboard-page .adm-identity-wrap {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            min-width: 0;
            flex: 1 1 320px;
        }

        #adm-dashboard-page .adm-avatar-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: var(--adm-accent-soft);
            border: 1px solid var(--adm-accent-border);
            color: var(--adm-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.35rem;
        }

        #adm-dashboard-page .adm-role-badges {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        #adm-dashboard-page .adm-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.2;
            border: 1px solid var(--adm-border);
            background-color: var(--adm-surface);
            color: var(--adm-text-muted);
        }

        #adm-dashboard-page .adm-pill-primary {
            background-color: var(--adm-accent-soft);
            border-color: var(--adm-accent-border);
            color: var(--adm-accent);
        }

        #adm-dashboard-page .adm-pill-success {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        html.dark-style #adm-dashboard-page .adm-pill-success,
        [data-bs-theme="dark"] #adm-dashboard-page .adm-pill-success {
            background-color: rgba(22, 163, 74, 0.16);
            border-color: rgba(74, 222, 128, 0.35);
            color: #86efac;
        }

        #adm-dashboard-page .adm-title {
            margin: 0 0 0.35rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--adm-text);
            letter-spacing: -0.015em;
            line-height: 1.3;
        }

        #adm-dashboard-page .adm-subtitle {
            margin: 0;
            font-size: 0.875rem;
            color: var(--adm-text-muted);
            line-height: 1.55;
            max-width: 68ch;
        }

        #adm-dashboard-page .adm-account-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1rem;
            margin-top: 0.875rem;
            padding-top: 0.875rem;
            border-top: 1px solid var(--adm-border);
            font-size: 0.8125rem;
            color: var(--adm-text-muted);
        }

        #adm-dashboard-page .adm-account-meta strong {
            color: var(--adm-text);
            font-weight: 600;
        }

        #adm-dashboard-page .adm-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.875rem;
        }

        #adm-dashboard-page .adm-section-title {
            margin: 0;
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--adm-text);
        }

        #adm-dashboard-page .adm-section-desc {
            margin: 0.15rem 0 0;
            font-size: 0.8125rem;
            color: var(--adm-text-muted);
        }

        #adm-dashboard-page .adm-modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
        }

        #adm-dashboard-page .adm-module-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
        }

        #adm-dashboard-page .adm-module-card.is-interactive:hover {
            border-color: var(--adm-accent-border);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.07);
            transform: translateY(-1px);
        }

        #adm-dashboard-page .adm-module-top {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
        }

        #adm-dashboard-page .adm-module-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background-color: var(--adm-accent-soft);
            border: 1px solid var(--adm-accent-border);
            color: var(--adm-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.25rem;
        }

        #adm-dashboard-page .adm-module-icon.is-muted {
            background-color: var(--adm-surface);
            border-color: var(--adm-border);
            color: var(--adm-text-muted);
        }

        #adm-dashboard-page .adm-module-title {
            margin: 0 0 0.25rem;
            font-size: 1rem;
            font-weight: 700;
            color: var(--adm-text);
        }

        #adm-dashboard-page .adm-module-desc {
            margin: 0;
            font-size: 0.8125rem;
            color: var(--adm-text-muted);
            line-height: 1.5;
        }

        #adm-dashboard-page .adm-module-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            padding-top: 0.875rem;
            border-top: 1px solid var(--adm-border);
        }

        #adm-dashboard-page .adm-agent-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            font-size: 0.75rem;
            color: var(--adm-text-muted);
        }

        #adm-dashboard-page .adm-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            display: inline-block;
            background-color: #94a3b8;
        }

        #adm-dashboard-page .adm-status-dot.is-online {
            background-color: #16a34a;
        }

        #adm-dashboard-page .adm-status-dot.is-busy {
            background-color: #d97706;
        }

        #adm-dashboard-page .adm-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.9rem;
            border-radius: 8px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #2563eb;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        #adm-dashboard-page .adm-btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        @media (max-width: 575.98px) {
            #adm-dashboard-page .adm-hero {
                padding: 1.125rem;
            }

            #adm-dashboard-page .adm-modules-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- Identitas Dashboard Administrator --}}
    <section class="adm-card adm-hero" aria-labelledby="adm-page-title">
        <div class="adm-hero-row">
            <div class="adm-identity-wrap">
                <div class="adm-avatar-box" aria-hidden="true">
                    <i class="bx bx-shield-quarter"></i>
                </div>
                <div style="min-width: 0;">
                    <div class="adm-role-badges">
                        <span class="adm-pill adm-pill-primary">Dashboard Administrator</span>
                        <span class="adm-pill adm-pill-success">Role: Administrator</span>
                    </div>
                    <h1 id="adm-page-title" class="adm-title">
                        Selamat Datang, {{ $adminUser->name }}
                    </h1>
                    <p class="adm-subtitle">
                        Halaman utama peran Administrator WebPKL. Modul kerja yang tampil pada ruang ini mengikuti hak akses resmi yang ditetapkan oleh pengelola sistem.
                    </p>
                </div>
            </div>
        </div>

        <div class="adm-account-meta">
            <span>NIP / ID Masuk: <strong>{{ $adminUser->nip ?: '-' }}</strong></span>
            @if (filled($adminUser->email))
                <span>Email: <strong>{{ $adminUser->email }}</strong></span>
            @endif
            <span>Kode Role: <strong>{{ $adminUser->role }}</strong></span>
        </div>
    </section>

    {{-- Struktur Wadah Modul / Menu Administrator (mudah dikembangkan untuk modul lanjutan) --}}
    <section id="adm-dashboard-modules" aria-labelledby="adm-modules-heading">
        <div class="adm-section-head">
            <div>
                <h2 id="adm-modules-heading" class="adm-section-title">Menu Layanan Tersedia</h2>
                <p class="adm-section-desc">
                    Akses layanan aktif yang diberikan kepada akun Administrator Anda.
                </p>
            </div>
        </div>

        <div class="adm-modules-grid">
            <article class="adm-card adm-module-card is-interactive" id="adm-module-sessions">
                <div class="adm-module-top">
                    <div class="adm-module-icon" aria-hidden="true">
                        <i class="bx bx-laptop"></i>
                    </div>
                    <div style="min-width: 0;">
                        <h3 class="adm-module-title">Manajemen Cache &amp; Session</h3>
                        <p class="adm-module-desc">
                            Pantau akun pengguna yang memiliki sesi login aktif, hentikan sesi tertentu (force logout), dan bersihkan cache aplikasi secara aman.
                        </p>
                    </div>
                </div>

                <div class="adm-module-footer">
                    <div class="adm-agent-meta">
                        <span class="adm-pill">
                            <span class="adm-status-dot is-online" aria-hidden="true"></span>
                            <span>Driver Sesi: {{ ucfirst((string) config('session.driver', 'file')) }}</span>
                        </span>
                    </div>

                    <a href="{{ route('administrator.sessions.index') }}" class="adm-btn-primary">
                        <span>Kelola Session</span>
                        <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
                    </a>
                </div>
            </article>

            <article class="adm-card adm-module-card is-interactive" id="adm-module-users">
                <div class="adm-module-top">
                    <div class="adm-module-icon" aria-hidden="true">
                        <i class="bx bx-user-check"></i>
                    </div>
                    <div style="min-width: 0;">
                        <h3 class="adm-module-title">Manajemen User</h3>
                        <p class="adm-module-desc">
                            Kelola daftar akun aktif dengan pencarian dan pagination, perbarui data dasar pengguna, hapus akun non-proteksi, dan buat link reset password sekali pakai.
                        </p>
                    </div>
                </div>

                <div class="adm-module-footer">
                    <div class="adm-agent-meta">
                        <span class="adm-pill">
                            <span>Status: Akun Aktif</span>
                        </span>
                    </div>

                    <a href="{{ route('administrator.users.index') }}" class="adm-btn-primary">
                        <span>Kelola User</span>
                        <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
                    </a>
                </div>
            </article>

            @if ($resolvedCsAgent !== null)
                @php
                    $availKey = (string) ($resolvedCsAgent->availability_status ?? 'offline');
                    $availLabel = $availabilityLabels[$availKey] ?? 'Offline';
                    $availDot = $availabilityTone[$availKey] ?? 'is-offline';
                @endphp
                <article class="adm-card adm-module-card is-interactive" id="adm-module-help-center-cs">
                    <div class="adm-module-top">
                        <div class="adm-module-icon" aria-hidden="true">
                            <i class="bx bx-support"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h3 class="adm-module-title">Help Center – Panel CS</h3>
                            <p class="adm-module-desc">
                                Tangani tiket bantuan siswa yang ditugaskan kepada Anda, balas percakapan, perbarui status tiket, dan hubungkan akun Telegram CS pribadi.
                            </p>
                        </div>
                    </div>

                    <div class="adm-module-footer">
                        @php
                            $admCsUnreadCount = 0;
                            try {
                                $admCsUnreadCount = app(\App\Services\HelpCenter\HelpWebNotificationService::class)
                                    ->getUnreadIncomingCountForCsAgent($resolvedCsAgent);
                            } catch (\Throwable $e) {
                                $admCsUnreadCount = 0;
                            }
                            $admCsUnreadText = $admCsUnreadCount > 9 ? '9+' : ($admCsUnreadCount > 0 ? (string) $admCsUnreadCount : '');
                        @endphp
                        <div class="adm-agent-meta">
                            <span class="adm-pill">
                                <span class="adm-status-dot {{ $availDot }}" aria-hidden="true"></span>
                                <span>Status Agen: {{ $availLabel }}</span>
                            </span>
                            <span class="adm-pill{{ $admCsUnreadCount > 0 ? '' : ' d-none' }}"
                                  data-hc-unread-badge="cs-label"
                                  style="background-color:#fef2f2;border-color:#fecaca;color:#b91c1c;">{{ $admCsUnreadCount > 0 ? ($admCsUnreadText.' pesan baru') : '' }}</span>
                            <span>Nama Tampilan: <strong style="color: var(--adm-text);">{{ $resolvedCsAgent->name }}</strong></span>
                        </div>

                        <a href="{{ route('cs.help-center.panel') }}" class="adm-btn-primary">
                            <span>Buka Panel CS</span>
                            <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @endif
        </div>
    </section>
</div>
@endsection
