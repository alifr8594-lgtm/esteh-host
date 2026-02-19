<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'stock',
        'min_stock',
        'price_per_unit',
        'description'
    ];

    // Relasi ke Product
    public function products()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    // Cek apakah stok rendah
    public function isLowStock()
    {
        return $this->stock <= $this->min_stock;
    }
}