@extends('layout.main')

@section('content')
<style>
#monitoringCreatePage {
    --mc-bg: #ffffff;
    --mc-surface: #f8fafc;
    --mc-border: #e2e8f0;
    --mc-border-strong: #cbd5e1;
    --mc-text: #0f172a;
    --mc-body: #334155;
    --mc-muted: #64748b;
    --mc-primary: #2563eb;
    --mc-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 780px;
    margin-left: auto;
    margin-right: auto;
    overflow-x: clip;
}

/* ---- Alerts ---- */
#monitoringCreatePage .mc-alert {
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

/* ---- Top Back Bar & Header ---- */
#monitoringCreatePage .mc-topbar {
    margin-bottom: 12px;
}
#monitoringCreatePage .mc-back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 500;
    color: var(--mc-muted);
    text-decoration: none;
    padding: 4px 2px;
    transition: color 0.15s ease;
}
#monitoringCreatePage .mc-back-link:hover {
    color: var(--mc-text);
    text-decoration: none;
}
#monitoringCreatePage .mc-header-card {
    background: var(--mc-bg);
    border: 1px solid var(--mc-border);
    border-radius: 12px;
    box-shadow: var(--mc-shadow);
    padding: 16px 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 13px;
}
#monitoringCreatePage .mc-icon-box {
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
#monitoringCreatePage .mc-title {
    font-size: 16.5px;
    font-weight: 600;
    color: var(--mc-text);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
}
#monitoringCreatePage .mc-sub {
    font-size: 13px;
    color: var(--mc-muted);
    margin: 2px 0 0;
}

/* ---- Main Form Card ---- */
#monitoringCreatePage .mc-card {
    background: var(--mc-bg);
    border: 1px solid var(--mc-border);
    border-radius: 12px;
    box-shadow: var(--mc-shadow);
    overflow: hidden;
}
#monitoringCreatePage .mc-card-body {
    padding: 20px;
}
#monitoringCreatePage .mc-section-title {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--mc-muted);
    margin: 0 0 14px;
}
#monitoringCreatePage .mc-sep {
    height: 1px;
    background: #f1f5f9;
    margin: 20px 0;
    border: 0;
}
#monitoringCreatePage .mc-row-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
#monitoringCreatePage .mc-field {
    margin-bottom: 15px;
}
#monitoringCreatePage .mc-field:last-child {
    margin-bottom: 0;
}
#monitoringCreatePage .mc-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--mc-text);
    margin-bottom: 6px;
}
#monitoringCreatePage .mc-req {
    color: #dc2626;
    margin-left: 2px;
}
#monitoringCreatePage .mc-opt {
    font-size: 11.5px;
    font-weight: 400;
    color: var(--mc-muted);
}
#monitoringCreatePage .mc-input {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border: 1px solid var(--mc-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13.5px;
    color: var(--mc-text);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#monitoringCreatePage .mc-textarea {
    width: 100%;
    min-height: 98px;
    padding: 10px 12px;
    border: 1px solid var(--mc-border-strong);
    border-radius: 8px;
    background: #ffffff;
    font-size: 13.5px;
    color: var(--mc-text);
    line-height: 1.5;
    resize: vertical;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#monitoringCreatePage .mc-input:focus,
#monitoringCreatePage .mc-textarea:focus {
    outline: none;
    border-color: var(--mc-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#monitoringCreatePage .mc-input.is-invalid,
#monitoringCreatePage .mc-textarea.is-invalid {
    border-color: #ef4444;
}
#monitoringCreatePage .mc-hint {
    font-size: 12px;
    color: var(--mc-muted);
    margin-top: 5px;
    line-height: 1.4;
}
#monitoringCreatePage .mc-err {
    font-size: 12px;
    color: #dc2626;
    margin-top: 4px;
}

/* ---- Select2 Shadcn Styling Scoped Cleanly ---- */
#monitoringCreatePage .select2-container {
    width: 100% !important;
}
#monitoringCreatePage .select2-container--default .select2-selection--single {
    height: 38px !important;
    border: 1px solid var(--mc-border-strong) !important;
    border-radius: 8px !important;
    padding: 4px 12px !important;
    display: flex;
    align-items: center;
    background: #ffffff !important;
}
#monitoringCreatePage .select2-container--default.select2-container--focus .select2-selection--single,
#monitoringCreatePage .select2-container--default.select2-container--open .select2-selection--single {
    border-color: var(--mc-primary) !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
}
#monitoringCreatePage .is-invalid + .select2-container--default .select2-selection--single {
    border-color: #ef4444 !important;
}
#monitoringCreatePage .select2-container--default .select2-selection--single .select2-selection__rendered {
    padding-left: 0 !important;
    padding-right: 24px !important;
    line-height: 28px !important;
    font-size: 13.5px;
    color: var(--mc-text) !important;
}
#monitoringCreatePage .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
    right: 6px !important;
}

