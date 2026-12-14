@extends('layout.main')

@section('content')
<style>
#profilePage {
    --pf-bg: #ffffff;
    --pf-surface: #f8fafc;
    --pf-border: #e2e8f0;
    --pf-border-strong: #cbd5e1;
    --pf-text: #0f172a;
    --pf-body: #334155;
    --pf-muted: #64748b;
    --pf-primary: #2563eb;
    --pf-primary-hover: #1d4ed8;
    --pf-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 1020px;
    margin-left: auto;
    margin-right: auto;
    overflow-x: clip;
}

/* ---- Alerts ---- */
#profilePage .pf-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    border-radius: 12px;
    border: 1px solid;
    margin-bottom: 16px;
    font-size: 13.5px;
}
#profilePage .pf-alert-success {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #15803d;
}
#profilePage .pf-alert-error {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

/* ---- Profile Identity Header ---- */
#profilePage .pf-header-card {
    background: var(--pf-bg);
    border: 1px solid var(--pf-border);
    border-radius: 12px;
    box-shadow: var(--pf-shadow);
    padding: 18px 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}
#profilePage .pf-header-left {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    flex: 1 1 auto;
}
#profilePage .pf-header-avatar {
    width: 64px;
    height: 64px;
    border-radius: 9999px;
    object-fit: cover;
    border: 1px solid var(--pf-border);
    background: var(--pf-surface);
    flex-shrink: 0;
}
#profilePage .pf-name-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#profilePage .pf-name {
    font-size: 17px;
    font-weight: 600;
    color: var(--pf-text);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
    word-break: break-word;
}
#profilePage .pf-role-badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}
#profilePage .pf-meta {
    font-size: 13px;
    color: var(--pf-muted);
    margin: 3px 0 0;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}
#profilePage .pf-header-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: var(--pf-surface);
    border: 1px solid var(--pf-border);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* ---- Two-Column Desktop Grid ---- */
#profilePage .pf-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    align-items: start;
}
#profilePage .pf-card {
    background: var(--pf-bg);
    border: 1px solid var(--pf-border);
    border-radius: 12px;
    box-shadow: var(--pf-shadow);
    overflow: hidden;
}
#profilePage .pf-card-header {
    padding: 15px 20px;
    border-bottom: 1px solid #f1f5f9;
    background: #ffffff;
}
#profilePage .pf-card-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--pf-text);
    margin: 0;
    line-height: 1.3;
}
#profilePage .pf-card-desc {
    font-size: 12.5px;
    color: var(--pf-muted);
    margin: 2px 0 0;
}
#profilePage .pf-card-body {
    padding: 18px 20px;
}
#profilePage .pf-card-footer {
    padding: 12px 20px;
    background: var(--pf-surface);
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
}

/* ---- Photo Uploader Row inside Profile Form ---- */
#profilePage .pf-photo-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px;
    border: 1px solid var(--pf-border);
    border-radius: 10px;
    background: var(--pf-surface);
    margin-bottom: 16px;
}
#profilePage .pf-avatar-preview {
    width: 68px;
    height: 68px;
    object-fit: cover;
    border: 1px solid var(--pf-border);
    background: #ffffff;
    flex-shrink: 0;
}
#profilePage .pf-photo-controls {
    min-width: 0;
    flex: 1 1 auto;
}
#profilePage .pf-photo-btn-wrap {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 32px;
    padding: 0 11px;
    border-radius: 7px;
    background: #ffffff;
    border: 1px solid var(--pf-border-strong);
    color: var(--pf-text);
    font-size: 12.5px;
    font-weight: 500;
    cursor: pointer;
    overflow: hidden;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
#profilePage .pf-photo-btn-wrap:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}
#profilePage .pf-photo-native {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}
#profilePage .pf-photo-hint {
    font-size: 11.5px;
    color: var(--pf-muted);
    margin: 6px 0 0;
    line-height: 1.4;
}
#profilePage .pf-photo-ready {
    display: none;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    font-size: 11.5px;
    font-weight: 600;
    color: #15803d;
}

