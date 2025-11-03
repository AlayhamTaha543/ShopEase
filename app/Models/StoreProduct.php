<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class StoreProduct extends Pivot

{

    protected $table = 'store_product';

    public function store()

    {

        return $this->belongsTo(Store::class);
    }

    public function product()

    {

        return $this->belongsTo(Product::class);
    }
    public function variants()

    {

        return $this->belongsToMany(

            ProductVariant::class,

            'store_product_variants',

            'store_product_id',

            'product_variant_id'

        )

            ->withPivot(['variant_price', 'variant_quantity'])

            ->withTimestamps();
    }


    // Helper method to get variant details for a specific product

    public function getVariantDetails(ProductVariant $variant)

    {

        return $this->variants()

            ->where('product_variant_id', $variant->id)

            ->first()?->pivot;
    }

    public function registerMediaCollections(): void

    {

        $this->addMediaCollection('store_products');
    }
}
