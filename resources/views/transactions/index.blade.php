@extends('layouts.sidebar')
@section('title', 'Data transaksi · BizInytic')
@section('heading', 'Data transaksi')
@section('subheading', 'Catat penjualan dengan memilih jenis dan varian dari daftar')
@section('content')
@if(session('success'))<div class="biz-alert transaction-alert">{{ session('success') }}</div>@endif
@if($errors->any())<div class="biz-alert transaction-alert">{{ $errors->first() }}</div>@endif

<div class="transaction-layout">
    <section class="biz-card transaction-card">
        <h2>Catat penjualan baru</h2>
        @if($products->isEmpty())
            <div class="biz-alert">Tambahkan produk terlebih dahulu sebelum mencatat penjualan.</div>
            <a class="biz-button transaction-submit" href="{{ route('products.index') }}">Buka data produk</a>
        @else
            <form method="POST" action="{{ route('transactions.store') }}" id="transaction-form">@csrf
                <label class="transaction-field">
                    <span class="biz-label">Tanggal</span>
                    <input class="biz-input" type="date" name="sold_at" value="{{ old('sold_at', now()->format('Y-m-d')) }}" required>
                </label>
                <label class="transaction-field">
                    <span class="biz-label">Jenis produk</span>
                    <select class="biz-input" id="transaction-category" required>
                        <option value="">Pilih jenis</option>
                        @foreach($categories as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>@endforeach
                    </select>
                </label>
                <label class="transaction-field">
                    <span class="biz-label">varian produk</span>
                    <select class="biz-input" id="transaction-color" required disabled><option value="">Pilih varian</option></select>
                </label>
                <label class="transaction-field transaction-product-field" id="transaction-product-field" hidden>
                    <span class="biz-label">pilih Produk</span>
                    <select class="biz-input" id="transaction-product" name="product_id" required disabled></select>
                </label>
                <input type="hidden" id="transaction-product-id" name="product_id" value="">
                <div class="transaction-row">
                    <label class="transaction-field">
                        <span class="biz-label">Jumlah</span>
                        <input class="biz-input" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required>
                    </label>
                    <label class="transaction-field">
                        <span class="biz-label">Marketplace</span>
                        <select class="biz-input" name="marketplace" required>
                            @foreach(['Shopee', 'Tokopedia', 'TikTok Shop', 'Instagram', 'Lainnya'] as $marketplace)
                                <option @selected(old('marketplace', 'Shopee') === $marketplace)>{{ $marketplace }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <button class="biz-button transaction-submit" type="submit">Simpan penjualan</button>
            </form>
        @endif
    </section>

    <section class="biz-card transaction-card transaction-history">
        <h2>Riwayat penjualan</h2>
        <div class="biz-table-wrap">
            <table class="biz-table transaction-table">
                <thead><tr><th>Tanggal</th><th>Jenis</th><th>Varian</th><th>Jumlah</th><th>Marketplace</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->sold_at->translatedFormat('d M') }}</td>
                            <td>{{ $transaction->product?->category ?? '—' }}</td>
                            <td>{{ $transaction->product?->color ?? '—' }}</td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>{{ $transaction->marketplace }}</td>
                            <td><form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="transaction-delete" type="submit">Hapus</button></form></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="transaction-empty">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const products = @json($products).map(product => ({ ...product, color: product.color || 'Tanpa warna' }));
    const category = document.getElementById('transaction-category');
    const color = document.getElementById('transaction-color');
    const productField = document.getElementById('transaction-product-field');
    const productSelect = document.getElementById('transaction-product');
    const productId = document.getElementById('transaction-product-id');
    if (!category || !color || !productId) return;

    function refreshColors() {
        const previous = color.value;
        const colors = [...new Set(products.filter(product => !category.value || product.category === category.value).map(product => product.color))];
        color.replaceChildren(new Option('Pilih warna', ''));
        colors.forEach(value => color.add(new Option(value, value)));
        color.disabled = colors.length === 0;
        color.value = colors.includes(previous) ? previous : (colors.length === 1 ? colors[0] : '');
        refreshProducts();
    }

    function refreshProducts() {
        const matches = products.filter(product => product.category === category.value && product.color === color.value);
        productId.value = matches.length === 1 ? matches[0].id : '';
        productField.hidden = matches.length < 2;
        productSelect.disabled = matches.length < 2;
        productSelect.required = matches.length > 1;
        productSelect.replaceChildren(...matches.map(product => new Option(`${product.name} · stok ${product.stock}`, product.id)));
        if (matches.length > 1) {
            productSelect.value = matches[0].id;
            productId.disabled = true;
            productSelect.disabled = false;
        } else {
            productId.disabled = false;
        }
    }

    category.addEventListener('change', refreshColors);
    color.addEventListener('change', refreshProducts);
    productSelect.addEventListener('change', () => { productId.value = productSelect.value; });
    refreshColors();
})();
</script>
@endsection
