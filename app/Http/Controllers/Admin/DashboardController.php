<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreAdmin;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Business Overview Statistics
        $totalOrders = Order::count();
        $totalStores = Store::count();
        $totalProducts = Product::count();

        // User Statistics
        $totalUsers = User::count();
        $storeOwners = StoreAdmin::count();

        // Financial Statistics
        $totalRevenue = Order::sum('total_price');
        $monthlyRevenue = Order::whereMonth('created_at', now()->month)->sum('total_price');
        $totalStoreAdmins = StoreAdmin::count();
        return view('admin.dashboard', [
            'totalOrders' => $totalOrders,
            'totalStores' => $totalStores,
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,
            'storeOwners' => $storeOwners,
            'totalRevenue' => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
        ]);
    }
}
