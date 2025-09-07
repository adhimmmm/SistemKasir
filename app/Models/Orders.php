<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Orders extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_date',
        'total',
        'payment',
        'change',
    ];

    //relasi antar tabel orders dengan order_items (one to many)
    public function order_items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
