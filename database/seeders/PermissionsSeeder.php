<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Admin (App Owners) Permissions
        Permission::create(['name' => 'manage roles and permissions', 'guard_name' => 'admin']);
        Permission::create(['name' => 'view all orders', 'guard_name' => 'admin']);
        Permission::create(['name' => 'manage system settings', 'guard_name' => 'admin']);
        Permission::create(['name' => 'manage notifications', 'guard_name' => 'admin']);
        Permission::create(['name' => 'manage promotions and discounts', 'guard_name' => 'admin']);

        // Store Owner Permissions
        Permission::create(['name' => 'manage categories', 'guard_name' => 'store_owner']);
        Permission::create(['name' => 'manage product variants', 'guard_name' => 'store_owner']);
        Permission::create(['name' => 'view customer reviews', 'guard_name' => 'store_owner']);
        Permission::create(['name' => 'manage stock levels', 'guard_name' => 'store_owner']);
        Permission::create(['name' => 'generate store-specific reports', 'guard_name' => 'store_owner']);

        // Delivery Man Permissions
        Permission::create(['name' => 'update delivery route', 'guard_name' => 'delivery_man']);
        Permission::create(['name' => 'view delivery history', 'guard_name' => 'delivery_man']);

        // User Permissions
        Permission::create(['name' => 'manage addresses', 'guard_name' => 'web']);
        Permission::create(['name' => 'track order status', 'guard_name' => 'web']);
        Permission::create(['name' => 'add to wishlist', 'guard_name' => 'web']);
        Permission::create(['name' => 'receive notifications', 'guard_name' => 'web']);

        // General Permissions for All Roles
        Permission::create(['name' => 'manage personal notifications', 'guard_name' => 'admin']);
        Permission::create(['name' => 'manage personal notifications', 'guard_name' => 'store_owner']);
        Permission::create(['name' => 'manage personal notifications', 'guard_name' => 'delivery_man']);
        Permission::create(['name' => 'manage personal notifications', 'guard_name' => 'web']);
        Permission::create(['name' => 'access activity logs', 'guard_name' => 'admin']);
        Permission::create(['name' => 'access activity logs', 'guard_name' => 'store_owner']);
    }
}
