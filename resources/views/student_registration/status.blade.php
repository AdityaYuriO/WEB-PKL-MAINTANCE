<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - WebPKL</title>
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
        .st-card {
            width: 100%;
            max-width: 440px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px 24px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
        }
        .st-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            margin: 0 auto 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }
        .st-icon.is-warning {
            background-color: #fef3c7;
            border-color: #fde68a;
            color: #d97706;
        }
        .st-title {
            margin: 0 0 8px;
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
        }
        .st-desc {
            margin: 0 0 22px;
            font-size: 13.5px;
            line-height: 1.55;
            color: #64748b;
        }
        .st-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .st-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            border-radius: 8px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
        .st-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #0f172a;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main class="st-card">
        <span class="st-icon {{ in_array($statusKey, ['expired', 'quota_full'], true) ? 'is-warning' : '' }}" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </span>
        <h1 class="st-title">{{ $title }}</h1>
        <p class="st-desc">{{ $message }}</p>
        <div class="st-actions">
            @if ($statusKey === 'invalid_token' && request()->route('slug'))
                <a href="{{ route('student-registration.show', ['slug' => request()->route('slug')]) }}" class="st-btn-primary">Coba Lagi</a>
                <a href="{{ route('login') }}" class="st-btn-outline">Ke Halaman Login</a>
            @else
                <a href="{{ route('login') }}" class="st-btn-primary">Ke Halaman Login</a>
            @endif
        </div>
    </main>
</body>
</html>
