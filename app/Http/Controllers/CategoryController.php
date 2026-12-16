<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->where('user_id', $user->id)],
        ], ['name.unique' => 'Jenis kerudung itu sudah ada.']);

        $user->categories()->create($data);
        return back()->with('success', 'Jenis kerudung berhasil ditambahkan.');
    }

    public function update(Request $request, Category $option)
    {
        abort_unless($option->user_id === $request->user()->id, 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->where('user_id', $request->user()->id)->ignore($option->id)],
        ], ['name.unique' => 'Jenis kerudung itu sudah ada.']);

        $option->update($data);
        return back()->with('success', 'Jenis kerudung berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $option)
    {
        abort_unless($option->user_id === $request->user()->id, 404);
        if ($option->products()->exists()) {
            return back()->with('error', 'Jenis ini masih dipakai oleh produk. Hapus produknya terlebih dahulu.');
        }

        $option->delete();
        return back()->with('success', 'Jenis kerudung berhasil dihapus.');
    }
}
