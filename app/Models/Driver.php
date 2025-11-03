<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'delivery_address_id',
        'tracking_number',
        'estimated_delivery',
        'delivered_at'
    ];

    // The order associated with the delivery
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // The location (address) associated with the delivery
    public function deliveryAddress()
    {
        return $this->belongsTo(Location::class, 'delivery_address_id');
    }
}
