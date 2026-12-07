@extends('layout.main')

@section('content')
<style>
#monitoringEditPage {
    --me-bg: #ffffff;
    --me-surface: #f8fafc;
    --me-border: #e2e8f0;
    --me-border-strong: #cbd5e1;
    --me-text: #0f172a;
    --me-body: #334155;
    --me-muted: #64748b;
    --me-primary: #2563eb;
    --me-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 780px;
    margin-left: auto;
    margin-right: auto;
    overflow-x: clip;
}

/* ---- Alerts ---- */
#monitoringEditPage .me-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    border-radius: 12px;
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #b91c1c;
    margin-bottom: 14px;
    font-size: 13.5px;
}

/* ---- Top Nav & Header ---- */
#monitoringEditPage .me-topbar {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#monitoringEditPage .me-back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 500;
    color: var(--me-muted);
    text-decoration: none;
    padding: 4px 2px;
    transition: color 0.15s ease;
}
#monitoringEditPage .me-back-link:hover {
    color: var(--me-text);
    text-decoration: none;
}
#monitoringEditPage .me-header-card {
    background: var(--me-bg);
    border: 1px solid var(--me-border);
    border-radius: 12px;
    box-shadow: var(--me-shadow);
    padding: 16px 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#monitoringEditPage .me-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    flex: 1 1 auto;
}
#monitoringEditPage .me-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #ecfeff;
    border: 1px solid #a5f3fc;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#monitoringEditPage .me-title {
    font-size: 16.5px;
    font-weight: 600;
    color: var(--me-text);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
}
#monitoringEditPage .me-sub {
    font-size: 13px;
    color: var(--me-muted);
    margin: 2px 0 0;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

/* ---- Main Form Card ---- */
#monitoringEditPage .me-card {
    background: var(--me-bg);
    border: 1px solid var(--me-border);
    border-radius: 12px;
    box-shadow: var(--me-shadow);
    overflow: hidden;
}
#monitoringEditPage .me-card-body {
    padding: 20px;
}
#monitoringEditPage .me-section-title {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--me-muted);
    margin: 0 0 14px;
}
#monitoringEditPage .me-sep {
    height: 1px;
    background: #f1f5f9;
    margin: 20px 0;
    border: 0;
}
#monitoringEditPage .me-field {
    margin-bottom: 15px;
}
#monitoringEditPage .me-field:last-child {
    margin-bottom: 0;
}
#monitoringEditPage .me-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--me-text);
    margin-bottom: 6px;
}
#monitoringEditPage .me-req {
    color: #dc2626;
    margin-left: 2px;
}
#monitoringEditPage .me-opt {
    font-size: 11.5px;
    font-weight: 400;
    color: var(--me-muted);
}
#monitoringEditPage .me-input {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border: 1px solid var(--me-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13.5px;
    color: var(--me-text);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#monitoringEditPage .me-textarea {
    width: 100%;
    min-height: 98px;
    padding: 10px 12px;
    border: 1px solid var(--me-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13.5px;
    color: var(--me-text);
    line-height: 1.5;
    resize: vertical;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#monitoringEditPage .me-input:focus,
#monitoringEditPage .me-textarea:focus {
    outline: none;
    border-color: var(--me-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#monitoringEditPage .me-input.is-invalid,
#monitoringEditPage .me-textarea.is-invalid {
    border-color: #ef4444;
}
#monitoringEditPage .me-hint {
    font-size: 12px;
    color: var(--me-muted);
    margin-top: 5px;
    line-height: 1.4;
}
#monitoringEditPage .me-err {
    font-size: 12px;
    color: #dc2626;
    margin-top: 4px;
}

