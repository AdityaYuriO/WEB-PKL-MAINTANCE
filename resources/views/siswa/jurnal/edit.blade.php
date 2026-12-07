{{-- File: resources/views/siswa/jurnal/edit.blade.php --}}
<style>
.jrn-edit-partial {
    color: #0f172a;
}
.jrn-edit-partial .jrn-field-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
    margin-bottom: 6px;
}
.jrn-edit-partial .jrn-field-label svg {
    color: #64748b;
    flex-shrink: 0;
}
.jrn-edit-partial .jrn-control {
    width: 100%;
    padding: 9px 12px;
    font-size: 13.5px;
    color: #0f172a;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.jrn-edit-partial .jrn-control:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.jrn-edit-partial textarea.jrn-control {
    min-height: 115px;
    resize: vertical;
    line-height: 1.55;
}
.jrn-edit-partial .jrn-help {
    display: block;
    font-size: 11.5px;
    color: #64748b;
    margin-top: 5px;
}
.jrn-edit-partial .jrn-photo-box {
    margin-top: 8px;
    padding: 9px 12px;
    border-radius: 9px;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 12px;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
}
.jrn-edit-partial .jrn-check-group {
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    padding: 12px 14px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.jrn-edit-partial .jrn-check-row {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    margin: 0;
}
.jrn-edit-partial .jrn-check-row input {
    width: 17px;
    height: 17px;
    accent-color: #2563eb;
    cursor: pointer;
    flex-shrink: 0;
}
.jrn-edit-partial .jrn-check-row span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
}
.jrn-edit-partial .jrn-rejected-note {
    margin-top: 14px;
    padding: 12px 14px;
    border-radius: 10px;
    background-color: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 12.5px;
}
</style>

@php
    $tglFormatted = old('tgl', $jurnal->tgl ? \Carbon\Carbon::parse($jurnal->tgl)->format('Y-m-d') : '');
@endphp

<div class="jrn-edit-partial">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="jrn-field-label" for="editTglInput">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                Tanggal
            </label>
            <input type="date" id="editTglInput" class="jrn-control" name="tgl"
                   value="{{ $tglFormatted }}" max="{{ date('Y-m-d') }}" required>
        </div>

        <div class="col-md-6">
            <label class="jrn-field-label" for="editFotoInput">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                Foto Kegiatan
            </label>
            <input type="file" id="editFotoInput" class="jrn-control" name="foto" accept="image/*">
            @if ($jurnal->foto)
                <div class="jrn-photo-box">
                    <span>Foto tersimpan saat ini</span>
                    <a href="{{ asset($jurnal->foto) }}" target="_blank" style="color:#2563eb;font-weight:600;text-decoration:none;">Lihat foto</a>
                </div>
            @endif
            <small class="jrn-help">Format: JPG, PNG, GIF (Maks. 2MB)</small>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <label class="jrn-field-label" for="editJamMulaiInput">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Jam Mulai
            </label>
            <input type="time" id="editJamMulaiInput" class="jrn-control" name="jam_mulai"
                   value="{{ old('jam_mulai', $jurnal->jam_mulai) }}" required>
        </div>
        <div class="col-md-6">
            <label class="jrn-field-label" for="editJamSelesaiInput">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Jam Selesai
            </label>
            <input type="time" id="editJamSelesaiInput" class="jrn-control" name="jam_selesai"
                   value="{{ old('jam_selesai', $jurnal->jam_selesai) }}" required>
        </div>
    </div>

    <div class="mt-3">
        <label class="jrn-field-label" for="editUraianInput">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
            Uraian Kegiatan
        </label>
        <textarea id="editUraianInput" class="jrn-control" name="uraian" rows="4" maxlength="1000"
                  placeholder="Tuliskan uraian kegiatan yang dilakukan..." required>{{ old('uraian', $jurnal->uraian) }}</textarea>
        <small class="jrn-help">Maksimal 1000 karakter</small>
    </div>

    <div class="jrn-check-group mt-3">
        <label class="jrn-check-row" for="edit_is_pengetahuan_baru">
            <input type="checkbox" name="is_pengetahuan_baru" id="edit_is_pengetahuan_baru" value="1"
                   {{ old('is_pengetahuan_baru', $jurnal->is_pengetahuan_baru) ? 'checked' : '' }}>
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                Termasuk pengetahuan baru
            </span>
        </label>

        <label class="jrn-check-row" for="edit_is_dalam_mapel">
            <input type="checkbox" name="is_dalam_mapel" id="edit_is_dalam_mapel" value="1"
                   {{ old('is_dalam_mapel', $jurnal->is_dalam_mapel) ? 'checked' : '' }}>
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                Kegiatan ada dalam mapel sekolah
            </span>
        </label>
    </div>

    @if ($jurnal->status === 'rejected')
        <div class="jrn-rejected-note">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <div>
                <strong style="display:block;margin-bottom:2px;">Jurnal Ditolak</strong>
                <span>Silakan perbaiki jurnal Anda dan kirim ulang untuk validasi.</span>
            </div>
        </div>
    @endif
</div>
