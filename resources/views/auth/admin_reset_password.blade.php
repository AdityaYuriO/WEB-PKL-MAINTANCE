<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Tata Riksa K-ONE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f1f5f9;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }

        .reset-card {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.12);
        }

        .reset-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .reset-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .reset-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .account-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 0.84rem;
            color: #334155;
        }
    </style>
</head>
<body>
    <main class="reset-card">
        <div class="reset-icon" aria-hidden="true">
            <i class="fas fa-key"></i>
        </div>

        @if (! $isValid || ! $targetUser)
            <h1 class="reset-title">Link Tidak Valid atau Kedaluwarsa</h1>
            <p class="reset-subtitle">
                Link reset password ini tidak valid, sudah pernah digunakan, atau melewati batas waktu {{ $ttlMinutes }} menit. Hubungi Administrator WebPKL untuk membuat link baru.
            </p>
            <a href="{{ route('login') }}" class="btn btn-primary w-100">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Login
            </a>
        @else
            <h1 class="reset-title">Buat Password Baru</h1>
            <p class="reset-subtitle">
                Silakan masukkan password baru untuk akun Anda. Link ini hanya berlaku satu kali.
            </p>

            <div class="account-box">
                <div><strong>Akun:</strong> {{ $targetUser->name }}</div>
                @if (filled($targetUser->nip))
                    <div><strong>NIP / ID Masuk:</strong> {{ $targetUser->nip }}</div>
                @endif
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.admin-reset.update') }}">
                @csrf
                <input type="hidden" name="uid" value="{{ $uid }}">
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label for="reset-password" class="form-label fw-semibold small">Password Baru (minimal 8 karakter)</label>
                    <input
                        type="password"
                        id="reset-password"
                        name="password"
                        class="form-control"
                        minlength="8"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="mb-4">
                    <label for="reset-password-confirm" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="reset-password-confirm"
                        name="password_confirmation"
                        class="form-control"
                        minlength="8"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    Simpan Password Baru
                </button>
            </form>
        @endif
    </main>
</body>
</html>
