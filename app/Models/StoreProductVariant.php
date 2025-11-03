<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_product_id',
        'product_variant_id',
        'variant_price',
        'variant_stock',
        'is_active'
    ];

    // Relationships
    public function storeProduct()
    {
        return $this->belongsTo(StoreProduct::class);
    }

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
