<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;

class ReportController extends Controller
{
    public function orders()
    {
        $orders = Order::latest()->paginate(10);
        return view('admin.reports.orders', compact('orders'));
    }

    public function sales()
    {
        $sales = Order::selectRaw('SUM(total_price) as total_sales')
            ->groupBy('created_at')
            ->latest()
            ->paginate(10);

        return view('admin.reports.sales', compact('sales'));
    }

    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.reports.users', compact('users'));
    }
}
