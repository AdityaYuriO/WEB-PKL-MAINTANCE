<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran Akun Siswa - WebPKL</title>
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

        .sreg-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }

        .sreg-card {
            width: 100%;
            max-width: 620px;
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 10px 28px rgba(15, 23, 42, 0.04);
            padding: 28px 26px;
        }

        .sreg-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .sreg-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: var(--primary-soft);
            border: 1px solid var(--primary-border);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sreg-title {
            margin: 0 0 6px;
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.02em;
        }

        .sreg-desc {
            margin: 0 0 16px;
            font-size: 13.5px;
            line-height: 1.5;
            color: var(--muted);
        }

        .sreg-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            padding: 10px 12px;
            border-radius: 8px;
            background-color: var(--primary-soft);
            border: 1px solid var(--primary-border);
            font-size: 12.5px;
            color: #1e3a8a;
            margin-bottom: 18px;
        }

        .sreg-alert-error {
            padding: 11px 13px;
            border-radius: 8px;
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            font-size: 13px;
            margin-bottom: 16px;
        }

        .sreg-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .sreg-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .sreg-span-2 {
            grid-column: span 2;
        }

        .sreg-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 5px;
        }

        .sreg-input-wrap {
            position: relative;
        }

        .sreg-input,
        .sreg-select {
            width: 100%;
            height: 41px;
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

        .sreg-input:focus,
        .sreg-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .sreg-input.is-invalid,
        .sreg-select.is-invalid {
            border-color: #dc2626;
        }

        .sreg-input-pass {
            padding-right: 40px;
        }

        .sreg-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            letter-spacing: 0.04em;
        }

        .sreg-toggle-pass {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .sreg-error {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: var(--danger-text);
        }

        .sreg-hint {
            margin: 5px 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .sreg-btn {
            width: 100%;
            height: 43px;
            margin-top: 18px;
            border-radius: 8px;
            border: 1px solid var(--primary);
            background-color: var(--primary);
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .sreg-btn:hover:not(:disabled) {
            background-color: var(--primary-hover);
        }

        .sreg-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .sreg-footer {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }

        .sreg-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .sreg-card {
                padding: 22px 18px;
            }

            .sreg-grid {
                grid-template-columns: 1fr;
            }

            .sreg-span-2 {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
    <main class="sreg-shell">
        <section class="sreg-card" aria-labelledby="sreg-heading">
            <div class="sreg-brand">
                <span class="sreg-brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <line x1="19" y1="8" x2="19" y2="14"></line>
                        <line x1="22" y1="11" x2="16" y2="11"></line>
                    </svg>
                </span>
                <div>
                    <div style="font-size:13px;font-weight:600;line-height:1.2;">WebPKL</div>
                    <div style="font-size:12px;color:var(--muted);">Pendaftaran Akun Siswa</div>
                </div>
            </div>

            <h1 id="sreg-heading" class="sreg-title">{{ $link->label }}</h1>
            <p class="sreg-desc">Lengkapi formulir di bawah ini beserta token pendaftaran yang diberikan Hubin untuk membuat akun siswa WebPKL.</p>

            <div class="sreg-meta">
                <span>Sisa kuota: <strong>{{ $remainingQuota }}</strong></span>
                <span>Berlaku hingga: <strong>{{ $link->expires_at?->format('d M Y H:i') }} WIB</strong></span>
            </div>

            @if ($errors->any())
                <div class="sreg-alert-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('student-registration.store', ['slug' => $link->slug]) }}" method="POST" autocomplete="off" id="sreg-form">
                @csrf
                <div class="sreg-grid">
                    <div class="sreg-span-2">
                        <label for="sreg-name" class="sreg-label">Nama Lengkap</label>
                        <input id="sreg-name" type="text" name="name" value="{{ old('name') }}" class="sreg-input @error('name') is-invalid @enderror" maxlength="255" placeholder="Masukkan nama lengkap sesuai data sekolah" required>
                        @error('name')<span class="sreg-error">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="sreg-email" class="sreg-label">Email</label>
                        <input id="sreg-email" type="email" name="email" value="{{ old('email') }}" class="sreg-input @error('email') is-invalid @enderror" maxlength="255" placeholder="nama@email.com" required>
                        @error('email')<span class="sreg-error">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="sreg-nip" class="sreg-label">NIP/NIS</label>
                        <input id="sreg-nip" type="text" name="nip" value="{{ old('nip') }}" class="sreg-input @error('nip') is-invalid @enderror" maxlength="50" placeholder="Masukkan NIP/NIS" required>
                        @error('nip')<span class="sreg-error">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="sreg-konke" class="sreg-label">Konsentrasi Keahlian</label>
                        <select id="sreg-konke" name="konke_id" class="sreg-select @error('konke_id') is-invalid @enderror" required>
                            <option value="">Pilih Konsentrasi Keahlian</option>
                            @foreach ($konkes as $konke)
                                <option value="{{ $konke->id }}" @selected((string) old('konke_id') === (string) $konke->id)>{{ $konke->name_konke }}</option>
                            @endforeach
                        </select>
                        @error('konke_id')<span class="sreg-error">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="sreg-kelas" class="sreg-label">Kelas</label>
                        <select id="sreg-kelas" name="kelas_id" class="sreg-select @error('kelas_id') is-invalid @enderror" required>
                            <option value="">Pilih Kelas</option>
                            @foreach ($kelasList as $kelas)
                                <option value="{{ $kelas->id }}"
                                        data-konke-id="{{ $kelas->konke_id }}"
                                        @selected((string) old('kelas_id') === (string) $kelas->id)>
                                    {{ $kelas->kelas }} - {{ $kelas->name_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')<span class="sreg-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="sreg-span-2">
                        <label for="sreg-tahun-ajaran" class="sreg-label">Tahun Ajaran</label>
                        <select id="sreg-tahun-ajaran" name="tahun_ajaran_id" class="sreg-select @error('tahun_ajaran_id') is-invalid @enderror" required>
                            <option value="">Pilih Tahun Ajaran</option>
                            @foreach ($tahunAjarans as $ta)
                                <option value="{{ $ta->id }}" @selected((string) old('tahun_ajaran_id') === (string) $ta->id)>{{ $ta->tahun_ajaran }}</option>
                            @endforeach
                        </select>
                        @error('tahun_ajaran_id')<span class="sreg-error">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="sreg-password" class="sreg-label">Password</label>
                        <div class="sreg-input-wrap">
                            <input id="sreg-password" type="password" name="password" class="sreg-input sreg-input-pass @error('password') is-invalid @enderror" minlength="8" maxlength="128" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                            <button type="button" class="sreg-toggle-pass" data-sreg-toggle="sreg-password" aria-label="Tampilkan password">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                        @error('password')<span class="sreg-error">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="sreg-password-confirm" class="sreg-label">Re Password</label>
                        <div class="sreg-input-wrap">
                            <input id="sreg-password-confirm" type="password" name="password_confirmation" class="sreg-input sreg-input-pass" minlength="8" maxlength="128" placeholder="Ulangi password" autocomplete="new-password" required>
                            <button type="button" class="sreg-toggle-pass" data-sreg-toggle="sreg-password-confirm" aria-label="Tampilkan ulang password">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </div>

                    <div class="sreg-span-2">
                        <label for="sreg-token" class="sreg-label">Token Pendaftaran</label>
                        <input id="sreg-token" type="text" name="token" class="sreg-input sreg-mono @error('token') is-invalid @enderror" maxlength="64" placeholder="Masukkan token dari Hubin" autocomplete="off" required>
                        @error('token')<span class="sreg-error">{{ $message }}</span>@enderror
                        <p class="sreg-hint">Token pendaftaran bersifat rahasia dan hanya berlaku untuk tautan ini.</p>
                    </div>
                </div>

                <button type="submit" class="sreg-btn" id="sreg-submit">Daftar Akun Siswa</button>
            </form>

            <div class="sreg-footer">
                Sudah memiliki akun? <a href="{{ route('login') }}">Masuk ke WebPKL</a>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var konkeSelect = document.getElementById('sreg-konke');
            var kelasSelect = document.getElementById('sreg-kelas');
            var allKelasOptions = Array.prototype.slice.call(kelasSelect.options).slice(1);

            function filterKelas() {
                var selectedKonke = konkeSelect.value;
                var currentKelas = kelasSelect.value;

                while (kelasSelect.options.length > 1) {
                    kelasSelect.remove(1);
                }

                var stillValid = false;
                allKelasOptions.forEach(function (opt) {
                    if (!selectedKonke || opt.getAttribute('data-konke-id') === selectedKonke) {
                        var cloned = opt.cloneNode(true);
                        if (cloned.value === currentKelas) {
                            cloned.selected = true;
                            stillValid = true;
                        }
                        kelasSelect.appendChild(cloned);
                    }
                });

                if (!stillValid) {
                    kelasSelect.value = '';
                }
            }

            konkeSelect.addEventListener('change', filterKelas);
            if (konkeSelect.value) {
                filterKelas();
            }

            document.querySelectorAll('[data-sreg-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = document.getElementById(btn.getAttribute('data-sreg-toggle'));
                    if (!target) return;
                    target.type = target.type === 'password' ? 'text' : 'password';
                });
            });

            var form = document.getElementById('sreg-form');
            var submitBtn = document.getElementById('sreg-submit');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                });
            }
        })();
    </script>
</body>
</html>
