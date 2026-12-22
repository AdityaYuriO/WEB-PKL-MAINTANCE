@extends('layout.main')

@section('content')
@php
    $isEdit = $announcement !== null;
    $formAction = $isEdit
        ? route($routePrefix.'update', ['announcement' => $announcement->id])
        : route($routePrefix.'store');

    $selectedType = old('type', $announcement?->type ?? 'popup');
    $selectedTargetAll = (bool) old('target_all_roles', $announcement?->target_all_roles ?? false);
    $selectedRoles = old('target_roles', $announcement?->target_roles ?? []);
    if (!is_array($selectedRoles)) {
        $selectedRoles = [];
    }
    $selectedActive = (bool) old('is_active', $isEdit ? $announcement->is_active : true);
    $startsAtVal = old('starts_at', $announcement?->starts_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i'));
    $endsAtVal = old('ends_at', $announcement?->ends_at?->format('Y-m-d\TH:i') ?? now()->addDays(7)->format('Y-m-d\TH:i'));
    $existingImageUrl = $announcement?->imageUrl();
@endphp

<div id="ann-form-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #ann-form-page {
            --af-bg: #ffffff;
            --af-surface: #f8fafc;
            --af-border: #e2e8f0;
            --af-border-strong: #cbd5e1;
            --af-text: #0f172a;
            --af-muted: #64748b;
            --af-accent: #2563eb;
            --af-accent-hover: #1d4ed8;
            --af-accent-soft: #eff6ff;
            --af-radius: 12px;
        }

        html.dark-style #ann-form-page,
        [data-bs-theme="dark"] #ann-form-page {
            --af-bg: #1e293b;
            --af-surface: #0f172a;
            --af-border: #334155;
            --af-border-strong: #475569;
            --af-text: #f8fafc;
            --af-muted: #94a3b8;
            --af-accent: #3b82f6;
            --af-accent-hover: #2563eb;
            --af-accent-soft: rgba(59, 130, 246, 0.16);
        }

        #ann-form-page .af-panel {
            background-color: var(--af-bg);
            border: 1px solid var(--af-border);
            border-radius: var(--af-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        #ann-form-page .af-header {
            padding: 1.15rem 1.4rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        #ann-form-page .af-title {
            margin: 0 0 0.2rem;
            font-size: 1.12rem;
            font-weight: 700;
            color: var(--af-text);
        }

        #ann-form-page .af-subtitle {
            margin: 0;
            font-size: 0.83rem;
            color: var(--af-muted);
        }

        #ann-form-page .af-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(300px, 1fr);
            gap: 1rem;
            align-items: start;
        }

        #ann-form-page .af-form-body {
            padding: 1.35rem 1.4rem;
        }

        #ann-form-page .af-field {
            margin-bottom: 1.15rem;
        }

        #ann-form-page .af-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--af-text);
            margin-bottom: 0.4rem;
        }

        #ann-form-page .af-hint {
            margin: 0.35rem 0 0;
            font-size: 0.76rem;
            color: var(--af-muted);
        }

        #ann-form-page .af-input,
        #ann-form-page .af-textarea {
            width: 100%;
            border-radius: 8px;
            border: 1px solid var(--af-border-strong);
            background-color: var(--af-bg);
            color: var(--af-text);
            font-size: 0.875rem;
            padding: 0.55rem 0.75rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        #ann-form-page .af-input:focus,
        #ann-form-page .af-textarea:focus {
            outline: none;
            border-color: var(--af-accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        #ann-form-page .af-type-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
        }

        #ann-form-page .af-type-card {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.8rem 0.9rem;
            border-radius: 9px;
            border: 1px solid var(--af-border-strong);
            background-color: var(--af-bg);
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        #ann-form-page .af-type-card.is-selected {
            border-color: var(--af-accent);
            background-color: var(--af-accent-soft);
        }

        #ann-form-page .af-type-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--af-text);
            line-height: 1.2;
        }

        #ann-form-page .af-type-desc {
            font-size: 0.74rem;
            color: var(--af-muted);
            margin-top: 2px;
            line-height: 1.35;
        }

        #ann-form-page .af-roles-box {
            padding: 0.85rem;
            border-radius: 9px;
            border: 1px solid var(--af-border);
            background-color: var(--af-surface);
        }

        #ann-form-page .af-roles-all {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.65rem;
            margin-bottom: 0.65rem;
            border-bottom: 1px solid var(--af-border);
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--af-text);
        }

        #ann-form-page .af-roles-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.45rem;
        }

        #ann-form-page .af-role-pill {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.42rem 0.6rem;
            border-radius: 7px;
            border: 1px solid var(--af-border-strong);
            background-color: var(--af-bg);
            font-size: 0.78rem;
            color: var(--af-text);
            cursor: pointer;
            margin: 0;
        }

        #ann-form-page .af-role-pill.is-disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        #ann-form-page .af-schedule-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }

        #ann-form-page .af-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 0.6rem;
            padding-top: 1rem;
            border-top: 1px solid var(--af-border);
        }

        #ann-form-page .af-btn-primary {
            height: 38px;
            padding: 0 1.2rem;
            border-radius: 8px;
            border: 1px solid var(--af-accent);
            background-color: var(--af-accent);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
        }

        #ann-form-page .af-btn-primary:hover {
            background-color: var(--af-accent-hover);
        }

        #ann-form-page .af-btn-outline {
            display: inline-flex;
            align-items: center;
            height: 38px;
            padding: 0 1rem;
            border-radius: 8px;
            border: 1px solid var(--af-border-strong);
            background-color: var(--af-bg);
            color: var(--af-text);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
        }

        #ann-form-page .af-preview-card {
            position: sticky;
            top: 84px;
            padding: 1.15rem 1.2rem;
        }

        #ann-form-page .af-preview-stage {
            margin-top: 0.75rem;
            padding: 1.15rem;
            border-radius: 10px;
            border: 1px dashed var(--af-border-strong);
            background-color: var(--af-surface);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 220px;
        }

        @media (max-width: 992px) {
            #ann-form-page .af-grid {
                grid-template-columns: 1fr;
            }

            #ann-form-page .af-preview-card {
                position: static;
            }
        }

        @media (max-width: 576px) {
            #ann-form-page .af-type-grid,
            #ann-form-page .af-schedule-grid,
            #ann-form-page .af-roles-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="af-panel af-header">
        <div>
            <h1 class="af-title">{{ $isEdit ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}</h1>
            <p class="af-subtitle">Atur jenis tampilan, gambar, target role, dan jadwal tayang dengan preview langsung.</p>
        </div>
        <a href="{{ route($routePrefix.'index') }}" class="af-btn-outline">Kembali ke Daftar</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="af-grid">
        <form action="{{ $formAction }}"
              method="POST"
              enctype="multipart/form-data"
              class="af-panel af-form-body"
              id="af-form">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="af-field">
                <span class="af-label">Jenis Pengumuman</span>
                <div class="af-type-grid">
                    <label class="af-type-card {{ $selectedType === 'popup' ? 'is-selected' : '' }}" data-af-type-card="popup">
                        <input type="radio"
                               name="type"
                               value="popup"
                               class="form-check-input mt-1"
                               @checked($selectedType === 'popup')>
                        <div>
                            <div class="af-type-name">Popup</div>
                            <div class="af-type-desc">Hanya menampilkan poster/gambar proporsional di tengah layar.</div>
                        </div>
                    </label>
                    <label class="af-type-card {{ $selectedType === 'alert' ? 'is-selected' : '' }}" data-af-type-card="alert">
                        <input type="radio"
                               name="type"
                               value="alert"
                               class="form-check-input mt-1"
                               @checked($selectedType === 'alert')>
                        <div>
                            <div class="af-type-name">Alert</div>
                            <div class="af-type-desc">Banner horizontal ringkas tepat di bawah navbar.</div>
                        </div>
                    </label>
                </div>
            </div>

            <div id="af-alert-text-fields" style="{{ $selectedType === 'popup' ? 'display:none;' : '' }}">
                <div class="af-field">
                    <label class="af-label" for="af-title-input">Judul Pengumuman</label>
                    <input id="af-title-input"
                           type="text"
                           name="title"
                           value="{{ old('title', $announcement?->title) }}"
                           class="af-input"
                           maxlength="160"
                           placeholder="Contoh: Jadwal Pengumpulan Laporan PKL"
                           @if ($selectedType !== 'popup') required @endif>
                </div>

                <div class="af-field">
                    <label class="af-label" for="af-desc-input">Deskripsi / Isi</label>
                    <textarea id="af-desc-input"
                              name="description"
                              rows="4"
                              class="af-textarea"
                              maxlength="5000"
                              placeholder="Tuliskan detail pengumuman yang perlu diketahui pengguna..."
                              @if ($selectedType !== 'popup') required @endif>{{ old('description', $announcement?->description) }}</textarea>
                </div>
            </div>

            <div class="af-field">
                <label class="af-label" for="af-image-input" id="af-image-label">
                    {{ $selectedType === 'popup' ? 'Poster Gambar' : 'Gambar (Opsional)' }}
                </label>
                <input id="af-image-input"
                       type="file"
                       name="image"
                       class="af-input"
                       accept="image/jpeg,image/png,image/webp"
                       @if ($selectedType === 'popup' && !$existingImageUrl) required @endif>
                <p class="af-hint" id="af-image-hint">
                    {{ $selectedType === 'popup'
                        ? 'Wajib untuk Popup. Rasio asli dipertahankan tanpa dipotong. Format: JPG, PNG, WebP. Maksimal '.$maxUploadMb.' MB.'
                        : 'Format yang didukung: JPG, PNG, WebP. Maksimal '.$maxUploadMb.' MB.' }}
                </p>
                @if ($existingImageUrl)
                    <div class="form-check mt-2" id="af-remove-image-wrap" style="{{ $selectedType === 'popup' ? 'display:none;' : '' }}">
                        <input class="form-check-input" type="checkbox" id="af-remove-image" name="remove_image" value="1">
                        <label class="form-check-label" for="af-remove-image" style="font-size:0.8rem;">
                            Hapus gambar saat ini
                        </label>
                    </div>
                @endif
            </div>

            <div class="af-field">
                <span class="af-label">Target Penerima</span>
                <div class="af-roles-box">
                    <label class="af-roles-all mb-2" style="cursor:pointer;">
                        <input type="hidden" name="target_all_roles" value="0">
                        <input id="af-target-all"
                               type="checkbox"
                               name="target_all_roles"
                               value="1"
                               class="form-check-input m-0"
                               @checked($selectedTargetAll)>
                        <span>Semua Role</span>
                    </label>
                    <div class="af-roles-grid">
                        @foreach ($availableRoles as $code => $label)
                            <label class="af-role-pill {{ $selectedTargetAll ? 'is-disabled' : '' }}" data-af-role-pill>
                                <input type="checkbox"
                                       name="target_roles[]"
                                       value="{{ $code }}"
                                       class="form-check-input m-0"
                                       data-af-role-check
                                       @checked(in_array($code, $selectedRoles, true))
                                       @disabled($selectedTargetAll)>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <p class="af-hint">Pengguna hanya melihat pengumuman sesuai role aktif masing-masing.</p>
            </div>

            <div class="af-field">
                <div class="af-schedule-grid">
                    <div>
                        <label class="af-label" for="af-starts-at">Mulai Tayang</label>
                        <input id="af-starts-at"
                               type="datetime-local"
                               name="starts_at"
                               value="{{ $startsAtVal }}"
                               class="af-input"
                               required>
                    </div>
                    <div>
                        <label class="af-label" for="af-ends-at">Berakhir</label>
                        <input id="af-ends-at"
                               type="datetime-local"
                               name="ends_at"
                               value="{{ $endsAtVal }}"
                               class="af-input"
                               required>
                    </div>
                </div>
                @if ($isEdit)
                    <p class="af-hint">Mengubah jadwal mulai atau berakhir akan memulai periode tayang baru sehingga pengumuman tampil kembali kepada pengguna yang pernah menutupnya.</p>
                @endif
            </div>

            <div class="af-field">
                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input id="af-is-active"
                           type="checkbox"
                           name="is_active"
                           value="1"
                           class="form-check-input"
                           @checked($selectedActive)>
                    <label class="form-check-label" for="af-is-active" style="font-size:0.84rem;font-weight:500;">
                        Aktifkan pengumuman sesuai jadwal
                    </label>
                </div>
            </div>

            <div class="af-actions">
                <a href="{{ route($routePrefix.'index') }}" class="af-btn-outline">Batal</a>
                <button type="submit" class="af-btn-primary">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Pengumuman' }}
                </button>
            </div>
        </form>

        <aside class="af-panel af-preview-card" aria-label="Preview pengumuman">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                <span style="font-size:0.86rem;font-weight:700;color:var(--af-text);">Live Preview</span>
                <span id="af-preview-badge" style="font-size:0.72rem;font-weight:600;color:var(--af-accent);text-transform:uppercase;letter-spacing:0.04em;">
                    {{ $selectedType === 'alert' ? 'Alert Banner' : 'Popup' }}
                </span>
            </div>

            <div class="af-preview-stage">
                {{-- Preview Popup (Poster-only, tanpa teks/tombol tambahan) --}}
                <div id="af-preview-popup"
                     style="width:100%;align-items:center;justify-content:center;{{ $selectedType === 'popup' ? 'display:flex;' : 'display:none;' }}">
                    <div id="af-prev-popup-wrap"
                         class="ann-popup-poster-wrap"
                         style="max-width:100%;max-height:320px;transform:none;{{ $existingImageUrl ? 'display:inline-flex;' : 'display:none;' }}">
                        <span class="ann-popup-close-x" aria-hidden="true" style="pointer-events:none;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </span>
                        <img id="af-prev-popup-img"
                             src="{{ $existingImageUrl ?? '' }}"
                             alt=""
                             class="ann-popup-poster-img"
                             style="max-width:100%;max-height:320px;">
                    </div>
                    <div id="af-prev-popup-empty"
                         style="text-align:center;color:var(--af-muted);font-size:0.82rem;{{ $existingImageUrl ? 'display:none;' : 'display:block;' }}">
                        Unggah poster untuk melihat tampilan Popup.
                    </div>
                </div>

                {{-- Preview Alert --}}
                <div id="af-preview-alert"
                     style="width:100%;{{ $selectedType === 'alert' ? 'display:block;' : 'display:none;' }}">
                    <div class="ann-alert-banner">
                        <img id="af-prev-alert-img"
                             src="{{ $existingImageUrl ?? '' }}"
                             alt="Preview"
                             class="ann-alert-thumb"
                             style="{{ $existingImageUrl ? 'display:block;' : 'display:none;' }}">
                        <span id="af-prev-alert-icon"
                              class="ann-alert-icon"
                              aria-hidden="true"
                              style="{{ $existingImageUrl ? 'display:none;' : 'display:inline-flex;' }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </span>
                        <div class="ann-alert-body">
                            <p id="af-prev-alert-title" class="ann-alert-title">Judul Pengumuman</p>
                            <p id="af-prev-alert-desc" class="ann-alert-desc">Isi pengumuman akan tampil di sini.</p>
                        </div>
                        <button type="button" class="ann-alert-close" disabled aria-label="Tutup">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                </div>
            </div>

            <p class="af-hint mt-3 mb-0">
                Pengumuman hanya tampil pada rentang waktu tayang ketika berstatus aktif, dan tidak tampil berulang kali setelah ditutup dalam periode yang sama.
            </p>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var titleInput = document.getElementById('af-title-input');
    var descInput = document.getElementById('af-desc-input');
    var imageInput = document.getElementById('af-image-input');
    var removeImgCheck = document.getElementById('af-remove-image');
    var targetAllCheck = document.getElementById('af-target-all');
    var roleChecks = document.querySelectorAll('[data-af-role-check]');
    var rolePills = document.querySelectorAll('[data-af-role-pill]');
    var typeRadios = document.querySelectorAll('input[name="type"]');
    var typeCards = document.querySelectorAll('[data-af-type-card]');

    var prevBadge = document.getElementById('af-preview-badge');
    var prevPopup = document.getElementById('af-preview-popup');
    var prevAlert = document.getElementById('af-preview-alert');

    var initialImageUrl = @json($existingImageUrl);
    var activeObjectUrl = null;

    var alertTextFields = document.getElementById('af-alert-text-fields');
    var imageLabel = document.getElementById('af-image-label');
    var imageHint = document.getElementById('af-image-hint');
    var removeImgWrap = document.getElementById('af-remove-image-wrap');
    var maxUploadMb = @json($maxUploadMb);
    var hasInitialImage = Boolean(initialImageUrl);

    function syncType() {
        var checked = document.querySelector('input[name="type"]:checked');
        var val = checked ? checked.value : 'popup';
        var isPopup = val === 'popup';

        typeCards.forEach(function (card) {
            card.classList.toggle('is-selected', card.getAttribute('data-af-type-card') === val);
        });

        if (alertTextFields) {
            alertTextFields.style.display = isPopup ? 'none' : '';
        }
        titleInput.required = !isPopup;
        descInput.required = !isPopup;

        if (isPopup) {
            imageLabel.textContent = 'Poster Gambar';
            imageHint.textContent = 'Wajib untuk Popup. Rasio asli dipertahankan tanpa dipotong. Format: JPG, PNG, WebP. Maksimal ' + maxUploadMb + ' MB.';
            imageInput.required = !hasInitialImage;
            if (removeImgWrap) removeImgWrap.style.display = 'none';
            if (removeImgCheck) removeImgCheck.checked = false;
        } else {
            imageLabel.textContent = 'Gambar (Opsional)';
            imageHint.textContent = 'Format yang didukung: JPG, PNG, WebP. Maksimal ' + maxUploadMb + ' MB.';
            imageInput.required = false;
            if (removeImgWrap) removeImgWrap.style.display = '';
        }

        prevBadge.textContent = isPopup ? 'Popup (Poster)' : 'Alert Banner';
        prevPopup.style.display = isPopup ? 'flex' : 'none';
        prevAlert.style.display = isPopup ? 'none' : 'block';
    }

    function syncText() {
        var t = (titleInput.value || '').trim() || 'Judul Pengumuman';
        var d = (descInput.value || '').trim() || 'Isi pengumuman akan tampil di sini.';
        document.getElementById('af-prev-alert-title').textContent = t;
        document.getElementById('af-prev-alert-desc').textContent = d;
    }

    function applyImageUrl(url) {
        var pWrap = document.getElementById('af-prev-popup-wrap');
        var pImg = document.getElementById('af-prev-popup-img');
        var pEmpty = document.getElementById('af-prev-popup-empty');
        var aImg = document.getElementById('af-prev-alert-img');
        var aIcon = document.getElementById('af-prev-alert-icon');

        if (url) {
            pImg.src = url;
            pWrap.style.display = 'inline-flex';
            pEmpty.style.display = 'none';
            aImg.src = url;
            aImg.style.display = 'block';
            aIcon.style.display = 'none';
        } else {
            pImg.removeAttribute('src');
            pWrap.style.display = 'none';
            pEmpty.style.display = 'block';
            aImg.removeAttribute('src');
            aImg.style.display = 'none';
            aIcon.style.display = 'inline-flex';
        }
    }

    function syncRoles() {
        var all = targetAllCheck.checked;
        roleChecks.forEach(function (cb) {
            cb.disabled = all;
        });
        rolePills.forEach(function (pill) {
            pill.classList.toggle('is-disabled', all);
        });
    }

    typeRadios.forEach(function (r) { r.addEventListener('change', syncType); });
    titleInput.addEventListener('input', syncText);
    descInput.addEventListener('input', syncText);
    targetAllCheck.addEventListener('change', syncRoles);

    imageInput.addEventListener('change', function () {
        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
            activeObjectUrl = null;
        }
        var file = imageInput.files && imageInput.files[0];
        if (file) {
            if (removeImgCheck) removeImgCheck.checked = false;
            activeObjectUrl = URL.createObjectURL(file);
            applyImageUrl(activeObjectUrl);
        } else if (removeImgCheck && removeImgCheck.checked) {
            applyImageUrl(null);
        } else {
            applyImageUrl(initialImageUrl);
        }
    });

    if (removeImgCheck) {
        removeImgCheck.addEventListener('change', function () {
            if (removeImgCheck.checked) {
                imageInput.value = '';
                if (activeObjectUrl) {
                    URL.revokeObjectURL(activeObjectUrl);
                    activeObjectUrl = null;
                }
                applyImageUrl(null);
            } else {
                applyImageUrl(initialImageUrl);
            }
        });
    }

    syncType();
    syncText();
    syncRoles();
})();
</script>
@endpush
