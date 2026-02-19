<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::all();
        return view('materials.index', compact('materials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string',
            'stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
            'price_per_unit' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Material::create($validated);

        return redirect()->back()->with('success', 'Bahan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string',
            'stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
            'price_per_unit' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $material->update($validated);

        return redirect()->back()->with('success', 'Bahan berhasil diupdate');
    }

    public function destroy($id)
    {
        Material::destroy($id);
        return redirect()->back()->with('success', 'Bahan berhasil dihapus');
    }

    public function restock(Request $request, $id)
    {
        $material = Material::findOrFail($id);
        
        $request->validate([
            'quantity' => 'required|numeric|min:1'
        ]);

        $material->increment('stock', $request->quantity);

        return redirect()->back()->with('success', "Stok {$material->name} bertambah {$request->quantity} {$material->unit}");
    }

    public function useMaterial(Request $request, $id)
    {
        $material = Material::findOrFail($id);
        
        $request->validate([
            'quantity' => 'required|numeric|min:1|max:' . $material->stock
        ]);

        $material->decrement('stock', $request->quantity);

        return redirect()->back()->with('success', "Stok {$material->name} berkurang {$request->quantity} {$material->unit}");
    }

    public function lowStock()
    {
        $materials = Material::whereColumn('stock', '<=', 'min_stock')->get();
        return view('materials.low-stock', compact('materials'));
    }
}