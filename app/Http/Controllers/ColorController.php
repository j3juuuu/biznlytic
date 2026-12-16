<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColorController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('colors', 'name')->where('user_id', $user->id)],
        ], ['name.unique' => 'Warna kerudung itu sudah ada.']);

        $user->colors()->create($data);
        return back()->with('success', 'Warna kerudung berhasil ditambahkan.');
    }

    public function update(Request $request, Color $option)
    {
        abort_unless($option->user_id === $request->user()->id, 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('colors', 'name')->where('user_id', $request->user()->id)->ignore($option->id)],
        ], ['name.unique' => 'Warna kerudung itu sudah ada.']);

        $option->update($data);
        return back()->with('success', 'Warna kerudung berhasil diperbarui.');
    }

    public function destroy(Request $request, Color $option)
    {
        abort_unless($option->user_id === $request->user()->id, 404);
        if ($option->products()->exists()) {
            return back()->with('error', 'Warna ini masih dipakai oleh produk. Hapus produknya terlebih dahulu.');
        }

        $option->delete();
        return back()->with('success', 'Warna kerudung berhasil dihapus.');
    }
}
