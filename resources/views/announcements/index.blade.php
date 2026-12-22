@extends('layout.main')

@section('content')
<div id="ann-mgmt-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #ann-mgmt-page {
            --am-bg: #ffffff;
            --am-surface: #f8fafc;
            --am-border: #e2e8f0;
            --am-border-strong: #cbd5e1;
            --am-text: #0f172a;
            --am-muted: #64748b;
            --am-accent: #2563eb;
            --am-accent-hover: #1d4ed8;
            --am-accent-soft: #eff6ff;
            --am-radius: 12px;
        }

        html.dark-style #ann-mgmt-page,
        [data-bs-theme="dark"] #ann-mgmt-page {
            --am-bg: #1e293b;
            --am-surface: #0f172a;
            --am-border: #334155;
            --am-border-strong: #475569;
            --am-text: #f8fafc;
            --am-muted: #94a3b8;
            --am-accent: #3b82f6;
            --am-accent-hover: #2563eb;
            --am-accent-soft: rgba(59, 130, 246, 0.16);
        }

        #ann-mgmt-page .am-panel {
            background-color: var(--am-bg);
            border: 1px solid var(--am-border);
            border-radius: var(--am-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        #ann-mgmt-page .am-header {
            padding: 1.25rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        #ann-mgmt-page .am-title {
            margin: 0 0 0.25rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--am-text);
        }

        #ann-mgmt-page .am-subtitle {
            margin: 0;
            font-size: 0.84rem;
            color: var(--am-muted);
        }

        #ann-mgmt-page .am-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            height: 38px;
            padding: 0 1rem;
            border-radius: 8px;
            border: 1px solid var(--am-accent);
            background-color: var(--am-accent);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        #ann-mgmt-page .am-btn-primary:hover {
            background-color: var(--am-accent-hover);
            color: #ffffff;
        }

        #ann-mgmt-page .am-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            height: 34px;
            padding: 0 0.7rem;
            border-radius: 7px;
            border: 1px solid var(--am-border-strong);
            background-color: var(--am-bg);
            color: var(--am-text);
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }

        #ann-mgmt-page .am-btn-outline:hover {
            background-color: var(--am-surface);
            color: var(--am-text);
        }

        #ann-mgmt-page .am-btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 0.65rem;
            border-radius: 7px;
            border: 1px solid #fecaca;
            background-color: #fef2f2;
            color: #b91c1c;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
        }

        html.dark-style #ann-mgmt-page .am-btn-danger,
        [data-bs-theme="dark"] #ann-mgmt-page .am-btn-danger {
            background-color: rgba(239, 68, 68, 0.14);
            border-color: rgba(248, 113, 113, 0.35);
            color: #fca5a5;
        }

        #ann-mgmt-page .am-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        #ann-mgmt-page .am-stat-card {
            padding: 0.95rem 1.1rem;
        }

        #ann-mgmt-page .am-stat-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--am-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        #ann-mgmt-page .am-stat-value {
            margin-top: 0.25rem;
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--am-text);
            line-height: 1.1;
        }

        #ann-mgmt-page .am-filters {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--am-border);
            display: grid;
            grid-template-columns: minmax(180px, 1.8fr) repeat(3, minmax(130px, 1fr)) auto;
            gap: 0.65rem;
            align-items: end;
        }

        #ann-mgmt-page .am-filter-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--am-muted);
            margin-bottom: 0.3rem;
        }

        #ann-mgmt-page .am-control {
            width: 100%;
            height: 36px;
            padding: 0 0.65rem;
            border-radius: 7px;
            border: 1px solid var(--am-border-strong);
            background-color: var(--am-bg);
            color: var(--am-text);
            font-size: 0.83rem;
        }

        #ann-mgmt-page .am-table th {
            font-size: 0.73rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--am-muted);
            background-color: var(--am-surface);
            border-bottom: 1px solid var(--am-border);
            white-space: nowrap;
        }

        #ann-mgmt-page .am-table td {
            vertical-align: middle;
            border-bottom-color: var(--am-border);
            color: var(--am-text);
            font-size: 0.84rem;
        }

        #ann-mgmt-page .am-item-head {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-width: 220px;
        }

        #ann-mgmt-page .am-thumb {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--am-border);
            background-color: var(--am-surface);
            flex-shrink: 0;
        }

        #ann-mgmt-page .am-thumb-empty {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            border: 1px solid var(--am-border);
            background-color: var(--am-surface);
            color: var(--am-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #ann-mgmt-page .am-item-title {
            font-weight: 600;
            color: var(--am-text);
            line-height: 1.3;
        }

        #ann-mgmt-page .am-item-excerpt {
            font-size: 0.77rem;
            color: var(--am-muted);
            margin-top: 2px;
            line-height: 1.35;
        }

        #ann-mgmt-page .am-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        #ann-mgmt-page .am-badge-popup {
            background-color: var(--am-accent-soft);
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        #ann-mgmt-page .am-badge-alert {
            background-color: #fef3c7;
            border-color: #fde68a;
            color: #92400e;
        }

        #ann-mgmt-page .am-badge-active {
            background-color: #dcfce7;
            border-color: #bbf7d0;
            color: #166534;
        }

        #ann-mgmt-page .am-badge-scheduled {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        #ann-mgmt-page .am-badge-expired {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #475569;
        }

        #ann-mgmt-page .am-badge-inactive {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        #ann-mgmt-page .am-role-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.28rem;
            max-width: 210px;
        }

        #ann-mgmt-page .am-role-chip {
            display: inline-block;
            padding: 0.14rem 0.48rem;
            border-radius: 6px;
            border: 1px solid var(--am-border);
            background-color: var(--am-surface);
            color: var(--am-text);
            font-size: 0.7rem;
            font-weight: 500;
        }

        #ann-mgmt-page .am-actions {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: nowrap;
        }

        #ann-mgmt-page .am-schedule {
            font-size: 0.78rem;
            line-height: 1.45;
            white-space: nowrap;
            color: var(--am-text);
        }

        #ann-mgmt-page .am-schedule-muted {
            color: var(--am-muted);
            font-size: 0.72rem;
        }

        #ann-mgmt-page .am-empty {
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--am-muted);
        }

        #ann-mgmt-page .am-empty-title {
            margin: 0.6rem 0 0.25rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--am-text);
        }

        #ann-mgmt-page .am-pagination {
            padding: 0.9rem 1.25rem;
            border-top: 1px solid var(--am-border);
        }

        @media (max-width: 1100px) {
            #ann-mgmt-page .am-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            #ann-mgmt-page .am-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            #ann-mgmt-page .am-filters {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="am-panel am-header">
        <div>
            <h1 class="am-title">Pusat Pengumuman</h1>
            <p class="am-subtitle">Kelola pengumuman Popup dan Alert terjadwal berdasarkan target role pengguna WebPKL.</p>
        </div>
        <a href="{{ route($routePrefix.'create') }}" class="am-btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>Buat Pengumuman</span>
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="am-stats">
        <div class="am-panel am-stat-card">
            <div class="am-stat-label">Sedang Tayang</div>
            <div class="am-stat-value">{{ $stats['active'] }}</div>
        </div>
        <div class="am-panel am-stat-card">
            <div class="am-stat-label">Terjadwal</div>
            <div class="am-stat-value">{{ $stats['scheduled'] }}</div>
        </div>
        <div class="am-panel am-stat-card">
            <div class="am-stat-label">Berakhir</div>
            <div class="am-stat-value">{{ $stats['expired'] }}</div>
        </div>
        <div class="am-panel am-stat-card">
            <div class="am-stat-label">Nonaktif</div>
            <div class="am-stat-value">{{ $stats['inactive'] }}</div>
        </div>
    </div>

    <div class="am-panel">
        <form action="{{ route($routePrefix.'index') }}" method="GET" class="am-filters">
            <div>
                <label class="am-filter-label" for="am-filter-search">Pencarian</label>
                <input id="am-filter-search"
                       type="text"
                       name="search"
                       value="{{ $filters['search'] }}"
                       class="am-control"
                       placeholder="Cari judul atau deskripsi...">
            </div>
            <div>
                <label class="am-filter-label" for="am-filter-type">Jenis</label>
                <select id="am-filter-type" name="type" class="am-control">
                    <option value="">Semua Jenis</option>
                    <option value="popup" @selected($filters['type'] === 'popup')>Popup</option>
                    <option value="alert" @selected($filters['type'] === 'alert')>Alert</option>
                </select>
            </div>
            <div>
                <label class="am-filter-label" for="am-filter-status">Status</label>
                <select id="am-filter-status" name="status" class="am-control">
                    <option value="">Semua Status</option>
                    <option value="active" @selected($filters['status'] === 'active')>Tayang</option>
                    <option value="scheduled" @selected($filters['status'] === 'scheduled')>Terjadwal</option>
                    <option value="expired" @selected($filters['status'] === 'expired')>Berakhir</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div>
                <label class="am-filter-label" for="am-filter-role">Target Role</label>
                <select id="am-filter-role" name="role" class="am-control">
                    <option value="">Semua Target</option>
                    <option value="all" @selected($filters['role'] === 'all')>Semua Role (Broadcast)</option>
                    @foreach ($availableRoles as $code => $label)
                        <option value="{{ $code }}" @selected($filters['role'] === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:0.4rem;">
                <button type="submit" class="am-btn-outline" style="height:36px;">Filter</button>
                <a href="{{ route($routePrefix.'index') }}" class="am-btn-outline" style="height:36px;">Reset</a>
            </div>
        </form>

        @if ($announcements->isEmpty())
            <div class="am-empty">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m3 11 18-5v12L3 14v-3z"></path>
                    <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                </svg>
                <p class="am-empty-title">Belum ada pengumuman</p>
                <p style="margin:0;font-size:0.83rem;">Buat pengumuman Popup atau Alert pertama Anda untuk ditampilkan kepada pengguna sesuai role.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table am-table mb-0">
                    <thead>
                        <tr>
                            <th>Pengumuman</th>
                            <th>Jenis</th>
                            <th>Target Role</th>
                            <th>Jadwal Tayang</th>
                            <th>Status</th>
                            <th>Ditutup</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($announcements as $item)
                            @php
                                $statusKey = $item->scheduleStatus();
                                $statusLabel = $item->scheduleStatusLabel();
                                $roleLabels = $item->targetRoleLabels();
                                $previewData = [
                                    'title' => $item->title,
                                    'description' => $item->description,
                                    'type' => $item->type,
                                    'image_url' => $item->imageUrl(),
                                ];
                            @endphp
                            <tr>
                                <td>
                                    <div class="am-item-head">
                                        @if ($item->image_path)
                                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="am-thumb">
                                        @else
                                            <span class="am-thumb-empty" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                    <polyline points="21 15 16 10 5 21"></polyline>
                                                </svg>
                                            </span>
                                        @endif
                                        <div style="min-width:0;">
                                            @if ($item->type === 'popup')
                                                <div class="am-item-title">{{ $item->title !== '' ? $item->title : 'Poster Popup #'.$item->id }}</div>
                                                <div class="am-item-excerpt">Hanya poster gambar</div>
                                            @else
                                                <div class="am-item-title">{{ $item->title }}</div>
                                                <div class="am-item-excerpt">{{ \Illuminate\Support\Str::limit($item->description, 75) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="am-badge {{ $item->type === 'alert' ? 'am-badge-alert' : 'am-badge-popup' }}">
                                        {{ $item->typeLabel() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="am-role-list">
                                        @foreach (array_slice($roleLabels, 0, 3) as $label)
                                            <span class="am-role-chip">{{ $label }}</span>
                                        @endforeach
                                        @if (count($roleLabels) > 3)
                                            <span class="am-role-chip">+{{ count($roleLabels) - 3 }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="am-schedule">
                                        <div>{{ $item->starts_at?->format('d M Y H:i') }}</div>
                                        <div class="am-schedule-muted">s/d {{ $item->ends_at?->format('d M Y H:i') }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="am-badge am-badge-{{ $statusKey }}">
                                        {{ $statusLabel }}
                                    </span>
                                    <div class="am-schedule-muted mt-1">
                                        {{ $item->creator?->name ?? 'Sistem' }}
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight:600;">{{ (int) $item->dismissals_count }}</span>
                                    <div class="am-schedule-muted">P{{ (int) $item->period_version }}</div>
                                </td>
                                <td>
                                    <div class="am-actions">
                                        <button type="button"
                                                class="am-btn-outline"
                                                data-am-preview='@json($previewData)'
                                                title="Preview">
                                            Preview
                                        </button>

                                        <a href="{{ route($routePrefix.'edit', ['announcement' => $item->id]) }}"
                                           class="am-btn-outline">
                                            Edit
                                        </a>

                                        <form action="{{ route($routePrefix.'toggle', ['announcement' => $item->id]) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="am-btn-outline">
                                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route($routePrefix.'destroy', ['announcement' => $item->id]) }}"
                                              method="POST"
                                              class="d-inline"
                                              data-am-delete-form
                                              data-am-delete-title="{{ $item->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="am-btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($announcements->hasPages())
                <div class="am-pagination">
                    {{ $announcements->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- Inline Preview Modal untuk daftar pengumuman --}}
<div id="am-preview-backdrop" class="ann-popup-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
    <div id="am-preview-popup-box" class="ann-popup-poster-wrap" style="display:none;transform:none;">
        <button type="button" class="ann-popup-close-x" data-am-preview-close aria-label="Tutup">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
        <img id="am-preview-popup-img" class="ann-popup-poster-img" src="" alt="">
    </div>

    <div id="am-preview-alert-box" style="display:none;width:100%;max-width:760px;">
        <div class="ann-alert-banner" style="box-shadow:0 18px 40px rgba(15,23,42,0.22);">
            <img id="am-preview-alert-img" src="" alt="" class="ann-alert-thumb" style="display:none;">
            <span id="am-preview-alert-icon" class="ann-alert-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </span>
            <div class="ann-alert-body">
                <p id="am-preview-alert-title" class="ann-alert-title"></p>
                <p id="am-preview-alert-desc" class="ann-alert-desc"></p>
            </div>
            <button type="button" class="ann-alert-close" data-am-preview-close aria-label="Tutup preview">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var backdrop = document.getElementById('am-preview-backdrop');
    var popupBox = document.getElementById('am-preview-popup-box');
    var alertBox = document.getElementById('am-preview-alert-box');

    function closePreview() {
        if (!backdrop) return;
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        popupBox.style.display = 'none';
        alertBox.style.display = 'none';
    }

    document.querySelectorAll('[data-am-preview]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var data = JSON.parse(btn.getAttribute('data-am-preview') || '{}');
            popupBox.style.display = 'none';
            alertBox.style.display = 'none';

            if (data.type === 'alert') {
                document.getElementById('am-preview-alert-title').textContent = data.title || '';
                document.getElementById('am-preview-alert-desc').textContent = data.description || '';
                var aImg = document.getElementById('am-preview-alert-img');
                var aIcon = document.getElementById('am-preview-alert-icon');
                if (data.image_url) {
                    aImg.src = data.image_url;
                    aImg.style.display = 'block';
                    aIcon.style.display = 'none';
                } else {
                    aImg.removeAttribute('src');
                    aImg.style.display = 'none';
                    aIcon.style.display = 'inline-flex';
                }
                alertBox.style.display = 'block';
            } else {
                var pImg = document.getElementById('am-preview-popup-img');
                if (data.image_url) {
                    pImg.src = data.image_url;
                    popupBox.style.display = 'inline-flex';
                } else {
                    pImg.removeAttribute('src');
                    return;
                }
            }

            backdrop.classList.add('is-open');
            backdrop.setAttribute('aria-hidden', 'false');
        });
    });

    document.querySelectorAll('[data-am-preview-close]').forEach(function (btn) {
        btn.addEventListener('click', closePreview);
    });

    if (backdrop) {
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop || e.target === popupBox) closePreview();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && backdrop && backdrop.classList.contains('is-open')) {
            closePreview();
        }
    });

    document.querySelectorAll('[data-am-delete-form]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            var title = form.getAttribute('data-am-delete-title') || 'pengumuman ini';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus pengumuman?',
                    text: 'Pengumuman "' + title + '" akan dihapus dan tidak lagi ditampilkan ke pengguna.',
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
            } else if (window.confirm('Hapus pengumuman "' + title + '"?')) {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    });
})();
</script>
@endpush