/* ---- Photo Uploader & Preview Grid ---- */
#monitoringCreatePage .mc-upload-box {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    border: 1px dashed var(--mc-border-strong);
    border-radius: 10px;
    background: var(--mc-surface);
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
#monitoringCreatePage .mc-upload-box:hover {
    border-color: #93c5fd;
    background: #eff6ff;
}
#monitoringCreatePage .mc-upload-native {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}
#monitoringCreatePage .mc-upload-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid var(--mc-border);
    color: var(--mc-body);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#monitoringCreatePage .mc-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(112px, 1fr));
    gap: 10px;
    margin-top: 12px;
}
#monitoringCreatePage .mc-preview-grid:empty {
    display: none;
}
#monitoringCreatePage .mc-preview-tile {
    position: relative;
    border: 1px solid var(--mc-border);
    border-radius: 10px;
    background: var(--mc-surface);
    overflow: hidden;
    aspect-ratio: 1 / 1;
}
#monitoringCreatePage .mc-preview-tile img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
#monitoringCreatePage .mc-preview-remove {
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
#monitoringCreatePage .mc-preview-remove:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}

/* ---- Card Footer & Buttons ---- */
#monitoringCreatePage .mc-card-footer {
    padding: 13px 20px;
    background: var(--mc-surface);
    border-top: 1px solid var(--mc-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#monitoringCreatePage .mc-footer-note {
    font-size: 12px;
    color: var(--mc-muted);
}
#monitoringCreatePage .mc-footer-actions {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
#monitoringCreatePage .mc-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid var(--mc-border-strong);
    color: var(--mc-body);
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringCreatePage .mc-btn-outline:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    color: var(--mc-text);
    text-decoration: none;
}
#monitoringCreatePage .mc-btn-primary {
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
#monitoringCreatePage .mc-btn-primary:hover:not(:disabled) {
    background: #1d4ed8;
    border-color: #1d4ed8;
}
#monitoringCreatePage .mc-btn-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

/* ---- Responsive Breakpoints ---- */
@media (max-width: 767.98px) {
    #monitoringCreatePage .mc-header-card {
        padding: 14px 16px;
    }
    #monitoringCreatePage .mc-card-body {
        padding: 16px;
    }
    #monitoringCreatePage .mc-row-2 {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    #monitoringCreatePage .mc-card-footer {
        padding: 13px 16px;
        flex-direction: column;
        align-items: stretch;
    }
    #monitoringCreatePage .mc-footer-actions {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    #monitoringCreatePage .mc-btn-outline,
    #monitoringCreatePage .mc-btn-primary {
        height: 40px;
        width: 100%;
    }
}

