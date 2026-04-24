<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\VendorProfile;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_vendors' => VendorProfile::approved()->count(),
            'pending_vendors' => VendorProfile::pending()->count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total'),
            'recent_orders' => Order::with('user')->recent()->take(10)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
