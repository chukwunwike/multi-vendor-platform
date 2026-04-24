<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private
        CartService $cartService, private
        OrderService $orderService, private
        PaymentService $paymentService,
        )
    {
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $cart->load('items.product.images', 'items.product.vendor');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'payment_token' => 'nullable|string',
        ]);

        $cart = $this->cartService->getCart();
        $cart->load('items.product');

        try {
            $order = $this->orderService->createFromCart($cart, $validated);
            $payment = $this->paymentService->processPayment(
                $order,
                'stripe',
                $validated['payment_token'] ?? null
            );

            if ($payment->isCompleted()) {
                return redirect()
                    ->route('orders.show', $order->id)
                    ->with('success', 'Order placed successfully! Order #' . $order->order_number);
            }

            return redirect()
                ->route('orders.show', $order->id)
                ->with('error', 'Payment failed. Please try again.');
        }
        catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}
