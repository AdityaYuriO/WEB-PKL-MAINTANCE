<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - WebPKL</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            background-color: #f8fafc;
            color: #0f172a;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .ok-card {
            width: 100%;
            max-width: 440px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px 24px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
        }
        .ok-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            margin: 0 auto 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #16a34a;
        }
        .ok-title {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .ok-desc {
            margin: 0 0 22px;
            font-size: 13.5px;
            line-height: 1.55;
            color: #64748b;
        }
        .ok-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 42px;
            border-radius: 8px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main class="ok-card">
        <span class="ok-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </span>
        <h1 class="ok-title">Pendaftaran Berhasil</h1>
        <p class="ok-desc">Akun siswa WebPKL Anda telah berhasil dibuat. Silakan masuk menggunakan NIP/NIS dan password yang baru Anda daftarkan, lalu lengkapi data pribadi pada dashboard siswa.</p>
        <a href="{{ route('login') }}" class="ok-btn">Masuk ke WebPKL</a>
    </main>
</body>
</html>