/* ---- Form Controls (Shadcn Style) ---- */
#profilePage .pf-field {
    margin-bottom: 14px;
}
#profilePage .pf-field:last-child {
    margin-bottom: 0;
}
#profilePage .pf-label {
    display: block;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--pf-text);
    margin-bottom: 5px;
}
#profilePage .pf-req {
    color: #dc2626;
    margin-left: 2px;
}
#profilePage .pf-input {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border: 1px solid var(--pf-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13.5px;
    color: var(--pf-text);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#profilePage .pf-input:focus {
    outline: none;
    border-color: var(--pf-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#profilePage .pf-input.is-invalid {
    border-color: #ef4444;
}
#profilePage .pf-pwd-wrap {
    position: relative;
}
#profilePage .pf-pwd-wrap .pf-input {
    padding-right: 38px;
}
#profilePage .pf-eye-btn {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 30px;
    border-radius: 6px;
    border: none;
    background: transparent;
    color: var(--pf-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    transition: background-color 0.15s ease, color 0.15s ease;
}
#profilePage .pf-eye-btn:hover {
    background: #f1f5f9;
    color: var(--pf-text);
}
#profilePage .pf-err {
    font-size: 12px;
    color: #dc2626;
    margin-top: 4px;
}

/* ---- Buttons (Exempt from global app.css .btn !important overrides) ---- */
#profilePage .pf-btn-primary,
.pf-modal .pf-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 15px;
    border-radius: 8px;
    background: #2563eb;
    border: 1px solid #2563eb;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#profilePage .pf-btn-primary:hover,
.pf-modal .pf-btn-primary:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
}
.pf-modal .pf-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.pf-modal .pf-btn-outline:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
}

/* ---- Cropper Modal ---- */
.pf-modal .modal-content {
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    box-shadow: 0 20px 44px -12px rgba(15, 23, 42, 0.20) !important;
    overflow: hidden;
}
.pf-modal .modal-header {
    background: #ffffff !important;
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 15px 18px !important;
}
.pf-modal .modal-title {
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #0f172a !important;
}
.pf-modal .modal-body {
    padding: 18px !important;
    background: #ffffff;
}
.pf-modal .modal-footer {
    background: #f8fafc !important;
    border-top: 1px solid #f1f5f9 !important;
    padding: 12px 18px !important;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}
.pf-crop-stage {
    display: block;
    width: 100%;
    max-height: 60vh;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}
.pf-crop-stage img {
    display: block;
    max-width: 100%;
    max-height: 58vh;
}

/* ---- Responsive Breakpoints ---- */
@media (max-width: 991.98px) {
    #profilePage .pf-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    #profilePage .pf-header-card {
        padding: 15px 16px;
    }
    #profilePage .pf-header-icon {
        display: none;
    }
    #profilePage .pf-header-avatar {
        width: 56px;
        height: 56px;
    }
    #profilePage .pf-card-header,
    #profilePage .pf-card-body {
        padding: 15px 16px;
    }
    #profilePage .pf-card-footer {
        padding: 12px 16px;
    }
    #profilePage .pf-card-footer .pf-btn-primary {
        width: 100%;
        height: 38px;
    }
    .pf-modal .modal-dialog {
        margin: 12px;
        max-width: calc(100vw - 24px);
    }
    .pf-modal .modal-footer > button {
        flex: 1 1 0%;
        height: 38px;
    }
}

