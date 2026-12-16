@extends('layouts.sidebar')
@section('body-class', 'catalog-page')
@section('title', 'Data Produk')
@section('heading', 'Data produk')
@section('subheading', 'Kelola jenis, varian, dan daftar produk ')

@section('content')
@php
    // Warna titik untuk nama varian yang umum. Nama lain tampil abu-abu.
    $hex = [
        'dusty pink' => '#E8A7B8', 'mocca' => '#A47551', 'hitam' => '#2B2630', 'krem' => '#F3E5C8',
        'sage' => '#A9B79C', 'navy' => '#1F2A4D', 'putih' => '#FFFFFF', 'merah' => '#C0392B',
        'biru' => '#3B6FB6', 'hijau' => '#4C8A5B', 'abu-abu' => '#9CA3AF', 'coklat' => '#7B4B2A',
        'maroon' => '#7A1F3D', 'pink' => '#F4A6C0',
    ];
    $kartu = 'bg-white rounded-2xl border border-[#ECE3E8] p-6';
    $isian = 'rounded-xl border-[#E4D9DF] text-sm focus:border-[#D4537E] focus:ring-[#D4537E]';
    $tombol = 'bg-[#D4537E] text-white text-sm font-medium px-5 py-2.5 rounded-xl hover:bg-[#c04872]';
@endphp

