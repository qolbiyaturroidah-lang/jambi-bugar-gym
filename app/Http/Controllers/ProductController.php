<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:minuman,makanan'],
            'harga' => ['required', 'integer', 'min:500', 'max:10000000'],
        ], [
            'nama.required'  => 'Nama menu wajib diisi.',
            'jenis.in'       => 'Jenis menu harus Minuman atau Makanan.',
            'harga.required' => 'Harga menu wajib diisi.',
            'harga.min'      => 'Harga minimal Rp 500.',
        ]);

        Product::create([
            'nama'      => trim($validated['nama']),
            'jenis'     => $validated['jenis'],
            'harga'     => (int) $validated['harga'],
            'is_active' => true,
        ]);

        return redirect()->route('payments.index', ['tab_menu' => 1])
            ->with('success', 'Menu "' . trim($validated['nama']) . '" berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:minuman,makanan'],
            'harga' => ['required', 'integer', 'min:500', 'max:10000000'],
        ]);

        $product->update([
            'nama'  => trim($validated['nama']),
            'jenis' => $validated['jenis'],
            'harga' => (int) $validated['harga'],
        ]);

        return redirect()->route('payments.index', ['tab_menu' => 1])
            ->with('success', 'Menu "' . $product->nama . '" berhasil diperbarui.');
    }

    public function toggle(Product $product)
    {
        $product->update([
            'is_active' => ! $product->is_active,
        ]);

        $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('payments.index', ['tab_menu' => 1])
            ->with('success', 'Menu "' . $product->nama . '" berhasil ' . $status . '.');
    }

    public function destroy(Product $product)
    {
        $nama = $product->nama;
        $product->delete();

        return redirect()->route('payments.index', ['tab_menu' => 1])
            ->with('success', 'Menu "' . $nama . '" berhasil dihapus.');
    }
}
