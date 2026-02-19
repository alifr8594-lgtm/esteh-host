<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('pos.index', compact('products'));
    }

    public function store(Request $request)
    {
        // Log request untuk debugging
        Log::info('Order request:', $request->all());
        
        try {
            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'payment_method' => 'required|in:cash,qris'
            ], [
                'items.required' => 'Keranjang belanja kosong',
                'items.min' => 'Minimal 1 produk harus dipesan'
            ]);

            $totalPrice = 0;
            $orderItems = [];

            // Hitung total dan cek stok
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                if ($product->stock < $item['quantity']) {
                    return back()
                        ->with('error', "Stok {$product->name} tidak cukup! Stok: {$product->stock}, diminta: {$item['quantity']}")
                        ->with('cart', $request->items);
                }

                $subtotal = $product->price * $item['quantity'];
                $totalPrice += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal
                ];
            }

            // Buat order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method,
                'status' => 'completed'
            ]);

            // Simpan order items dan kurangi stok
            foreach ($orderItems as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
                
                // Kurangi stok
                Product::where('id', $item['product_id'])
                    ->decrement('stock', $item['quantity']);
            }

            Log::info('Order created successfully:', ['order_id' => $order->id]);

            return redirect()->route('reports.index')
                ->with('success', "Pesanan {$order->order_number} berhasil dibuat!");
                
        } catch (\Exception $e) {
            Log::error('Order failed: ' . $e->getMessage());
            return back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function search(Request $request)
    {
        $products = Product::where('name', 'like', '%' . $request->search . '%')
                          ->where('stock', '>', 0)
                          ->get();
        return response()->json($products);
    }
}