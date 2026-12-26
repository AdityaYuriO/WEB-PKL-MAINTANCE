<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | Tata Riksa K-ONE</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy:        #0f172a;
            --navy2:       #1e293b;
            --accent:      #3b82f6;
            --accent-dark: #2563eb;
            --border:      #e2e8f0;
            --text:        #0f172a;
            --text-muted:  #64748b;
            --bg:          #f1f5f9;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Subtle dot grid pattern */
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* ---- Loader ---- */
        #loader-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.55);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        #loader-overlay .spinner-border { width: 3rem; height: 3rem; }
        #loader-overlay p { color: #f1f5f9; margin-top: 14px; font-weight: 600; font-size: 14px; }

        /* ---- Main card ---- */
        .login-card {
            display: flex;
            width: 900px;
            max-width: 95vw;
            min-height: 520px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15,23,42,0.15), 0 6px 20px rgba(15,23,42,0.08);
        }

        /* ---- Left panel (dark navy) ---- */
        .login-left {
            flex: 1;
            background-color: var(--navy);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative corner circles (no gradient – solid subtle) */
        .login-left::before {
            content: '';
            position: absolute;
            top: -50px; right: -50px;
            width: 160px; height: 160px;
            background: rgba(59,130,246,0.12);
            border-radius: 50%;
        }
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -50px; left: -50px;
            width: 160px; height: 160px;
            background: rgba(59,130,246,0.08);
            border-radius: 50%;
        }

        .login-left .brand-icon {
            width: 64px; height: 64px;
            background: rgba(59,130,246,0.15);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 24px;
            border: 1px solid rgba(59,130,246,0.25);
        }
        .login-left .brand-icon i { font-size: 28px; color: var(--accent); }

        .login-left .school-img {
            width: 100%;
            max-width: 300px;
            border-radius: 12px;
            border: 3px solid rgba(255,255,255,0.08);
            margin-bottom: 28px;
            transition: transform 0.3s ease;
        }
        .login-left .school-img:hover { transform: scale(1.02); }

        .login-left h2 {
            color: #f1f5f9;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 10px;
            text-align: center;
        }
        .login-left p {
            color: #94a3b8;
            font-size: 13px;
            text-align: center;
            max-width: 240px;
            line-height: 1.7;
        }

        /* ---- Right panel (white form) ---- */
        .login-right {
            flex: 1;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 40px;
        }

        .login-right .login-header {
            margin-bottom: 32px;
        }

        .login-right .login-header-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .login-right .login-header .icon-wrap {
            width: 44px; height: 44px;
            flex-shrink: 0;
            background: #eff6ff;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
        }
        .login-right .login-header .icon-wrap i {
            font-size: 20px;
            color: var(--accent);
        }

        .login-right .login-header h1 {
            font-size: 24px;
            font-weight: 800;
            line-height: 1.2;
            color: var(--text);
            margin: 0;
        }
        .login-right .login-header p {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0;
        }

        /* Input group with icon */
        .input-icon-wrap {
            position: relative;
            margin-bottom: 16px;
        }
        .input-icon-wrap .icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
        }
        .input-icon-wrap input {
            width: 100%;
            padding: 13px 16px 13px 42px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #f8fafc;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .input-icon-wrap input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
            background: #fff;
        }
        .input-icon-wrap input::placeholder { color: #94a3b8; }

        /* Alert */
        .alert-custom {
            background: #fef2f2;
            border-left: 3px solid #ef4444;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #b91c1c;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .alert-custom ul { margin: 0; padding-left: 16px; }
        .alert-encryption {
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            padding: 14px 16px;
        }
        .alert-encryption-icon {
            font-size: 17px;
            margin-top: 2px;
            flex-shrink: 0;
            color: #dc2626;
        }
        .alert-encryption-body {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
        }
        .alert-encryption-msg {
            margin: 0;
            line-height: 1.55;
            font-weight: 500;
            color: #991b1b;
        }
        .btn-help-recovery {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            background-color: #dc2626;
            border: 1px solid #b91c1c;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-help-recovery:hover,
        .btn-help-recovery:focus-visible {
            background-color: #b91c1c;
            border-color: #991b1b;
            color: #ffffff;
            text-decoration: none;
        }

        /* Form & Input Group */
        .form-group {
            margin-bottom: 18px;
        }
        .form-group.last-field {
            margin-bottom: 24px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .input-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon-wrap .icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
            transition: color 0.2s ease;
        }
        .input-icon-wrap input {
            width: 100%;
            height: 44px;
            padding: 0 40px 0 40px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background-color: #f8fafc;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            outline: none;
        }
        .input-icon-wrap input::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }
        .input-icon-wrap input:hover {
            border-color: #cbd5e1;
        }
        .input-icon-wrap input:focus {
            border-color: var(--accent);
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        /* Ubah warna ikon saat input difokuskan */
        .input-icon-wrap:focus-within .icon {
            color: var(--accent);
        }

        /* Tombol Show/Hide Password */
        .btn-toggle-pass {
            position: absolute;
            right: 12px;
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: color 0.2s ease;
        }
        .btn-toggle-pass:hover {
            color: var(--text);
        }

        /* Buttons & Actions */
        .action-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 8px;
        }

        /* Sejajarkan tombol Masuk & Masuk dengan Biometrik hanya saat passkey sudah terdaftar */
        .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) {
            flex-direction: row;
            flex-wrap: wrap;
            align-items: stretch;
            gap: 10px;
        }
        .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) .btn-login {
            width: auto;
            flex: 0.9 1 auto;
            min-width: max-content;
            height: 46px;
            padding: 0 18px;
            border-radius: 9999px;
            font-size: 13.5px;
            line-height: 1;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }
        .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) #btn-login-biometric {
            width: auto;
            flex: 1.5 1 auto;
            min-width: max-content;
            height: 46px;
            padding: 0 16px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }
        .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) #btn-login-biometric i {
            font-size: 15px;
            flex-shrink: 0;
        }

        .btn-login {
            width: 100%;
            height: 46px;
            padding: 0 20px;
            background-color: var(--accent);
            border: 1px solid var(--accent);
            border-radius: 10px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.2px;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.1s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-login:hover {
            background-color: var(--accent-dark);
            border-color: var(--accent-dark);
        }
        .btn-login:active {
            transform: scale(0.99);
        }
        .btn-login:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .btn-back {
            width: 100%;
            height: 42px;
            padding: 0 16px;
            background-color: transparent;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-muted);
            font-size: 13.5px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-back:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: var(--text);
        }
        .btn-back i {
            font-size: 12px;
            transition: transform 0.2s ease;
        }
        .btn-back:hover i {
            transform: translateX(-3px);
        }

        .login-remember-hint {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 6px;
            font-size: 12px;
            line-height: 1.4;
            color: var(--text-muted);
        }
        .login-remember-hint.is-visible {
            display: flex;
        }
        .login-forget-btn {
            border: none;
            background: transparent;
            padding: 0;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 500;
            color: var(--accent-dark);
            cursor: pointer;
            text-decoration: none;
            flex-shrink: 0;
        }
        .login-forget-btn:hover,
        .login-forget-btn:focus-visible {
            text-decoration: underline;
            outline: none;
        }

        .login-forgot-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px 12px;
            margin: -8px 0 16px;
        }

        .login-remember-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            cursor: pointer;
            user-select: none;
        }
        .login-remember-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--accent-dark);
            cursor: pointer;
        }

        .login-forgot-link {
            font-size: 13px;
            font-weight: 500;
            color: var(--primary, #2563eb);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .login-forgot-link:hover {
            text-decoration: underline;
        }

        /* Help Text */
        .login-help-text {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }
        .login-help-text a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .login-help-text a:hover {
            color: var(--accent-dark);
            text-decoration: underline;
        }

        .login-top-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background-color: #ffffff;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 18px;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .login-top-back:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: var(--text);
        }

        .btn-biometric {
            width: 100%;
            height: 42px;
            padding: 0 16px;
            background-color: #ffffff;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: 13.5px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-biometric:hover:not(:disabled) {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: var(--text);
        }
        .btn-biometric:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
        .btn-biometric i {
            color: var(--accent-dark);
            font-size: 14px;
        }
        .biometric-hint {
            margin: 2px 0 0;
            text-align: center;
            font-size: 11.5px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        /* ---- Biometric Intro Coachmark ---- */
        .bio-intro-coach {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1040;
            width: 268px;
            max-width: calc(100vw - 24px);
            background-color: var(--navy);
            color: #f8fafc;
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.22), 0 4px 10px rgba(15, 23, 42, 0.12);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(6px) scale(0.98);
            transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.22s cubic-bezier(0.16, 1, 0.3, 1),
                        visibility 0.22s ease;
            --arrow-x: 50%;
            --arrow-y: 50%;
        }

        .bio-intro-coach.is-visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0) scale(1);
        }

        .bio-intro-coach.is-closing {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(4px) scale(0.98);
            transition-duration: 0.16s;
        }

        .bio-intro-coach::before {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: var(--navy);
            border: 1px solid rgba(148, 163, 184, 0.22);
            transform: rotate(45deg);
            pointer-events: none;
        }

        .bio-intro-coach[data-placement="bottom"]::before {
            top: -6px;
            left: calc(var(--arrow-x) - 5px);
            border-right: none;
            border-bottom: none;
        }

        .bio-intro-coach[data-placement="right"]::before {
            left: -6px;
            top: calc(var(--arrow-y) - 5px);
            border-top: none;
            border-right: none;
        }

        .bio-intro-coach[data-placement="left"]::before {
            right: -6px;
            top: calc(var(--arrow-y) - 5px);
            border-bottom: none;
            border-left: none;
        }

        .bio-intro-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .bio-intro-icon {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            border-radius: 8px;
            background-color: rgba(59, 130, 246, 0.18);
            color: #60a5fa;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }

        .bio-intro-content {
            flex: 1;
            min-width: 0;
        }

        .bio-intro-title {
            margin: 0 0 2px;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.35;
            color: #f8fafc;
        }

        .bio-intro-desc {
            margin: 0;
            font-size: 11.75px;
            line-height: 1.48;
            color: #cbd5e1;
        }

        .bio-intro-close {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            margin: -3px -4px 0 0;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            line-height: 1;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .bio-intro-close:hover,
        .bio-intro-close:focus-visible {
            background-color: rgba(148, 163, 184, 0.18);
            color: #f8fafc;
            outline: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { padding: 36px 24px; }
            .login-card { border-radius: 16px; }
            .bio-intro-coach {
                width: 280px;
            }
        }

        @media (max-width: 480px) {
            .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) {
                gap: 8px;
            }
            .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) .btn-login {
                flex: 1 1 auto;
                padding: 0 14px;
                font-size: 12.5px;
                gap: 6px;
            }
            .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) #btn-login-biometric {
                flex: 1.4 1 auto;
                padding: 0 12px;
                font-size: 12px;
                gap: 6px;
            }
            .action-group:has(> #btn-login-biometric:not([style*="display:none"]):not([style*="display: none"])) #btn-login-biometric i {
                font-size: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bio-intro-coach,
            .bio-intro-coach.is-visible,
            .bio-intro-coach.is-closing {
                transition: none;
                transform: none;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/help-center-fab.css') }}?v={{ filemtime(public_path('css/help-center-fab.css')) }}">
</head>

<body>

    <!-- Loader -->
    <div id="loader-overlay">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p id="loader-text">Sedang masuk...</p>
    </div>

    <!-- Login Card -->
    <div class="login-card">

        <!-- Left Panel -->
        <div class="login-left">
            <div class="brand-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <img src="{{ asset('images/smk1.JPG') }}" alt="SMKN 1 Kawali" class="school-img">
            <h2>Tata Riksa K-ONE</h2>
            <p>Platform PKL terintegrasi untuk siswa, guru, dan mitra industri.</p>
        </div>

        <!-- Right Panel -->
        <div class="login-right">
            <a href="/" class="login-top-back" aria-label="Kembali ke Beranda" title="Kembali ke Beranda">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
            </a>

            <div class="login-header">
                <div class="login-header-title">
                    <div class="icon-wrap">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <h1>Selamat Datang</h1>
                </div>
                <p>Masuk ke akun Anda untuk lanjut.</p>
            </div>

            @if (session('session_expired_alert'))
                <div class="alert-custom" id="session-expired-alert" role="alert">
                    <i class="fas fa-exclamation-triangle" style="font-size:16px;margin-top:2px;"></i>
                    <div>{{ session('session_expired_alert') }}</div>
                </div>
            @endif

            @if (session('success_alert'))
                <div class="alert-custom" id="login-success-alert" role="status" style="background:#f0fdf4;border-color:#bbf7d0;color:#166534;">
                    <i class="fas fa-check-circle" style="font-size:16px;margin-top:2px;color:#16a34a;"></i>
                    <div>{{ session('success_alert') }}</div>
                </div>
            @endif

            @if (session('warning_alert'))
                <div class="alert-custom" id="login-warning-alert" role="alert" style="background:#fffbeb;border-color:#fde68a;color:#92400e;">
                    <i class="fas fa-fingerprint" style="font-size:16px;margin-top:2px;color:#d97706;" aria-hidden="true"></i>
                    <div>{{ session('warning_alert') }}</div>
                </div>
            @endif

            <div class="alert-custom" id="biometric-error-alert" role="alert" style="display:none;">
                <i class="fas fa-exclamation-circle" style="font-size:16px;margin-top:1px;" aria-hidden="true"></i>
                <div id="biometric-error-text"></div>
            </div>

            <div class="alert-custom" id="biometric-status-alert" role="status" style="display:none;background:#eff6ff;border-color:#bfdbfe;color:#1e40af;">
                <i class="fas fa-fingerprint" style="font-size:16px;margin-top:2px;color:#2563eb;" aria-hidden="true"></i>
                <div id="biometric-status-text"></div>
            </div>

            <div class="alert-custom" id="biometric-success-alert" role="status" style="display:none;background:#f0fdf4;border-color:#bbf7d0;color:#166534;">
                <i class="fas fa-check-circle" style="font-size:16px;margin-top:2px;color:#16a34a;" aria-hidden="true"></i>
                <div id="biometric-success-text"></div>
            </div>

            <div id="biometric-continue-wrap" style="display:none;margin-bottom:14px;">
                <a id="biometric-continue-link" href="/" class="btn-biometric">
                    <span>Lanjut ke Dashboard</span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            @if ($errors->has('auth_encryption'))
                <div class="alert-custom alert-encryption" id="encryption-error-alert" role="alert">
                    <i class="fas fa-shield-alt alert-encryption-icon" aria-hidden="true"></i>
                    <div class="alert-encryption-body">
                        <p class="alert-encryption-msg">{{ $errors->first('auth_encryption') }}</p>
                        <a href="{{ route('public.help-center.index', ['from' => 'login']) }}"
                            class="btn-help-recovery"
                            id="encryption-help-center-btn">
                            <i class="fas fa-headset" aria-hidden="true"></i>
                            <span>Hubungi Pusat Bantuan</span>
                        </a>
                    </div>
                </div>
            @endif

            @php
                $standardErrors = collect($errors->getMessages())
                    ->except(['auth_encryption'])
                    ->flatten()
                    ->all();
            @endphp

            @if (!empty($standardErrors))
                <div class="alert-custom" role="alert">
                    <i class="fas fa-exclamation-circle" style="font-size:16px;margin-top:1px;"></i>
                    <ul>
                        @foreach ($standardErrors as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="login-form" action="" method="POST">
                @csrf
                <input type="hidden" name="is_pwa_standalone" id="is-pwa-standalone" value="0">
                <input type="hidden" name="pwa_device_key" id="pwa-device-key" value="">

                <div class="form-group">
                    <div class="input-icon-wrap">
                        <i class="fas fa-id-card icon"></i>
                        <input id="nip" type="text" value="{{ old('nip') }}" name="nip"
                            placeholder="Masukkan NIS / NIP / Email" autocomplete="username" required>
                    </div>
                    <div id="remembered-nip-bar" class="login-remember-hint" aria-live="polite">
                        <span id="remembered-nip-text">NIS/NIP tersimpan di perangkat ini</span>
                        <button type="button" id="btn-forget-nip" class="login-forget-btn">Gunakan akun lain</button>
                    </div>
                </div>

                <div class="form-group last-field">
                    <div class="input-icon-wrap">
                        <i class="fas fa-lock icon"></i>
                        <input id="password" type="password" name="password"
                            placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        <button type="button" class="btn-toggle-pass" id="toggle-password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="login-forgot-row">
                    <label class="login-remember-label" for="remember-nip-toggle">
                        <input type="checkbox" id="remember-nip-toggle" checked>
                        <span>Ingat NIS/NIP</span>
                    </label>
                    <a href="{{ route('password.forgot.form') }}" class="login-forgot-link">Lupa Password?</a>
                </div>

                <div class="action-group">
                    <button id="login-btn" class="btn-login" type="submit">
                        <span>Masuk</span>
                    </button>

                    <button type="button" id="btn-login-biometric" class="btn-biometric" style="display:none;">
                        <i class="fas fa-fingerprint" aria-hidden="true"></i>
                        <span>Masuk dengan Biometrik</span>
                    </button>

                    <a href="{{ route('webauthn.activate.intent') }}" id="btn-activate-biometric" class="btn-biometric" style="display:none;">
                        <i class="fas fa-fingerprint" aria-hidden="true"></i>
                        <span>Aktifkan login biometric</span>
                    </a>
                </div>

                <div class="login-help-text">
                    Ada masalah saat login? klik <a href="{{ route('public.help-center.index', ['from' => 'login']) }}">Pusat Bantuan</a>
                </div>
            </form>
        </div>

    </div>

    <script src="{{ asset('js/webauthn-auto-enroll.js') }}?v={{ filemtime(public_path('js/webauthn-auto-enroll.js')) }}"></script>
    <script>
        const form = document.getElementById('login-form');
        const loader = document.getElementById('loader-overlay');
        const loaderText = document.getElementById('loader-text');
        const loginBtn = document.getElementById('login-btn');
        const originalLoginBtnHtml = loginBtn.innerHTML;
        const pwaFlagInput = document.getElementById('is-pwa-standalone');
        const pwaDeviceKeyInput = document.getElementById('pwa-device-key');
        const biometricIntentActive = @json((bool) ($biometricIntentActive ?? false));

        // Remember NIS/NIP (khusus identifier di localStorage perangkat ini; password & token tidak pernah disimpan)
        const REMEMBER_NIP_KEY = 'webpkl_remembered_nip';
        const PENDING_NIP_KEY = 'webpkl_pending_login_nip';
        const PENDING_FORGET_KEY = 'webpkl_pending_login_forget';
        const nipInput = document.getElementById('nip');
        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('toggle-password');
        const rememberNipToggle = document.getElementById('remember-nip-toggle');

        if (togglePasswordBtn && passwordInput && !togglePasswordBtn.dataset.bound) {
            togglePasswordBtn.dataset.bound = '1';
            togglePasswordBtn.addEventListener('click', function (event) {
                event.preventDefault();
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';

                const iconEl = togglePasswordBtn.querySelector('i');
                if (iconEl) {
                    iconEl.classList.toggle('fa-eye', !isHidden);
                    iconEl.classList.toggle('fa-eye-slash', isHidden);
                }

                togglePasswordBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                togglePasswordBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        }
        const rememberedBar = document.getElementById('remembered-nip-bar');
        const rememberedText = document.getElementById('remembered-nip-text');
        const forgetNipBtn = document.getElementById('btn-forget-nip');

        function readRememberedNip() {
            try {
                const value = String(window.localStorage.getItem(REMEMBER_NIP_KEY) || '').trim();
                return value.length > 0 && value.length <= 255 ? value : '';
            } catch (e) {
                return '';
            }
        }

        function writeRememberedNip(value) {
            const clean = String(value || '').trim().slice(0, 255);
            try {
                if (clean) {
                    window.localStorage.setItem(REMEMBER_NIP_KEY, clean);
                } else {
                    window.localStorage.removeItem(REMEMBER_NIP_KEY);
                }
            } catch (e) {}
        }

        function clearPendingRememberState() {
            try {
                window.sessionStorage.removeItem(PENDING_NIP_KEY);
                window.sessionStorage.removeItem(PENDING_FORGET_KEY);
            } catch (e) {}
        }

        function stagePendingRememberState() {
            clearPendingRememberState();
            const cleanNip = nipInput ? String(nipInput.value || '').trim().slice(0, 255) : '';
            const shouldRemember = Boolean(rememberNipToggle && rememberNipToggle.checked);
            try {
                if (shouldRemember && cleanNip) {
                    window.sessionStorage.setItem(PENDING_NIP_KEY, cleanNip);
                } else if (!shouldRemember) {
                    window.sessionStorage.setItem(PENDING_FORGET_KEY, '1');
                }
            } catch (e) {}
        }

        function commitPendingRememberState() {
            try {
                const pendingNip = String(window.sessionStorage.getItem(PENDING_NIP_KEY) || '').trim();
                const shouldForget = window.sessionStorage.getItem(PENDING_FORGET_KEY) === '1';
                if (pendingNip && pendingNip.length <= 255) {
                    writeRememberedNip(pendingNip);
                } else if (shouldForget) {
                    writeRememberedNip('');
                }
            } catch (e) {}
            clearPendingRememberState();
        }

        function syncRememberedUi(savedNip) {
            if (!rememberedBar || !forgetNipBtn) return;
            if (savedNip) {
                const current = nipInput ? String(nipInput.value || '').trim() : '';
                if (rememberedText) {
                    rememberedText.textContent = current === savedNip
                        ? 'NIS/NIP tersimpan di perangkat ini'
                        : 'Akun tersimpan tersedia';
                }
                forgetNipBtn.textContent = current === savedNip ? 'Gunakan akun lain' : 'Lupakan akun ini';
                rememberedBar.classList.add('is-visible');
            } else {
                rememberedBar.classList.remove('is-visible');
            }
        }

        // Bersihkan state sementara bila kembali ke /login (login gagal atau 2FA dibatalkan)
        clearPendingRememberState();

        const initialRememberedNip = readRememberedNip();
        if (nipInput && !String(nipInput.value || '').trim() && initialRememberedNip) {
            nipInput.value = initialRememberedNip;
            if (passwordInput && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
                passwordInput.focus();
            }
        }
        syncRememberedUi(initialRememberedNip);

        if (nipInput) {
            nipInput.addEventListener('input', function () {
                syncRememberedUi(readRememberedNip());
            });
        }

        if (forgetNipBtn) {
            forgetNipBtn.addEventListener('click', function () {
                writeRememberedNip('');
                clearPendingRememberState();
                if (nipInput) {
                    nipInput.value = '';
                    nipInput.focus();
                }
                syncRememberedUi('');
            });
        }

        function detectPwaStandalone() {
            let standalone = false;
            try {
                if (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) {
                    standalone = true;
                }
            } catch (e) {}
            if (window.navigator && window.navigator.standalone === true) {
                standalone = true;
            }
            return standalone;
        }

        function getOrCreatePwaDeviceKey() {
            const storageKey = 'webpkl_pwa_device_key';
            try {
                let existing = window.localStorage.getItem(storageKey);
                if (existing && /^[A-Za-z0-9\-_]{16,80}$/.test(existing)) {
                    return existing;
                }

                let generated = '';
                if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                    generated = window.crypto.randomUUID();
                } else if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
                    const bytes = new Uint8Array(16);
                    window.crypto.getRandomValues(bytes);
                    generated = Array.from(bytes).map(b => b.toString(16).padStart(2, '0')).join('');
                }

                if (generated) {
                    window.localStorage.setItem(storageKey, generated);
                    return generated;
                }
            } catch (e) {}

            return '';
        }

        function syncPwaFields() {
            const isStandalone = detectPwaStandalone();
            if (pwaFlagInput) {
                pwaFlagInput.value = isStandalone ? '1' : '0';
            }
            if (pwaDeviceKeyInput) {
                pwaDeviceKeyInput.value = isStandalone ? getOrCreatePwaDeviceKey() : '';
            }
        }

        syncPwaFields();

        let biometricIntentConsumed = false;

        form.addEventListener('submit', async function (event) {
            syncPwaFields();
            stagePendingRememberState();

            // Hanya jalankan alur otomatis di halaman login jika berasal dari tombol "Aktifkan login sidik jari"
            if (!biometricIntentActive || biometricIntentConsumed) {
                loader.style.display = 'flex';
                loginBtn.disabled = true;
                loginBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Memproses...';
                return;
            }

            event.preventDefault();

            const bioErrBox = document.getElementById('biometric-error-alert');
            const bioErrText = document.getElementById('biometric-error-text');
            const bioStatusBox = document.getElementById('biometric-status-alert');
            const bioStatusText = document.getElementById('biometric-status-text');
            const bioSuccessBox = document.getElementById('biometric-success-alert');
            const bioSuccessText = document.getElementById('biometric-success-text');
            const continueWrap = document.getElementById('biometric-continue-wrap');
            const continueLink = document.getElementById('biometric-continue-link');
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

            if (bioErrBox) bioErrBox.style.display = 'none';
            if (bioSuccessBox) bioSuccessBox.style.display = 'none';
            if (bioStatusBox) bioStatusBox.style.display = 'none';

            loader.style.display = 'flex';
            if (loaderText) loaderText.textContent = 'Sedang masuk...';
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Memproses...';

            try {
                const formData = new FormData(form);
                const loginRes = await fetch(form.getAttribute('action') || window.location.href, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: formData
                });

                const loginJson = await loginRes.json();

                if (!loginRes.ok || (!loginJson.ok && !loginJson.two_factor_required)) {
                    clearPendingRememberState();
                    loader.style.display = 'none';
                    loginBtn.disabled = false;
                    loginBtn.innerHTML = originalLoginBtnHtml;

                    if (loginJson && loginJson.errors && loginJson.errors.auth_encryption) {
                        const encMsg = Array.isArray(loginJson.errors.auth_encryption)
                            ? loginJson.errors.auth_encryption[0]
                            : loginJson.message;
                        if (bioErrBox && bioErrText) {
                            bioErrText.textContent = encMsg;
                            bioErrBox.style.display = 'flex';
                        }
                        return;
                    }

                    const errMsg = (loginJson && loginJson.message)
                        || 'Username dan Password yang dimasukkan tidak sesuai';
                    if (bioErrBox && bioErrText) {
                        bioErrText.textContent = errMsg;
                        bioErrBox.style.display = 'flex';
                    }
                    return;
                }

                // Jika 2FA diperlukan, lanjutkan tantangan 2FA; intent aktivasi diteruskan setelah 2FA valid
                if (loginJson.two_factor_required && loginJson.redirect) {
                    window.location.href = loginJson.redirect;
                    return;
                }

                // Login normal (mis. akun alumni yang tidak boleh mendaftar biometrik)
                if (!loginJson.biometric_enroll) {
                    commitPendingRememberState();
                    window.location.href = loginJson.redirect || '/';
                    return;
                }

                // Langsung jalankan registrasi WebAuthn otomatis di halaman ini tanpa redirect ke halaman lain
                commitPendingRememberState();
                biometricIntentConsumed = true;
                loader.style.display = 'none';
                form.style.display = 'none';

                const warningBanner = document.getElementById('login-warning-alert');
                if (warningBanner) warningBanner.style.display = 'none';

                if (continueLink) continueLink.href = loginJson.redirect || '/';

                const ok = await window.WebAuthnAutoEnroll.run({
                    csrfToken: loginJson.csrf_token || csrfToken,
                    optionsUrl: loginJson.options_url,
                    registerUrl: loginJson.register_url,
                    diagnosticUrl: loginJson.diagnostic_url,
                    flow: 'auto_enroll',
                    showHelpDialog: true,
                    onStatus: function (msg) {
                        if (bioErrBox) bioErrBox.style.display = 'none';
                        if (bioStatusBox && bioStatusText) {
                            bioStatusText.textContent = msg;
                            bioStatusBox.style.display = 'flex';
                        }
                    },
                    onSuccess: function (msg) {
                        if (bioErrBox) bioErrBox.style.display = 'none';
                        if (bioStatusBox) bioStatusBox.style.display = 'none';
                        if (bioSuccessBox && bioSuccessText) {
                            bioSuccessText.textContent = msg || 'Login biometrik berhasil diaktifkan.';
                            bioSuccessBox.style.display = 'flex';
                        }
                        if (continueWrap) continueWrap.style.display = 'block';
                        setTimeout(function () {
                            window.location.href = loginJson.redirect || '/';
                        }, 1500);
                    },
                    onError: function (msg) {
                        if (bioStatusBox) bioStatusBox.style.display = 'none';
                        if (bioErrBox && bioErrText) {
                            bioErrText.textContent = msg;
                            bioErrBox.style.display = 'flex';
                        }
                        if (continueWrap) continueWrap.style.display = 'block';
                    }
                });

                if (ok && continueWrap) {
                    continueWrap.style.display = 'block';
                }
            } catch (err) {
                clearPendingRememberState();
                loader.style.display = 'none';
                loginBtn.disabled = false;
                loginBtn.innerHTML = originalLoginBtnHtml;
                if (bioErrBox && bioErrText) {
                    bioErrText.textContent = 'Terjadi kendala koneksi saat memproses login. Silakan coba lagi.';
                    bioErrBox.style.display = 'flex';
                }
            }
        });

        // WebAuthn / Passkeys Biometrik (hanya aktif jika browser & authenticator platform benar-benar tersedia)
        (function () {
            const activateBtn = document.getElementById('btn-activate-biometric');
            const loginBioBtn = document.getElementById('btn-login-biometric');
            const hintEl = document.getElementById('biometric-capability-hint');
            const errBox = document.getElementById('biometric-error-alert');
            const errText = document.getElementById('biometric-error-text');
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';
            const storageKey = 'webpkl_passkey_ids';

            function showBioError(msg) {
                if (!errBox || !errText) return;
                errText.textContent = msg;
                errBox.style.display = 'flex';
            }

            function clearBioError() {
                if (errBox) errBox.style.display = 'none';
            }

            function readStoredPasskeyIds() {
                try {
                    const parsed = JSON.parse(window.localStorage.getItem(storageKey) || '[]');
                    if (Array.isArray(parsed)) {
                        return parsed.filter(id => typeof id === 'string' && id.length > 0 && id.length <= 512);
                    }
                } catch (e) {}
                return [];
            }

            function saveStoredPasskeyIds(ids) {
                try {
                    window.localStorage.setItem(storageKey, JSON.stringify(Array.from(new Set(ids))));
                } catch (e) {}
            }

            function base64UrlToBytes(b64url) {
                const padded = b64url.replace(/-/g, '+').replace(/_/g, '/');
                const padLen = (4 - (padded.length % 4)) % 4;
                const raw = atob(padded + '='.repeat(padLen));
                const bytes = new Uint8Array(raw.length);
                for (let i = 0; i < raw.length; i++) {
                    bytes[i] = raw.charCodeAt(i);
                }
                return bytes;
            }

            function bytesToBase64Url(buffer) {
                const bytes = new Uint8Array(buffer);
                let binary = '';
                for (let i = 0; i < bytes.byteLength; i++) {
                    binary += String.fromCharCode(bytes[i]);
                }
                return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/g, '');
            }

            function refreshBioButtons() {
                const ids = readStoredPasskeyIds();
                if (ids.length > 0) {
                    if (loginBioBtn) loginBioBtn.style.display = 'inline-flex';
                    if (activateBtn) activateBtn.style.display = 'none';
                } else {
                    if (loginBioBtn) loginBioBtn.style.display = 'none';
                    if (activateBtn) activateBtn.style.display = 'inline-flex';
                }
                if (hintEl) hintEl.style.display = 'block';
            }

            async function detectPlatformBiometricSupport() {
                if (!window.isSecureContext) return false;
                if (typeof window.PublicKeyCredential !== 'function') return false;
                if (typeof window.PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable !== 'function') {
                    return false;
                }
                try {
                    const available = await window.PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();
                    if (!available) return false;
                    return true;
                } catch (e) {
                    return false;
                }
            }

            detectPlatformBiometricSupport().then((supported) => {
                if (!supported) return;
                refreshBioButtons();
            });

            if (loginBioBtn) {
                loginBioBtn.addEventListener('click', async function () {
                    clearBioError();
                    const ids = readStoredPasskeyIds();
                    if (ids.length === 0) {
                        refreshBioButtons();
                        return;
                    }

                    loginBioBtn.disabled = true;
                    const originalHtml = loginBioBtn.innerHTML;
                    loginBioBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i><span>Memverifikasi...</span>';

                    try {
                        const optRes = await fetch('{{ route('webauthn.login.options', [], false) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({ credential_ids: ids })
                        });
                        const optJson = await optRes.json();
                        if (!optRes.ok || !optJson.ok || !optJson.publicKey) {
                            throw new Error(optJson.message || 'Gagal memulai autentikasi biometrik.');
                        }

                        const pk = optJson.publicKey;
                        if (!pk.allowCredentials || pk.allowCredentials.length === 0) {
                            saveStoredPasskeyIds([]);
                            refreshBioButtons();
                            throw new Error('Passkey pada perangkat ini sudah dicabut. Silakan masuk dengan password.');
                        }

                        const getOptions = {
                            challenge: base64UrlToBytes(pk.challenge),
                            timeout: pk.timeout || 60000,
                            rpId: pk.rpId,
                            userVerification: pk.userVerification || 'required',
                            allowCredentials: pk.allowCredentials.map(item => ({
                                type: item.type || 'public-key',
                                id: base64UrlToBytes(item.id),
                                transports: item.transports || ['internal']
                            }))
                        };

                        const assertion = await navigator.credentials.get({ publicKey: getOptions });
                        if (!assertion || !assertion.response) {
                            throw new Error('Autentikasi perangkat tidak mengembalikan respons valid.');
                        }

                        syncPwaFields();

                        const verifyRes = await fetch('{{ route('webauthn.login.verify', [], false) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                id: bytesToBase64Url(assertion.rawId),
                                clientDataJSON: bytesToBase64Url(assertion.response.clientDataJSON),
                                authenticatorData: bytesToBase64Url(assertion.response.authenticatorData),
                                signature: bytesToBase64Url(assertion.response.signature),
                                userHandle: assertion.response.userHandle
                                    ? bytesToBase64Url(assertion.response.userHandle)
                                    : '',
                                is_pwa_standalone: pwaFlagInput ? pwaFlagInput.value : '0',
                                pwa_device_key: pwaDeviceKeyInput ? pwaDeviceKeyInput.value : ''
                            })
                        });
                        const verifyJson = await verifyRes.json();

                        if (verifyJson && verifyJson.redirect && (verifyJson.ok || verifyJson.two_factor_required)) {
                            window.location.href = verifyJson.redirect;
                            return;
                        }

                        throw new Error((verifyJson && verifyJson.message) || 'Verifikasi biometrik gagal. Silakan masuk dengan password.');
                    } catch (err) {
                        if (err && err.name === 'NotAllowedError') {
                            showBioError('Autentikasi perangkat dibatalkan atau waktu habis.');
                        } else if (err && err.name === 'InvalidStateError') {
                            showBioError('Passkey tidak dikenali pada perangkat ini. Silakan masuk dengan password.');
                        } else {
                            showBioError((err && err.message) || 'Login biometrik gagal. Gunakan password biasa.');
                        }
                        loginBioBtn.disabled = false;
                        loginBioBtn.innerHTML = originalHtml;
                    }
                });
            }
        })();
    </script>

    <div id="bio-intro-coach"
         class="bio-intro-coach"
         data-placement="bottom"
         role="status"
         aria-live="polite"
         aria-hidden="true">
        <div class="bio-intro-row">
            <span class="bio-intro-icon" aria-hidden="true">
                <i class="fas fa-fingerprint" style="font-size:13px;"></i>
            </span>
            <div class="bio-intro-content">
                <p class="bio-intro-title">Login Lebih Praktis</p>
                <p class="bio-intro-desc">Aktifkan sekali agar lain kali bisa masuk dengan sidik jari atau biometrik perangkat ini.</p>
            </div>
            <button type="button"
                    id="bio-intro-close"
                    class="bio-intro-close"
                    aria-label="Tutup panduan login sidik jari"
                    title="Tutup">&times;</button>
        </div>
    </div>

    <script>
        (function () {
            'use strict';

            var STORAGE_KEY = 'webpkl_biometric_intro_seen';
            var coach = document.getElementById('bio-intro-coach');
            var closeBtn = document.getElementById('bio-intro-close');
            var anchorBtn = document.getElementById('btn-activate-biometric');

            if (!coach || !closeBtn || !anchorBtn) return;
            if (typeof biometricIntentActive !== 'undefined' && biometricIntentActive) return;

            var shown = false;
            var dismissed = false;
            var rafId = 0;

            function readSeen() {
                try {
                    return window.localStorage.getItem(STORAGE_KEY) === '1';
                } catch (e) {
                    return true;
                }
            }

            function markSeen() {
                try {
                    window.localStorage.setItem(STORAGE_KEY, '1');
                } catch (e) {}
            }

            if (readSeen()) return;

            function isElementVisible(el) {
                if (!el) return false;
                var style = window.getComputedStyle(el);
                if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') {
                    return false;
                }
                var rect = el.getBoundingClientRect();
                return rect.width > 0 && rect.height > 0;
            }

            function rectsOverlap(a, b, pad) {
                var p = pad || 0;
                return !(
                    a.right + p <= b.left ||
                    a.left - p >= b.right ||
                    a.bottom + p <= b.top ||
                    a.top - p >= b.bottom
                );
            }

            function clamp(val, min, max) {
                if (max < min) return min;
                return Math.min(Math.max(val, min), max);
            }

            function positionCoach() {
                if (!shown || dismissed) return;
                if (!isElementVisible(anchorBtn)) {
                    hideImmediately();
                    return;
                }

                var vw = window.innerWidth || document.documentElement.clientWidth;
                var vh = window.innerHeight || document.documentElement.clientHeight;
                var scrollX = window.pageXOffset || document.documentElement.scrollLeft || 0;
                var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
                var gap = 12;
                var margin = 12;

                var aRect = anchorBtn.getBoundingClientRect();
                var tipW = coach.offsetWidth || 268;
                var tipH = coach.offsetHeight || 88;

                var protectedRects = [];
                ['nip', 'password', 'login-btn'].forEach(function (id) {
                    var el = document.getElementById(id);
                    if (isElementVisible(el)) {
                        protectedRects.push(el.getBoundingClientRect());
                    }
                });

                var fabEl = document.getElementById('hc-fab-root');
                var fabRect = isElementVisible(fabEl) ? fabEl.getBoundingClientRect() : null;

                function isClear(box) {
                    if (box.left < margin || box.right > vw - margin) return false;
                    for (var i = 0; i < protectedRects.length; i++) {
                        if (rectsOverlap(box, protectedRects[i], 4)) return false;
                    }
                    if (fabRect && rectsOverlap(box, fabRect, 10)) return false;
                    return true;
                }

                var anchorCx = aRect.left + aRect.width / 2;
                var anchorCy = aRect.top + aRect.height / 2;

                var rightLeft = aRect.right + gap;
                var rightTop = clamp(anchorCy - tipH / 2, margin, vh - tipH - margin);
                var rightBox = { left: rightLeft, top: rightTop, right: rightLeft + tipW, bottom: rightTop + tipH };

                var bottomTop = aRect.bottom + gap;
                var bottomLeft = clamp(anchorCx - tipW / 2, margin, vw - tipW - margin);
                if (fabRect) {
                    var testBottom = { left: bottomLeft, top: bottomTop, right: bottomLeft + tipW, bottom: bottomTop + tipH };
                    if (rectsOverlap(testBottom, fabRect, 10)) {
                        var shiftedLeft = fabRect.left - tipW - 10;
                        if (shiftedLeft >= margin) {
                            bottomLeft = shiftedLeft;
                        }
                    }
                }
                var bottomBox = { left: bottomLeft, top: bottomTop, right: bottomLeft + tipW, bottom: bottomTop + tipH };

                var leftPos = aRect.left - tipW - gap;
                var leftTop = clamp(anchorCy - tipH / 2, margin, vh - tipH - margin);
                var leftBox = { left: leftPos, top: leftTop, right: leftPos + tipW, bottom: leftTop + tipH };

                var chosen = bottomBox;
                var placement = 'bottom';

                if (rightBox.right <= vw - margin && isClear(rightBox)) {
                    chosen = rightBox;
                    placement = 'right';
                } else if (isClear(bottomBox)) {
                    chosen = bottomBox;
                    placement = 'bottom';
                } else if (leftBox.left >= margin && isClear(leftBox)) {
                    chosen = leftBox;
                    placement = 'left';
                } else {
                    chosen = bottomBox;
                    placement = 'bottom';
                }

                coach.setAttribute('data-placement', placement);
                coach.style.left = Math.round(chosen.left + scrollX) + 'px';
                coach.style.top = Math.round(chosen.top + scrollY) + 'px';

                if (placement === 'bottom') {
                    var arrowX = clamp(anchorCx - chosen.left, 18, tipW - 18);
                    coach.style.setProperty('--arrow-x', Math.round(arrowX) + 'px');
                } else {
                    var arrowY = clamp(anchorCy - chosen.top, 16, tipH - 16);
                    coach.style.setProperty('--arrow-y', Math.round(arrowY) + 'px');
                }
            }

            function schedulePosition() {
                if (!shown || dismissed) return;
                if (rafId) window.cancelAnimationFrame(rafId);
                rafId = window.requestAnimationFrame(positionCoach);
            }

            function hideImmediately() {
                shown = false;
                coach.classList.remove('is-visible', 'is-closing');
                coach.setAttribute('aria-hidden', 'true');
            }

            function dismissCoach() {
                if (dismissed) return;
                dismissed = true;
                shown = false;
                markSeen();
                coach.classList.remove('is-visible');
                coach.classList.add('is-closing');
                coach.setAttribute('aria-hidden', 'true');
                window.setTimeout(function () {
                    coach.classList.remove('is-closing');
                }, 200);
            }

            function tryShowCoach() {
                if (shown || dismissed || readSeen()) return;
                if (!isElementVisible(anchorBtn)) return;

                shown = true;
                markSeen();
                positionCoach();
                coach.setAttribute('aria-hidden', 'false');
                window.requestAnimationFrame(function () {
                    if (!dismissed && shown) {
                        positionCoach();
                        coach.classList.add('is-visible');
                    }
                });
            }

            closeBtn.addEventListener('click', dismissCoach);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && shown && !dismissed) {
                    dismissCoach();
                }
            });

            window.addEventListener('resize', schedulePosition);
            window.addEventListener('scroll', schedulePosition, { passive: true });

            if (typeof window.MutationObserver === 'function') {
                var btnObserver = new window.MutationObserver(function () {
                    if (isElementVisible(anchorBtn)) {
                        tryShowCoach();
                    } else if (shown) {
                        hideImmediately();
                    }
                });
                btnObserver.observe(anchorBtn, { attributes: true, attributeFilter: ['style', 'class'] });

                var formEl = document.getElementById('login-form');
                if (formEl) {
                    var formObserver = new window.MutationObserver(function () {
                        if (!isElementVisible(anchorBtn) && shown) {
                            hideImmediately();
                        }
                    });
                    formObserver.observe(formEl, { attributes: true, attributeFilter: ['style', 'class'] });
                }
            }

            // Pengecekan awal setelah deteksi biometrik selesai
            window.requestAnimationFrame(tryShowCoach);
        })();
    </script>

    @include('layout.help-center-fab', [
        'hcFabIsPublic' => true,
        'hcFabShowBadge' => false,
        'hcFabHref' => route('public.help-center.index', ['from' => 'login']),
        'hcFabAriaLabel' => 'Buka Pusat Bantuan WebPKL',
    ])

</body>
</html>