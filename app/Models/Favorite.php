<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'store_product_id',
        'store_product_variant_id'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function storeProduct()
    {
        return $this->belongsTo(StoreProduct::class);
    }

    public function storeProductVariant()
    {
        return $this->belongsTo(StoreProductVariant::class);
    }

    // Accessor for full product details
    public function getFullDetailsAttribute()
    {
        return [
            'product' => $this->product,
            'store_product' => $this->storeProduct,
            'store_product_variant' => $this->storeProductVariant,
            'added_at' => $this->created_at
        ];
    }
}
