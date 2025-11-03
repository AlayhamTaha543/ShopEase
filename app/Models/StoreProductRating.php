<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreProductRating extends Model
{
    protected $table = 'store_product_ratings';

    protected $fillable = [
        'store_id',
        'product_id',
        'user_id',
        'order_id',
        'rating',
        'review'
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
