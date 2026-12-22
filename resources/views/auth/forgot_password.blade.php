<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password - WebPKL</title>
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --text: #0f172a;
            --text-muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --primary-soft-border: #bfdbfe;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
            --info-bg: #f1f5f9;
            --info-border: #cbd5e1;
            --info-text: #334155;
            --radius: 10px;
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

        .fpw-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .fpw-card {
            width: 100%;
            max-width: 430px;
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
            padding: 28px 26px;
        }

        .fpw-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .fpw-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: var(--primary-soft);
            border: 1px solid var(--primary-soft-border);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .fpw-brand-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            line-height: 1.2;
        }

        .fpw-brand-sub {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.2;
            margin-top: 2px;
        }

        .fpw-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 22px;
        }

        .fpw-step {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .fpw-step-bar {
            height: 3px;
            border-radius: 999px;
            background-color: var(--border);
        }

        .fpw-step.is-active .fpw-step-bar,
        .fpw-step.is-done .fpw-step-bar {
            background-color: var(--primary);
        }

        .fpw-step-label {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .fpw-step.is-active .fpw-step-label {
            color: var(--text);
            font-weight: 600;
        }

        .fpw-step.is-done .fpw-step-label {
            color: var(--primary);
        }

        .fpw-title {
            margin: 0 0 6px 0;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
            line-height: 1.3;
        }

        .fpw-desc {
            margin: 0 0 20px 0;
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--text-muted);
        }

        .fpw-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }

        .fpw-alert svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .fpw-alert-error {
            background-color: var(--danger-bg);
            border-color: var(--danger-border);
            color: var(--danger-text);
        }

        .fpw-alert-info {
            background-color: var(--info-bg);
            border-color: var(--info-border);
            color: var(--info-text);
        }

        .fpw-alert-primary {
            background-color: var(--primary-soft);
            border-color: var(--primary-soft-border);
            color: #1e3a8a;
        }

        .fpw-field {
            margin-bottom: 16px;
        }

        .fpw-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 6px;
        }

        .fpw-input-wrap {
            position: relative;
        }

        .fpw-input {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background-color: var(--surface);
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .fpw-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .fpw-input.is-invalid {
            border-color: #dc2626;
        }

        .fpw-input-password {
            padding-right: 42px;
        }

        .fpw-input-otp {
            height: 48px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.4em;
            padding-left: calc(12px + 0.4em);
            font-variant-numeric: tabular-nums;
            font-family: 'Courier New', Courier, monospace;
        }

        .fpw-toggle-pass {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .fpw-toggle-pass:hover {
            color: var(--text);
            background-color: var(--info-bg);
        }

        .fpw-field-error {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: var(--danger-text);
        }

        .fpw-hint {
            margin: 6px 0 0 0;
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .fpw-btn {
            width: 100%;
            height: 42px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .fpw-btn-primary {
            border: 1px solid var(--primary);
            background-color: var(--primary);
            color: #ffffff;
        }

        .fpw-btn-primary:hover:not(:disabled) {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .fpw-btn-primary:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .fpw-btn-secondary {
            border: 1px solid var(--border-strong);
            background-color: var(--surface);
            color: var(--text);
        }

        .fpw-btn-secondary:hover:not(:disabled) {
            background-color: var(--bg);
        }

        .fpw-btn-secondary:disabled {
            color: var(--text-muted);
            background-color: var(--bg);
            cursor: not-allowed;
        }

        .fpw-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 14px 0 12px 0;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .fpw-resend-form {
            margin: 0;
        }

        .fpw-link-btn {
            border: none;
            background: transparent;
            padding: 0;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--primary);
            cursor: pointer;
        }

        .fpw-link-btn:hover:not(:disabled) {
            text-decoration: underline;
        }

        .fpw-link-btn:disabled {
            color: var(--text-muted);
            font-weight: 500;
            cursor: not-allowed;
        }

        .fpw-footer {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .fpw-footer-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
        }

        .fpw-footer-link:hover {
            color: var(--text);
        }

        .fpw-footer-link-primary {
            color: var(--primary);
        }

        .fpw-footer-link-primary:hover {
            color: var(--primary-hover);
        }

        @media (max-width: 480px) {
            .fpw-card {
                padding: 22px 18px;
            }

            .fpw-meta-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
        }
    </style>
</head>
<body>
    <main class="fpw-shell">
        <section class="fpw-card" aria-labelledby="fpw-heading">
            <div class="fpw-brand">
                <span class="fpw-brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </span>
                <div>
                    <div class="fpw-brand-title">WebPKL</div>
                    <div class="fpw-brand-sub">Pemulihan Kata Sandi</div>
                </div>
            </div>

            <nav class="fpw-steps" aria-label="Tahap pemulihan kata sandi">
                <div class="fpw-step {{ $step === 'nip' ? 'is-active' : 'is-done' }}">
                    <span class="fpw-step-bar"></span>
                    <span class="fpw-step-label">1. Akun</span>
                </div>
                <div class="fpw-step {{ $step === 'otp' ? 'is-active' : ($step === 'reset' ? 'is-done' : '') }}">
                    <span class="fpw-step-bar"></span>
                    <span class="fpw-step-label">2. Verifikasi OTP</span>
                </div>
                <div class="fpw-step {{ $step === 'reset' ? 'is-active' : '' }}">
                    <span class="fpw-step-bar"></span>
                    <span class="fpw-step-label">3. Password Baru</span>
                </div>
            </nav>

            @if ($step === 'nip')
                <h1 id="fpw-heading" class="fpw-title">Lupa Password</h1>
                <p class="fpw-desc">Masukkan NIP/NIS akun WebPKL Anda. Jika akun terdaftar dan memiliki email pemulihan yang valid, kode OTP 6 digit akan dikirimkan ke email tersebut.</p>
            @elseif ($step === 'otp')
                <h1 id="fpw-heading" class="fpw-title">Masukkan Kode OTP</h1>
                <p class="fpw-desc">Periksa kotak masuk atau folder spam email pemulihan Anda lalu masukkan 6 digit kode verifikasi.</p>
            @else
                <h1 id="fpw-heading" class="fpw-title">Buat Password Baru</h1>
                <p class="fpw-desc">Gunakan minimal 8 karakter yang sulit ditebak untuk mengamankan akun WebPKL Anda.</p>
            @endif

            @if (session('error_alert'))
                <div class="fpw-alert fpw-alert-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>{{ session('error_alert') }}</span>
                </div>
            @endif

            @if ($step === 'otp')
                @if (!empty($maskedEmail))
                    <div class="fpw-alert fpw-alert-primary" role="status">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                        <span>Kode OTP 6 digit telah dikirim ke alamat email <strong>{{ $maskedEmail }}</strong>.</span>
                    </div>
                @elseif (session('status_info'))
                    <div class="fpw-alert fpw-alert-info" role="status">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 16v-4"></path>
                            <path d="M12 8h.01"></path>
                        </svg>
                        <span>{{ session('status_info') }}</span>
                    </div>
                @endif
            @elseif (session('status_info'))
                <div class="fpw-alert fpw-alert-info" role="status">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 16v-4"></path>
                        <path d="M12 8h.01"></path>
                    </svg>
                    <span>{{ session('status_info') }}</span>
                </div>
            @endif

            @if ($step === 'nip')
                <form action="{{ route('password.forgot.send') }}" method="POST" novalidate data-fpw-form>
                    @csrf
                    <div class="fpw-field">
                        <label for="fpw-nip" class="fpw-label">NIP/NIS</label>
                        <input
                            id="fpw-nip"
                            type="text"
                            name="nip"
                            value="{{ old('nip') }}"
                            class="fpw-input @error('nip') is-invalid @enderror"
                            placeholder="Masukkan NIP/NIS akun Anda"
                            autocomplete="username"
                            maxlength="100"
                            required
                            autofocus
                        >
                        @error('nip')
                            <span class="fpw-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="fpw-btn fpw-btn-primary" data-fpw-submit>
                        <span>Kirim Kode OTP</span>
                    </button>
                </form>
            @elseif ($step === 'otp')
                <form action="{{ route('password.forgot.verify.submit') }}" method="POST" novalidate data-fpw-form>
                    @csrf
                    <div class="fpw-field">
                        <label for="fpw-otp" class="fpw-label">Kode OTP (6 Digit)</label>
                        <input
                            id="fpw-otp"
                            type="text"
                            name="otp"
                            value=""
                            class="fpw-input fpw-input-otp @error('otp') is-invalid @enderror"
                            placeholder="000000"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            pattern="\d{6}"
                            required
                            autofocus
                        >
                        @error('otp')
                            <span class="fpw-field-error">{{ $message }}</span>
                        @enderror
                        <p class="fpw-hint" id="fpw-expiry-hint" data-remaining="{{ (int) $expiresRemaining }}">
                            Kode berlaku maksimal 5 menit dan hanya dapat digunakan satu kali.
                        </p>
                    </div>

                    <button type="submit" class="fpw-btn fpw-btn-primary" data-fpw-submit>
                        <span>Verifikasi OTP</span>
                    </button>
                </form>

                <div class="fpw-meta-row">
                    <span>Tidak menerima kode?</span>
                    <form action="{{ route('password.forgot.resend') }}" method="POST" class="fpw-resend-form">
                        @csrf
                        <button
                            type="submit"
                            id="fpw-resend-btn"
                            class="fpw-link-btn"
                            data-cooldown="{{ (int) $cooldownRemaining }}"
                            data-can-resend="{{ (int) $resendsRemaining > 0 ? '1' : '0' }}"
                            @if ((int) $cooldownRemaining > 0 || (int) $resendsRemaining <= 0) disabled @endif
                        >
                            @if ((int) $resendsRemaining <= 0)
                                Batas kirim ulang tercapai
                            @elseif ((int) $cooldownRemaining > 0)
                                Kirim ulang dalam {{ (int) $cooldownRemaining }}d
                            @else
                                Kirim ulang kode OTP
                            @endif
                        </button>
                    </form>
                </div>
            @else
                <form action="{{ route('password.forgot.reset.update') }}" method="POST" novalidate data-fpw-form>
                    @csrf
                    <div class="fpw-field">
                        <label for="fpw-password" class="fpw-label">Password Baru</label>
                        <div class="fpw-input-wrap">
                            <input
                                id="fpw-password"
                                type="password"
                                name="password"
                                class="fpw-input fpw-input-password @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="128"
                                required
                                autofocus
                            >
                            <button type="button" class="fpw-toggle-pass" data-toggle-target="fpw-password" aria-label="Tampilkan password baru">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="fpw-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="fpw-field">
                        <label for="fpw-password-confirmation" class="fpw-label">Konfirmasi Password Baru</label>
                        <div class="fpw-input-wrap">
                            <input
                                id="fpw-password-confirmation"
                                type="password"
                                name="password_confirmation"
                                class="fpw-input fpw-input-password"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="128"
                                required
                            >
                            <button type="button" class="fpw-toggle-pass" data-toggle-target="fpw-password-confirmation" aria-label="Tampilkan konfirmasi password">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="fpw-btn fpw-btn-primary" data-fpw-submit>
                        <span>Simpan Password Baru</span>
                    </button>
                </form>
            @endif

            <div class="fpw-footer">
                <a href="{{ route('login') }}" class="fpw-footer-link">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m12 19-7-7 7-7"></path>
                        <path d="M19 12H5"></path>
                    </svg>
                    <span>Kembali ke Login</span>
                </a>

                @if ($step === 'otp')
                    <a href="{{ route('password.forgot.form', ['ulang' => 1]) }}" class="fpw-footer-link fpw-footer-link-primary">
                        <span>Ganti NIP</span>
                    </a>
                @endif
            </div>
        </section>
    </main>

    <script>
        (function () {
            var otpInput = document.getElementById('fpw-otp');
            if (otpInput) {
                otpInput.addEventListener('input', function () {
                    var digitsOnly = otpInput.value.replace(/\D+/g, '').slice(0, 6);
                    if (otpInput.value !== digitsOnly) {
                        otpInput.value = digitsOnly;
                    }
                });
            }

            var resendBtn = document.getElementById('fpw-resend-btn');
            if (resendBtn && resendBtn.getAttribute('data-can-resend') === '1') {
                var remainingCooldown = parseInt(resendBtn.getAttribute('data-cooldown') || '0', 10);
                if (remainingCooldown > 0) {
                    var cooldownTimer = setInterval(function () {
                        remainingCooldown -= 1;
                        if (remainingCooldown <= 0) {
                            clearInterval(cooldownTimer);
                            resendBtn.disabled = false;
                            resendBtn.textContent = 'Kirim ulang kode OTP';
                        } else {
                            resendBtn.textContent = 'Kirim ulang dalam ' + remainingCooldown + 'd';
                        }
                    }, 1000);
                }
            }

            var expiryHint = document.getElementById('fpw-expiry-hint');
            if (expiryHint) {
                var expirySeconds = parseInt(expiryHint.getAttribute('data-remaining') || '0', 10);
                var renderExpiry = function (sec) {
                    if (sec <= 0) {
                        expiryHint.textContent = 'Masa berlaku kode OTP telah berakhir. Silakan kirim ulang kode OTP baru.';
                        return;
                    }
                    var mins = Math.floor(sec / 60);
                    var rem = sec % 60;
                    var mm = mins < 10 ? '0' + mins : '' + mins;
                    var ss = rem < 10 ? '0' + rem : '' + rem;
                    expiryHint.textContent = 'Sisa masa berlaku kode: ' + mm + ':' + ss + '. Kode hanya dapat digunakan satu kali.';
                };
                if (expirySeconds > 0) {
                    renderExpiry(expirySeconds);
                    var expiryTimer = setInterval(function () {
                        expirySeconds -= 1;
                        renderExpiry(expirySeconds);
                        if (expirySeconds <= 0) {
                            clearInterval(expiryTimer);
                        }
                    }, 1000);
                } else {
                    renderExpiry(0);
                }
            }

            document.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = document.getElementById(btn.getAttribute('data-toggle-target'));
                    if (!target) return;
                    var show = target.type === 'password';
                    target.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            });

            document.querySelectorAll('form[data-fpw-form]').forEach(function (form) {
                form.addEventListener('submit', function () {
                    var submitBtn = form.querySelector('[data-fpw-submit]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                    }
                });
            });
        })();
    </script>
</body>
</html>
