<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProductMaterialController;

// Halaman Utama - POS/Kasir
Route::get('/', [OrderController::class, 'create'])->name('pos');

// Produk (CRUD)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/products/{id}/stock', [ProductController::class, 'checkStock'])->name('products.stock');

// Orders
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/search', [OrderController::class, 'search'])->name('orders.search');

// Laporan
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// Materials (Bahan)
Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
Route::put('/materials/{id}', [MaterialController::class, 'update'])->name('materials.update');
Route::delete('/materials/{id}', [MaterialController::class, 'destroy'])->name('materials.destroy');
Route::post('/materials/{id}/restock', [MaterialController::class, 'restock'])->name('materials.restock');
Route::post('/materials/{id}/use', [MaterialController::class, 'useMaterial'])->name('materials.use');
Route::get('/materials/low-stock', [MaterialController::class, 'lowStock'])->name('materials.low-stock');

// Product Materials (Relasi Produk dengan Bahan)
Route::get('/products/{product}/materials', [ProductMaterialController::class, 'index'])->name('products.materials');
Route::post('/products/{product}/materials', [ProductMaterialController::class, 'store'])->name('products.materials.store');
Route::delete('/products/{product}/materials/{material}', [ProductMaterialController::class, 'destroy'])->name('products.materials.destroy');
