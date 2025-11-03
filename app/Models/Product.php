<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['name',  'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shoppingCart()
    {
        return $this->hasMany(ShoppingCart::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps(); // Syncs timestamps with the pivot table
    }
    public function stores()
    {
        return $this->belongsToMany(Store::class, 'store_product')
            ->withPivot([
                'description',
                'price',
                'quantity',
                'average_rating',
                'total_ratings'
            ]);
    }

    // Get store-specific variants for a particular store

    public function storeVariants(Store $store)

    {

        return $this->belongsToMany(ProductVariant::class, 'store_product_variants', 'product_id', 'product_variant_id')

            ->wherePivot('store_id', $store->id)

            ->withPivot(['variant_price', 'variant_quantity']);
    }
    // Register media collections
    public function registerMediaCollections(): void

    {

        $this->addMediaCollection('products')

            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif'])

            ->useDisk('public');
    }
}
