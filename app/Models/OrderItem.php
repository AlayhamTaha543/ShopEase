<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model

{

    use HasFactory;

    protected $fillable = ['order_id', 'product_id', 'variant_id', 'store_id', 'quantity', 'price'];

    public function order()

    {

        return $this->belongsTo(Order::class);
    }

    public function variant()

    {

        return $this->belongsTo(ProductVariant::class);
    }

    // Relationship to Product (via store_product)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relationship to Store
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    // Retrieve the pivot data (store_product details)
    public function storeProduct()
    {
        return $this->belongsTo(StoreProduct::class, 'product_id', 'product_id')

            ->where('store_id', $this->store_id);
    }
}
