@extends('layout.main')

@section('content')
<style>
#guruSiswaPage {
    --gs-border: #e2e8f0;
    --gs-text: #0f172a;
    --gs-muted: #64748b;
    --gs-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
}
#guruSiswaPage .gs-card {
    background: #ffffff;
    border: 1px solid var(--gs-border);
    border-radius: 16px;
    box-shadow: var(--gs-shadow);
    margin-bottom: 16px;
    overflow: hidden;
}
#guruSiswaPage .gs-header {
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}
#guruSiswaPage .gs-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
#guruSiswaPage .gs-icon-box {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruSiswaPage .gs-title {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--gs-text);
    margin: 0;
    line-height: 1.3;
}
#guruSiswaPage .gs-sub {
    font-size: 13px;
    color: var(--gs-muted);
    margin: 2px 0 0;
}
#guruSiswaPage .gs-count-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}
#guruSiswaPage .gs-toolbar {
    padding: 14px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
#guruSiswaPage .gs-search {
    position: relative;
    width: 100%;
    max-width: 320px;
}
#guruSiswaPage .gs-search svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
}
#guruSiswaPage .gs-search input {
    width: 100%;
    height: 38px;
    padding: 0 12px 0 36px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    font-size: 13.5px;
    color: #0f172a;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
#guruSiswaPage .gs-search input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
#guruSiswaPage .gs-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#guruSiswaPage .gs-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}
#guruSiswaPage .gs-table thead th {
    background: #f8fafc;
    color: #64748b;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 11px 16px;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}
#guruSiswaPage .gs-table tbody td {
    padding: 13px 16px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
#guruSiswaPage .gs-table tbody tr:last-child td {
    border-bottom: none;
}
#guruSiswaPage .gs-table tbody tr:hover td {
    background: #f8fafc;
}
#guruSiswaPage .gs-avatar {
    width: 34px;
    height: 34px;
    border-radius: 9999px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #1d4ed8;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#guruSiswaPage .gs-chip {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 9999px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}
#guruSiswaPage .gs-chip-blue {
    background: #eff6ff;
    border-color: #dbeafe;
    color: #1d4ed8;
}
#guruSiswaPage .gs-mobile-list {
    display: none;
    flex-direction: column;
    gap: 10px;
    padding: 14px;
}
#guruSiswaPage .gs-mobile-item {
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 13px 14px;
    background: #ffffff;
}
#guruSiswaPage .gs-empty {
    padding: 40px 18px;
    text-align: center;
    color: #64748b;
    font-size: 13.5px;
}
@media (max-width: 767.98px) {
    #guruSiswaPage .gs-header { padding: 15px 16px; }
    #guruSiswaPage .gs-toolbar { padding: 12px 14px; }
    #guruSiswaPage .gs-search { max-width: 100%; }
    #guruSiswaPage .gs-table-wrap { display: none; }
    #guruSiswaPage .gs-mobile-list { display: flex; }
}
</style>

