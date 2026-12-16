@extends('layouts.sidebar')
@section('title','Rekomendasi penjualan · BizInytic')
@section('heading','Rekomendasi penjualan')
@section('subheading','Peringkat produk, sisa stok, dan saran tindakan')
@section('content')
<div class="recommendation-page">
    <nav class="recommendation-filters" aria-label="Filter periode penjualan">
        @foreach(['30' => '30 hari', '7' => '7 hari', 'all' => 'Semua'] as $value => $label)
            <a class="recommendation-filter {{ $period === $value ? 'active' : '' }}" href="{{ route('recommendations.index', ['period' => $value]) }}" aria-current="{{ $period === $value ? 'page' : 'false' }}">{{ $label }}</a>
        @endforeach
    </nav>

    <section class="recommendation-kpis">
        <article class="recommendation-kpi"><span>Perlu segera restok</span><strong class="restock-number">{{ $restock->count() }} produk</strong><small>Laku dengan stok menipis (≤ 10)</small></article>
        <article class="recommendation-kpi"><span>Perlu promosi</span><strong class="promotion-number">{{ $promotion->count() }} produk</strong><small>Stok banyak dengan penjualan rendah</small></article>
        <article class="recommendation-kpi"><span>Produk terlaris</span><strong class="best-product">{{ $best?->product->name ?? 'Belum ada penjualan' }}</strong><small>{{ $best ? number_format($best->units, 0, ',', '.').' unit terjual dalam '.$periodLabel : 'Data penjualan belum tersedia' }}</small></article>
    </section>

    <section class="recommendation-table-card">
        <div class="recommendation-table-wrap"><table class="recommendation-table">
            <thead><tr><th>#</th><th>Produk</th><th>Terjual</th><th>Porsi</th><th>Sisa stok</th><th>Saran</th></tr></thead>
            <tbody>
            @forelse($rows as $item)
                <tr>
                    <td class="row-number">{{ $loop->iteration }}</td>
                    <td class="recommendation-product">{{ $item->product->name }}</td>
                    <td>{{ number_format($item->units, 0, ',', '.') }}</td>
                    <td><div class="recommendation-share"><span class="recommendation-track"><i style="width:{{ $totalUnits ? max($item->units ? 2 : 0, $item->support * 100) : 0 }}%"></i></span><small>{{ number_format($item->support * 100, 0, ',', '.') }}%</small></div></td>
                    <td class="{{ $item->status === 'restock' ? 'stock-low' : '' }}">{{ number_format($item->product->stock, 0, ',', '.') }}</td>
                    <td><span class="recommendation-badge {{ $item->status }}">{{ ['restock' => 'Segera restok', 'promotion' => 'Perlu promosi', 'maintain' => 'Pertahankan'][$item->status] }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="recommendation-empty">Belum ada produk. Tambahkan produk terlebih dahulu agar rekomendasi dapat ditampilkan.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>

    <section class="recommendation-advice">
        <h2>Saran untuk minggu ini</h2>
        @if($suggestions->isNotEmpty())
            <ul>@foreach($suggestions as $suggestion)<li><strong>{{ $suggestion['product'] }}</strong> {{ $suggestion['text'] }}</li>@endforeach</ul>
        @elseif($best)
            <ul><li><strong>{{ $best->product->name }}</strong> menjadi produk terlaris dengan {{ number_format($best->units, 0, ',', '.') }} unit. Pertahankan ketersediaan stok.</li></ul>
        @else
            <p>Belum ada transaksi pada periode ini untuk menampilkan saran.</p>
        @endif
    </section>
</div>
@endsection