/* ---- Select2 Shadcn Styling Scoped Cleanly ---- */
#monitoringEditPage .select2-container {
    width: 100% !important;
}
#monitoringEditPage .select2-container--default .select2-selection--single {
    height: 38px !important;
    border: 1px solid var(--me-border-strong) !important;
    border-radius: 8px !important;
    padding: 4px 12px !important;
    display: flex;
    align-items: center;
    background: #ffffff !important;
}
#monitoringEditPage .select2-container--default.select2-container--focus .select2-selection--single,
#monitoringEditPage .select2-container--default.select2-container--open .select2-selection--single {
    border-color: var(--me-primary) !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
}
#monitoringEditPage .is-invalid + .select2-container--default .select2-selection--single {
    border-color: #ef4444 !important;
}
#monitoringEditPage .select2-container--default .select2-selection--single .select2-selection__rendered {
    padding-left: 0 !important;
    padding-right: 24px !important;
    line-height: 28px !important;
    font-size: 13.5px;
    color: var(--me-text) !important;
}
#monitoringEditPage .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
    right: 6px !important;
}

/* ---- Existing & Replacement Photos ---- */
#monitoringEditPage .me-upload-box {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    border: 1px dashed var(--me-border-strong);
    border-radius: 10px;
    background: var(--me-surface);
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
#monitoringEditPage .me-upload-box:hover {
    border-color: #93c5fd;
    background: #eff6ff;
}
#monitoringEditPage .me-upload-native {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}
#monitoringEditPage .me-upload-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid var(--me-border);
    color: var(--me-body);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#monitoringEditPage .me-photo-subbox {
    margin-top: 14px;
    padding: 12px;
    border: 1px solid var(--me-border);
    border-radius: 10px;
    background: var(--me-surface);
}
#monitoringEditPage .me-photo-subhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 12px;
    font-weight: 600;
    color: var(--me-body);
}
#monitoringEditPage .me-photo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(105px, 1fr));
    gap: 10px;
}
#monitoringEditPage .me-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(105px, 1fr));
    gap: 10px;
    margin-top: 12px;
}
#monitoringEditPage .me-preview-grid:empty {
    display: none;
}
#monitoringEditPage .me-photo-tile {
    position: relative;
    border: 1px solid var(--me-border);
    border-radius: 9px;
    background: #ffffff;
    overflow: hidden;
    aspect-ratio: 1 / 1;
}
#monitoringEditPage .me-photo-tile img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
#monitoringEditPage .me-preview-remove {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 24px;
    height: 24px;
    border-radius: 9999px;
    border: 1px solid #e2e8f0;
    background: rgba(255, 255, 255, 0.94);
    color: #0f172a;
    font-size: 14px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.14);
}
#monitoringEditPage .me-preview-remove:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}

/* ---- Card Footer & Buttons ---- */
#monitoringEditPage .me-card-footer {
    padding: 13px 20px;
    background: var(--me-surface);
    border-top: 1px solid var(--me-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#monitoringEditPage .me-footer-note {
    font-size: 12px;
    color: var(--me-muted);
}
#monitoringEditPage .me-footer-actions {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
#monitoringEditPage .me-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid var(--me-border-strong);
    color: var(--me-body);
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringEditPage .me-btn-outline:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    color: var(--me-text);
    text-decoration: none;
}
#monitoringEditPage .me-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 16px;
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
#monitoringEditPage .me-btn-primary:hover:not(:disabled) {
    background: #1d4ed8;
    border-color: #1d4ed8;
}
#monitoringEditPage .me-btn-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

/* ---- Responsive Breakpoints ---- */
@media (max-width: 767.98px) {
    #monitoringEditPage .me-header-card {
        padding: 14px 16px;
    }
    #monitoringEditPage .me-card-body {
        padding: 16px;
    }
    #monitoringEditPage .me-card-footer {
        padding: 13px 16px;
        flex-direction: column;
        align-items: stretch;
    }
    #monitoringEditPage .me-footer-actions {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    #monitoringEditPage .me-btn-outline,
    #monitoringEditPage .me-btn-primary {
        height: 40px;
        width: 100%;
    }
}

