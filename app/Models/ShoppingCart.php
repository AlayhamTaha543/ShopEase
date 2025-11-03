<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoppingCart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'store_id', 'variant_id', 'price', 'quantity'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    //->withPivot(['description', 'price', 'quantity'])
    // Relationship to Store
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    // Retrieve the pivot data (store_product details)
    public function storeProduct()
    {
        return $this->belongsToMany(Product::class, 'store_product')
            ->withPivot(['description', 'price', 'quantity']);
    }
}
