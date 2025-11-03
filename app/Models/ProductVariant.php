<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'variant_name', 'variant_value', 'price'];

    // Define the relationship with the Product model
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function stores()

    {

        return $this->belongsToMany(Store::class, 'store_product_variants')

            ->withPivot(['variant_price', 'variant_quantity'])

            ->withTimestamps();
    }
    public function storeVariantDetails(Store $store)
    {
        return $this->stores()
            ->where('stores.id', $store->id)
            ->first()?->pivot;
    }

    public function getStorePrice(Store $store)
    {
        $details = $this->storeVariantDetails($store);
        return $details ? $details->variant_price : null;
    }
}
