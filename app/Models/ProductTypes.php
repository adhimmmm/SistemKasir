<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductTypes extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    //relasi antar tabel product_types dengan products (one to many)
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
