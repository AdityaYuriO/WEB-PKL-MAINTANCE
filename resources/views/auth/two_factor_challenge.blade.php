<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi 2FA - WebPKL</title>
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --primary-border: #bfdbfe;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .tfa-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .tfa-card {
            width: 100%;
            max-width: 420px;
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
            padding: 28px 26px;
        }

        .tfa-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .tfa-brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: var(--primary-soft);
            border: 1px solid var(--primary-border);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .tfa-title {
            margin: 0 0 6px;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .tfa-desc {
            margin: 0 0 18px;
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--muted);
        }

        .tfa-alert {
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid var(--danger-border);
            background-color: var(--danger-bg);
            color: var(--danger-text);
            font-size: 13px;
            margin-bottom: 16px;
        }

        .tfa-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 6px;
        }

        .tfa-input {
            width: 100%;
            height: 46px;
            padding: 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background-color: var(--surface);
            color: var(--text);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            letter-spacing: 0.35em;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .tfa-input.is-recovery {
            font-size: 16px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .tfa-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .tfa-check-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 14px 0 18px;
            font-size: 13px;
            color: var(--text);
            cursor: pointer;
        }

        .tfa-btn-primary {
            width: 100%;
            height: 42px;
            border-radius: 8px;
            border: 1px solid var(--primary);
            background-color: var(--primary);
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .tfa-btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .tfa-footer {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 13px;
        }

        .tfa-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .tfa-link:hover {
            text-decoration: underline;
        }

        .tfa-cancel-btn {
            border: none;
            background: transparent;
            padding: 0;
            color: var(--muted);
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }

        .tfa-cancel-btn:hover {
            color: var(--text);
        }
    </style>
</head>
<body>
    <main class="tfa-shell">
        <section class="tfa-card" aria-labelledby="tfa-heading">
            <div class="tfa-brand">
                <span class="tfa-brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                </span>
                <div>
                    <div style="font-size:13px;font-weight:600;line-height:1.2;">WebPKL</div>
                    <div style="font-size:12px;color:var(--muted);">Verifikasi Dua Langkah</div>
                </div>
            </div>

            <h1 id="tfa-heading" class="tfa-title">
                {{ $useRecoveryMode ? 'Gunakan Recovery Code' : 'Verifikasi Google Authenticator' }}
            </h1>
            <p class="tfa-desc">
                @if ($useRecoveryMode)
                    Masukkan salah satu recovery code 8 karakter yang Anda simpan saat mengaktifkan 2FA.
                @else
                    Masukkan kode 6 digit yang tampil pada aplikasi Google Authenticator Anda untuk melanjutkan login.
                @endif
            </p>

            @if ($errors->any())
                <div class="tfa-alert" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('two-factor.challenge.verify') }}" method="POST" autocomplete="off">
                @csrf
                <label for="tfa-code" class="tfa-label">
                    {{ $useRecoveryMode ? 'Recovery Code' : 'Kode 6 Digit' }}
                </label>
                <input
                    id="tfa-code"
                    type="text"
                    name="code"
                    class="tfa-input {{ $useRecoveryMode ? 'is-recovery' : '' }}"
                    inputmode="{{ $useRecoveryMode ? 'text' : 'numeric' }}"
                    autocomplete="one-time-code"
                    maxlength="{{ $useRecoveryMode ? '32' : '6' }}"
                    placeholder="{{ $useRecoveryMode ? 'XXXX-XXXX' : '000000' }}"
                    required
                    autofocus
                >

                <label class="tfa-check-row" for="remember_device">
                    <input type="checkbox" id="remember_device" name="remember_device" value="1">
                    <span>Percayai perangkat ini selama {{ $trustDays }} hari</span>
                </label>

                <button type="submit" class="tfa-btn-primary">Verifikasi &amp; Masuk</button>
            </form>

            <div class="tfa-footer">
                @if ($useRecoveryMode)
                    <a href="{{ route('two-factor.challenge.show') }}" class="tfa-link">Gunakan Kode 6 Digit</a>
                @else
                    <a href="{{ route('two-factor.challenge.show', ['recovery' => 1]) }}" class="tfa-link">Gunakan Recovery Code</a>
                @endif

                <form action="{{ route('two-factor.challenge.cancel') }}" method="POST">
                    @csrf
                    <button type="submit" class="tfa-cancel-btn">Batal &amp; Kembali</button>
                </form>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var input = document.getElementById('tfa-code');
            var isRecovery = @json((bool) $useRecoveryMode);
            if (input && !isRecovery) {
                input.addEventListener('input', function () {
                    input.value = input.value.replace(/\D+/g, '').slice(0, 6);
                });
            }
        })();
    </script>
</body>
</html>
