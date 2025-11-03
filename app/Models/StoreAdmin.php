<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class StoreAdmin extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone_number',
        'verification_code',
        'is_phone_verified',
        'status',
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

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    /**
     * Get the stores owned by the admin.
     */
    public function stores()
    {
        return $this->hasMany(Store::class);
    }
    public function getRoleNames()

    {
        return $this->roles()->pluck('name') ?? collect();
    }
}
