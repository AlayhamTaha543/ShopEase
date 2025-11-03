<?php

namespace App\Helpers;

use App\Models\StoreAdmin;
use App\Models\User;
use App\Models\Admin;
use App\Models\Driver;

class RoleModelHelper
{
    // Map roles to models
    protected $roleModelMap = [
        'user' => User::class,
        'admin' => Admin::class,
        'store-admin' => StoreAdmin::class,
        'driver' => Driver::class,
    ];

    /**
     * Get the model for the given role.
     *
     * @param string $role
     * @return string
     * @throws \Exception
     */
    public function getModelForRole(string $role)
    {
        if (!array_key_exists($role, $this->roleModelMap)) {
            throw new \Exception('Invalid role.');
        }
        return $this->roleModelMap[$role];
    }
}