{{-- Pesan --}}
@if (session('success'))
    <div class="mb-4 rounded-xl bg-[#EAF3DE] text-[#3B6D11] text-sm px-4 py-3">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 rounded-xl bg-[#FCEBEB] text-[#A32D2D] text-sm px-4 py-3">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="mb-4 rounded-xl bg-[#FCEBEB] text-[#A32D2D] text-sm px-4 py-3">{{ $errors->first() }}</div>
@endif

<div class="grid gap-5 lg:grid-cols-2">

    {{-- ===== KARTU JENIS PRODUK ===== --}}
    <div class="{{ $kartu }} catalog-option-card">
        <h2 class="font-semibold mb-4">Jenis produk</h2>

        <form method="POST" action="{{ route('categories.store') }}" class="mb-6">
            @csrf
            <label class="block text-[13px] font-medium mb-1.5">Nama jenis</label>
            <div class="flex gap-3">
                <input type="text" name="name" placeholder="Contoh: Segi empat" required class="flex-1 {{ $isian }}">
                <button class="{{ $tombol }}">+ Tambah</button>
            </div>
        </form>

        <p class="text-[13px] text-[#8A8090] pb-2 border-b border-[#ECE3E8]">Nama jenis</p>

        @forelse ($categories as $c)
            <div x-data="{ edit: false }" class="flex items-center justify-between gap-3 py-3 border-b border-[#F3ECF0] text-sm">
                <span x-show="!edit">{{ $c->name }}</span>

                <form x-show="edit" x-cloak method="POST" action="{{ route('categories.update', $c) }}" class="flex flex-1 gap-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $c->name }}" required class="flex-1 py-1.5 {{ $isian }}">
                    <button class="text-[#D4537E] font-medium">Simpan</button>
                </form>

                <div class="whitespace-nowrap text-[#D4537E]">
                    <button type="button" @click="edit = !edit" x-text="edit ? 'Batal' : 'Ubah'"></button>
                    <span> · </span>
                    <form method="POST" action="{{ route('categories.destroy', $c) }}" class="inline"
                          onsubmit="return confirm('Hapus jenis ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-[#8A8090]">Belum ada jenis. Tambahkan lewat kolom di atas.</p>
        @endforelse
    </div>

    {{-- ===== KARTU VARIAN PRODUK ===== --}}
    <div class="{{ $kartu }} catalog-option-card">
        <h2 class="font-semibold mb-4">VARIAN PRODUK</h2>

        <form method="POST" action="{{ route('colors.store') }}" class="mb-6">
            @csrf
            <label class="block text-[13px] font-medium mb-1.5">Varian produk</label>
            <div class="flex gap-3">
                <input type="text" name="name" placeholder="Contoh: Dusty pink" required class="flex-1 {{ $isian }}">
                <button class="{{ $tombol }}">+ Tambah</button>
            </div>
        </form>

        <p class="text-[13px] text-[#8A8090] pb-2 border-b border-[#ECE3E8]">Nama varian</p>

        @forelse ($colors as $w)
            <div x-data="{ edit: false }" class="flex items-center justify-between gap-3 py-3 border-b border-[#F3ECF0] text-sm">
                <span x-show="!edit" class="flex items-center gap-2.5">
                    <span class="inline-block w-[18px] h-[18px] rounded-full border border-[#E4D9DF]"
                          style="background: {{ $hex[strtolower($w->name)] ?? '#D1D5DB' }}"></span>
                    {{ $w->name }}
                </span>

                <form x-show="edit" x-cloak method="POST" action="{{ route('colors.update', $w) }}" class="flex flex-1 gap-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $w->name }}" required class="flex-1 py-1.5 {{ $isian }}">
                    <button class="text-[#D4537E] font-medium">Simpan</button>
                </form>

                <div class="whitespace-nowrap text-[#D4537E]">
                    <button type="button" @click="edit = !edit" x-text="edit ? 'Batal' : 'Ubah'"></button>
                    <span> · </span>
                    <form method="POST" action="{{ route('colors.destroy', $w) }}" class="inline"
                          onsubmit="return confirm('Hapus warna ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-[#8A8090]">Belum ada warna. Tambahkan lewat kolom di atas.</p>
        @endforelse
    </div>
</div>

{{-- ===== KARTU DAFTAR PRODUK ===== --}}
<div class="{{ $kartu }} mt-5 catalog-products-card">
    <h2 class="font-semibold mb-1">Daftar produk</h2>
    <p class="text-sm text-[#8A8090] mb-4">Satu produk adalah gabungan satu jenis dan satu varian. Produk inilah yang dipilih di menu Data Penjualan.</p>

    @if ($categories->isEmpty() || $colors->isEmpty())
        <div class="mb-4 rounded-xl bg-[#FDF6F9] border border-[#F3DCE5] px-4 py-3 text-sm text-[#8A5268]">
            Tambahkan minimal satu jenis produk dan satu varian di bagian atas sebelum membuat produk.
            @if ($categories->isEmpty()) <span class="font-medium">Jenis produk belum tersedia.</span> @endif
            @if ($colors->isEmpty()) <span class="font-medium">Varian produk belum tersedia.</span> @endif
        </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" class="grid gap-3 mb-6 md:grid-cols-[1fr_1fr_140px_160px_auto] md:items-end">
        @csrf
        <div>
            <label class="block text-[13px] font-medium mb-1.5">Jenis produk</label>
            <select name="category_id" required @disabled($categories->isEmpty()) class="w-full {{ $isian }}">
                <option value="">Pilih jenis</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[13px] font-medium mb-1.5">Nama Varian</label>
            <select name="color_id" required @disabled($colors->isEmpty()) class="w-full {{ $isian }}">
                <option value="">Pilih varian</option>
                @foreach ($colors as $w)
                    <option value="{{ $w->id }}" @selected(old('color_id') == $w->id)>{{ $w->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[13px] font-medium mb-1.5">Harga jual (Rp)</label>
            <input type="text" name="price" inputmode="numeric" value="{{ old('price') }}" placeholder="Contoh: 15000 atau 15.000" required class="w-full {{ $isian }}">
        </div>
        <div>
            <label class="block text-[13px] font-medium mb-1.5">Stok awal</label>
            <input type="number" name="stock" min="0" value="{{ old('stock', 0) }}" required class="w-full {{ $isian }}">
        </div>
        <button type="submit" @disabled($categories->isEmpty() || $colors->isEmpty()) class="{{ $tombol }} disabled:cursor-not-allowed disabled:opacity-50">+ Tambah produk</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[13px] text-[#8A8090] border-b border-[#ECE3E8]">
                    <th class="py-3 pr-4 font-normal">Produk</th>
                    <th class="py-3 pr-4 font-normal">Harga</th>
                    <th class="py-3 pr-4 font-normal">Stok</th>
                    <th class="py-3 font-normal">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    @php
                        $label = $p->stock <= 5  ? 'bg-[#FCEBEB] text-[#A32D2D]'
                              : ($p->stock <= 15 ? 'bg-[#FAEEDA] text-[#854F0B]'
                                                 : 'bg-[#EAF3DE] text-[#3B6D11]');
                    @endphp
                    <tr class="border-b border-[#F3ECF0]">
                        <td class="py-3 pr-4">
                            {{ $p->category }}, {{ $p->color }}
                            <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs {{ $label }}">{{ $p->stock }}</span>
                        </td>
                        <td class="py-3 pr-4">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td class="py-3 pr-4">
                            <form method="POST" action="{{ route('products.update', $p) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="price" inputmode="numeric" value="{{ $p->price }}" required class="w-32 py-1.5 {{ $isian }}" aria-label="Harga jual">
                                <input type="number" name="stock" min="0" value="{{ $p->stock }}" class="w-24 py-1.5 {{ $isian }}">
                                <button class="text-[#D4537E] font-medium">Simpan</button>
                            </form>
                        </td>
                        <td class="py-3 whitespace-nowrap">
                            <form method="POST" action="{{ route('products.destroy', $p) }}" class="inline"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[#D4537E] font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 text-center text-[#8A8090]">Belum ada produk. Isi jenis dan warna dulu, lalu buat produknya.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