@media (max-width: 1199.98px) {
    #profilePage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>

@php
    $userPhotoUrl = Auth::user()->profile_photo
        ? asset(Auth::user()->profile_photo)
        : asset('images/default.jpg');
    $roleLabels = [
        'siswa'      => 'Siswa',
        'guru'       => 'Guru Pembimbing',
        'kaprog'     => 'Kepala Program',
        'hubin'      => 'Hubungan Industri',
        'iduka'      => 'Mitra IDUKA',
        'industri'   => 'Mitra Industri',
        'persuratan' => 'Persuratan',
        'kepsek'        => 'Kepala Sekolah',
        'administrator' => 'Administrator',
        'admin'         => 'Administrator',
    ];
    $roleLabel = $roleLabels[$user->role] ?? ucfirst($user->role);
    $idFieldLabel = $user->role === 'siswa'
        ? 'NIS'
        : (in_array($user->role, ['iduka', 'industri']) ? 'Email' : 'NIP');
    $profile3dIcon = match($user->role) {
        'siswa' => 'siswa',
        'guru', 'kaprog', 'hubin', 'kepsek' => 'teacher',
        default => 'school',
    };
@endphp

<div id="profilePage" class="container-xxl flex-grow-1 container-p-y">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="pf-alert pf-alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span class="flex-grow-1">{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="pf-alert pf-alert-error alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <span class="flex-grow-1">{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Identity Summary Header --}}
    <div class="pf-header-card">
        <div class="pf-header-left">
            <img src="{{ $userPhotoUrl }}" alt="Foto Profil {{ $user->name }}"
                class="pf-header-avatar" id="profileHeaderAvatar">
            <div style="min-width:0;">
                <div class="pf-name-row">
                    <h4 class="pf-name">{{ $user->name }}</h4>
                    <span class="pf-role-badge">{{ $roleLabel }}</span>
                </div>
                <p class="pf-meta">
                    {{ $idFieldLabel }}: {{ $user->nip ?: '-' }}
                </p>
            </div>
        </div>
        <span class="pf-header-icon" aria-hidden="true">
            <x-guru-icon-3d name="{{ $profile3dIcon }}" size="24" />
        </span>
    </div>

    {{-- Main 2-Column Content --}}
    <div class="pf-grid">
        {{-- Card 1: Informasi Profil --}}
        <div class="pf-card">
            <div class="pf-card-header">
                <h5 class="pf-card-title">Informasi Profil</h5>
                <p class="pf-card-desc">Perbarui foto profil dan identitas akun Anda</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="pf-card-body">
                    {{-- Foto Profil Uploader --}}
                    <div class="pf-photo-row">
                        <img src="{{ $userPhotoUrl }}"
                            alt="Foto Profil"
                            class="rounded-circle shadow-sm pf-avatar-preview"
                            id="profilePhotoPreview"
                            width="68" height="68">

                        <div class="pf-photo-controls">
                            <div class="pf-photo-btn-wrap">
                                <i class="bi bi-camera" aria-hidden="true"></i>
                                <span>Pilih Foto Baru</span>
                                <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png"
                                    class="pf-photo-native" id="profilePhotoInput">
                            </div>
                            <p class="pf-photo-hint">JPG, JPEG, atau PNG (maks. 2 MB). Crop rasio 1:1.</p>
                            <div class="pf-photo-ready" id="photoCroppedNotice">
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                <span>Foto siap disimpan</span>
                            </div>
                            @error('profile_photo')
                                <div class="pf-err">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="pf-field">
                        <label for="profileNameInput" class="pf-label">
                            Nama Lengkap<span class="pf-req">*</span>
                        </label>
                        <input type="text" id="profileNameInput" name="name"
                            class="pf-input @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama lengkap">
                        @error('name')
                            <div class="pf-err">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NIS / Email / NIP --}}
                    <div class="pf-field">
                        @if(auth()->user()->role === 'siswa')
                            <label for="profileNipInput" class="pf-label">
                                NIS<span class="pf-req">*</span>
                            </label>
                            <input type="text" id="profileNipInput" name="nip"
                                class="pf-input @error('nip') is-invalid @enderror"
                                value="{{ old('nip', $user->nip) }}"
                                placeholder="Masukkan NIS">
                        @elseif(in_array(auth()->user()->role, ['iduka', 'industri']))
                            <label for="profileNipInput" class="pf-label">
                                Email<span class="pf-req">*</span>
                            </label>
                            <input type="email" id="profileNipInput" name="nip"
                                class="pf-input @error('nip') is-invalid @enderror"
                                value="{{ old('nip', $user->nip) }}"
                                placeholder="Masukkan email">
                        @else
                            <label for="profileNipInput" class="pf-label">
                                NIP<span class="pf-req">*</span>
                            </label>
                            <input type="text" id="profileNipInput" name="nip"
                                class="pf-input @error('nip') is-invalid @enderror"
                                value="{{ old('nip', $user->nip) }}"
                                placeholder="Masukkan NIP">
                        @endif
                        @error('nip')
                            <div class="pf-err">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="pf-card-footer">
                    <button type="submit" class="pf-btn-primary">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Profil</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Card 2: Keamanan & Password --}}
        <div class="pf-card">
            <div class="pf-card-header">
                <h5 class="pf-card-title">Keamanan &amp; Password</h5>
                <p class="pf-card-desc">Ganti kata sandi secara berkala untuk menjaga keamanan akun</p>
            </div>

            <form action="{{ route('profile.update.password') }}" method="POST">
                @csrf
                <div class="pf-card-body">
                    {{-- Password Saat Ini --}}
                    <div class="pf-field">
                        <label for="current_password" class="pf-label">
                            Password Saat Ini<span class="pf-req">*</span>
                        </label>
                        <div class="pf-pwd-wrap">
                            <input type="password" name="current_password"
                                class="pf-input @error('current_password') is-invalid @enderror"
                                id="current_password" placeholder="Masukkan password saat ini">
                            <button type="button" class="pf-eye-btn toggle-password"
                                data-target="current_password" tabindex="-1" aria-label="Tampilkan password saat ini">
                                <i class="bi bi-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="pf-err">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="pf-field">
                        <label for="new_password" class="pf-label">
                            Password Baru<span class="pf-req">*</span>
                        </label>
                        <div class="pf-pwd-wrap">
                            <input type="password" name="new_password"
                                class="pf-input @error('new_password') is-invalid @enderror"
                                id="new_password" placeholder="Minimal 8 karakter">
                            <button type="button" class="pf-eye-btn toggle-password"
                                data-target="new_password" tabindex="-1" aria-label="Tampilkan password baru">
                                <i class="bi bi-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('new_password')
                            <div class="pf-err">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="pf-field">
                        <label for="new_password_confirmation" class="pf-label">
                            Konfirmasi Password Baru<span class="pf-req">*</span>
                        </label>
                        <div class="pf-pwd-wrap">
                            <input type="password" name="new_password_confirmation"
                                class="pf-input"
                                id="new_password_confirmation" placeholder="Ulangi password baru">
                            <button type="button" class="pf-eye-btn toggle-password"
                                data-target="new_password_confirmation" tabindex="-1" aria-label="Tampilkan konfirmasi password">
                                <i class="bi bi-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pf-card-footer">
                    <button type="submit" class="pf-btn-primary">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span>Perbarui Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Cropping Foto Profil --}}
