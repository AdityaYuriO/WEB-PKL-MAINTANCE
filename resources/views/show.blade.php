@extends('layout.main')

@section('content')
<style>
#monitoringShowPage {
    --ms-bg: #ffffff;
    --ms-surface: #f8fafc;
    --ms-border: #e2e8f0;
    --ms-border-strong: #cbd5e1;
    --ms-text: #0f172a;
    --ms-body: #334155;
    --ms-muted: #64748b;
    --ms-primary: #2563eb;
    --ms-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 980px;
    margin-left: auto;
    margin-right: auto;
    overflow-x: clip;
}

/* ---- Buttons (Exempt from global app.css .btn !important overrides) ---- */
#monitoringShowPage .ms-btn-outline,
.ms-modal .ms-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 13px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringShowPage .ms-btn-outline:hover,
.ms-modal .ms-btn-outline:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
    text-decoration: none;
}
#monitoringShowPage .ms-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    background: #2563eb;
    border: 1px solid #2563eb;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringShowPage .ms-btn-primary:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    color: #ffffff;
    text-decoration: none;
}
#monitoringShowPage .ms-btn-danger-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 13px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #fecaca;
    color: #dc2626;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringShowPage .ms-btn-danger-outline:hover {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #b91c1c;
}
.ms-modal .ms-btn-danger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 15px;
    border-radius: 8px;
    background: #dc2626;
    border: 1px solid #dc2626;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.ms-modal .ms-btn-danger:hover {
    background: #b91c1c;
    border-color: #b91c1c;
}

/* ---- Top Back Bar & Header Card ---- */
#monitoringShowPage .ms-topbar {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
#monitoringShowPage .ms-back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 500;
    color: var(--ms-muted);
    text-decoration: none;
    padding: 4px 2px;
    transition: color 0.15s ease;
}
#monitoringShowPage .ms-back-link:hover {
    color: var(--ms-text);
    text-decoration: none;
}

#monitoringShowPage .ms-header-card {
    background: var(--ms-bg);
    border: 1px solid var(--ms-border);
    border-radius: 12px;
    box-shadow: var(--ms-shadow);
    padding: 18px 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#monitoringShowPage .ms-header-left {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    min-width: 0;
    flex: 1 1 auto;
}
#monitoringShowPage .ms-icon-box {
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
#monitoringShowPage .ms-title-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
#monitoringShowPage .ms-title {
    font-size: 17px;
    font-weight: 600;
    color: var(--ms-text);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
    word-break: break-word;
}
#monitoringShowPage .ms-sub {
    font-size: 12.5px;
    color: var(--ms-muted);
    margin: 4px 0 0;
    line-height: 1.4;
}
#monitoringShowPage .ms-badge-blue {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}
#monitoringShowPage .ms-header-actions {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

/* ---- Main Unified Detail Card ---- */
#monitoringShowPage .ms-card {
    background: var(--ms-bg);
    border: 1px solid var(--ms-border);
    border-radius: 12px;
    box-shadow: var(--ms-shadow);
    overflow: hidden;
}
#monitoringShowPage .ms-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
}
#monitoringShowPage .ms-col-left {
    padding: 20px;
    border-right: 1px solid var(--ms-border);
}
#monitoringShowPage .ms-col-right {
    padding: 20px;
}
#monitoringShowPage .ms-section-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ms-muted);
    margin: 0 0 14px;
}
#monitoringShowPage .ms-kv-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
    margin: 0;
}
#monitoringShowPage .ms-kv-row {
    display: grid;
    grid-template-columns: 140px minmax(0, 1fr);
    gap: 12px;
    align-items: baseline;
}
#monitoringShowPage .ms-kv-label {
    font-size: 12.5px;
    font-weight: 500;
    color: var(--ms-muted);
}
#monitoringShowPage .ms-kv-value {
    font-size: 13.5px;
    font-weight: 500;
    color: var(--ms-text);
    line-height: 1.45;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}
#monitoringShowPage .ms-sep {
    height: 1px;
    background: #f1f5f9;
    margin: 18px 0;
    border: 0;
}

/* ---- Photo Gallery ---- */
#monitoringShowPage .ms-photo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(128px, 1fr));
    gap: 10px;
}
#monitoringShowPage .ms-photo-tile {
    position: relative;
    display: block;
    width: 100%;
    aspect-ratio: 4 / 3;
    padding: 0;
    border-radius: 10px;
    border: 1px solid var(--ms-border);
    background: var(--ms-surface);
    overflow: hidden;
    cursor: pointer;
    transition: border-color 0.15s ease, transform 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
