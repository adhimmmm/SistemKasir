<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ProductTypes;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_type_id',
        'name',
        'price',
        'stock',
        'image',
        'description',
    ];

    //relasi antar tabel products dengan product_types (many to one)
    public function ProductType()
    {
        return $this->belongsTo(ProductTypes::class);
    }

    //relasi antar tabel products dengan order_items (one to many)
    public function OrderItem()
    {
        return $this->hasMany(OrderItem::class);
    }
}
