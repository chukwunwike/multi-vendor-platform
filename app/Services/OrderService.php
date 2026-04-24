<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Cart;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create an order from the shopping cart.
     */
    public function createFromCart(Cart $cart, array $shippingData): Order
    {
        return DB::transaction(function () use ($cart, $shippingData) {
            $cart->load('items.product.vendor');

            if ($cart->items->isEmpty()) {
                throw new \RuntimeException('Cart is empty.');
            }

            // Validate stock availability
            foreach ($cart->items as $item) {
                $product = $item->product;
                if ($product->track_stock && $product->stock < $item->quantity) {
                    throw new \RuntimeException(
                        "Insufficient stock for \"{$product->name}\". Available: {$product->stock}"
                        );
                }
            }

            $subtotal = $cart->totalAmount();
            $tax = round($subtotal * 0.05, 2); // 5% tax
            $total = $subtotal + $tax;

            // Create order
            $order = Order::create([
                'user_id' => $cart->user_id,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'shipping_name' => $shippingData['name'],
                'shipping_email' => $shippingData['email'],
                'shipping_phone' => $shippingData['phone'] ?? null,
                'shipping_address' => $shippingData['address'],
                'shipping_city' => $shippingData['city'],
                'shipping_state' => $shippingData['state'],
                'shipping_zip' => $shippingData['zip'],
                'shipping_country' => $shippingData['country'],
                'notes' => $shippingData['notes'] ?? null,
            ]);

            // Create order items and decrement stock
            foreach ($cart->items as $item) {
                $product = $item->product;

                $order->items()->create([
                    'product_id' => $product->id,
                    'vendor_id' => $product->vendor_id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $product->price * $item->quantity,
                ]);

                // Decrement stock
                if ($product->track_stock) {
                    $product->decrement('stock', $item->quantity);
                }
            }

            // Clear cart
            $cart->items()->delete();

            return $order;
        });
    }

    /**
     * Update order status.
     */
    public function updateStatus(Order $order, string $status): Order
    {
        $validTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            'delivered' => ['refunded'],
        ];

        $current = $order->status;
        if (!isset($validTransitions[$current]) || !in_array($status, $validTransitions[$current])) {
            throw new \RuntimeException(
                "Cannot transition from '{$current}' to '{$status}'."
                );
        }

        $order->update(['status' => $status]);

        return $order->fresh();
    }
}
