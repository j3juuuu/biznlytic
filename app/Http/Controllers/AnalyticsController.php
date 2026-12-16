<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $sales = $user->transactions()->with('product')->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])->get();
        $weekly = $user->transactions()->where('sold_at', '>=', now()->subWeeks(6))->get()->groupBy(fn ($sale) => $sale->sold_at->format('o-W'))->map(fn ($items) => (int) $items->sum('quantity'))->values();
        $top = $user->transactions()->join('products', 'products.id', '=', 'transactions.product_id')->select('products.name', DB::raw('SUM(transactions.quantity) as total'))->groupBy('products.id', 'products.name')->orderByDesc('total')->limit(4)->get();

        return view('dashboard', ['revenue' => $sales->sum(fn ($sale) => $sale->quantity * ($sale->product?->price ?? 0)), 'orders' => $sales->sum('quantity'), 'weekly' => $weekly, 'top' => $top, 'lowStock' => $user->products()->where('stock', '<=', 5)->orderBy('stock')->limit(4)->get(), 'products' => $user->products()->count()]);
    }

    public function transactions(Request $request)
    {
        $user = $request->user();
        $products = $user->products()->orderBy('name')->get();
        $options = $user->productOptions()->get()->groupBy('type');

        return view('transactions.index', [
            'products' => $products,
            'categories' => $options->get('category', collect())->pluck('name')->merge($products->pluck('category'))->unique()->sort()->values(),
            'colors' => $options->get('color', collect())->pluck('name')->merge($products->pluck('color')->filter())->unique()->sort()->values(),
            'transactions' => $user->transactions()->with('product')->latest('sold_at')->latest()->limit(30)->get(),
        ]);
    }

    public function storeTransaction(Request $request)
    {
        $data = $request->validate(['product_id' => 'required|exists:products,id', 'quantity' => 'required|integer|min:1', 'marketplace' => 'required|string|max:80', 'sold_at' => 'required|date']);
        $product = $request->user()->products()->findOrFail($data['product_id']);
        $request->user()->transactions()->create($data);
        $product->decrement('stock', min((int) $data['quantity'], $product->stock));

        return back()->with('success', 'Penjualan berhasil disimpan.');
    }

    public function deleteTransaction(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        $transaction->product?->increment('stock', $transaction->quantity);
        $transaction->delete();
        return back()->with('success', 'Penjualan berhasil dihapus.');
    }

    public function recommendations(Request $request)
    {
        $user = $request->user();
        $period = $request->query('period', '30');
        abort_unless(in_array($period, ['7', '30', 'all'], true), 404);

        $salesQuery = $user->transactions();
        if ($period !== 'all') {
            $salesQuery->where('sold_at', '>=', now()->subDays((int) $period - 1)->startOfDay());
        }
        $sales = $salesQuery->select('product_id', DB::raw('SUM(quantity) as units'))
            ->groupBy('product_id')->pluck('units', 'product_id');
        $totalUnits = (int) $sales->sum();
        $products = $user->products()->orderBy('name')->get();
        $rows = $products->map(function ($product) use ($sales, $totalUnits) {
            $units = (int) $sales->get($product->id, 0);
            $status = $product->stock <= 10 && $units > 0 ? 'restock'
                : ($units === 0 || ($totalUnits > 0 && $units / $totalUnits < 0.1 && $product->stock > 10) ? 'promotion' : 'maintain');

            return (object) [
                'product' => $product,
                'units' => $units,
                'support' => $totalUnits ? $units / $totalUnits : 0,
                'status' => $status,
            ];
        })->sortByDesc('units')->values();
        $best = $rows->first(fn ($row) => $row->units > 0);
        $restock = $rows->where('status', 'restock');
        $promotion = $rows->where('status', 'promotion');
        $periodLabel = $period === 'all' ? 'semua waktu' : $period.' hari';
        $suggestions = collect();
        foreach ($restock as $row) {
            $suggestions->push(['product' => $row->product->name, 'text' => "terjual {$row->units} unit dengan stok tersisa {$row->product->stock}. Siapkan restok."]);
        }
        foreach ($promotion->where('units', '>', 0)->take(3) as $row) {
            $suggestions->push(['product' => $row->product->name, 'text' => "terjual {$row->units} unit dengan stok {$row->product->stock}. Pertimbangkan promosi atau paket."]);
        }

        return view('recommendations.index', compact('rows', 'period', 'periodLabel', 'totalUnits', 'best', 'restock', 'promotion', 'suggestions'));
    }

    public function forecast(Request $request)
    {
        $products = $request->user()->products()->withSum('transactions', 'quantity')->orderByDesc('transactions_sum_quantity')->get();
        $product = $request->user()->products()->find($request->query('product')) ?? $products->first();
        $recent = $product ? $request->user()->transactions()->where('product_id', $product->id)->where('sold_at', '>=', now()->subDays(28))->sum('quantity') : 0;
        $forecast = (int) ceil($recent / 4);
        $weekly = $product ? $request->user()->transactions()->where('product_id', $product->id)->where('sold_at', '>=', now()->subWeeks(4))->get()->groupBy(fn ($sale) => $sale->sold_at->format('o-W'))->map(fn ($items) => (int) $items->sum('quantity'))->values() : collect();
        return view('forecasts.index', ['product' => $product, 'forecast' => $forecast, 'restock' => max(0, $forecast - ($product?->stock ?? 0)), 'products' => $products, 'weekly' => $weekly]);
    }

    public function assistant(Request $request)
    {
        $messages = session('assistant_messages', []);
        if ($request->isMethod('post')) {
            $data = $request->validate(['message' => 'required|string|max:500']);
            $question = $data['message'];
            $query = mb_strtolower($question);
            $best = $request->user()->transactions()->with('product')->get()->groupBy('product_id')->map(fn ($items) => ['product' => $items->first()->product, 'qty' => $items->sum('quantity')])->sortByDesc('qty')->first();
            $low = $request->user()->products()->where('stock', '<=', 5)->orderBy('stock')->first();
            $answer = str_contains($query, 'stok') || str_contains($query, 'restok') ? ($low ? "{$low->name} tersisa {$low->stock} pcs. Periksa kebutuhan restok sebelum penjualan berikutnya." : 'Belum ada produk dengan stok menipis.') : (str_contains($query, 'paket') || str_contains($query, 'kombinasi') ? 'Catat lebih banyak transaksi agar rekomendasi kombinasi produk semakin akurat.' : ($best ? "{$best['product']->name} menjadi produk terlaris dengan {$best['qty']} pcs terjual pada data yang tercatat." : 'Mulai catat penjualan untuk mendapatkan insight bisnis yang relevan.'));
            $messages[] = ['question' => $question, 'answer' => $answer];
            session(['assistant_messages' => array_slice($messages, -8)]);
        }
        return view('assistant.index', ['messages' => $messages]);
    }
}
