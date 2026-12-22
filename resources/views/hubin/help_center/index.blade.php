@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y hc-cs-page-wrap">
    <link rel="stylesheet" href="{{ asset('css/help-center-cs.css') }}?v={{ filemtime(public_path('css/help-center-cs.css')) }}">

    @php
        $canManageAgents = ! empty($canManageAgents);
        $canMonitorTickets = ! empty($canMonitorTickets);
    @endphp

    <div id="hc-cs-app" class="hc-cs-shell">
        @if (! $isRegisteredCs || ! $csAgent)
            @if (session('hc_cs_error'))
                <div class="hc-cs-alert hc-cs-alert-error">{{ session('hc_cs_error') }}</div>
            @endif

            <div class="hc-cs-card hc-cs-unregistered-card">
                <div class="hc-cs-unregistered-head">
                    <div class="hc-cs-head-identity">
                        <div class="hc-cs-hero-icon" aria-hidden="true">
                            <x-guru-icon-3d name="help-center" size="30" />
                        </div>
                        <div>
                            <h4 class="hc-cs-title">Help Center — Panel CS</h4>
                            <p class="hc-cs-subtitle">
                                Akun Hubin Anda belum terdaftar sebagai agen Customer Service aktif pada sistem Help Center.
                            </p>
                        </div>
                    </div>

                    @if ($canManageAgents)
                        <div class="hc-cs-dropdown" id="hc-cs-settings-dropdown">
                            <button type="button" id="hc-cs-settings-btn" class="hc-cs-btn hc-cs-btn-sm" aria-haspopup="true" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <span>Pengaturan</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>
                            <div id="hc-cs-settings-menu" class="hc-cs-dropdown-menu hc-cs-hidden" role="menu">
                                <button type="button" id="hc-cs-open-add-access" class="hc-cs-dropdown-item" role="menuitem">
                                    <i class="bx bx-user-plus" aria-hidden="true"></i>
                                    <div>
                                        <div class="hc-cs-dropdown-title">Tambahkan Akses Menu</div>
                                        <div class="hc-cs-dropdown-desc">Berikan akses Panel CS ke pengguna WebPKL</div>
                                    </div>
                                </button>
                                <button type="button" id="hc-cs-open-granted-list" class="hc-cs-dropdown-item" role="menuitem">
                                    <i class="bx bx-group" aria-hidden="true"></i>
                                    <div>
                                        <div class="hc-cs-dropdown-title">Daftar Akses Diberikan</div>
                                        <div class="hc-cs-dropdown-desc">Kelola nama tampilan, status aktif, &amp; Telegram</div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

                @if (! empty($canSelfActivate))
                    <div class="hc-cs-alert hc-cs-alert-info">
                        Daftarkan akun Hubin Anda (<strong>{{ auth()->user()->name }}</strong>) sebagai agen Customer Service aktif untuk mengelola tiket bantuan siswa dan menghubungkan bot Telegram <strong>{{ '@tatariksakone_bot' }}</strong>.
                    </div>

                    <form method="POST" action="{{ route('hubin.help-center.agent.activate') }}">
                        @csrf
                        <button type="submit" id="hc-cs-activate-btn" class="hc-cs-btn hc-cs-btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <line x1="19" x2="19" y1="8" y2="14"/>
                                <line x1="22" x2="16" y1="11" y2="11"/>
                            </svg>
                            <span>Daftarkan &amp; Aktifkan sebagai CS</span>
                        </button>
                    </form>
                    @else
                        <div class="hc-cs-alert hc-cs-alert-error" style="margin-bottom: 0;">
                            Akses tiket dan pengaturan Telegram CS tidak tersedia karena akun Customer Service Anda dalam keadaan nonaktif atau terhapus.
                        </div>
                    @endif
                </div>
            @endif

            @if (($isRegisteredCs && $csAgent) || $canMonitorTickets)
                @if ($isRegisteredCs && $csAgent)
                    @if (session('hc_cs_success'))
                        <div class="hc-cs-alert hc-cs-alert-success">{{ session('hc_cs_success') }}</div>
                    @endif
                    @if (session('hc_cs_error'))
                        <div class="hc-cs-alert hc-cs-alert-error">{{ session('hc_cs_error') }}</div>
                    @endif
                    @php
                        $botHandle = $telegramState['bot_username'] ?? 'tatariksakone_bot';
                        $availabilityMap = [
                            'online' => ['label' => 'Online', 'class' => 'hc-cs-badge-success'],
                            'busy' => ['label' => 'Sibuk', 'class' => 'hc-cs-badge-warning'],
                            'offline' => ['label' => 'Offline', 'class' => 'hc-cs-badge-neutral'],
                        ];
                        $availBadge = $availabilityMap[$csAgent->availability_status] ?? $availabilityMap['offline'];
                        $isTgConnected = (bool) ($telegramState['is_connected'] ?? false);
                    @endphp

                    {{-- Header Panel CS --}}
                    <header class="hc-cs-header hc-cs-card">
                        <div class="hc-cs-head-identity">
                            <div class="hc-cs-hero-icon" aria-hidden="true">
                                <x-guru-icon-3d name="help-center" size="30" />
                            </div>
                            <div class="hc-cs-title-group">
                                <div class="hc-cs-title-row">
                                    <h4 class="hc-cs-title">Help Center — Panel CS</h4>
                                </div>
                                <p class="hc-cs-subtitle">
                                    Kelola tiket bantuan siswa yang ditugaskan kepada Anda serta koneksi bot Telegram CS.
                                </p>
                                <div class="hc-cs-meta-pills">
                                    <span class="hc-cs-badge hc-cs-badge-neutral">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                        <span>{{ $csAgent->name }}</span>
                                    </span>
                                    <span id="hc-cs-agent-status-badge" class="hc-cs-badge {{ $availBadge['class'] }}">
                                        Status Agen: {{ $availBadge['label'] }}
                                    </span>
                                    <span id="hc-cs-tg-header-badge" class="hc-cs-badge {{ $isTgConnected ? 'hc-cs-badge-success' : 'hc-cs-badge-warning' }}">
                                        {{ $isTgConnected ? 'Telegram Terhubung' : 'Telegram Belum Terhubung' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="hc-cs-actions-bar">
                            <div class="hc-cs-select-wrap">
                                <select id="hc-cs-availability-select"
                                        class="hc-cs-select hc-cs-btn-sm hc-cs-avail-select"
                                        aria-label="Ubah status ketersediaan agen CS">
                                    <option value="online" {{ $csAgent->availability_status === 'online' ? 'selected' : '' }}>Status: Online</option>
                                    <option value="busy" {{ $csAgent->availability_status === 'busy' ? 'selected' : '' }}>Status: Sibuk</option>
                                    <option value="offline" {{ $csAgent->availability_status === 'offline' ? 'selected' : '' }}>Status: Offline</option>
                                </select>
                            </div>
                            <button type="button" id="hc-cs-tg-toggle" class="hc-cs-btn hc-cs-btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m22 2-7 20-4-9-9-4Z"/>
                                    <path d="M22 2 11 13"/>
                                </svg>
                                <span>Pengaturan Telegram</span>
                            </button>
                            @if ($canManageAgents)
                                <div class="hc-cs-dropdown" id="hc-cs-settings-dropdown">
                                    <button type="button" id="hc-cs-settings-btn" class="hc-cs-btn hc-cs-btn-sm" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <span>Pengaturan</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6"/>
                                        </svg>
                                    </button>
                                    <div id="hc-cs-settings-menu" class="hc-cs-dropdown-menu hc-cs-hidden" role="menu">
                                        <button type="button" id="hc-cs-open-add-access" class="hc-cs-dropdown-item" role="menuitem">
                                            <i class="bx bx-user-plus" aria-hidden="true"></i>
                                            <div>
                                                <div class="hc-cs-dropdown-title">Tambahkan Akses Menu</div>
                                                <div class="hc-cs-dropdown-desc">Berikan akses Panel CS ke pengguna WebPKL</div>
                                            </div>
                                        </button>
                                        <button type="button" id="hc-cs-open-granted-list" class="hc-cs-dropdown-item" role="menuitem">
                                            <i class="bx bx-group" aria-hidden="true"></i>
                                            <div>
                                                <div class="hc-cs-dropdown-title">Daftar Akses Diberikan</div>
                                                <div class="hc-cs-dropdown-desc">Kelola nama tampilan, status aktif, &amp; Telegram</div>
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            @endif
                            <button type="button" id="hc-cs-refresh-btn" class="hc-cs-btn hc-cs-btn-primary hc-cs-btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                    <path d="M21 3v5h-5"/>
                                    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/>
                                    <path d="M8 16H3v5"/>
                                </svg>
                                <span>Muat Ulang</span>
                            </button>
                        </div>
                    </header>
                @endif

            <div id="hc-cs-feedback" class="hc-cs-alert hc-cs-hidden" role="status" aria-live="polite"></div>

            {{-- Strip Ringkasan Status Tiket --}}
            <div class="hc-cs-stats-strip" role="region" aria-label="Ringkasan status tiket">
                <div class="hc-cs-stat-cell">
                    <div id="hc-cs-stat-total-label" class="hc-cs-stat-label">{{ ($isRegisteredCs && $csAgent) ? 'Total Ditugaskan' : 'Total Semua Tiket' }}</div>
                    <div id="hc-cs-stat-total" class="hc-cs-stat-value">{{ $stats['total'] }}</div>
                </div>
                <div class="hc-cs-stat-cell">
                    <div class="hc-cs-stat-label">
                        <span class="hc-cs-dot is-warning" aria-hidden="true"></span>
                        <span>Menunggu CS</span>
                    </div>
                    <div id="hc-cs-stat-waiting-cs" class="hc-cs-stat-value">{{ $stats['waiting_cs'] }}</div>
                </div>
                <div class="hc-cs-stat-cell">
                    <div class="hc-cs-stat-label">
                        <span class="hc-cs-dot is-info" aria-hidden="true"></span>
                        <span>Sedang Ditangani</span>
                    </div>
                    <div id="hc-cs-stat-in-progress" class="hc-cs-stat-value">{{ $stats['in_progress'] }}</div>
                </div>
                <div class="hc-cs-stat-cell">
                    <div class="hc-cs-stat-label">
                        <span class="hc-cs-dot is-neutral" aria-hidden="true"></span>
                        <span>Menunggu Siswa</span>
                    </div>
                    <div id="hc-cs-stat-waiting-student" class="hc-cs-stat-value">{{ $stats['waiting_student'] }}</div>
                </div>
                <div class="hc-cs-stat-cell">
                    <div class="hc-cs-stat-label">
                        <span class="hc-cs-dot is-success" aria-hidden="true"></span>
                        <span>Selesai</span>
                    </div>
                    <div id="hc-cs-stat-resolved" class="hc-cs-stat-value">{{ $stats['resolved'] }}</div>
                </div>
                <div class="hc-cs-stat-cell">
                    <div class="hc-cs-stat-label">
                        <span class="hc-cs-dot is-danger" aria-hidden="true"></span>
                        <span>Ditutup</span>
                    </div>
                    <div id="hc-cs-stat-closed" class="hc-cs-stat-value">{{ $stats['closed'] }}</div>
                </div>
            </div>

            @if ($isRegisteredCs && $csAgent)
                {{-- Panel Integrasi Telegram CS --}}
                <section id="hc-cs-tg-panel" class="hc-cs-card hc-cs-telegram-panel {{ $isTgConnected ? 'hc-cs-hidden' : '' }}" aria-label="Pengaturan koneksi Telegram CS">
                <div class="hc-cs-telegram-grid">
                    <div class="hc-cs-telegram-info">
                        <div class="hc-cs-telegram-head">
                            <div class="hc-cs-telegram-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m22 2-7 20-4-9-9-4Z"/>
                                    <path d="M22 2 11 13"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="hc-cs-telegram-title">Koneksi Bot Telegram CS</h5>
                                <div class="hc-cs-meta-pills" style="margin-top: 0.25rem;">
                                    <span id="hc-cs-tg-status-text" class="hc-cs-badge {{ $isTgConnected ? 'hc-cs-badge-success' : 'hc-cs-badge-warning' }}">
                                        {{ $isTgConnected ? 'Terhubung' : 'Belum Terhubung' }}
                                    </span>
                                    <span class="hc-cs-badge hc-cs-badge-neutral hc-cs-mono">{{ '@' . $botHandle }}</span>
                                </div>
                            </div>
                        </div>

                        <p id="hc-cs-tg-meta-text" class="hc-cs-telegram-desc">
                            Status akun Telegram Anda untuk menerima notifikasi tiket baru dan membalas pesan melalui Reply Telegram.
                        </p>

                        <div class="hc-cs-actions-bar">
                            <button type="button" id="hc-cs-tg-generate-btn" class="hc-cs-btn hc-cs-btn-primary hc-cs-btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="7.5" cy="15.5" r="5.5"/>
                                    <path d="m21 2-9.6 9.6"/>
                                    <path d="m15.5 7.5 3 3L22 7l-3-3"/>
                                </svg>
                                <span>Buat Kode Verifikasi</span>
                            </button>
                            <button type="button" id="hc-cs-tg-check-btn" class="hc-cs-btn hc-cs-btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <path d="m9 11 3 3L22 4"/>
                                </svg>
                                <span>Periksa Status Koneksi</span>
                            </button>
                            <a href="{{ $telegramState['bot_url'] ?? 'https://t.me/'.$botHandle }}" target="_blank" rel="noopener noreferrer" class="hc-cs-btn hc-cs-btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 3h6v6"/>
                                    <path d="M10 14 21 3"/>
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                </svg>
                                <span>Buka {{ '@' . $botHandle }}</span>
                            </a>
                            <button type="button" id="hc-cs-tg-disconnect-btn" class="hc-cs-btn hc-cs-btn-danger-outline hc-cs-btn-sm {{ $isTgConnected ? '' : 'hc-cs-hidden' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m18.84 12.25 1.72-1.71h-.02a5.004 5.004 0 0 0-.12-7.07 5.006 5.006 0 0 0-6.95 0l-1.72 1.71"/>
                                    <path d="m5.17 11.75-1.71 1.71a5.004 5.004 0 0 0 .12 7.07 5.006 5.006 0 0 0 6.95 0l1.71-1.71"/>
                                    <line x1="8" x2="8" y1="2" y2="5"/>
                                    <line x1="2" x2="5" y1="8" y2="8"/>
                                    <line x1="16" x2="16" y1="19" y2="22"/>
                                    <line x1="19" x2="22" y1="16" y2="16"/>
                                </svg>
                                <span>Putuskan Telegram</span>
                            </button>
                        </div>
                    </div>

                    <div class="hc-cs-code-box">
                        <div class="hc-cs-code-box-title">
                            Instruksi Verifikasi Akun Telegram
                        </div>
                        <ol class="hc-cs-steps-list">
                            <li>Klik tombol <strong>Buat Kode Verifikasi</strong> untuk membuat kode unik satu kali pakai.</li>
                            <li>Buka bot Telegram <strong>{{ '@' . $botHandle }}</strong> melalui aplikasi Telegram Anda.</li>
                            <li>Kirim pesan perintah persis seperti format <code>/start KODE</code> di bawah ini.</li>
                            <li>Setelah menerima balasan terverifikasi di Telegram, klik <strong>Periksa Status Koneksi</strong>.</li>
                        </ol>

                        <div id="hc-cs-tg-code-container" class="hc-cs-code-result {{ ($telegramState['has_pending_code'] ?? false) ? '' : 'hc-cs-hidden' }}">
                            <div class="hc-cs-command-row">
                                <code id="hc-cs-tg-command" class="hc-cs-mono hc-cs-command-code">
                                    {{ $telegramState['start_command'] ?? '' }}
                                </code>
                                <div class="hc-cs-actions-bar">
                                    <button type="button" id="hc-cs-tg-copy-btn" class="hc-cs-btn hc-cs-btn-sm">
                                        Salin Perintah
                                    </button>
                                    <a id="hc-cs-tg-deeplink" href="{{ $telegramState['deep_link'] ?? ($telegramState['bot_url'] ?? 'https://t.me/'.$botHandle) }}" target="_blank" rel="noopener noreferrer" class="hc-cs-btn hc-cs-btn-accent hc-cs-btn-sm">
                                        Buka di Telegram
                                    </a>
                                </div>
                            </div>
                            <div id="hc-cs-tg-expires" class="hc-cs-code-expires">
                                @if (! empty($telegramState['verification_expires_at']))
                                    Berlaku hingga: {{ $telegramState['verification_expires_at'] }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif

            {{-- Workspace Daftar Tiket & Percakapan --}}
            <div id="hc-cs-workspace" class="hc-cs-workspace">
                <aside class="hc-cs-list-pane" aria-label="Daftar tiket bantuan">
                    <div class="hc-cs-filters">
                        @if ($canManageAgents)
                            <div class="hc-cs-scope-tabs" role="tablist" aria-label="Cakupan daftar tiket">
                                @if ($isRegisteredCs && $csAgent)
                                    <button type="button" id="hc-cs-scope-mine" class="hc-cs-scope-tab is-active" role="tab" aria-selected="true">
                                        Tiket Saya
                                    </button>
                                    <button type="button" id="hc-cs-scope-all" class="hc-cs-scope-tab" role="tab" aria-selected="false">
                                        Semua Tiket (Lintas Agen)
                                    </button>
                                @else
                                    <button type="button" id="hc-cs-scope-all" class="hc-cs-scope-tab is-active" role="tab" aria-selected="true" style="grid-column: span 2;">
                                        Monitoring Semua Tiket (Hanya Baca)
                                    </button>
                                @endif
                            </div>
                            <select id="hc-cs-agent-filter" class="hc-cs-select{{ ($isRegisteredCs && $csAgent) ? ' hc-cs-hidden' : '' }}" aria-label="Filter agen penanggung jawab">
                                <option value="">Semua Agen &amp; Antrean</option>
                                <option value="unassigned">Belum Ditugaskan CS</option>
                            </select>
                        @endif

                        <div class="hc-cs-search-field">
                            <span class="hc-cs-search-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path d="m21 21-4.3-4.3"/>
                                </svg>
                            </span>
                            <input
                                type="search"
                                id="hc-cs-search"
                                class="hc-cs-input hc-cs-search-input"
                                maxlength="120"
                                placeholder="Cari nomor tiket, subjek, atau nama siswa..."
                                aria-label="Cari tiket bantuan"
                            >
                        </div>

                        <select id="hc-cs-status-filter" class="hc-cs-select" aria-label="Filter status tiket">
                            <option value="">Semua Status</option>
                            <option value="waiting_cs">Menunggu CS</option>
                            <option value="in_progress">Sedang Ditangani</option>
                            <option value="waiting_student">Menunggu Siswa</option>
                            <option value="resolved">Selesai</option>
                            <option value="closed">Ditutup</option>
                            <option value="open">Baru</option>
                        </select>
                    </div>
                    <div id="hc-cs-ticket-list" class="hc-cs-ticket-list" aria-live="polite"></div>
                </aside>

                <section class="hc-cs-detail-pane" aria-label="Detail percakapan tiket">
                    <div id="hc-cs-empty-pane" class="hc-cs-empty-state">
                        <div class="hc-cs-empty-illustration" aria-hidden="true">
                            <x-guru-icon-3d name="help-center" size="42" />
                        </div>
                        <div class="hc-cs-empty-title">
                            Pilih Tiket Konsultasi
                        </div>
                        <div class="hc-cs-empty-desc">
                            Pilih salah satu tiket pada daftar untuk melihat detail siswa, riwayat percakapan, status penanganan, dan membalas pesan.
                        </div>
                    </div>

                    <div id="hc-cs-active-pane" class="hc-cs-detail-active hc-cs-hidden">
                        <div id="hc-cs-detail-header" class="hc-cs-detail-header">
                            {{-- Compact Mobile Chat Header Bar (tampil khusus <= 991.98px saat full-screen chat aktif) --}}
                            <div class="hc-cs-mobile-topbar">
                                <button type="button" id="hc-cs-mobile-back" class="hc-cs-mobile-back" aria-label="Kembali ke daftar tiket" title="Kembali ke daftar tiket">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m12 19-7-7 7-7"/>
                                        <path d="M19 12H5"/>
                                    </svg>
                                </button>

                                <div class="hc-cs-mobile-chat-ident">
                                    <div id="hc-cs-mobile-student-name" class="hc-cs-mobile-student-name">-</div>
                                    <div id="hc-cs-mobile-ticket-meta" class="hc-cs-mobile-ticket-meta">-</div>
                                </div>

                                <div class="hc-cs-mobile-chat-right">
                                    <span id="hc-cs-mobile-status-badge" class="hc-cs-badge hc-cs-badge-neutral">-</span>
                                    <button type="button" id="hc-cs-mobile-info-toggle" class="hc-cs-mobile-info-btn" aria-expanded="false" aria-controls="hc-cs-detail-meta-drawer" aria-label="Tampilkan detail tiket dan aksi status" title="Detail & Aksi">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Detail Lengkap Tiket & Kontrol Status (selalu tampil di desktop, toggle di mobile) --}}
                            <div id="hc-cs-detail-meta-drawer" class="hc-cs-detail-meta-drawer">
                                <div class="hc-cs-detail-top-row">
                                    <div class="hc-cs-detail-title-col">
                                        <div class="hc-cs-meta-pills" style="margin-top: 0;">
                                            <span id="hc-cs-detail-number" class="hc-cs-badge hc-cs-badge-neutral hc-cs-mono">-</span>
                                            <span id="hc-cs-detail-category" class="hc-cs-badge hc-cs-badge-neutral">-</span>
                                            <span id="hc-cs-detail-owner" class="hc-cs-badge hc-cs-badge-info hc-cs-hidden">-</span>
                                        </div>
                                        <h5 id="hc-cs-detail-subject" class="hc-cs-detail-subject">-</h5>
                                    </div>
                                    <span id="hc-cs-detail-status" class="hc-cs-badge hc-cs-badge-neutral">-</span>
                                </div>

                                <div class="hc-cs-detail-meta-grid">
                                    <div id="hc-cs-detail-student" class="hc-cs-student-meta"></div>
                                    <div id="hc-cs-detail-timestamps" class="hc-cs-student-meta hc-cs-timestamp-meta"></div>
                                </div>

                                <div id="hc-cs-status-note" class="hc-cs-status-note hc-cs-hidden" role="status"></div>

                                <div id="hc-cs-readonly-banner" class="hc-cs-readonly-banner hc-cs-hidden">
                                    Mode Pengawasan Hubin (Hanya Baca): tiket ini ditugaskan ke agen lain atau masih menunggu penugasan CS sehingga tidak dapat dibalas langsung dari akun Anda.
                                </div>

                                <div id="hc-cs-status-controls" class="hc-cs-status-controls"></div>

                                <div id="hc-cs-reopen-bar" class="hc-cs-reopen-bar hc-cs-hidden">
                                    <input
                                        type="text"
                                        id="hc-cs-reopen-reason"
                                        class="hc-cs-input"
                                        maxlength="500"
                                        placeholder="Alasan pembukaan kembali tiket (opsional)..."
                                    >
                                    <button type="button" id="hc-cs-reopen-btn" class="hc-cs-btn hc-cs-btn-primary hc-cs-btn-sm">
                                        Buka Kembali Tiket
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="hc-cs-chat-feedback" class="hc-cs-alert hc-cs-chat-feedback hc-cs-hidden" role="status" aria-live="polite"></div>

                        <div class="hc-cs-thread-stage">
                            <div id="hc-cs-thread" class="hc-cs-thread"></div>
                            <button type="button" id="hc-cs-new-msg-btn" class="hc-cs-new-msg-pill hc-cs-hidden" aria-label="Gulir ke pesan terbaru">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 5v14"/>
                                    <path d="m19 12-7 7-7-7"/>
                                </svg>
                                <span>Pesan terbaru</span>
                            </button>
                        </div>

                        <div id="hc-cs-composer" class="hc-cs-composer">
                            <div id="hc-cs-photo-preview-bar" class="hc-msg-photo-preview-bar hc-cs-hidden" aria-live="polite">
                                <img id="hc-cs-photo-preview-img" class="hc-msg-photo-preview-thumb" src="" alt="Preview foto sebelum dikirim">
                                <div class="hc-msg-photo-preview-info">
                                    <span id="hc-cs-photo-preview-name" class="hc-msg-photo-preview-name">-</span>
                                    <span id="hc-cs-photo-preview-meta" class="hc-msg-photo-preview-meta">-</span>
                                </div>
                                <button type="button" id="hc-cs-photo-clear-btn" class="hc-msg-photo-clear-btn" aria-label="Batalkan lampiran foto" title="Hapus foto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18"/>
                                        <path d="m6 6 12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <form id="hc-cs-reply-form" class="hc-cs-composer-form">
                                <input type="file" id="hc-cs-photo-input" accept="image/jpeg,image/png,image/webp" class="hc-cs-hidden" aria-label="Pilih foto JPEG, PNG, atau WebP">
                                <textarea
                                    id="hc-cs-reply-input"
                                    class="hc-cs-textarea hc-cs-composer-input"
                                    rows="2"
                                    maxlength="4000"
                                    placeholder="Tulis balasan untuk siswa melalui WebPKL..."
                                ></textarea>
                                <div class="hc-cs-composer-footer">
                                    <div class="hc-cs-composer-meta">
                                        <button type="button" id="hc-cs-photo-btn" class="hc-cs-btn hc-cs-btn-ghost hc-cs-btn-sm hc-cs-photo-attach-btn" aria-label="Lampirkan foto" title="Lampirkan foto (JPEG, PNG, WebP)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                                                <circle cx="9" cy="9" r="2"/>
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                            </svg>
                                            <span>Foto</span>
                                        </button>
                                        <span id="hc-cs-reply-charcount" class="hc-cs-char-count">0 / 4000</span>
                                    </div>
                                    <button type="submit" id="hc-cs-reply-submit" class="hc-cs-btn hc-cs-btn-primary hc-cs-btn-sm" aria-label="Kirim Balasan">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m22 2-7 20-4-9-9-4Z"/>
                                            <path d="M22 2 11 13"/>
                                        </svg>
                                        <span class="hc-cs-reply-submit-label">Kirim Balasan</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div id="hc-cs-closed-banner" class="hc-cs-composer hc-cs-hidden">
                            <div class="hc-cs-closed-banner">
                                Tiket ini berstatus <strong>Ditutup</strong> dan tidak dapat menerima pesan baru. Klik <strong>Buka Kembali Tiket</strong> di atas apabila perlu menindaklanjuti kembali.
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        @endif

        @if ($canManageAgents)
            {{-- Dialog Pengaturan Akses Help Center khusus Hubin (Tambahkan Akses Menu & Kelola Akses Diberikan) --}}
            <div id="hc-cs-settings-modal" class="hc-cs-modal-backdrop hc-cs-hidden" role="dialog" aria-modal="true" aria-labelledby="hc-cs-modal-title">
                <div class="hc-cs-modal-dialog">
                    <div class="hc-cs-modal-header">
                        <div>
                            <h5 id="hc-cs-modal-title" class="hc-cs-modal-title">Pengaturan Akses Help Center</h5>
                            <p class="hc-cs-modal-subtitle">
                                Berikan akses menu Panel CS ke akun WebPKL lain atau kelola agen yang telah terdaftar tanpa mengubah role aslinya.
                            </p>
                        </div>
                        <button type="button" id="hc-cs-modal-close" class="hc-cs-modal-close" aria-label="Tutup dialog pengaturan">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/>
                                <path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="hc-cs-modal-tabs" role="tablist" aria-label="Tab pengaturan akses CS">
                        <button type="button" id="hc-cs-modal-tab-add" class="hc-cs-scope-tab is-active" role="tab" aria-selected="true">
                            Tambahkan Akses Menu
                        </button>
                        <button type="button" id="hc-cs-modal-tab-list" class="hc-cs-scope-tab" role="tab" aria-selected="false">
                            <span>Daftar Akses Diberikan</span>
                            <span id="hc-cs-modal-agents-count" class="hc-cs-badge hc-cs-badge-neutral">0</span>
                        </button>
                    </div>

                    <div class="hc-cs-modal-body">
                        <div id="hc-cs-modal-feedback" class="hc-cs-alert hc-cs-hidden" role="status" aria-live="polite"></div>

                        {{-- Pane 1: Tambahkan Akses Menu (1. Role -> 2. Cari Nama/Email/NIP -> 3. Nama Tampilan & Simpan) --}}
                        <div id="hc-cs-modal-pane-add" class="hc-cs-modal-pane">
                            <div class="hc-cs-form-step">
                                <label for="hc-cs-grant-role" class="hc-cs-form-label">
                                    1. Pilih Role Pengguna WebPKL
                                </label>
                                <select id="hc-cs-grant-role" class="hc-cs-select">
                                    <option value="">-- Pilih role terdaftar --</option>
                                </select>
                                <div class="hc-cs-form-hint">
                                    Hanya role staf yang memenuhi syarat CS dari sistem yang dapat dipilih.
                                </div>
                            </div>

                            <div id="hc-cs-grant-step-search" class="hc-cs-form-step hc-cs-hidden">
                                <label for="hc-cs-grant-search" class="hc-cs-form-label">
                                    2. Cari Akun Pengguna (Nama, Email, atau NIP)
                                </label>
                                <input
                                    type="search"
                                    id="hc-cs-grant-search"
                                    class="hc-cs-input"
                                    maxlength="120"
                                    placeholder="Ketik nama pengguna, email, atau NIP..."
                                >
                                <div id="hc-cs-grant-candidates" class="hc-cs-candidate-list" aria-live="polite"></div>
                            </div>

                            <div id="hc-cs-grant-step-confirm" class="hc-cs-form-step hc-cs-hidden">
                                <div class="hc-cs-form-label">3. Tentukan Nama Tampilan CS</div>
                                <div id="hc-cs-grant-selected-card" class="hc-cs-selected-user-card"></div>

                                <div style="margin-top: 0.75rem;">
                                    <label for="hc-cs-grant-display-name" class="hc-cs-form-label" style="margin-bottom: 0.25rem;">
                                        Nama Tampilan CS
                                    </label>
                                    <input
                                        type="text"
                                        id="hc-cs-grant-display-name"
                                        class="hc-cs-input"
                                        minlength="2"
                                        maxlength="120"
                                        placeholder="Nama yang terlihat oleh siswa dan notifikasi Telegram..."
                                        required
                                    >
                                    <div class="hc-cs-form-hint">
                                        Nama ini muncul di chat siswa serta notifikasi bot @tatariksakone_bot. Role asli akun tetap dipertahankan.
                                    </div>
                                </div>

                                <div class="hc-cs-modal-actions">
                                    <button type="button" id="hc-cs-grant-reset" class="hc-cs-btn hc-cs-btn-sm">
                                        Pilih Akun Lain
                                    </button>
                                    <button type="button" id="hc-cs-grant-submit" class="hc-cs-btn hc-cs-btn-primary hc-cs-btn-sm">
                                        Berikan Akses Menu
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Pane 2: Daftar Akses Diberikan (Edit Nama, Aktif/Nonaktif, Status Telegram, Putus Telegram) --}}
                        <div id="hc-cs-modal-pane-list" class="hc-cs-modal-pane hc-cs-hidden">
                            <div id="hc-cs-agents-summary" class="hc-cs-agents-summary"></div>
                            <div id="hc-cs-granted-agents-list" class="hc-cs-granted-list" aria-live="polite"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($isRegisteredCs || $canManageAgents)
            @php
                $hcCsBootstrap = [
                    'isRegisteredCs' => (bool) ($isRegisteredCs && $csAgent),
                    'canManageAgents' => $canManageAgents,
                    'canMonitorTickets' => $canMonitorTickets,
                    'endpoints' => $panelEndpoints,
                    'telegram' => $telegramState,
                ];
            @endphp
            <script type="application/json" id="hc-cs-bootstrap">@json($hcCsBootstrap)</script>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if ($isRegisteredCs || $canManageAgents)
<script src="{{ asset('js/help-center-link-renderer.js') }}?v={{ filemtime(public_path('js/help-center-link-renderer.js')) }}"></script>
<script src="{{ asset('js/help-center-media.js') }}?v={{ filemtime(public_path('js/help-center-media.js')) }}"></script>
<script src="{{ asset('js/help-center-cs.js') }}?v={{ filemtime(public_path('js/help-center-cs.js')) }}"></script>
@endif
@endpush
