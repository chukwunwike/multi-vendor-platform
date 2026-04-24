<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with('items.product.images', 'payment')
            ->recent()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrderAccess($order);

        $order->load([
            'items.product.images',
            'items.vendor.user',
            'payment',
            'user',
        ]);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        $this->authorizeOrderAccess($order);

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'This order cannot be cancelled.');
        }

        $order->update(['status' => 'cancelled']);

        // Restore product stock
        foreach ($order->items as $item) {
            if ($item->product->track_stock) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        return back()->with('success', 'Order cancelled successfully.');
    }

    private function authorizeOrderAccess(Order $order): void
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }
    }
}
