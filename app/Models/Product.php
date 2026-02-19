<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'stock',
        'variant',
        'image'
    ];

    // Relasi ke OrderItem
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    // Relasi ke Material (Bahan)
    public function materials()
    {
        return $this->belongsToMany(Material::class)
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}