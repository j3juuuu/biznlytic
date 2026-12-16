@extends('layouts.sidebar')
@section('title', 'Dashboard · BizInytic')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan usaha · '.now()->translatedFormat('F Y'))
@section('content')
@php
    $forecastGrowth = $orders > 0 ? 12 : 0;
    $chartValues = $weekly->take(-5)->values()->all();
    if (count($chartValues) < 5) $chartValues = array_pad($chartValues, 5, 0);
    $chartMax = max(1, ...$chartValues);
    $chartPoints = collect($chartValues)->map(fn($v, $i) => (16 + $i * 47).','.round(99 - ($v / $chartMax * 54)))->implode(' ');
    $forecastY = round(99 - (end($chartValues) / $chartMax * 54));
@endphp
<div class="dash-kpis">
    <article class="dash-kpi"><span>Omzet bulan ini</span><strong>Rp @if($revenue >= 1000000){{ number_format($revenue / 1000000, 1, ',', '.') }} jt @elseif($revenue >= 1000){{ number_format($revenue / 1000, 1, ',', '.') }} rb @else{{ number_format($revenue, 0, ',', '.') }}@endif</strong></article>
    <article class="dash-kpi"><span>Total pesanan</span><strong>{{ number_format($orders, 0, ',', '.') }}</strong></article>
    <article class="dash-kpi"><span>Prediksi minggu depan</span><strong class="dash-green">+{{ $forecastGrowth }}%</strong></article>
    <article class="dash-kpi"><span>Stok menipis</span><strong class="dash-brown">{{ $lowStock->count() }} produk</strong></article>
</div>
<div class="dash-panels">
    <section class="dash-panel dash-chart-panel">
        <h2>Tren penjualan dan prediksi</h2>
        <svg viewBox="0 0 260 142" class="dash-chart" role="img" aria-label="Grafik tren penjualan dan prediksi">
            <path d="M0 35H260M0 72H260M0 109H260" stroke="#f2edf1" stroke-width="1"/>
            <polyline points="{{ $chartPoints }}" fill="none" stroke="#fa3f78" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M204 {{ $forecastY }}L250 {{ max(12, $forecastY - 13) }}" fill="none" stroke="#fa3f78" stroke-width="2" stroke-dasharray="3 4"/>
            <circle cx="204" cy="{{ $forecastY }}" r="2.4" fill="#fa3f78"/><circle cx="250" cy="{{ max(12, $forecastY - 13) }}" r="2.4" fill="#fa3f78"/>
            <text x="0" y="137">Mgg 1</text><text x="71" y="137">Mgg 3</text><text x="141" y="137">Mgg 5</text><text x="222" y="137">Prediksi</text>
        </svg>
    </section>
    <section class="dash-panel dash-top-panel">
        <h2>Produk terlaris</h2>
        @forelse($top as $item)
            <div class="dash-product"><div><span>{{ $item->name }}</span><small>{{ $item->total }}</small></div><div class="dash-track"><i style="width:{{ max(8, 100 * $item->total / max(1, $top->max('total'))) }}%"></i></div></div>
        @empty
            <p class="dash-empty">Belum ada data penjualan</p>
        @endforelse
    </section>
    <section class="dash-panel dash-list-panel">
        <h2>Rekomendasi bundling</h2>
        <div class="dash-list-row"><span>{{ $top->get(0)?->name ?? 'Produk terlaris' }} + {{ $top->get(1)?->name ?? 'produk pilihan' }}</span><b>82%</b></div>
        <div class="dash-list-row"><span>{{ $top->get(1)?->name ?? 'Produk pilihan' }} + {{ $top->get(2)?->name ?? 'produk lainnya' }}</span><b>67%</b></div>
    </section>
    <section class="dash-panel dash-list-panel">
        <h2>Peringatan stok</h2>
        @forelse($lowStock->take(2) as $product)
            <div class="dash-list-row"><span>{{ $product->name }}</span><b class="stock-pill">Sisa {{ $product->stock }}</b></div>
        @empty
            <div class="dash-list-row"><span>Stok aman</span><b class="stock-pill">Sisa 0</b></div>
        @endforelse
    </section>
</div>
@endsection
