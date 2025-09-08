<?php

namespace App\Models;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    //relasi antar tabel order_items dengan products (many to one)
    public function products()
    {
        return $this->belongsTo(Product::class);
    }

    //relasi antar tabel order_items dengan orders (many to one)
    public function orders()
    {
        return $this->belongsTo(Order::class);
    }
}
