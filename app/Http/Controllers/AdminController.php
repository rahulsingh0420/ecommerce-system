<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }
    }

    public function dashboard()
    {
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount');
        $totalUsers = User::count();
        $orders = Order::with('user', 'orderItems.product')->latest()->get();

        return view('admin.dashboard', compact('totalOrders', 'totalRevenue', 'totalUsers', 'orders'));
    }
}