#monitoringShowPage .ms-photo-tile:hover {
    border-color: #93c5fd;
    transform: translateY(-1px);
}
#monitoringShowPage .ms-photo-tile img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
#monitoringShowPage .ms-photo-hint {
    font-size: 12px;
    color: var(--ms-muted);
    margin: 8px 0 0;
}
#monitoringShowPage .ms-empty-box {
    background: var(--ms-surface);
    border: 1px dashed var(--ms-border-strong);
    border-radius: 10px;
    padding: 24px 16px;
    text-align: center;
    color: var(--ms-muted);
    font-size: 13px;
}

/* ---- Saran / Catatan ---- */
#monitoringShowPage .ms-note-box {
    background: var(--ms-surface);
    border: 1px solid var(--ms-border);
    border-radius: 10px;
    padding: 13px 15px;
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--ms-body);
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* ---- Card Footer ---- */
#monitoringShowPage .ms-card-footer {
    padding: 13px 20px;
    background: var(--ms-surface);
    border-top: 1px solid var(--ms-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

/* ---- Modals ---- */
.ms-modal .modal-content {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.16);
    overflow: hidden;
}
.ms-modal .modal-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 15px 18px;
}
.ms-modal .modal-title {
    font-size: 15px;
    font-weight: 600;
    color: #0f172a;
}
.ms-modal .modal-body {
    padding: 18px;
}
.ms-modal .modal-footer {
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    padding: 12px 18px;
}
.ms-modal-img-wrap {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
}
.ms-modal-img-wrap img {
    max-height: 74vh;
    width: auto;
    max-width: 100%;
    border-radius: 8px;
    object-fit: contain;
}

/* ---- Responsive Breakpoints ---- */
@media (max-width: 991.98px) {
    #monitoringShowPage .ms-detail-layout {
        grid-template-columns: 1fr;
    }
    #monitoringShowPage .ms-col-left {
        border-right: none;
        border-bottom: 1px solid var(--ms-border);
    }
}

@media (max-width: 767.98px) {
    #monitoringShowPage .ms-header-card {
        padding: 15px 16px;
    }
    #monitoringShowPage .ms-header-actions {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    #monitoringShowPage .ms-col-left,
    #monitoringShowPage .ms-col-right {
        padding: 16px;
    }
    #monitoringShowPage .ms-kv-row {
        grid-template-columns: 1fr;
        gap: 2px;
    }
    #monitoringShowPage .ms-card-footer {
        padding: 13px 16px;
    }
    #monitoringShowPage .ms-card-footer > * {
        flex: 1 1 auto;
    }
}

@media (max-width: 1199.98px) {
    #monitoringShowPage {
        padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important;
    }
}
</style>

@php
    $idukaNama = $monitoring->iduka->nama ?? '-';
    $fotos = json_decode($monitoring->foto, true);
    $fotoCount = is_array($fotos) ? count($fotos) : 0;
@endphp

