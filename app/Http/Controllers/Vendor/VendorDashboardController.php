<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\OrderItem;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VendorDashboardController extends Controller
{
    public function index(WalletService $walletService)
    {
        $vendor = auth()->user()->vendorProfile;

        $stats = [
            'total_products' => $vendor->products()->count(),
            'active_products' => $vendor->products()->active()->count(),
            'total_orders' => OrderItem::where('vendor_id', $vendor->id)->distinct('order_id')->count('order_id'),
            'pending_orders' => OrderItem::where('vendor_id', $vendor->id)->where('status', 'pending')->count(),
            'total_revenue' => OrderItem::where('vendor_id', $vendor->id)
            ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
            ->sum('subtotal'),
        ];

        $walletSummary = $walletService->getVendorWalletSummary(auth()->id());

        $recentOrders = OrderItem::where('vendor_id', $vendor->id)
            ->with(['order.user', 'product'])
            ->latest()
            ->take(10)
            ->get();

        // Monthly revenue for chart (last 6 months)
        $monthlyRevenue = OrderItem::where('vendor_id', $vendor->id)
            ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(subtotal) as revenue")
            ->groupBy('month')
            ->orderBy('month')
            ->limit(6)
            ->pluck('revenue', 'month');

        return view('vendor.dashboard', compact('stats', 'walletSummary', 'recentOrders', 'monthlyRevenue'));
    }

    public function pending()
    {
        $profile = auth()->user()->vendorProfile;
        return view('vendor.pending', compact('profile'));
    }
}
