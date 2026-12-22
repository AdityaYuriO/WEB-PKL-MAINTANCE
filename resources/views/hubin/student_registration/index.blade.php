@extends('layout.main')

@section('content')
<div id="srl-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #srl-page {
            --srl-bg: #ffffff;
            --srl-surface: #f8fafc;
            --srl-border: #e2e8f0;
            --srl-border-strong: #cbd5e1;
            --srl-text: #0f172a;
            --srl-muted: #64748b;
            --srl-accent: #2563eb;
            --srl-accent-hover: #1d4ed8;
            --srl-accent-soft: #eff6ff;
            --srl-radius: 12px;
        }

        html.dark-style #srl-page,
        [data-bs-theme="dark"] #srl-page {
            --srl-bg: #1e293b;
            --srl-surface: #0f172a;
            --srl-border: #334155;
            --srl-border-strong: #475569;
            --srl-text: #f8fafc;
            --srl-muted: #94a3b8;
            --srl-accent: #3b82f6;
            --srl-accent-hover: #2563eb;
            --srl-accent-soft: rgba(59, 130, 246, 0.16);
        }

        #srl-page .srl-panel {
            background-color: var(--srl-bg);
            border: 1px solid var(--srl-border);
            border-radius: var(--srl-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        #srl-page .srl-header {
            padding: 1.25rem 1.4rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.9rem;
            margin-bottom: 1rem;
        }

        #srl-page .srl-title {
            margin: 0 0 0.2rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--srl-text);
        }

        #srl-page .srl-subtitle {
            margin: 0;
            font-size: 0.84rem;
            color: var(--srl-muted);
        }

        #srl-page .srl-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            height: 38px;
            padding: 0 1rem;
            border-radius: 8px;
            border: 1px solid var(--srl-accent);
            background-color: var(--srl-accent);
            color: #ffffff;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        #srl-page .srl-btn-primary:hover {
            background-color: var(--srl-accent-hover);
            color: #ffffff;
        }

        #srl-page .srl-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            height: 32px;
            padding: 0 0.65rem;
            border-radius: 7px;
            border: 1px solid var(--srl-border-strong);
            background-color: var(--srl-bg);
            color: var(--srl-text);
            font-size: 0.78rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        #srl-page .srl-btn-outline:hover {
            background-color: var(--srl-surface);
            color: var(--srl-text);
        }

        #srl-page .srl-btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
            padding: 0 0.65rem;
            border-radius: 7px;
            border: 1px solid #fecaca;
            background-color: #fef2f2;
            color: #b91c1c;
            font-size: 0.78rem;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
        }

        html.dark-style #srl-page .srl-btn-danger,
        [data-bs-theme="dark"] #srl-page .srl-btn-danger {
            background-color: rgba(239, 68, 68, 0.14);
            border-color: rgba(248, 113, 113, 0.35);
            color: #fca5a5;
        }

        #srl-page .srl-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        #srl-page .srl-stat-card {
            padding: 0.95rem 1.15rem;
        }

        #srl-page .srl-stat-label {
            font-size: 0.74rem;
            font-weight: 600;
            color: var(--srl-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        #srl-page .srl-stat-value {
            margin-top: 0.25rem;
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--srl-text);
            line-height: 1.1;
        }

        #srl-page .srl-created-box {
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid #bbf7d0;
            background-color: #f0fdf4;
            border-radius: var(--srl-radius);
            color: #14532d;
        }

        #srl-page .srl-created-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
            gap: 0.75rem;
            margin-top: 0.7rem;
        }

        #srl-page .srl-copy-row {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        #srl-page .srl-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.78rem;
        }

        #srl-page .srl-table th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--srl-muted);
            background-color: var(--srl-surface);
            border-bottom: 1px solid var(--srl-border);
            white-space: nowrap;
        }

        #srl-page .srl-table td {
            vertical-align: middle;
            border-bottom-color: var(--srl-border);
            color: var(--srl-text);
            font-size: 0.83rem;
        }

        #srl-page .srl-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        #srl-page .srl-badge-active {
            background-color: #dcfce7;
            border-color: #bbf7d0;
            color: #166534;
        }

        #srl-page .srl-badge-expired {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #475569;
        }

        #srl-page .srl-badge-quota_full {
            background-color: #fef3c7;
            border-color: #fde68a;
            color: #92400e;
        }

        #srl-page .srl-badge-inactive {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        #srl-page .srl-muted {
            font-size: 0.74rem;
            color: var(--srl-muted);
        }

        #srl-page .srl-actions {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: nowrap;
        }

        #srl-page .srl-empty {
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--srl-muted);
        }

        @media (max-width: 768px) {
            #srl-page .srl-stats,
            #srl-page .srl-created-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="srl-panel srl-header">
        <div>
            <h1 class="srl-title">Link Pendaftaran Siswa</h1>
            <p class="srl-subtitle">Bagikan tautan dan token pendaftaran agar siswa dapat membuat akun sendiri dengan batas kuota dan masa berlaku.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('user.siswa') }}" class="srl-btn-outline" style="height:38px;">Kembali ke User Siswa</a>
            <button type="button" class="srl-btn-primary" data-bs-toggle="modal" data-bs-target="#srlCreateModal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Buat Link Baru</span>
            </button>
        </div>
    </div>

    @if (session('created_link_url') && session('created_link_token'))
        <div class="srl-created-box" role="status">
            <div style="font-weight:700;font-size:0.9rem;">
                Link pendaftaran "{{ session('created_link_label') }}" berhasil dibuat
            </div>
            <div class="srl-created-grid">
                <div>
                    <div style="font-size:0.74rem;font-weight:600;margin-bottom:4px;">Tautan Pendaftaran</div>
                    <div class="srl-copy-row">
                        <input type="text" class="form-control form-control-sm srl-mono" readonly value="{{ session('created_link_url') }}">
                        <button type="button" class="srl-btn-outline" data-srl-copy="{{ session('created_link_url') }}">Salin Link</button>
                    </div>
                </div>
                <div>
                    <div style="font-size:0.74rem;font-weight:600;margin-bottom:4px;">Token Pendaftaran</div>
                    <div class="srl-copy-row">
                        <input type="text" class="form-control form-control-sm srl-mono" readonly value="{{ session('created_link_token') }}">
                        <button type="button" class="srl-btn-outline" data-srl-copy="{{ session('created_link_token') }}">Salin Token</button>
                    </div>
                </div>
            </div>
        </div>
    @elseif (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="srl-stats">
        <div class="srl-panel srl-stat-card">
            <div class="srl-stat-label">Total Link</div>
            <div class="srl-stat-value">{{ $stats['total_links'] }}</div>
        </div>
        <div class="srl-panel srl-stat-card">
            <div class="srl-stat-label">Link Aktif</div>
            <div class="srl-stat-value">{{ $stats['active_links'] }}</div>
        </div>
        <div class="srl-panel srl-stat-card">
            <div class="srl-stat-label">Total Pendaftar</div>
            <div class="srl-stat-value">{{ $stats['total_registered'] }}</div>
        </div>
    </div>

    <div class="srl-panel">
        @if ($links->isEmpty())
            <div class="srl-empty">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
                <p style="margin:0.6rem 0 0.25rem;font-weight:600;color:var(--srl-text);">Belum ada link pendaftaran</p>
                <p style="margin:0;font-size:0.83rem;">Buat link pendaftaran pertama Anda untuk dibagikan kepada siswa.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table srl-table mb-0">
                    <thead>
                        <tr>
                            <th>Label &amp; Tautan</th>
                            <th>Token</th>
                            <th>Status</th>
                            <th>Pendaftar / Kuota</th>
                            <th>Kedaluwarsa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($links as $link)
                            @php
                                $statusKey = $link->statusKey();
                                $statusLabel = $link->statusLabel();
                                $publicUrl = $link->publicUrl();
                                $plainToken = $revealedTokens[$link->id] ?? null;
                                $remaining = $link->remainingQuota();
                                $applicants = $link->usages->map(static function ($usage): array {
                                    $u = $usage->user;
                                    return [
                                        'name' => $u?->name ?? '-',
                                        'nip' => $u?->nip ?? '-',
                                        'email' => $u?->email ?? '-',
                                        'konke' => $u?->konke?->name_konke ?? '-',
                                        'kelas' => $u?->kelas?->name_kelas ?? '-',
                                        'tahun_ajaran' => $u?->tahun_ajaran ?? '-',
                                        'registered_at' => $usage->registered_at?->format('d M Y H:i') ?? '-',
                                    ];
                                })->values()->all();
                            @endphp
                            <tr>
                                <td style="min-width:240px;">
                                    <div style="font-weight:600;">{{ $link->label }}</div>
                                    <div class="srl-copy-row mt-1">
                                        <span class="srl-mono srl-muted text-truncate" style="max-width:210px;" title="{{ $publicUrl }}">{{ $publicUrl }}</span>
                                        <button type="button" class="srl-btn-outline" style="height:26px;font-size:0.72rem;" data-srl-copy="{{ $publicUrl }}">Salin Link</button>
                                    </div>
                                </td>
                                <td style="min-width:190px;">
                                    @if ($plainToken)
                                        <div class="srl-copy-row">
                                            <span class="srl-mono" style="font-weight:600;">{{ $plainToken }}</span>
                                            <button type="button" class="srl-btn-outline" style="height:26px;font-size:0.72rem;" data-srl-copy="{{ $plainToken }}">Salin Token</button>
                                        </div>
                                    @else
                                        <span class="srl-muted">Tersimpan ter-hash</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="srl-badge srl-badge-{{ $statusKey }}">{{ $statusLabel }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div><strong>{{ (int) $link->used_count }}</strong> / {{ (int) $link->max_uses }}</div>
                                    <div class="srl-muted">Sisa {{ $remaining }} kuota</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div>{{ $link->expires_at?->format('d M Y') }}</div>
                                    <div class="srl-muted">{{ $link->expires_at?->format('H:i') }} WIB</div>
                                </td>
                                <td>
                                    <div class="srl-actions">
                                        <button type="button"
                                                class="srl-btn-outline"
                                                data-srl-applicants='@json($applicants)'
                                                data-srl-label="{{ $link->label }}">
                                            Pendaftar ({{ count($applicants) }})
                                        </button>

                                        <form action="{{ route('hubin.student-registration.toggle', ['link' => $link->id]) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="srl-btn-outline">
                                                {{ $link->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('hubin.student-registration.destroy', ['link' => $link->id]) }}"
                                              method="POST"
                                              class="d-inline"
                                              data-srl-delete-form
                                              data-srl-delete-title="{{ $link->label }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="srl-btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($links->hasPages())
                <div style="padding:0.9rem 1.25rem;border-top:1px solid var(--srl-border);">
                    {{ $links->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- Modal Buat Link Pendaftaran Baru --}}
<div class="modal fade" id="srlCreateModal" tabindex="-1" aria-labelledby="srlCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('hubin.student-registration.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="srlCreateModalLabel">Buat Link Pendaftaran Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="srl-label" class="form-label fw-semibold">Nama / Label Link</label>
                    <input id="srl-label" type="text" name="label" class="form-control" maxlength="120" value="{{ old('label') }}" placeholder="Contoh: Pendaftaran Siswa PKL XII RPL" required>
                </div>

                <div class="mb-3">
                    <label for="srl-token" class="form-label fw-semibold">Token Pendaftaran</label>
                    <div class="input-group">
                        <input id="srl-token" type="text" name="token" class="form-control srl-mono" maxlength="64" value="{{ old('token', $suggestedToken) }}" placeholder="Minimal 8 karakter">
                        <button type="button" class="btn btn-outline-secondary" id="srl-gen-token">Acak Token</button>
                    </div>
                    <div class="form-text">Token disimpan dalam bentuk hash di database dan dapat dipakai banyak siswa melalui link ini.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="srl-max-uses" class="form-label fw-semibold">Batas Maksimal Pendaftar</label>
                        <input id="srl-max-uses" type="number" name="max_uses" class="form-control" min="1" max="5000" value="{{ old('max_uses', 36) }}" required>
                    </div>
                    <div class="col-sm-6">
                        <label for="srl-expires-at" class="form-label fw-semibold">Berlaku Sampai</label>
                        <input id="srl-expires-at" type="datetime-local" name="expires_at" class="form-control" value="{{ old('expires_at', now()->addDays(7)->format('Y-m-d\TH:i')) }}" required>
                    </div>
                </div>

                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input id="srl-is-active" class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                    <label class="form-check-label" for="srl-is-active">Aktifkan link segera setelah dibuat</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Buat Link</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Daftar Siswa Pendaftar --}}
