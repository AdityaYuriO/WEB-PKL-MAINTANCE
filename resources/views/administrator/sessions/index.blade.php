@extends('layout.main')

@section('content')
<div id="adm-sessions-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #adm-sessions-page {
            --adm-bg: #ffffff;
            --adm-surface: #f8fafc;
            --adm-border: #e2e8f0;
            --adm-text: #0f172a;
            --adm-text-muted: #64748b;
            --adm-accent: #2563eb;
            --adm-radius: 12px;
        }

        html.dark-style #adm-sessions-page,
        [data-bs-theme="dark"] #adm-sessions-page {
            --adm-bg: #1e293b;
            --adm-surface: #0f172a;
            --adm-border: #334155;
            --adm-text: #f8fafc;
            --adm-text-muted: #94a3b8;
        }

        #adm-sessions-page .adm-panel {
            background-color: var(--adm-bg);
            border: 1px solid var(--adm-border);
            border-radius: var(--adm-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        #adm-sessions-page .adm-header {
            padding: 1.25rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        #adm-sessions-page .adm-title {
            margin: 0 0 0.25rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--adm-text);
        }

        #adm-sessions-page .adm-subtitle {
            margin: 0;
            font-size: 0.84rem;
            color: var(--adm-text-muted);
        }

        #adm-sessions-page .adm-toolbar {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--adm-border);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        #adm-sessions-page .adm-table th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--adm-text-muted);
            background-color: var(--adm-surface);
            border-bottom: 1px solid var(--adm-border);
            white-space: nowrap;
        }

        #adm-sessions-page .adm-table td {
            vertical-align: middle;
            border-bottom-color: var(--adm-border);
            color: var(--adm-text);
            font-size: 0.875rem;
        }

        #adm-sessions-page .adm-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid var(--adm-border);
            background-color: var(--adm-surface);
            color: var(--adm-text-muted);
        }

        #adm-sessions-page .adm-pill-self {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        html.dark-style #adm-sessions-page .adm-pill-self,
        [data-bs-theme="dark"] #adm-sessions-page .adm-pill-self {
            background-color: rgba(22, 163, 74, 0.16);
            border-color: rgba(74, 222, 128, 0.35);
            color: #86efac;
        }

        #adm-sessions-page .adm-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.8rem;
        }
    </style>

    <div class="adm-panel adm-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('administrator.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i>Kembali
                </a>
                <span class="adm-pill">Driver: {{ strtoupper($sessionDriver) }} ({{ $sessionLifetime }} menit)</span>
            </div>
            <h1 class="adm-title">Manajemen Cache &amp; Session</h1>
            <p class="adm-subtitle">Pantau akun pengguna yang sedang memiliki sesi login aktif, hentikan sesi secara paksa (force logout), atau bersihkan cache aplikasi.</p>
        </div>

        <form method="POST" action="{{ route('administrator.cache.clear') }}" onsubmit="return confirm('Bersihkan cache aplikasi dan tampilan terkompilasi? Status pemblokiran sesi yang sudah dihentikan tetap dipertahankan.');">
            @csrf
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="bx bx-refresh me-1"></i>Bersihkan Cache Aplikasi
            </button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="adm-panel">
        <div class="adm-toolbar">
            <form method="GET" action="{{ route('administrator.sessions.index') }}" class="d-flex flex-wrap gap-2 align-items-center" style="flex: 1 1 280px;">
                <input
                    type="search"
                    name="q"
                    value="{{ $searchQuery }}"
                    class="form-control form-control-sm"
                    style="max-width: 320px;"
                    placeholder="Cari nama, NIP, email, atau role..."
                    aria-label="Cari sesi aktif"
                >
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if ($searchQuery !== '')
                    <a href="{{ route('administrator.sessions.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>

            <span class="adm-pill">Total Sesi Aktif: <strong class="ms-1">{{ $sessions->count() }}</strong></span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0 adm-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>NIP / Email</th>
                        <th>Role</th>
                        <th>ID Sesi (Tersamar)</th>
                        <th>Aktivitas Terakhir</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sessions as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item['user_name'] }}</div>
                                @if ($item['is_current_session'])
                                    <span class="adm-pill adm-pill-self mt-1">Sesi Anda Saat Ini</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $item['user_nip'] ?: '-' }}</div>
                                <small style="color: var(--adm-text-muted);">{{ $item['user_email'] ?: '-' }}</small>
                            </td>
                            <td>
                                <span class="adm-pill text-uppercase">{{ $item['user_role'] }}</span>
                            </td>
                            <td>
                                <span class="adm-mono">{{ $item['masked_session_id'] }}</span>
                                @if ($item['ip_address'] !== '-')
                                    <div><small style="color: var(--adm-text-muted);">IP: {{ $item['ip_address'] }}</small></div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $item['last_activity_human'] }}</div>
                                <small style="color: var(--adm-text-muted);">{{ \Carbon\Carbon::createFromTimestamp($item['last_activity_ts'])->format('d M Y H:i:s') }}</small>
                            </td>
                            <td class="text-end">
                                <form
                                    method="POST"
                                    action="{{ route('administrator.sessions.revoke') }}"
                                    class="d-inline js-adm-revoke-form"
                                    data-user-name="{{ $item['user_name'] }}"
                                    data-is-self="{{ $item['is_current_session'] ? '1' : '0' }}"
                                >
                                    @csrf
                                    <input type="hidden" name="session_ref" value="{{ $item['session_ref'] }}">
                                    <input type="hidden" name="confirm_self_logout" value="0" class="js-confirm-self-input">
                                    <button type="submit" class="btn btn-sm {{ $item['is_current_session'] ? 'btn-outline-danger' : 'btn-danger' }}">
                                        <i class="bx bx-log-out me-1"></i>
                                        {{ $item['is_current_session'] ? 'Akhiri Sesi Saya' : 'Akhiri Sesi' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: var(--adm-text-muted);">
                                Tidak ada sesi login aktif yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-adm-revoke-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var userName = form.getAttribute('data-user-name') || 'pengguna ini';
            var isSelf = form.getAttribute('data-is-self') === '1';
            var selfInput = form.querySelector('.js-confirm-self-input');

            if (isSelf) {
                var okSelf = window.confirm(
                    'PERINGATAN: Anda memilih untuk mengakhiri sesi Administrator yang sedang aktif Anda gunakan (' + userName + '). Anda akan langsung keluar dari sistem dan harus login kembali. Lanjutkan?'
                );
                if (!okSelf) {
                    event.preventDefault();
                    return;
                }
                if (selfInput) {
                    selfInput.value = '1';
                }
                return;
            }

            if (selfInput) {
                selfInput.value = '0';
            }

            var okOther = window.confirm(
                'Akhiri sesi login aktif milik ' + userName + '? Pengguna akan otomatis logout saat mengakses halaman berikutnya.'
            );
            if (!okOther) {
                event.preventDefault();
            }
        });
    });
});
</script>
@endsection
