<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily'); // daily, weekly, monthly
        $query = Order::where('status', 'completed');

        // Filter periode
        if ($period == 'daily') {
            $query->whereDate('created_at', today());
        } elseif ($period == 'weekly') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period == 'monthly') {
            $query->whereMonth('created_at', now()->month);
        }

        $orders = $query->with('items.product')->get();
        
        // Hitung total
        $totalSales = $orders->sum('total_price');
        $cashSales = $orders->where('payment_method', 'cash')->sum('total_price');
        $qrisSales = $orders->where('payment_method', 'qris')->sum('total_price');

        return view('reports.index', compact('orders', 'totalSales', 'cashSales', 'qrisSales', 'period'));
    }
}