<div class="modal fade" id="srlApplicantsModal" tabindex="-1" aria-labelledby="srlApplicantsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="srlApplicantsModalLabel">Daftar Pendaftar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIP/NIS</th>
                                <th>Email</th>
                                <th>Konsentrasi</th>
                                <th>Kelas</th>
                                <th>Thn Ajaran</th>
                                <th>Waktu Daftar</th>
                            </tr>
                        </thead>
                        <tbody id="srl-applicants-body"></tbody>
                    </table>
                </div>
                <div id="srl-applicants-empty" class="text-center text-muted py-4" style="display:none;">
                    Belum ada siswa yang mendaftar melalui link ini.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    function fallbackCopy(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
        } catch (e) {}
        document.body.removeChild(ta);
    }

    document.querySelectorAll('[data-srl-copy]').forEach(function (btn) {
        var originalText = btn.textContent;
        btn.addEventListener('click', function () {
            var value = btn.getAttribute('data-srl-copy') || '';
            if (!value) return;
            var done = function () {
                btn.textContent = 'Tersalin';
                setTimeout(function () { btn.textContent = originalText; }, 1600);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(value).then(done).catch(function () {
                    fallbackCopy(value);
                    done();
                });
            } else {
                fallbackCopy(value);
                done();
            }
        });
    });

    var genBtn = document.getElementById('srl-gen-token');
    var tokenInput = document.getElementById('srl-token');
    if (genBtn && tokenInput) {
        genBtn.addEventListener('click', function () {
            var alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            var bytes = new Uint8Array(16);
            if (window.crypto && window.crypto.getRandomValues) {
                window.crypto.getRandomValues(bytes);
            } else {
                for (var i = 0; i < 16; i++) {
                    bytes[i] = Math.floor(Math.random() * 256);
                }
            }
            var raw = '';
            for (var j = 0; j < 16; j++) {
                raw += alphabet[bytes[j] % alphabet.length];
            }
            tokenInput.value = raw.slice(0, 4) + '-' + raw.slice(4, 8) + '-' + raw.slice(8, 12) + '-' + raw.slice(12, 16);
        });
    }

    var applicantsModalEl = document.getElementById('srlApplicantsModal');
    var applicantsBody = document.getElementById('srl-applicants-body');
    var applicantsEmpty = document.getElementById('srl-applicants-empty');
    var applicantsTitle = document.getElementById('srlApplicantsModalLabel');

    document.querySelectorAll('[data-srl-applicants]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var items = JSON.parse(btn.getAttribute('data-srl-applicants') || '[]');
            var label = btn.getAttribute('data-srl-label') || '';
            applicantsTitle.textContent = 'Pendaftar: ' + label;
            applicantsBody.innerHTML = '';

            if (!Array.isArray(items) || items.length === 0) {
                applicantsEmpty.style.display = 'block';
            } else {
                applicantsEmpty.style.display = 'none';
                items.forEach(function (row) {
                    var tr = document.createElement('tr');
                    ['name', 'nip', 'email', 'konke', 'kelas', 'tahun_ajaran', 'registered_at'].forEach(function (key) {
                        var td = document.createElement('td');
                        td.textContent = row[key] || '-';
                        tr.appendChild(td);
                    });
                    applicantsBody.appendChild(tr);
                });
            }

            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(applicantsModalEl).show();
            }
        });
    });

    document.querySelectorAll('[data-srl-delete-form]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            var title = form.getAttribute('data-srl-delete-title') || 'link ini';
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus link pendaftaran?',
                    text: 'Link "' + title + '" akan dihapus dan tidak dapat digunakan lagi oleh siswa baru.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = '1';
                        form.submit();
                    }
                });
            } else if (window.confirm('Hapus link "' + title + '"?')) {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    });

    @if ($errors->any())
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var createModalEl = document.getElementById('srlCreateModal');
            if (createModalEl) {
                bootstrap.Modal.getOrCreateInstance(createModalEl).show();
            }
        }
    @endif
})();
</script>
@endpush