@media (max-width: 1199.98px) {
    #monitoringEditPage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>

@php
    $fotos = $monitoring->foto ? json_decode($monitoring->foto, true) : [];
    $fotoSavedCount = is_array($fotos) ? count($fotos) : 0;
@endphp

<div id="monitoringEditPage" class="container-xxl flex-grow-1 container-p-y">
    {{-- Navigasi Kembali --}}
    <div class="me-topbar">
        <a href="{{ route('monitoring.index') }}" class="me-back-link">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Data Monitoring</span>
        </a>
        <a href="{{ route('monitoring.show', $monitoring->id) }}" class="me-back-link">
            <i class="bi bi-eye" aria-hidden="true"></i>
            <span>Lihat Detail</span>
        </a>
    </div>

    {{-- Alert Error Session --}}
    @if (session('error'))
        <div class="me-alert alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <span class="flex-grow-1">{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Header Konteks Monitoring --}}
    <div class="me-header-card">
        <div class="me-header-left">
            <div class="me-icon-box" aria-hidden="true">
                <x-guru-icon-3d name="monitoring" size="26" />
            </div>
            <div style="min-width:0;">
                <h4 class="me-title">Edit Data Monitoring</h4>
                <p class="me-sub">
                    {{ $monitoring->iduka->nama ?? 'IDUKA' }}
                    @if ($monitoring->updated_at)
                        &middot; Terakhir diperbarui {{ $monitoring->updated_at->format('d M Y, H:i') }}
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Main Form Card --}}
    <div class="me-card">
        <form action="{{ route('monitoring.update', $monitoring->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="me-card-body">
                {{-- Bagian 1: Informasi Kunjungan --}}
                <h6 class="me-section-title">Informasi Kunjungan &amp; Kuota</h6>

                {{-- IDUKA --}}
                <div class="me-field">
                    <label for="iduka_id" class="me-label">
                        <span>IDUKA<span class="me-req">*</span></span>
                    </label>
                    <select class="form-select select2 @error('iduka_id') is-invalid @enderror"
                        id="iduka_id" name="iduka_id" required>
                        <option value="">Pilih IDUKA...</option>
                        @foreach ($idukas as $iduka)
                            <option value="{{ $iduka->id }}"
                                {{ old('iduka_id', $monitoring->iduka_id) == $iduka->id ? 'selected' : '' }}>
                                {{ $iduka->nama }} - {{ $iduka->alamat }}
                            </option>
                        @endforeach
                    </select>
                    @error('iduka_id')
                        <div class="me-err">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Perkiraan Siswa --}}
                <div class="me-field">
                    <label for="perikiraan_siswa_diterima" class="me-label">
                        <span>Perkiraan Siswa Diterima</span>
                        <span class="me-opt">Opsional</span>
                    </label>
                    <input type="number"
                        class="me-input @error('perikiraan_siswa_diterima') is-invalid @enderror"
                        id="perikiraan_siswa_diterima" name="perikiraan_siswa_diterima" min="0"
                        value="{{ old('perikiraan_siswa_diterima', $monitoring->perikiraan_siswa_diterima) }}"
                        placeholder="Contoh: 10">
                    @error('perikiraan_siswa_diterima')
                        <div class="me-err">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="me-sep">

                {{-- Bagian 2: Catatan & Dokumentasi --}}
                <h6 class="me-section-title">Catatan &amp; Dokumentasi</h6>

                {{-- Saran --}}
                <div class="me-field">
                    <label for="saran" class="me-label">
                        <span>Saran / Catatan</span>
                        <span class="me-opt">Opsional</span>
                    </label>
                    <textarea class="me-textarea @error('saran') is-invalid @enderror"
                        id="saran" name="saran" rows="4"
                        placeholder="Masukkan saran atau catatan monitoring...">{{ old('saran', $monitoring->saran) }}</textarea>
                    @error('saran')
                        <div class="me-err">{{ $message }}</div>
                    @enderror
                    <div class="me-hint">Catatan hasil kunjungan atau monitoring ke IDUKA.</div>
                </div>

                {{-- Foto Monitoring --}}
                <div class="me-field">
                    <label for="foto" class="me-label">
                        <span>Foto Monitoring (maks 3 foto)</span>
                        <span class="me-opt" id="fotoCountText">0 / 3 foto baru</span>
                    </label>

                    <div class="me-upload-box">
                        <span class="me-upload-icon" aria-hidden="true">
                            <i class="bi bi-images"></i>
                        </span>
                        <div style="min-width:0;flex:1;">
                            <div style="font-size:13px;font-weight:500;color:#0f172a;">
                                Pilih foto baru jika ingin mengganti dokumentasi
                            </div>
                            <div style="font-size:11.5px;color:#64748b;">
                                Upload hingga 3 foto (JPG, PNG · Maks. 2 MB per foto)
                            </div>
                        </div>
                        <input type="file" class="me-upload-native @error('foto.*') is-invalid @enderror"
                            id="foto" name="foto[]" accept="image/*" multiple>
                    </div>
                    @error('foto.*')
                        <div class="me-err">{{ $message }}</div>
                    @enderror

                    {{-- Preview Baru --}}
                    <div id="imagePreview" class="me-preview-grid"></div>

                    {{-- Foto Lama --}}
                    @if ($fotoSavedCount > 0)
                        <div class="me-photo-subbox">
                            <div class="me-photo-subhead">
                                <span>Foto Tersimpan Saat Ini</span>
                                <span style="font-weight:500;color:#64748b;">{{ $fotoSavedCount }} foto</span>
                            </div>
                            <div class="me-photo-grid">
                                @foreach ($fotos as $foto)
                                    <div class="me-photo-tile">
                                        <img src="{{ asset($foto) }}" alt="Foto monitoring tersimpan" loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                            <p class="me-hint mb-0">
                                Foto di atas tetap dipertahankan kecuali Anda memilih foto baru di atas.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="me-card-footer">
                <span class="me-footer-note">Kolom bertanda * wajib terisi sebelum memperbarui data.</span>
                <div class="me-footer-actions">
                    <a href="{{ route('monitoring.index') }}" class="me-btn-outline">Batal</a>
                    <button type="submit" class="me-btn-primary" id="btnSubmitEditMonitoring">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Update Data</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const input = document.getElementById('foto');
