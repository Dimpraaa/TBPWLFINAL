<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category'
    ];

    // Relasi: Produk bisa ada di banyak detail pesanan
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
