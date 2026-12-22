@extends('layout.main')

@section('content')
<div id="adm-users-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #adm-users-page {
            --adm-bg: #ffffff;
            --adm-surface: #f8fafc;
            --adm-border: #e2e8f0;
            --adm-text: #0f172a;
            --adm-text-muted: #64748b;
            --adm-radius: 12px;
        }

        html.dark-style #adm-users-page,
        [data-bs-theme="dark"] #adm-users-page {
            --adm-bg: #1e293b;
            --adm-surface: #0f172a;
            --adm-border: #334155;
            --adm-text: #f8fafc;
            --adm-text-muted: #94a3b8;
        }

        #adm-users-page .adm-panel {
            background-color: var(--adm-bg);
            border: 1px solid var(--adm-border);
            border-radius: var(--adm-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        #adm-users-page .adm-header {
            padding: 1.25rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        #adm-users-page .adm-title {
            margin: 0 0 0.25rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--adm-text);
        }

        #adm-users-page .adm-subtitle {
            margin: 0;
            font-size: 0.84rem;
            color: var(--adm-text-muted);
        }

        #adm-users-page .adm-toolbar {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--adm-border);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        #adm-users-page .adm-table th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--adm-text-muted);
            background-color: var(--adm-surface);
            border-bottom: 1px solid var(--adm-border);
            white-space: nowrap;
        }

        #adm-users-page .adm-table td {
            vertical-align: middle;
            border-bottom-color: var(--adm-border);
            color: var(--adm-text);
            font-size: 0.875rem;
        }

        #adm-users-page .adm-pill {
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

        #adm-users-page .adm-pill-active {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        html.dark-style #adm-users-page .adm-pill-active,
        [data-bs-theme="dark"] #adm-users-page .adm-pill-active {
            background-color: rgba(22, 163, 74, 0.16);
            border-color: rgba(74, 222, 128, 0.35);
            color: #86efac;
        }

        #adm-users-page .adm-pill-pwa-installed {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        html.dark-style #adm-users-page .adm-pill-pwa-installed,
        [data-bs-theme="dark"] #adm-users-page .adm-pill-pwa-installed {
            background-color: rgba(59, 130, 246, 0.16);
            border-color: rgba(96, 165, 250, 0.35);
            color: #93c5fd;
        }

        #adm-users-page .adm-security-badges {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.3rem;
        }

        #adm-users-page .adm-pill-bio {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        #adm-users-page .adm-pill-2fa {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        html.dark-style #adm-users-page .adm-pill-bio,
        [data-bs-theme="dark"] #adm-users-page .adm-pill-bio {
            background-color: rgba(22, 163, 74, 0.16);
            border-color: rgba(74, 222, 128, 0.35);
            color: #86efac;
        }

        html.dark-style #adm-users-page .adm-pill-2fa,
        [data-bs-theme="dark"] #adm-users-page .adm-pill-2fa {
            background-color: rgba(59, 130, 246, 0.16);
            border-color: rgba(96, 165, 250, 0.35);
            color: #93c5fd;
        }

        #adm-users-page .adm-actions {
            display: inline-flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 0.35rem;
        }

        #adm-users-page .adm-pagination-bar {
            padding: 0.9rem 1.25rem;
            border-top: 1px solid var(--adm-border);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
    </style>

    <div class="adm-panel adm-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('administrator.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i>Kembali
                </a>
                <span class="adm-pill">Filter: Status Aktif</span>
            </div>
            <h1 class="adm-title">Manajemen User</h1>
            <p class="adm-subtitle">Kelola akun berstatus aktif, perbarui data dasar yang diizinkan, hapus akun non-proteksi, dan buat link reset password sekali pakai tanpa melihat password.</p>
        </div>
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
            <form method="GET" action="{{ route('administrator.users.index') }}" class="d-flex flex-wrap gap-2 align-items-center" style="flex: 1 1 320px;">
                <input
                    type="search"
                    name="q"
                    value="{{ $searchQuery }}"
                    class="form-control form-control-sm"
                    style="max-width: 280px;"
                    placeholder="Cari nama, NIP, email, atau role..."
                    aria-label="Cari user aktif"
                >
                <select name="role" class="form-select form-select-sm" style="max-width: 170px;" aria-label="Filter role">
                    <option value="">Semua Role</option>
                    @foreach ($availableRoles as $roleOption)
                        <option value="{{ $roleOption }}" {{ $roleFilter === $roleOption ? 'selected' : '' }}>
                            {{ ucfirst($roleOption) }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
                @if ($searchQuery !== '' || $roleFilter !== '')
                    <a href="{{ route('administrator.users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>

            <span class="adm-pill">Total Aktif: <strong class="ms-1">{{ $users->total() }}</strong></span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0 adm-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIP / ID Masuk</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Status PWA</th>
                        <th>Keamanan Akun</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $userItem)
                            @php
                                $isSelf = (int) $userItem->id === (int) $currentAdminId;
                                $isProtectedRole = in_array($userItem->role, $protectedRoles, true);
                                $isProtected = $isSelf || $isProtectedRole;
                                $hasPwaInstalled = in_array((int) $userItem->id, $pwaInstalledUserIds ?? [], true);
                                $hasBiometric = in_array((int) $userItem->id, $biometricEnabledUserIds ?? [], true);
                                $hasTwoFactor = in_array((int) $userItem->id, $twoFactorEnabledUserIds ?? [], true);
                            @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $userItem->name }}</div>
                                @if ($isSelf)
                                    <small style="color: var(--adm-text-muted);">Akun Anda Saat Ini</small>
                                @endif
                            </td>
                            <td>{{ $userItem->nip ?: '-' }}</td>
                            <td>{{ $userItem->email ?: '-' }}</td>
                            <td>
                                <span class="adm-pill text-uppercase">{{ $userItem->role }}</span>
                            </td>
                            <td>
                                <span class="adm-pill adm-pill-active">{{ ucfirst((string) ($userItem->status ?? 'aktif')) }}</span>
                            </td>
                            <td>
                                @if ($hasPwaInstalled)
                                    <span class="adm-pill adm-pill-pwa-installed">Terpasang</span>
                                @else
                                    <span class="adm-pill">Belum Terdeteksi</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-security-badges">
                                    <span class="adm-pill">Password</span>
                                    @if ($hasBiometric)
                                        <span class="adm-pill adm-pill-bio">Biometric</span>
                                    @endif
                                    @if ($hasTwoFactor)
                                        <span class="adm-pill adm-pill-2fa">2FA</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="adm-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary js-adm-edit-btn"
                                        data-action="{{ route('administrator.users.update', ['id' => $userItem->id]) }}"
                                        data-name="{{ $userItem->name }}"
                                        data-nip="{{ $userItem->nip ?? '' }}"
                                        data-email="{{ $userItem->email ?? '' }}"
                                        data-role="{{ $userItem->role }}"
                                    >
                                        <i class="bx bx-edit-alt me-1"></i>Edit
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary js-adm-reset-btn"
                                        data-url="{{ route('administrator.users.reset-link', ['id' => $userItem->id]) }}"
                                        data-name="{{ $userItem->name }}"
                                    >
                                        <i class="bx bx-link me-1"></i>Link Reset
                                    </button>

                                    @if ($isProtected)
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            disabled
                                            title="{{ $isSelf ? 'Akun yang sedang Anda gunakan tidak dapat dihapus.' : 'Role penting dilindungi dan tidak dapat dihapus.' }}"
                                        >
                                            <i class="bx bx-shield me-1"></i>Dilindungi
                                        </button>
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('administrator.users.destroy', ['id' => $userItem->id]) }}"
                                            class="d-inline js-adm-delete-form"
                                            data-name="{{ $userItem->name }}"
                                            data-role="{{ $userItem->role }}"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bx bx-trash me-1"></i>Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4" style="color: var(--adm-text-muted);">
                                Tidak ada data pengguna aktif yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="adm-pagination-bar">
            <small style="color: var(--adm-text-muted);">
                Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} akun aktif
            </small>
            <div>
                {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    {{-- Modal Edit User --}}
    <div class="modal fade" id="admEditUserModal" tabindex="-1" aria-labelledby="admEditUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="admEditUserForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="admEditUserModalLabel">Edit Data Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Role Akun</label>
                            <input type="text" id="admEditRolePreview" class="form-control" readonly disabled>
                            <small class="text-muted">Role dan hak akses tidak dapat diubah melalui form edit ini.</small>
                        </div>
                        <div class="mb-3">
                            <label for="admEditName" class="form-label">Nama Lengkap</label>
                            <input type="text" id="admEditName" name="name" class="form-control" maxlength="255" required>
                        </div>
                        <div class="mb-3">
                            <label for="admEditNip" class="form-label">NIP / ID Masuk</label>
                            <input type="text" id="admEditNip" name="nip" class="form-control" maxlength="255">
                        </div>
                        <div class="mb-0">
                            <label for="admEditEmail" class="form-label">Email</label>
                            <input type="email" id="admEditEmail" name="email" class="form-control" maxlength="255">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Link Reset Password --}}
    <div class="modal fade" id="admResetLinkModal" tabindex="-1" aria-labelledby="admResetLinkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="admResetLinkModalLabel">Link Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Link reset password khusus untuk akun <strong id="admResetTargetName">-</strong>:</p>
                    <div class="input-group mb-2">
                        <input type="text" id="admResetUrlInput" class="form-control" readonly aria-label="URL Reset Password">
                        <button type="button" id="admCopyResetUrlBtn" class="btn btn-primary">Salin Link</button>
                    </div>
                    <div id="admCopyFeedback" class="small text-success d-none mb-2">Link berhasil disalin ke clipboard.</div>
                    <div class="alert alert-warning py-2 px-3 mb-0 small">
                        Link ini hanya berlaku untuk akun tujuan selama <strong id="admResetExpiresText">60 menit</strong> dan hanya dapat dipakai <strong>1 kali</strong>. Password lama maupun password baru tidak pernah ditampilkan kepada Administrator.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var editModalEl = document.getElementById('admEditUserModal');
    var editForm = document.getElementById('admEditUserForm');
    var editRoleEl = document.getElementById('admEditRolePreview');
    var editNameEl = document.getElementById('admEditName');
    var editNipEl = document.getElementById('admEditNip');
    var editEmailEl = document.getElementById('admEditEmail');

    document.querySelectorAll('.js-adm-edit-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!editForm || !editModalEl || typeof bootstrap === 'undefined') {
                return;
            }
            editForm.setAttribute('action', btn.getAttribute('data-action') || '');
            editRoleEl.value = (btn.getAttribute('data-role') || '').toUpperCase();
            editNameEl.value = btn.getAttribute('data-name') || '';
            editNipEl.value = btn.getAttribute('data-nip') || '';
            editEmailEl.value = btn.getAttribute('data-email') || '';
            bootstrap.Modal.getOrCreateInstance(editModalEl).show();
        });
    });

    document.querySelectorAll('.js-adm-delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var name = form.getAttribute('data-name') || 'pengguna ini';
            var role = form.getAttribute('data-role') || '';
            var confirmed = window.confirm(
                'Hapus akun "' + name + '" (Role: ' + role + ')? Akun yang dihapus akan kehilangan akses dan sesi aktifnya langsung dihentikan.'
            );
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    var resetModalEl = document.getElementById('admResetLinkModal');
    var resetTargetName = document.getElementById('admResetTargetName');
    var resetUrlInput = document.getElementById('admResetUrlInput');
    var resetExpiresText = document.getElementById('admResetExpiresText');
    var copyFeedback = document.getElementById('admCopyFeedback');
    var copyBtn = document.getElementById('admCopyResetUrlBtn');
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    document.querySelectorAll('.js-adm-reset-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            var url = btn.getAttribute('data-url') || '';
            var targetName = btn.getAttribute('data-name') || 'pengguna';
            if (!url) {
                return;
            }

            btn.disabled = true;
            if (copyFeedback) copyFeedback.classList.add('d-none');

            try {
                var res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: '{}'
                });
                var payload = await res.json();
                if (!res.ok || !payload.ok || !payload.data || !payload.data.reset_url) {
                    throw new Error((payload && payload.message) || 'Gagal membuat link reset password.');
                }
                resetTargetName.textContent = payload.data.user_name || targetName;
                resetUrlInput.value = payload.data.reset_url;
                resetExpiresText.textContent = String(payload.data.expires_in_minutes || 60) + ' menit';
                if (resetModalEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(resetModalEl).show();
                }
            } catch (err) {
                window.alert(err.message || 'Gagal membuat link reset password.');
            } finally {
                btn.disabled = false;
            }
        });
    });

    if (copyBtn && resetUrlInput) {
        copyBtn.addEventListener('click', function () {
            resetUrlInput.select();
            resetUrlInput.setSelectionRange(0, resetUrlInput.value.length);
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(resetUrlInput.value).then(function () {
                    if (copyFeedback) copyFeedback.classList.remove('d-none');
                }).catch(function () {
                    document.execCommand('copy');
                    if (copyFeedback) copyFeedback.classList.remove('d-none');
                });
            } else {
                document.execCommand('copy');
                if (copyFeedback) copyFeedback.classList.remove('d-none');
            }
        });
    }
});
</script>
@endsection
