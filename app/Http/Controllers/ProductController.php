<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('products.index', [
            'categories' => $user->categories()->orderBy('name')->get(),
            'colors'     => $user->colors()->orderBy('name')->get(),
            'products'   => $user->products()->with(['categoryOption', 'colorOption'])->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $this->normalizePrice($request);

        $data = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $user->id)],
            'color_id'    => ['required', Rule::exists('colors', 'id')->where('user_id', $user->id)],
            'price'       => ['required', 'integer', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
        ]);

        $sudahAda = $user->products()
            ->where('category_id', $data['category_id'])
            ->where('color_id', $data['color_id'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->with('error', 'Produk dengan jenis dan warna itu sudah ada. Cukup ubah stoknya.');
        }

        $category = $user->categories()->findOrFail($data['category_id']);
        $color = $user->colors()->findOrFail($data['color_id']);

        $user->products()->create([
            'name' => $category->name.' - '.$color->name,
            'category' => $category->name,
            'color' => $color->name,
            'category_id' => $data['category_id'],
            'color_id' => $data['color_id'],
            'price' => $data['price'],
            'stock' => $data['stock'],
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->user_id === $request->user()->id, 403);
        $this->normalizePrice($request);

        $data = $request->validate([
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->update($data);

        return back()->with('success', 'Stok berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        abort_unless($product->user_id === $request->user()->id, 403);

        if ($product->transactions()->exists()) {
            return back()->with('error', 'Produk ini sudah punya catatan penjualan sehingga tidak bisa dihapus.');
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    private function normalizePrice(Request $request): void
    {
        $price = $request->input('price');

        if (is_string($price)) {
            $price = preg_replace('/[.\\s]/u', '', str_ireplace('Rp', '', $price));
            $request->merge(['price' => $price]);
        }
    }
}
