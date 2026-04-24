<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class VendorOrderController extends Controller
{
    public function index()
    {
        $vendor = auth()->user()->vendorProfile;

        $orders = OrderItem::where('vendor_id', $vendor->id)
            ->with(['order.user', 'product'])
            ->latest()
            ->paginate(15);

        return view('vendor.orders.index', compact('orders'));
    }

    public function show(OrderItem $orderItem)
    {
        $this->authorizeVendorOrder($orderItem);

        $orderItem->load(['order.user', 'order.payment', 'product.images']);

        return view('vendor.orders.show', compact('orderItem'));
    }

    public function updateStatus(Request $request, OrderItem $orderItem)
    {
        $this->authorizeVendorOrder($orderItem);

        $request->validate([
            'status' => 'required|in:processing,shipped,delivered',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $orderItem->update([
            'status' => $request->status,
            'tracking_number' => $request->tracking_number,
        ]);

        // If all items in the order are delivered, mark order as delivered
        $order = $orderItem->order;
        $allDelivered = $order->items()->where('status', '!=', 'delivered')->doesntExist();
        if ($allDelivered) {
            $order->update(['status' => 'delivered']);

            // Credit vendor wallets
            app(\App\Services\WalletService::class)->creditVendorsForOrder($order);
        }

        return back()->with('success', 'Order item status updated.');
    }

    private function authorizeVendorOrder(OrderItem $orderItem): void
    {
        if ($orderItem->vendor_id !== auth()->user()->vendorProfile->id) {
            abort(403);
        }
    }
}