<div id="monitoringShowPage" class="container-xxl flex-grow-1 container-p-y">

    {{-- Top Navigation --}}
    <div class="ms-topbar">
        <a href="{{ route('monitoring.index') }}" class="ms-back-link">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Data Monitoring</span>
        </a>
    </div>

    {{-- Header Identitas Monitoring --}}
    <div class="ms-header-card">
        <div class="ms-header-left">
            <div class="ms-icon-box" aria-hidden="true">
                <x-guru-icon-3d name="monitoring" size="26" />
            </div>
            <div style="min-width:0;">
                <div class="ms-title-row">
                    <h4 class="ms-title">{{ $idukaNama }}</h4>
                    <span class="ms-badge-blue">{{ $monitoring->perikiraan_siswa_diterima ?? 0 }} siswa</span>
                </div>
                <p class="ms-sub">
                    Detail Monitoring &middot; Diinput {{ $monitoring->created_at->format('d M Y, H:i') }}
                </p>
            </div>
        </div>

        <div class="ms-header-actions">
            <a href="{{ route('monitoring.edit', $monitoring->id) }}" class="ms-btn-outline">
                <i class="bi bi-pencil" aria-hidden="true"></i>
                <span>Edit</span>
            </a>
            <button type="button" class="ms-btn-danger-outline"
                data-id="{{ $monitoring->id }}"
                data-name="{{ $idukaNama }}"
                onclick="confirmDelete(this.dataset.id, this.dataset.name)">
                <i class="bi bi-trash" aria-hidden="true"></i>
                <span>Hapus</span>
            </button>
        </div>
    </div>

    {{-- Main Detail Content --}}
    <div class="ms-card">
        <div class="ms-detail-layout">
            {{-- Left Column: Identitas IDUKA & Info Monitoring --}}
            <div class="ms-col-left">
                <div>
                    <h6 class="ms-section-title">
                        <span>Informasi IDUKA</span>
                        <i class="bi bi-building" aria-hidden="true"></i>
                    </h6>
                    <div class="ms-kv-list">
                        <div class="ms-kv-row">
                            <div class="ms-kv-label">Nama IDUKA</div>
                            <div class="ms-kv-value" style="font-weight:600;">{{ $idukaNama }}</div>
                        </div>
                        <div class="ms-kv-row">
                            <div class="ms-kv-label">Alamat</div>
                            <div class="ms-kv-value">{{ $monitoring->iduka->alamat ?? '-' }}</div>
                        </div>
                        <div class="ms-kv-row">
                            <div class="ms-kv-label">Telepon</div>
                            <div class="ms-kv-value">{{ $monitoring->iduka->telepon ?? '-' }}</div>
                        </div>
                        <div class="ms-kv-row">
                            <div class="ms-kv-label">Email</div>
                            <div class="ms-kv-value">{{ $monitoring->iduka->email ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <hr class="ms-sep">

                <div>
                    <h6 class="ms-section-title">
                        <span>Informasi Monitoring</span>
                        <i class="bi bi-calendar-check" aria-hidden="true"></i>
                    </h6>
                    <div class="ms-kv-list">
                        @if ($monitoring->guru)
                            <div class="ms-kv-row">
                                <div class="ms-kv-label">Pemonitoring</div>
                                <div class="ms-kv-value">{{ $monitoring->guru->nama ?? '-' }}</div>
                            </div>
                        @endif
                        <div class="ms-kv-row">
                            <div class="ms-kv-label">Tanggal Input</div>
                            <div class="ms-kv-value">{{ $monitoring->created_at->format('d F Y, H:i') }}</div>
                        </div>
                        <div class="ms-kv-row">
                            <div class="ms-kv-label">Terakhir Diperbarui</div>
                            <div class="ms-kv-value">{{ $monitoring->updated_at->format('d F Y, H:i') }}</div>
                        </div>
                        <div class="ms-kv-row">
                            <div class="ms-kv-label">Perkiraan Siswa</div>
                            <div class="ms-kv-value">
                                <span class="ms-badge-blue">{{ $monitoring->perikiraan_siswa_diterima ?? 0 }} siswa</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Foto & Saran/Catatan --}}
            <div class="ms-col-right">
                <div>
                    <h6 class="ms-section-title">
                        <span>Foto Monitoring</span>
                        <span style="font-weight:500;text-transform:none;letter-spacing:0;">{{ $fotoCount }} foto</span>
                    </h6>

                    @if ($fotoCount > 0)
                        <div class="ms-photo-grid">
                            @foreach ($fotos as $foto)
                                <button type="button" class="ms-photo-tile"
                                    data-src="{{ asset($foto) }}"
                                    data-title="{{ $idukaNama }}"
                                    onclick="showImageModal(this.dataset.src, this.dataset.title)"
                                    aria-label="Perbesar foto monitoring {{ $idukaNama }}">
                                    <img src="{{ asset($foto) }}" alt="Foto Monitoring {{ $idukaNama }}" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                        <p class="ms-photo-hint">Klik foto untuk memperbesar tampilan.</p>
                    @else
                        <div class="ms-empty-box">
                            <i class="bi bi-image d-block mb-1" style="font-size:20px;" aria-hidden="true"></i>
                            <span>Tidak ada foto</span>
                        </div>
                    @endif
                </div>

                <hr class="ms-sep">

                <div>
                    <h6 class="ms-section-title">
                        <span>Saran / Catatan Monitoring</span>
                        <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                    </h6>

                    @if ($monitoring->saran)
                        <div class="ms-note-box">{{ $monitoring->saran }}</div>
                    @else
                        <div class="ms-note-box text-muted fst-italic">Tidak ada catatan</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="ms-card-footer">
            <a href="{{ route('monitoring.index') }}" class="ms-btn-outline">
                <i class="bi bi-list-ul" aria-hidden="true"></i>
                <span>Kembali ke Daftar</span>
            </a>
            <a href="{{ route('monitoring.edit', $monitoring->id) }}" class="ms-btn-primary">
                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                <span>Edit Data</span>
            </a>
        </div>
    </div>
</div>

{{-- Modal Gambar Besar --}}
<div class="modal fade ms-modal" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Foto Monitoring</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="ms-modal-img-wrap">
                    <img id="modalImage" src="" alt="Foto Monitoring">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="ms-btn-outline" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade ms-modal" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2" style="font-size:13.5px;color:#334155;">
                    Apakah Anda yakin ingin menghapus data monitoring untuk <strong id="deleteItemName" style="color:#0f172a;"></strong>?
                </p>
                <p class="mb-0" style="font-size:12.5px;color:#dc2626;">
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="ms-btn-outline" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ms-btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showImageModal(imageUrl, title) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('imageModalLabel').textContent = 'Foto Monitoring - ' + title;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('imageModal')).show();
}

function confirmDelete(id, name) {
    document.getElementById('deleteItemName').textContent = name;
    document.getElementById('deleteForm').action = '/monitoring/' + id;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
}
</script>
@endpush
