@php
    $user   = auth()->user();
    $bisnis = $user->business_name ?: $user->name;
    $peran  = $user->role === 'admin' ? 'Administrator' : 'Pemilik usaha';

    // Nama brand (sesuai Figma). Ubah di sini kalau mau diganti.
    $brandDepan    = 'Biz';
    $brandBelakang = 'lnytic';

    // Logo dan ikon dari Figma, ditulis langsung di sini (tidak perlu file terpisah)
    $logo = '<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24.8355 0H6.95395C3.11339 0 0 3.04586 0 6.80312V24.2969C0 28.0541 3.11339 31.1 6.95395 31.1H24.8355C28.6761 31.1 31.7895 28.0541 31.7895 24.2969V6.80312C31.7895 3.04586 28.6761 0 24.8355 0Z" fill="url(#bizGrad)"/><path opacity="0.7" d="M10.0584 17.9797H8.07152C7.45428 17.9797 6.95392 18.4692 6.95392 19.0731V23.4465C6.95392 24.0504 7.45428 24.5399 8.07152 24.5399H10.0584C10.6756 24.5399 11.176 24.0504 11.176 23.4465V19.0731C11.176 18.4692 10.6756 17.9797 10.0584 17.9797Z" fill="white"/><path opacity="0.85" d="M16.8882 14.0923H14.9014C14.2841 14.0923 13.7838 14.5818 13.7838 15.1856V23.4466C13.7838 24.0504 14.2841 24.5399 14.9014 24.5399H16.8882C17.5054 24.5399 18.0058 24.0504 18.0058 23.4466V15.1856C18.0058 14.5818 17.5054 14.0923 16.8882 14.0923Z" fill="white"/><path d="M23.718 9.96167H21.7311C21.1139 9.96167 20.6135 10.4512 20.6135 11.055V23.4464C20.6135 24.0503 21.1139 24.5398 21.7311 24.5398H23.718C24.3352 24.5398 24.8356 24.0503 24.8356 23.4464V11.055C24.8356 10.4512 24.3352 9.96167 23.718 9.96167Z" fill="white"/><path d="M22.7245 4.00903L23.4696 6.07427L25.5806 6.80317L23.4696 7.53208L22.7245 9.59731L21.9794 7.53208L19.8684 6.80317L21.9794 6.07427L22.7245 4.00903Z" fill="#FDE68A"/><defs><linearGradient id="bizGrad" x1="0" y1="0" x2="31.0925" y2="31.7818" gradientUnits="userSpaceOnUse"><stop stop-color="#EC4899"/><stop offset="1" stop-color="#F4C0D1"/></linearGradient></defs></svg>';

    $ikon = [
        'dashboard' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.5 3H4.5C3.67157 3 3 3.67157 3 4.5V10.5C3 11.3284 3.67157 12 4.5 12H8.5C9.32843 12 10 11.3284 10 10.5V4.5C10 3.67157 9.32843 3 8.5 3Z" stroke="#EC4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M19.5 3H15.5C14.6716 3 14 3.67157 14 4.5V6.5C14 7.32843 14.6716 8 15.5 8H19.5C20.3284 8 21 7.32843 21 6.5V4.5C21 3.67157 20.3284 3 19.5 3Z" stroke="#EC4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M19.5 12H15.5C14.6716 12 14 12.6716 14 13.5V19.5C14 20.3284 14.6716 21 15.5 21H19.5C20.3284 21 21 20.3284 21 19.5V13.5C21 12.6716 20.3284 12 19.5 12Z" stroke="#EC4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.5 16H4.5C3.67157 16 3 16.6716 3 17.5V19.5C3 20.3284 3.67157 21 4.5 21H8.5C9.32843 21 10 20.3284 10 19.5V17.5C10 16.6716 9.32843 16 8.5 16Z" stroke="#EC4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'produk' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 8L12 3L3 8V16L12 21L21 16V8Z" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 8L12 13L21 8" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 13V21" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'transaksi' => '<svg width="19" height="21" viewBox="0 0 19 21" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.4583 2.625L16.625 6.125L13.4583 9.625" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.625 6.125H6.33334" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.54167 18.375L2.375 14.875L5.54167 11.375" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.375 14.875H12.6667" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'rekomendasi' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.75 12L10 8.25L3.25 12V18L10 21.75L16.75 18V12Z" stroke="#D4537E" stroke-width="2.0025" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.25 12L10 15.75L16.75 12" stroke="#D4537E" stroke-width="2.0025" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 15.75V21.75" stroke="#D4537E" stroke-width="2.0025" stroke-linecap="round" stroke-linejoin="round"/><path d="M18 2.5L19.3 5.2L22.3 5.6L20.1 7.7L20.6 10.7L18 9.3L15.4 10.7L15.9 7.7L13.7 5.6L16.7 5.2L18 2.5Z" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'asisten' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 11.9999C21.0069 13.5541 20.6113 15.0836 19.8516 16.4394C19.0918 17.7953 17.9939 18.9313 16.6648 19.7368C15.3357 20.5424 13.8206 20.99 12.2671 21.0361C10.7135 21.0822 9.17457 20.7252 7.8 19.9999L3 20.9999L4.1 16.3999C3.44497 15.1994 3.07213 13.8655 3.00979 12.4993C2.94746 11.1332 3.19728 9.77079 3.74028 8.51564C4.28327 7.2605 5.10516 6.1456 6.14352 5.25563C7.18188 4.36566 8.4094 3.72403 9.73284 3.37946C11.0563 3.0349 12.4409 2.99646 13.7814 3.26708C15.1219 3.53769 16.3831 4.11024 17.4692 4.94123C18.5554 5.77223 19.4379 6.83981 20.0496 8.0629C20.6614 9.28599 20.9864 10.6324 21 11.9999Z" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 8L13.2 10.8L16 12L13.2 13.2L12 16L10.8 13.2L8 12L10.8 10.8L12 8Z" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'logs' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 6H20M8 12H20M8 18H20M4 6H4.01M4 12H4.01M4 18H4.01" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ];

    // Alamat menu: kalau route-nya belum dibuat, otomatis memakai '#'
    $alamatMenu = fn ($nama) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama) : '#';

    // [label, kunci ikon, alamat, pola route untuk menu aktif]
    $menu = [
        ['Dashboard',             'dashboard',   $alamatMenu('dashboard'),             'dashboard'],
        ['Data Produk',           'produk',      $alamatMenu('products.index'),        'products.*'],
        ['Data Transaksi',        'transaksi',   $alamatMenu('transactions.index'),   'transactions.*'],
        ['Rekomendasi Penjualan', 'rekomendasi', $alamatMenu('recommendations.index'), 'recommendations.*'],
        ['Asisten AI',            'asisten',     $alamatMenu('assistant.index'),       'assistant.*'],
    ];

    if ($user->role === 'owner') {
        $menu[] = ['Logs Aktivitas', 'logs', $alamatMenu('logs.index'), 'logs.*'];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
    <style>[x-cloak]{display:none !important;}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F1F4] text-[#2B2630]" style="font-family: 'Poppins', sans-serif;">
<div class="flex min-h-screen">

    {{-- ===== MENU SAMPING ===== --}}
    <aside class="hidden md:flex w-[260px] shrink-0 flex-col bg-white border-r border-[#ECE3E8] p-4 sticky top-0 h-screen">

        {{-- Logo dan nama brand --}}
        <div class="flex items-center gap-3 px-2 mb-8">
            <span class="w-8 h-8 shrink-0">{!! $logo !!}</span>
            <div class="leading-tight">
                <p class="font-bold text-2xl text-[#1F2937] leading-none">{{ $brandDepan }}<span class="text-[#D4537E]">{{ $brandBelakang }}</span></p>
                <p class="text-[11px] text-[#6B7280] mt-1">BUSINESS ANALYTICS UMKM</p>
            </div>
        </div>

        {{-- Daftar menu --}}
        <nav class="flex-1 space-y-1">
            @foreach ($menu as [$label, $kunci, $alamat, $pola])
                @php $aktif = request()->routeIs($pola); @endphp
                <a href="{{ $alamat }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[15px] {{ $aktif ? 'bg-[#FBEAF0] text-[#993556]' : 'text-[#6B6270] hover:bg-[#FDF6F9]' }}">
                    <span class="w-6 h-6 shrink-0 flex items-center justify-center">{!! $ikon[$kunci] !!}</span>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        {{-- Kartu profil dan tombol keluar --}}
        <div x-data="{ buka: false }" class="relative">
            <button type="button" @click="buka = !buka"
                    class="w-full flex items-center gap-3 bg-white rounded-[20px] px-4 py-3 shadow-[0_2px_5px_rgba(0,0,0,0.08)] text-left">
                <span class="w-12 h-12 rounded-full bg-[#FCE7F3] flex items-center justify-center shrink-0">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D4537E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-[#1F2937] truncate">{{ $user->name }}</span>
                    <span class="block text-xs text-[#6B7280]">{{ $peran }}</span>
                </span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/>
                </svg>
            </button>

            <form x-show="buka" x-cloak @click.outside="buka = false" method="POST" action="{{ route('logout') }}"
                  class="absolute bottom-full mb-2 w-full bg-white rounded-xl border border-[#ECE3E8] shadow p-1">
                @csrf
                <button class="w-full text-left px-3 py-2 text-sm font-medium text-[#993556] rounded-lg hover:bg-[#FBEAF0]">Keluar</button>
            </form>
        </div>
    </aside>

    {{-- ===== AREA KONTEN ===== --}}
    <div class="flex-1 min-w-0 px-6 md:px-10 py-10">

        {{-- Judul halaman (diisi oleh tiap halaman) --}}
        <header class="flex items-start justify-between gap-4 mb-7">
            <div>
                <h1 class="text-[26px] font-bold leading-tight">@yield('heading')</h1>
                <p class="text-sm text-[#8A8090] mt-0.5">@yield('subheading')</p>
            </div>
            <div class="flex items-center gap-4">
                @yield('action')
                <span class="hidden sm:inline text-sm">{{ $bisnis }}</span>
                <span class="w-9 h-9 rounded-full bg-[#F4C0D1] text-[#72243E] font-bold flex items-center justify-center">{{ strtoupper(mb_substr($bisnis, 0, 1)) }}</span>
            </div>
        </header>

        {{-- Isi halaman --}}
        <main>
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
