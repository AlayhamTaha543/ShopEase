<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Store extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable =
    [
        'name',
        'store_admin_id',
        'description',
        'image'
    ];

    /**
     * Get the owner (admin) of the store.
     */
    public function admin()
    {
        return $this->belongsTo(StoreAdmin::class);
    }
    /*    public function owner()
    {
        return $this->belongsTo(Admin::class);
     }*/

    /**
     * Get the products that belong to the store.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'store_product')
            ->withPivot([
                'description',
                'price',
                'quantity',
                'average_rating',
                'total_ratings'
            ]);
    }
    public function scopeWithFullProductDetails($query)

    {

        return $query->with(['products' => function ($query) {

            $query->select('products.id', 'products.name', 'products.category_id')

                ->with('category'); // If you want to load category details

        }]);
    }

    /**
     * Get the orders that belong to the store.
     */
    public function orderItems()

    {

        return $this->hasMany(OrderItem::class);
    }
    public function productVariants()

    {

        return $this->belongsToMany(ProductVariant::class, 'store_product_variants')

            ->withPivot(['variant_price', 'variant_quantity'])

            ->withTimestamps();
    }


    // Get a specific product's variants in this store

    public function getProductVariants(Product $product)

    {

        return $this->productVariants()

            ->wherePivot('product_id', $product->id);
    }
    /**
     * Register the media collections for the store image.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('store_logos')
            ->singleFile(); // Store can have one image
    }
}
