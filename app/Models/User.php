<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia, MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, InteractsWithMedia;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone_number',
        'date_of_birth',
        'verification_code',
        'email_verified_at',
        'status',
        'profile_image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'verification_code',

    ];
    protected $casts = [
        'email_verified_at' => 'datetime',


    ];

    protected $dates = [
        'email_verified_at',
        'mobile_verified_at',
        'last_login',
    ];

    // public function roles()
    // {
    //     return $this->belongsToMany(Role::class, 'user_roles');
    // }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function shoppingCarts()
    {
        return $this->hasMany(ShoppingCart::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Product::class, 'favorites')
            ->withTimestamps(); // Syncs timestamps with the pivot table
    }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile_images')->singleFile(); // Only one profile image at a time
    }
    // Ensure roles are always available

    public function getRoleNames()

    {

        return $this->roles()->pluck('name') ?? collect();
    }
}
