@php
    $size = $size ?? 17;
    $variant = $variant ?? 'white';
@endphp

@if ($variant === 'colored')
    @switch($name)
        @case('input-arsip')
            <img src="{{ asset('assets/page1/166ce.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('input-jra')
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="8" y="2" width="8" height="4" rx="1"/>
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                <path d="m9 14 2 2 4-4"/>
            </svg>
            @break
        @case('input-klasifikasi')
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="#4F46E5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                <path d="m3.3 7 8.7 5 8.7-5"/>
                <path d="M12 22V12"/>
            </svg>
            @break
        @case('arsip-aktif')
            <img src="{{ asset('assets/page1/45b9d.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('arsip-inaktif')
            <img src="{{ asset('assets/page1/b9e00.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('usul-serah')
            <img src="{{ asset('assets/page1/b9dbc.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('usul-musnah')
            <img src="{{ asset('assets/page1/e1319.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('arsip-serah')
            <img src="{{ asset('assets/page1/8edcf.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('arsip-musnah')
            <img src="{{ asset('assets/page1/ab212.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
    @endswitch
@else
    @switch($name)
        @case('dashboard')
            <img src="{{ asset('assets/page1/e850c.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('arsip-aktif')
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 40 40" fill="none" stroke="#F1F5F9" stroke-width="3.33" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M33.33 33.33C35.17 33.33 36.67 31.84 36.67 30V13.33C36.67 11.49 35.17 10 33.33 10H20.17C19.03 10.01 17.97 9.45 17.35 8.5L16 6.5C15.38 5.56 14.34 5 13.22 5H6.67C4.83 5 3.33 6.49 3.33 8.33V30C3.33 31.84 4.83 33.33 6.67 33.33H33.33Z"/>
                <path d="M15 21.67L18.33 25L25 18.33"/>
            </svg>
            @break
        @case('arsip-inaktif')
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 40 40" fill="none" stroke="#F1F5F9" stroke-width="3.33" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 5H35C35.92 5 36.67 5.75 36.67 6.67V11.67C36.67 12.59 35.92 13.33 35 13.33H5C4.08 13.33 3.33 12.59 3.33 11.67V6.67C3.33 5.75 4.08 5 5 5Z"/>
                <path d="M6.67 13.33V31.67C6.67 33.51 8.16 35 10 35H30C31.84 35 33.33 33.51 33.33 31.67V13.33"/>
                <path d="M16.67 20H23.33"/>
            </svg>
            @break
        @case('usul-serah')
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 40 40" fill="none" stroke="#F1F5F9" stroke-width="3.33" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6.67 18.33V6.67C6.67 4.83 8.16 3.33 10 3.33H23.33C24.4 3.33 25.42 3.75 26.18 4.51L32.16 10.49C32.91 11.24 33.34 12.27 33.33 13.33V33.33C33.33 35.17 31.84 36.67 30 36.67H10C8.16 36.67 6.67 35.17 6.67 33.33V28.33C6.67 26.49 8.16 25 10 25H21.67"/>
                <path d="M23.33 3.33V11.67C23.33 12.59 24.08 13.33 25 13.33H33.33"/>
                <path d="M16.67 30L21.67 25L16.67 20"/>
            </svg>
            @break
        @case('usul-musnah')
        @case('arsip-musnah')
            <img src="{{ asset('assets/page1/37d7c.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('arsip-serah')
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 40 40" fill="none" stroke="#F1F5F9" stroke-width="3.33" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M36.67 20H26.67L23.33 25H16.67L13.33 20H3.33"/>
                <path d="M9.08 8.52L3.33 20V30C3.33 31.84 4.83 33.33 6.67 33.33H33.33C35.17 33.33 36.67 31.84 36.67 30V20L30.92 8.52C30.35 7.38 29.2 6.67 27.93 6.67H12.07C10.8 6.67 9.65 7.38 9.08 8.52Z"/>
            </svg>
            @break
        @case('input-arsip')
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 40 40" fill="none" stroke="#FFFFFF" stroke-width="3.33" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10 36.67C8.16 36.67 6.67 35.17 6.67 33.33V6.67C6.67 4.83 8.16 3.33 10 3.33H23.33C24.4 3.33 25.42 3.76 26.17 4.51L32.15 10.49C32.91 11.24 33.34 12.27 33.33 13.33V33.33C33.33 35.17 31.84 36.67 30 36.67H10Z"/>
                <path d="M23.33 3.33V11.67C23.33 12.59 24.08 13.33 25 13.33H33.33"/>
                <path d="M15 25H25"/>
                <path d="M20 30V20"/>
            </svg>
            @break
        @case('input-jra')
            <img src="{{ asset('assets/page1/a0715.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
        @case('input-klasifikasi')
            <img src="{{ asset('assets/page1/18344.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}">
            @break
    @endswitch
@endif
