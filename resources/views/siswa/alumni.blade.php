<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Alumni - WebPKL</title>
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --text: #0f172a;
            --muted: #64748b;
            --accent: #1d4ed8;
            --accent-soft: #eff6ff;
            --accent-border: #bfdbfe;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .alumni-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }

        .alumni-card {
            width: 100%;
            max-width: 480px;
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 12px 32px rgba(15, 23, 42, 0.05);
            padding: 36px 32px 30px;
            text-align: center;
        }

        .alumni-illustration {
            width: 148px;
            height: 148px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alumni-illustration img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            mix-blend-mode: multiply;
        }

        .alumni-eyebrow {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 999px;
            border: 1px solid var(--accent-border);
            background-color: var(--accent-soft);
            color: var(--accent);
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .alumni-title {
            margin: 0 0 10px;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.3;
            color: var(--text);
        }

        .alumni-desc {
            margin: 0 0 22px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--muted);
        }

        .alumni-meta {
            background-color: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 4px 16px;
            margin-bottom: 20px;
            text-align: left;
        }

        .alumni-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
        }

        .alumni-meta-row:last-child {
            border-bottom: none;
        }

        .alumni-meta-label {
            color: var(--muted);
            font-weight: 500;
        }

        .alumni-meta-value {
            color: var(--text);
            font-weight: 600;
            text-align: right;
        }

        .alumni-pill-alumni {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 999px;
            background-color: var(--accent-soft);
            border: 1px solid var(--accent-border);
            color: var(--accent);
            font-size: 12px;
            font-weight: 600;
        }

        .alumni-pill-blocked {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 999px;
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            font-size: 12px;
            font-weight: 600;
        }

        .alumni-thanks {
            margin: 0 0 24px;
            font-size: 13px;
            line-height: 1.55;
            color: var(--muted);
        }

        .alumni-btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 44px;
            border-radius: 9px;
            border: 1px solid var(--text);
            background-color: var(--text);
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.15s ease;
        }

        .alumni-btn-logout:hover {
            opacity: 0.9;
            color: #ffffff;
        }

        .alumni-footer-brand {
            margin-top: 20px;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 480px) {
            .alumni-card {
                padding: 28px 20px 24px;
            }

            .alumni-illustration {
                width: 124px;
                height: 124px;
            }

            .alumni-title {
                font-size: 19px;
            }
        }
    </style>
</head>
<body>
    <main class="alumni-shell">
        <section class="alumni-card" aria-labelledby="alumni-heading">
            <div class="alumni-illustration">
                <img src="{{ asset('images/alumni-graduation-3d.jpg') }}"
                     alt="Ilustrasi kelulusan alumni"
                     width="148"
                     height="148">
            </div>

            <span class="alumni-eyebrow">WEBPKL</span>

            <h1 id="alumni-heading" class="alumni-title">Selamat, Anda Telah Menjadi Alumni!</h1>

            <p class="alumni-desc">
                Status akun Anda saat ini adalah Alumni. Masa akses Anda sebagai siswa pada platform WEBPKL telah berakhir.
            </p>

            <div class="alumni-meta" role="list" aria-label="Ringkasan status akun">
                <div class="alumni-meta-row" role="listitem">
                    <span class="alumni-meta-label">Nama</span>
                    <span class="alumni-meta-value">{{ $user->name }}</span>
                </div>
                <div class="alumni-meta-row" role="listitem">
                    <span class="alumni-meta-label">Status Akun</span>
                    <span class="alumni-meta-value">
                        <span class="alumni-pill-alumni">Alumni</span>
                    </span>
                </div>
                <div class="alumni-meta-row" role="listitem">
                    <span class="alumni-meta-label">Akses</span>
                    <span class="alumni-meta-value">
                        <span class="alumni-pill-blocked">Tidak tersedia</span>
                    </span>
                </div>
                @if (!empty($user->tahun_lulus))
                    <div class="alumni-meta-row" role="listitem">
                        <span class="alumni-meta-label">Tahun Lulus</span>
                        <span class="alumni-meta-value">{{ $user->tahun_lulus }}</span>
                    </div>
                @endif
            </div>

            <p class="alumni-thanks">
                Terima kasih telah menggunakan WEBPKL selama masa Praktik Kerja Lapangan. Semoga ilmu dan pengalaman yang diperoleh bermanfaat untuk langkah berikutnya.
            </p>

            <a href="{{ route('logout') }}" class="alumni-btn-logout">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Keluar dari Akun</span>
            </a>

            <div class="alumni-footer-brand">SMKN 1 Kawali &middot; WEBPKL</div>
        </section>
    </main>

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
</body>
</html>