<div class="modal fade pf-modal" id="cropModal" tabindex="-1" aria-labelledby="cropModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-0" id="cropModalLabel">Crop Foto Profil</h5>
                    <p class="mb-0" style="font-size:12.5px;color:#64748b;">Sesuaikan area foto persegi (1:1) sebelum disimpan</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="pf-crop-stage">
                    <img id="imageToCrop" src="" alt="Preview foto yang akan dicrop">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pf-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="pf-btn-primary" id="cropImageBtn">
                    <i class="bi bi-crop" aria-hidden="true"></i>
                    <span>Terapkan Foto</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- CropperJS CSS & JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let cropper = null;
    let isCroppedConfirmed = false;
    const profilePhotoInput = document.getElementById('profilePhotoInput');
    const cropModalEl = document.getElementById('cropModal');
    const cropModal = (cropModalEl && typeof bootstrap !== 'undefined')
        ? bootstrap.Modal.getOrCreateInstance(cropModalEl)
        : null;
    const imageToCrop = document.getElementById('imageToCrop');
    const cropImageBtn = document.getElementById('cropImageBtn');
    const currentPhoto = document.getElementById('profilePhotoPreview') || document.querySelector('.rounded-circle.shadow-sm');
    const headerAvatar = document.getElementById('profileHeaderAvatar');
    const croppedNotice = document.getElementById('photoCroppedNotice');

    if (profilePhotoInput) {
        profilePhotoInput.addEventListener('change', function(e) {
            if (!e.target.files || e.target.files.length === 0) return;

            const file = e.target.files[0];
            const reader = new FileReader();
            isCroppedConfirmed = false;

            reader.onload = function(event) {
                imageToCrop.src = event.target.result;
                cropModal.show();
            };

            reader.readAsDataURL(file);
        });
    }

    cropModalEl.addEventListener('shown.bs.modal', function() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        cropper = new Cropper(imageToCrop, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 0.85,
            responsive: true,
            movable: false,
            zoomable: false,
            rotatable: false,
            scalable: false
        });
    });

    cropModalEl.addEventListener('hidden.bs.modal', function() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        if (!isCroppedConfirmed && profilePhotoInput) {
            profilePhotoInput.value = '';
            if (croppedNotice) croppedNotice.style.display = 'none';
        }
    });

    cropImageBtn.addEventListener('click', function() {
        if (!cropper) return;
        const canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
            minWidth: 100,
            minHeight: 100,
            maxWidth: 1000,
            maxHeight: 1000,
            fillColor: '#fff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        if (canvas) {
            canvas.toBlob(function(blob) {
                const newFile = new File([blob], "profile.jpg", { type: "image/jpeg" });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(newFile);
                profilePhotoInput.files = dataTransfer.files;

                const url = URL.createObjectURL(blob);
                if (currentPhoto) currentPhoto.src = url;
                if (headerAvatar) headerAvatar.src = url;
                if (croppedNotice) croppedNotice.style.display = 'inline-flex';

                isCroppedConfirmed = true;
                cropModal.hide();
            }, 'image/jpeg', 0.9);
        }
    });

    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        });
    });
});
</script>
@endsection