const preview = document.getElementById('imagePreview');
const fotoCountText = document.getElementById('fotoCountText');
let files = [];

function syncFilesToInput() {
    const dataTransfer = new DataTransfer();
    files.forEach(file => dataTransfer.items.add(file));
    input.files = dataTransfer.files;
    if (fotoCountText) {
        fotoCountText.textContent = `${files.length} / 3 foto baru`;
    }
}

function renderPhotoPreviews() {
    preview.innerHTML = '';
    files.forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = (event) => {
            const tile = document.createElement('div');
            tile.className = 'me-photo-tile';

            const img = document.createElement('img');
            img.src = event.target.result;
            img.alt = file.name || 'Preview foto baru';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'me-preview-remove';
            removeBtn.setAttribute('aria-label', 'Hapus foto ' + (idx + 1));
            removeBtn.innerHTML = '&times;';
            removeBtn.addEventListener('click', function() {
                files.splice(idx, 1);
                syncFilesToInput();
                renderPhotoPreviews();
            });

            tile.appendChild(img);
            tile.appendChild(removeBtn);
            preview.appendChild(tile);
        };
        reader.readAsDataURL(file);
    });
}

if (input) {
    input.addEventListener('change', (e) => {
        const newFiles = Array.from(e.target.files || []);
        files = [...files, ...newFiles].slice(0, 3);
        syncFilesToInput();
        renderPhotoPreviews();
    });
}

const monitoringEditForm = document.querySelector('#monitoringEditPage form');
if (monitoringEditForm) {
    monitoringEditForm.addEventListener('submit', function(e) {
        const selectedFiles = document.querySelector('#foto')?.files || [];
        const maxSize = 2 * 1024 * 1024;
        for (let file of selectedFiles) {
            if (file.size > maxSize) {
                e.preventDefault();
                alert(`File "${file.name}" terlalu besar! Maksimal 2MB per foto.`);
                return;
            }
        }
        const btn = document.getElementById('btnSubmitEditMonitoring');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Menyimpan...</span>';
        }
    });
}

$(document).ready(function() {
    $('#iduka_id').select2({
        placeholder: "Pilih IDUKA...",
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
