<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Process payment for an order (mock Stripe integration).
     *
     * In production, replace mock logic with actual Stripe API calls:
     *   \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
     *   $charge = \Stripe\Charge::create([...]);
     */
    public function processPayment(Order $order, string $paymentMethod = 'stripe', ?string $token = null): Payment
    {
        // Simulate Stripe charge
        $transactionId = 'ch_' . Str::random(24);
        $success = true; // In production, this comes from Stripe response

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => $paymentMethod,
            'transaction_id' => $transactionId,
            'amount' => $order->total,
            'currency' => 'USD',
            'status' => $success ? 'completed' : 'failed',
            'metadata' => [
                'stripe_token' => $token,
                'ip_address' => request()->ip(),
                'simulated' => true,
            ],
        ]);

        if ($success) {
            $order->update(['status' => 'confirmed']);
        }

        return $payment;
    }

    /**
     * Process refund for a payment.
     */
    public function processRefund(Payment $payment): Payment
    {
        // Simulate Stripe refund
        $payment->update([
            'status' => 'refunded',
            'metadata' => array_merge($payment->metadata ?? [], [
                'refund_id' => 're_' . Str::random(24),
                'refunded_at' => now()->toIso8601String(),
            ]),
        ]);

        $payment->order->update(['status' => 'refunded']);

        return $payment->fresh();
    }
}
