<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
    ];

    // Admin manages store owners (users with store-owner role)
    public function storeOwners()
    {
        return $this->hasMany(StoreAdmin::class);  // Assuming StoreAdmin model is for store owners
    }

    // Admin manages users
    public function users()
    {
        return $this->hasMany(User::class);  // Assuming User model is the regular user model
    }

    // Admin can view all orders across the app
    public function orders()
    {
        return $this->hasMany(Order::class);  // Assuming Order model stores orders across the app
    }
}
