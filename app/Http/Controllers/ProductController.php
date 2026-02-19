<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Tampilkan semua produk
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Tambah produk
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'variant' => 'nullable|string',
        ]);

        // Gunakan validated data (otomatis exclude _token)
        Product::create($validated);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }

    // Update produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'variant' => 'nullable|string',
        ]);
    
        $product->update($validated);
    
        return redirect()->back()->with('success', 'Produk berhasil diupdate');
    }

    // Hapus produk
    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->back()->with('success', 'Produk dihapus');
    }

    // Cek stok
    public function checkStock($id)
    {
        $product = Product::findOrFail($id);
        return response()->json([
            'stock' => $product->stock,
            'available' => $product->stock > 0
        ]);
    }

    // Di ProductController.php
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }
}