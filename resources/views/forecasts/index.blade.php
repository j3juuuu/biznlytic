@extends('layouts.sidebar')
@section('title','Prediksi permintaan · BizInytic')
@section('heading','Prediksi permintaan')
@section('subheading','Perkiraan sederhana berdasarkan penjualan 28 hari terakhir.')
@section('content')
<div class="biz-grid" style="grid-template-columns:minmax(0,1.7fr) minmax(260px,.9fr);align-items:stretch">
<section class="biz-card"><div style="display:flex;justify-content:space-between;align-items:center;gap:12px"><h2>{{ $product?->name ?? 'Belum ada produk' }}</h2><select class="biz-input" style="max-width:180px" onchange="if(this.value)window.location.href='{{ route('forecasts.index') }}?product='+this.value">@foreach($products as $option)<option value="{{ $option->id }}" @selected($product?->id===$option->id)>{{ $option->name }}</option>@endforeach</select></div>
@php $chartValues=array_pad($weekly->take(-4)->values()->all(),4,0); $chartMax=max(array_merge([1,$forecast],$chartValues)); $coords=[]; foreach($chartValues as $i=>$value){$coords[]=round(20+$i*140).','.round(180-($value/$chartMax*145));} $coords[]=round(180-($forecast/$chartMax*145)); @endphp
<svg class="biz-chart" viewBox="0 0 600 230" preserveAspectRatio="none" aria-label="Penjualan mingguan dan perkiraan"><path d="M0 50H600 M0 110H600 M0 170H600" stroke="#f0e8ec"/><polyline points="{{ implode(' ',array_slice($coords,0,4)) }}" fill="none" stroke="#d84e7b" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><polyline points="{{ implode(' ',array_slice($coords,3,2)) }}" fill="none" stroke="#d84e7b" stroke-width="3" stroke-dasharray="8 8"/><text x="10" y="220" fill="#918696" font-size="12">4 minggu terakhir</text><text x="500" y="220" fill="#918696" font-size="12">Perkiraan</text></svg>
<p style="color:var(--muted)">Perkiraan mingguan menggunakan rata-rata unit terjual dalam empat minggu terakhir.</p></section>
<div class="biz-grid" style="grid-template-columns:1fr"><section class="biz-card biz-kpi"><span>Prediksi permintaan / minggu</span><strong>{{ $forecast }} pcs</strong></section><section class="biz-card biz-kpi"><span>Stok saat ini</span><strong style="color:#98520d">{{ $product?->stock ?? 0 }} pcs</strong></section><section class="biz-card biz-kpi"><span>Saran tambahan stok</span><strong style="color:var(--pink)">{{ $restock }} pcs</strong></section></div></div>
<div class="biz-alert" style="margin-top:22px">Perkiraan ini menggunakan rata-rata penjualan empat minggu terakhir dan bukan model statistik musiman.</div>
@endsection