<div id="guruSiswaPage" class="container-xxl flex-grow-1 container-p-y">
    <div class="gs-card">
        <div class="gs-header">
            <div class="gs-header-left">
                <div class="gs-icon-box" aria-hidden="true">
                    <x-guru-icon-3d name="siswa" size="28" />
                </div>
                <div style="min-width:0;">
                    <h4 class="gs-title">Siswa Dibimbing</h4>
                    <p class="gs-sub">
                        Pembimbing: <strong>{{ auth()->user()->guru->nama ?? 'Guru tidak terdaftar' }}</strong>
                    </p>
                </div>
            </div>
            <span class="gs-count-pill">
                {{ $siswas->count() }} Siswa
            </span>
        </div>
    </div>

    <div class="gs-card">
        @if ($siswas->count())
            <div class="gs-toolbar">
                <div class="gs-search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" id="siswaSearchInput" placeholder="Cari nama, kelas, atau IDUKA..." autocomplete="off">
                </div>
                <span class="text-muted" style="font-size:12.5px;">
                    Menampilkan <strong id="siswaVisibleCount">{{ $siswas->count() }}</strong> dari {{ $siswas->count() }} siswa
                </span>
            </div>

            {{-- Desktop Table --}}
            <div class="gs-table-wrap">
                <table class="gs-table">
                    <thead>
                        <tr>
                            <th style="width:52px;">No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>IDUKA</th>
                        </tr>
                    </thead>
                    <tbody id="siswaTableBody">
                        @foreach ($siswas as $idx => $s)
                            @php
                                $kelasNama = $s->kelas->kelas ?? '-';
                                $jurusanNama = $s->kelas->name_kelas ?? '-';
                                $idukaNama = $s->idukaDiterima->nama ?? '-';
                                $searchKey = strtolower($s->name . ' ' . $kelasNama . ' ' . $jurusanNama . ' ' . $idukaNama);
                            @endphp
                            <tr class="siswa-row-item" data-search="{{ $searchKey }}">
                                <td style="color:#94a3b8;font-weight:600;">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="gs-avatar">{{ strtoupper(mb_substr($s->name, 0, 1)) }}</span>
                                        <span style="font-weight:600;color:#0f172a;">{{ $s->name }}</span>
                                    </div>
                                </td>
                                <td><span class="gs-chip">{{ $kelasNama }}</span></td>
                                <td style="color:#475569;">{{ $jurusanNama }}</td>
                                <td>
                                    @if ($idukaNama !== '-')
                                        <span class="gs-chip gs-chip-blue">{{ $idukaNama }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="gs-mobile-list" id="siswaMobileList">
                @foreach ($siswas as $idx => $s)
                    @php
                        $kelasNama = $s->kelas->kelas ?? '-';
                        $jurusanNama = $s->kelas->name_kelas ?? '-';
                        $idukaNama = $s->idukaDiterima->nama ?? '-';
                        $searchKey = strtolower($s->name . ' ' . $kelasNama . ' ' . $jurusanNama . ' ' . $idukaNama);
                    @endphp
                    <div class="gs-mobile-item siswa-card-item" data-search="{{ $searchKey }}">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="gs-avatar">{{ strtoupper(mb_substr($s->name, 0, 1)) }}</span>
                            <div style="min-width:0;flex:1;">
                                <div style="font-size:14px;font-weight:700;color:#0f172a;line-height:1.3;">{{ $s->name }}</div>
                                <div style="font-size:12px;color:#64748b;">{{ $kelasNama }} &middot; {{ $jurusanNama }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between pt-2" style="border-top:1px solid #f1f5f9;">
                            <span style="font-size:11.5px;color:#64748b;font-weight:600;">Tempat PKL</span>
                            @if ($idukaNama !== '-')
                                <span class="gs-chip gs-chip-blue">{{ $idukaNama }}</span>
                            @else
                                <span class="text-muted" style="font-size:12px;">Belum ditempatkan</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="siswaSearchEmpty" class="gs-empty" style="display:none;">
                Tidak ada siswa bimbingan yang cocok dengan pencarian Anda.
            </div>
        @else
            <div class="gs-empty">
                <div style="display:inline-flex;margin-bottom:10px;" aria-hidden="true">
                    <x-guru-icon-3d name="siswa" size="46" />
                </div>
                <div style="font-weight:700;color:#0f172a;margin-bottom:4px;">Belum ada siswa bimbingan</div>
                <div>Daftar siswa bimbingan akan tampil di sini setelah ditetapkan oleh kaprog atau hubin.</div>
            </div>
        @endif
    </div>
</div>

@if ($siswas->count())
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('siswaSearchInput');
    if (!input) return;
    var rows = document.querySelectorAll('.siswa-row-item');
    var cards = document.querySelectorAll('.siswa-card-item');
    var emptyEl = document.getElementById('siswaSearchEmpty');
    var countEl = document.getElementById('siswaVisibleCount');

    input.addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        var visible = 0;

        rows.forEach(function (row) {
            var match = !q || (row.getAttribute('data-search') || '').indexOf(q) !== -1;
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        cards.forEach(function (card) {
            var match = !q || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
            card.style.display = match ? '' : 'none';
        });

        if (countEl) countEl.textContent = visible;
        if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
    });
});
</script>
@endif
@endsection
