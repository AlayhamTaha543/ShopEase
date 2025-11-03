<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'total_price', 'status', 'store_id', 'payment_method'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function driver()
    {
        return $this->hasOne(Driver::class);
    }
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function isCancelable(): bool

    {

        $createdAt = $this->created_at;

        $now = now();

        $diffInMinutes = $now->diffInMinutes($createdAt);


        return $diffInMinutes <= 5;
    }
}