@media (max-width: 1199.98px) {
    #monitoringCreatePage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>

<div id="monitoringCreatePage" class="container-xxl flex-grow-1 container-p-y">
    {{-- Navigasi Kembali --}}
    <div class="mc-topbar">
        <a href="{{ route('monitoring.index') }}" class="mc-back-link">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Data Monitoring</span>
        </a>
    </div>

    {{-- Alert Error Session --}}
    @if (session('error'))
        <div class="mc-alert alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <span class="flex-grow-1">{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="mc-header-card">
        <div class="mc-icon-box" aria-hidden="true">
            <x-guru-icon-3d name="monitoring" size="26" />
        </div>
        <div style="min-width:0;">
            <h4 class="mc-title">Tambah Data Monitoring</h4>
            <p class="mc-sub">Isi informasi kunjungan pembimbing dan evaluasi tempat PKL</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="mc-card">
        <form action="{{ route('monitoring.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mc-card-body">
                {{-- Bagian 1: Informasi Kunjungan --}}
                <h6 class="mc-section-title">Informasi Kunjungan &amp; Kuota</h6>

                {{-- IDUKA --}}
                <div class="mc-field">
                    <label for="iduka_id" class="mc-label">
                        <span>IDUKA<span class="mc-req">*</span></span>
                    </label>
                    <select class="form-select select2 @error('iduka_id') is-invalid @enderror"
                        id="iduka_id" name="iduka_id" required>
                        <option value="">Pilih IDUKA...</option>
                        @foreach ($idukas as $iduka)
                            <option value="{{ $iduka->id }}"
                                {{ old('iduka_id') == $iduka->id ? 'selected' : '' }}>
                                {{ $iduka->nama }} - {{ $iduka->alamat }}
                            </option>
                        @endforeach
                    </select>
                    @error('iduka_id')
                        <div class="mc-err">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Grid 2 Kolom: Perkiraan Siswa & Tanggal --}}
                <div class="mc-row-2">
                    <div class="mc-field" style="margin-bottom:0;">
                        <label for="perikiraan_siswa_diterima" class="mc-label">
                            <span>Perkiraan Siswa Diterima</span>
                            <span class="mc-opt">Opsional</span>
                        </label>
                        <input type="number"
                            class="mc-input @error('perikiraan_siswa_diterima') is-invalid @enderror"
                            id="perikiraan_siswa_diterima" name="perikiraan_siswa_diterima" min="0"
                            value="{{ old('perikiraan_siswa_diterima') }}" placeholder="Contoh: 10">
                        @error('perikiraan_siswa_diterima')
                            <div class="mc-err">{{ $message }}</div>
                        @enderror
                        <div class="mc-hint">Perkiraan kuota siswa yang dapat diterima IDUKA.</div>
                    </div>

                    <div class="mc-field" style="margin-bottom:0;">
                        <label for="tgl" class="mc-label">
                            <span>Tanggal Pembuatan</span>
                            <span class="mc-opt">Opsional</span>
                        </label>
                        <input type="date" name="tgl" id="tgl" class="mc-input"
                            value="{{ old('tgl') }}">
                    </div>
                </div>

                <hr class="mc-sep">

                {{-- Bagian 2: Catatan & Dokumentasi --}}
                <h6 class="mc-section-title">Catatan &amp; Dokumentasi</h6>

                {{-- Saran / Catatan --}}
                <div class="mc-field">
                    <label for="saran" class="mc-label">
                        <span>Saran / Catatan</span>
                        <span class="mc-opt">Opsional</span>
                    </label>
                    <textarea class="mc-textarea @error('saran') is-invalid @enderror"
                        id="saran" name="saran" rows="4"
                        placeholder="Masukkan saran atau catatan hasil monitoring...">{{ old('saran') }}</textarea>
                    @error('saran')
                        <div class="mc-err">{{ $message }}</div>
                    @enderror
                    <div class="mc-hint">Catatan hasil kunjungan atau evaluasi ke IDUKA.</div>
                </div>

                {{-- Upload Foto Monitoring --}}
                <div class="mc-field">
                    <label for="foto" class="mc-label">
                        <span>Foto Monitoring</span>
                        <span class="mc-opt" id="fotoCountText">0 / 3 foto</span>
                    </label>
                    <div class="mc-upload-box">
                        <span class="mc-upload-icon" aria-hidden="true">
                            <i class="bi bi-images"></i>
                        </span>
                        <div style="min-width:0;flex:1;">
                            <div style="font-size:13px;font-weight:500;color:#0f172a;">
                                Pilih atau tambahkan foto dokumentasi
                            </div>
                            <div style="font-size:11.5px;color:#64748b;">
                                Hingga 3 foto (JPG, PNG, GIF · Maks. 2 MB per foto)
                            </div>
                        </div>
                        <input type="file" class="mc-upload-native @error('foto.*') is-invalid @enderror"
                            id="foto" name="foto[]" accept="image/*" multiple>
                    </div>
                    @error('foto.*')
                        <div class="mc-err">{{ $message }}</div>
                    @enderror

                    <div id="imagePreview" class="mc-preview-grid"></div>
                </div>
            </div>

            <div class="mc-card-footer">
                <span class="mc-footer-note">Kolom bertanda * wajib dipilih sebelum menyimpan.</span>
                <div class="mc-footer-actions">
                    <a href="{{ route('monitoring.index') }}" class="mc-btn-outline">Batal</a>
                    <button type="submit" class="mc-btn-primary" id="btnSubmitMonitoring">
                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                        <span>Simpan Data</span>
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
        fotoCountText.textContent = `${files.length} / 3 foto`;
    }
}

function renderPhotoPreviews() {
    preview.innerHTML = '';
    files.forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = (event) => {
            const tile = document.createElement('div');
            tile.className = 'mc-preview-tile';

            const img = document.createElement('img');
            img.src = event.target.result;
            img.alt = file.name || 'Preview foto monitoring';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'mc-preview-remove';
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

const monitoringForm = document.querySelector('#monitoringCreatePage form');
if (monitoringForm) {
    monitoringForm.addEventListener('submit', function(e) {
        const selectedFiles = document.querySelector('#foto')?.files || [];
        const maxSize = 2 * 1024 * 1024;
        for (let file of selectedFiles) {
            if (file.size > maxSize) {
                e.preventDefault();
                alert(`File "${file.name}" terlalu besar! Maksimal 2MB per foto.`);
                return;
            }
        }
        const btn = document.getElementById('btnSubmitMonitoring');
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
