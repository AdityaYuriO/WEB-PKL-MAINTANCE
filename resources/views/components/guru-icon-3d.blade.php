@props([
    'name' => 'dashboard',
    'size' => 20,
    'class' => '',
])

@php
    $px = (int) $size;
@endphp

<span class="guru-icon-3d {{ $class }}" style="display:inline-flex;align-items:center;justify-content:center;width:{{ $px }}px;height:{{ $px }}px;flex-shrink:0;" aria-hidden="true">
@switch($name)
    @case('dashboard')
        {{-- 3D Bento Grid Dashboard --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="5" y="7" width="16" height="20" rx="4" fill="#1e40af"/>
            <rect x="5" y="4.5" width="16" height="20" rx="4" fill="#2563eb"/>
            <rect x="9" y="8.5" width="8" height="4" rx="1.5" fill="#bfdbfe"/>
            <rect x="9" y="14.5" width="8" height="6" rx="1.5" fill="#ffffff"/>

            <rect x="27" y="7" width="16" height="12" rx="4" fill="#1d4ed8"/>
            <rect x="27" y="4.5" width="16" height="12" rx="4" fill="#60a5fa"/>
            <rect x="31" y="8.5" width="8" height="4" rx="1.5" fill="#ffffff"/>

            <rect x="27" y="24" width="16" height="20" rx="4" fill="#1e40af"/>
            <rect x="27" y="21.5" width="16" height="20" rx="4" fill="#2563eb"/>
            <rect x="31" y="26" width="8" height="11" rx="2" fill="#dbeafe"/>

            <rect x="5" y="32" width="16" height="12" rx="4" fill="#1d4ed8"/>
            <rect x="5" y="29.5" width="16" height="12" rx="4" fill="#60a5fa"/>
            <rect x="9" y="33.5" width="8" height="4" rx="1.5" fill="#ffffff"/>
        </svg>
        @break

    @case('jurnal')
        {{-- 3D Journal Book + Check Badge --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="8" y="8" width="29" height="36" rx="5" fill="#1e40af"/>
            <rect x="8" y="5" width="29" height="36" rx="5" fill="#2563eb"/>
            <rect x="13" y="8" width="21" height="30" rx="3" fill="#ffffff"/>
            <rect x="8" y="5" width="6" height="36" rx="2.5" fill="#1d4ed8"/>
            <rect x="17" y="13.5" width="13" height="2.8" rx="1.4" fill="#3b82f6"/>
            <rect x="17" y="19" width="11" height="2.6" rx="1.3" fill="#93c5fd"/>
            <rect x="17" y="24.5" width="8" height="2.6" rx="1.3" fill="#bfdbfe"/>
            <circle cx="35" cy="36" r="9.5" fill="#15803d"/>
            <circle cx="35" cy="34" r="9.5" fill="#22c55e"/>
            <path d="m30.8 34.2 2.8 2.8 5.6-5.6" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('absensi')
        {{-- 3D Calendar Attendance + Check --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="11" width="34" height="32" rx="6" fill="#1e40af"/>
            <rect x="6" y="8" width="34" height="32" rx="6" fill="#ffffff" stroke="#dbeafe" stroke-width="1.5"/>
            <path d="M6 14a6 6 0 0 1 6-6h22a6 6 0 0 1 6 6v5H6v-5Z" fill="#2563eb"/>
            <rect x="14" y="4" width="4" height="8" rx="2" fill="#1d4ed8"/>
            <rect x="28" y="4" width="4" height="8" rx="2" fill="#1d4ed8"/>
            <circle cx="23" cy="29.5" r="7.5" fill="#dcfce7"/>
            <path d="m19.2 29.6 2.6 2.6 5.2-5.2" stroke="#16a34a" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="37" cy="37" r="7.5" fill="#0e7490"/>
            <circle cx="37" cy="35" r="7.5" fill="#06b6d4"/>
            <path d="M37 31.5v3.8l2.4 1.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('nilai')
        {{-- 3D Award Trophy / Grade Star --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="43.5" rx="14" ry="2.8" fill="#fde68a"/>
            <rect x="16" y="36.5" width="16" height="5" rx="2.5" fill="#b45309"/>
            <rect x="16" y="34.5" width="16" height="5" rx="2.5" fill="#d97706"/>
            <rect x="21" y="28" width="6" height="8" fill="#b45309"/>
            <path d="M12 10h24v10c0 6.6-5.4 12-12 12s-12-5.4-12-12V10Z" transform="translate(0, 2.5)" fill="#b45309"/>
            <path d="M12 8h24v10c0 6.6-5.4 12-12 12S12 24.6 12 18V8Z" fill="#f59e0b"/>
            <path d="M12 11H8a3 3 0 0 0-3 3v2a5 5 0 0 0 5 5h2M36 11h4a3 3 0 0 1 3 3v2a5 5 0 0 1-5 5h-2" stroke="#d97706" stroke-width="2.8" stroke-linecap="round"/>
            <path d="m24 12.2 2.1 4.2 4.6.7-3.3 3.2.8 4.6-4.2-2.2-4.2 2.2.8-4.6-3.3-3.2 4.6-.7 2.1-4.2Z" fill="#fffbeb"/>
        </svg>
        @break

    @case('penilaian')
        {{-- 3D Clipboard Assessment --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="9" y="10" width="30" height="34" rx="5" fill="#1e40af"/>
            <rect x="9" y="7" width="30" height="34" rx="5" fill="#2563eb"/>
            <rect x="13" y="12" width="22" height="25" rx="3" fill="#ffffff"/>
            <rect x="18" y="4.5" width="12" height="6" rx="2.5" fill="#60a5fa"/>
            <path d="m16.5 20.5 2 2 4-4" stroke="#16a34a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <rect x="24.5" y="19.5" width="7.5" height="2.4" rx="1.2" fill="#93c5fd"/>
            <path d="m16.5 28.5 2 2 4-4" stroke="#16a34a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <rect x="24.5" y="27.5" width="7.5" height="2.4" rx="1.2" fill="#bfdbfe"/>
        </svg>
        @break

    @case('nilai-akhir')
        {{-- 3D Medal / Final Score Badge --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 26v16l8-4 8 4V26" fill="#1e40af"/>
            <path d="M17.5 26v13.5l6.5-3.2 6.5 3.2V26" fill="#3b82f6"/>
            <circle cx="24" cy="20.5" r="13.5" fill="#15803d"/>
            <circle cx="24" cy="18" r="13.5" fill="#22c55e"/>
            <circle cx="24" cy="18" r="9.5" fill="#dcfce7"/>
            <path d="m19.5 18.2 3 3 6-6" stroke="#15803d" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('siswa')
        {{-- 3D Supervised Students --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="43" rx="18" ry="3" fill="#dbeafe"/>
            <circle cx="33" cy="18" r="6" fill="#1d4ed8"/>
            <circle cx="33" cy="16.5" r="6" fill="#60a5fa"/>
            <path d="M24 38c0-5 4-8.5 9-8.5s9 3.5 9 8.5v2H24v-2Z" fill="#3b82f6"/>
            <circle cx="18" cy="16.5" r="7.5" fill="#1e40af"/>
            <circle cx="18" cy="14.5" r="7.5" fill="#2563eb"/>
            <circle cx="18" cy="14.5" r="4.5" fill="#ffffff"/>
            <path d="M6 39c0-6.2 5.4-11 12-11s12 4.8 12 11v2.5H6V39Z" fill="#1d4ed8"/>
            <path d="M6 37.5c0-6 5.4-10.5 12-10.5s12 4.5 12 10.5v2H6v-2Z" fill="#2563eb"/>
        </svg>
        @break

    @case('monitoring')
        {{-- 3D Building + Inspection Magnifier --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="10" width="24" height="32" rx="4" fill="#0e7490"/>
            <rect x="6" y="7" width="24" height="32" rx="4" fill="#06b6d4"/>
            <rect x="10.5" y="12" width="5" height="5" rx="1.2" fill="#ecfeff"/>
            <rect x="18.5" y="12" width="5" height="5" rx="1.2" fill="#ecfeff"/>
            <rect x="10.5" y="20" width="5" height="5" rx="1.2" fill="#ecfeff"/>
            <rect x="18.5" y="20" width="5" height="5" rx="1.2" fill="#ecfeff"/>
            <rect x="14.5" y="29" width="7" height="10" rx="1.5" fill="#0e7490"/>
            <path d="m36 36 6 6" stroke="#1e40af" stroke-width="4.2" stroke-linecap="round"/>
            <circle cx="31" cy="30" r="9.5" fill="#1e40af"/>
            <circle cx="31" cy="28" r="9.5" fill="#2563eb"/>
            <circle cx="31" cy="28" r="5.5" fill="#ffffff"/>
        </svg>
        @break

    @case('rekap')
        {{-- 3D Bar Report Sheet --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="8" y="8" width="32" height="36" rx="5" fill="#1e40af"/>
            <rect x="8" y="5" width="32" height="36" rx="5" fill="#ffffff" stroke="#dbeafe" stroke-width="1.5"/>
            <rect x="14" y="24" width="5.5" height="12" rx="2" fill="#93c5fd"/>
            <rect x="21.5" y="18" width="5.5" height="18" rx="2" fill="#2563eb"/>
            <rect x="29" y="13" width="5.5" height="23" rx="2" fill="#22c55e"/>
            <rect x="13" y="11" width="12" height="3" rx="1.5" fill="#bfdbfe"/>
        </svg>
        @break

    @case('more')
        {{-- 3D Menu Lainnya 4-Tile Bento --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="8" width="15" height="15" rx="4.5" fill="#1e40af"/>
            <rect x="6" y="5.5" width="15" height="15" rx="4.5" fill="#2563eb"/>
            <rect x="27" y="8" width="15" height="15" rx="4.5" fill="#0e7490"/>
            <rect x="27" y="5.5" width="15" height="15" rx="4.5" fill="#06b6d4"/>
            <rect x="6" y="28" width="15" height="15" rx="4.5" fill="#b45309"/>
            <rect x="6" y="25.5" width="15" height="15" rx="4.5" fill="#f59e0b"/>
            <rect x="27" y="28" width="15" height="15" rx="4.5" fill="#15803d"/>
            <rect x="27" y="25.5" width="15" height="15" rx="4.5" fill="#22c55e"/>
        </svg>
        @break

    @case('teacher')
        {{-- 3D Educator Mortarboard & Badge --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="42" rx="16" ry="3" fill="#bfdbfe"/>
            <path d="M12 22v10c0 4 5.4 7 12 7s12-3 12-7V22" fill="#1e40af"/>
            <path d="M12 20.5v9.5c0 4 5.4 7 12 7s12-3 12-7v-9.5" fill="#2563eb"/>
            <path d="M24 9 4 18l20 9 20-9-20-9Z" transform="translate(0, 2)" fill="#1d4ed8"/>
            <path d="M24 7 4 16l20 9 20-9-20-9Z" fill="#3b82f6"/>
            <path d="M40 18v12" stroke="#f59e0b" stroke-width="2.8" stroke-linecap="round"/>
            <circle cx="40" cy="31" r="2.8" fill="#d97706"/>
        </svg>
        @break

    @case('checkin')
        {{-- 3D Location Pin + Check --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="43" rx="15" ry="3.2" fill="#bfdbfe"/>
            <path d="M24 6c-8.3 0-15 6.5-15 14.5 0 9.4 12 18.8 14 20.3a1.6 1.6 0 0 0 2 0C27 39.3 39 29.9 39 20.5 39 12.5 32.3 6 24 6Z" transform="translate(0, 2.5)" fill="#1e40af"/>
            <path d="M24 6c-8.3 0-15 6.5-15 14.5 0 9.4 12 18.8 14 20.3a1.6 1.6 0 0 0 2 0C27 39.3 39 29.9 39 20.5 39 12.5 32.3 6 24 6Z" fill="#2563eb"/>
            <circle cx="24" cy="20.5" r="8.5" fill="#ffffff"/>
            <path d="m20 20.7 2.8 2.8 5.4-5.4" stroke="#16a34a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('checkout')
        {{-- 3D Check-out Portal --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="43" rx="16" ry="3" fill="#a5f3fc"/>
            <rect x="8" y="8" width="22" height="33" rx="5" fill="#0e7490"/>
            <rect x="8" y="5.5" width="22" height="33" rx="5" fill="#06b6d4"/>
            <rect x="12" y="9.5" width="14" height="25" rx="3" fill="#ecfeff"/>
            <path d="M22 24.5h15l-4.5-4.5M37 24.5l-4.5 4.5" transform="translate(0, 2)" stroke="#1e40af" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M22 22.5h15l-4.5-4.5M37 22.5l-4.5 4.5" stroke="#2563eb" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('izin')
        {{-- 3D Izin/Sakit Document --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="43.5" rx="15" ry="2.8" fill="#fde68a"/>
            <rect x="9" y="8" width="28" height="34" rx="5" fill="#b45309"/>
            <rect x="9" y="5.5" width="28" height="34" rx="5" fill="#f59e0b"/>
            <rect x="13" y="9.5" width="20" height="26" rx="3" fill="#fffbeb"/>
            <path d="M23 15v9M18.5 19.5h9" stroke="#d97706" stroke-width="3" stroke-linecap="round"/>
            <rect x="17" y="28" width="12" height="2.6" rx="1.3" fill="#fbbf24"/>
        </svg>
        @break

    @case('manual')
        {{-- 3D Manual Coordinate Pin --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="13" width="36" height="28" rx="5" fill="#475569"/>
            <rect x="6" y="10" width="36" height="28" rx="5" fill="#e2e8f0"/>
            <path d="M18 10v28M30 10v28" stroke="#cbd5e1" stroke-width="2"/>
            <circle cx="24" cy="24" r="9" fill="#1e40af"/>
            <circle cx="24" cy="22" r="9" fill="#2563eb"/>
            <circle cx="24" cy="22" r="3.8" fill="#ffffff"/>
        </svg>
        @break

    @case('school')
        {{-- 3D School Building --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="43" rx="18" ry="3" fill="#bfdbfe"/>
            <rect x="7" y="19" width="34" height="22" rx="4" fill="#1e40af"/>
            <rect x="7" y="16.5" width="34" height="22" rx="4" fill="#ffffff" stroke="#dbeafe" stroke-width="1.5"/>
            <path d="M24 6 5 18h38L24 6Z" fill="#2563eb"/>
            <circle cx="24" cy="14" r="3.5" fill="#fef3c7"/>
            <rect x="19" y="26" width="10" height="12.5" rx="2" fill="#3b82f6"/>
            <rect x="11" y="24" width="5" height="5" rx="1" fill="#bfdbfe"/>
            <rect x="32" y="24" width="5" height="5" rx="1" fill="#bfdbfe"/>
        </svg>
        @break

    @case('location')
        {{-- 3D GPS Radar --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="24" cy="40.5" rx="17" ry="4.5" fill="#bfdbfe"/>
            <ellipse cx="24" cy="38.5" rx="17" ry="4.5" fill="#dbeafe"/>
            <ellipse cx="24" cy="38.5" rx="10" ry="2.6" stroke="#60a5fa" stroke-width="1.5"/>
            <path d="M24 7c-7.5 0-13.5 5.8-13.5 13 0 8.5 10.8 17 12.6 18.4a1.5 1.5 0 0 0 1.8 0C26.7 37 37.5 28.5 37.5 20 37.5 12.8 31.5 7 24 7Z" transform="translate(0, 2)" fill="#1e40af"/>
            <path d="M24 7c-7.5 0-13.5 5.8-13.5 13 0 8.5 10.8 17 12.6 18.4a1.5 1.5 0 0 0 1.8 0C26.7 37 37.5 28.5 37.5 20 37.5 12.8 31.5 7 24 7Z" fill="#2563eb"/>
            <circle cx="24" cy="20" r="6" fill="#ffffff"/>
            <circle cx="24" cy="20" r="2.8" fill="#3b82f6"/>
        </svg>
        @break

    @case('history')
        {{-- 3D History Clock --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="24" cy="26.5" r="17" fill="#1e40af"/>
            <circle cx="24" cy="23.5" r="17" fill="#2563eb"/>
            <circle cx="24" cy="23.5" r="12.5" fill="#ffffff"/>
            <path d="M24 16v8l5.5 3.2" stroke="#2563eb" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="24" cy="23.5" r="2.2" fill="#1e40af"/>
        </svg>
        @break

    @case('help-center')
        {{-- 3D Support Headset / Help Center CS --}}
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 26v-2a14 14 0 1 1 28 0v2" stroke="#1e40af" stroke-width="4.2" stroke-linecap="round"/>
            <path d="M10 24v-1.5a14 14 0 1 1 28 0V24" stroke="#2563eb" stroke-width="4.2" stroke-linecap="round"/>
            <rect x="7" y="23" width="8" height="13" rx="4" fill="#1e40af"/>
            <rect x="7" y="21" width="8" height="13" rx="4" fill="#3b82f6"/>
            <rect x="33" y="23" width="8" height="13" rx="4" fill="#1e40af"/>
            <rect x="33" y="21" width="8" height="13" rx="4" fill="#3b82f6"/>
            <path d="M35 34v2.5a5.5 5.5 0 0 1-5.5 5.5H24" stroke="#1d4ed8" stroke-width="3" stroke-linecap="round"/>
            <circle cx="23.5" cy="42" r="2.6" fill="#2563eb"/>
        </svg>
        @break

    @default
        <svg viewBox="0 0 48 48" width="{{ $px }}" height="{{ $px }}" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="8" y="10" width="32" height="32" rx="8" fill="#1e40af"/>
            <rect x="8" y="7" width="32" height="32" rx="8" fill="#2563eb"/>
            <circle cx="24" cy="23" r="6" fill="#ffffff"/>
        </svg>
@endswitch
</span>
