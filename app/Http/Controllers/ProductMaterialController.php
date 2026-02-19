<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Material;
use Illuminate\Http\Request;

class ProductMaterialController extends Controller
{
    // Tampilkan bahan untuk produk
    public function index(Product $product)
    {
        $materials = $product->materials()->withPivot('quantity')->get();
        return view('products.materials', compact('product', 'materials'));
    }

    // Tambah bahan ke produk
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|numeric|min:0'
        ]);

        $product->materials()->syncWithoutDetaching([
            $request->material_id => ['quantity' => $request->quantity]
        ]);

        return redirect()->back()->with('success', 'Bahan berhasil ditambahkan ke produk');
    }

    // Hapus bahan dari produk
    public function destroy(Product $product, Material $material)
    {
        $product->materials()->detach($material->id);
        return redirect()->back()->with('success', 'Bahan berhasil dihapus dari produk');
    }
}