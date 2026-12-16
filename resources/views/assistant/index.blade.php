@extends('layouts.sidebar')
@section('title','Asisten analitik · BizInytic')
@section('heading','Asisten analitik')
@section('subheading','Tanya tentang data usaha yang sudah kamu catat.')
@section('content')
<section class="biz-card biz-chat"><div>@forelse($messages as $message)<div class="biz-message user">{{ $message['question'] }}</div><div class="biz-message">{{ $message['answer'] }}</div>@empty<div class="biz-message">Hai! Tanyakan produk terlaris, stok yang perlu ditambah, atau cara membaca data penjualanmu.</div>@endforelse</div>
<form method="POST" action="{{ route('assistant.ask') }}" style="display:flex;gap:12px;margin-top:24px">@csrf<input class="biz-input" name="message" placeholder="Tanya tentang data usahamu…" required maxlength="500"><button class="biz-button" style="min-width:120px">Kirim</button></form>
@if($errors->any())<p style="color:var(--pink)">{{ $errors->first() }}</p>@endif</section>
@endsection
