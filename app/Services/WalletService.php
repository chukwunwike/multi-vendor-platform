<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Wallet;
use App\Models\OrderItem;

class WalletService
{
    /**
     * Credit vendor wallets for a delivered order.
     * Deducts platform commission before crediting.
     */
    public function creditVendorsForOrder(Order $order): void
    {
        $commissionRate = config('app.platform_commission_rate', 10) / 100;

        $order->load('items');

        $vendorTotals = $order->items
            ->groupBy('vendor_id')
            ->map(fn($items) => $items->sum('subtotal'));

        foreach ($vendorTotals as $vendorId => $total) {
            $commission = round($total * $commissionRate, 2);
            $vendorEarnings = $total - $commission;

            $wallet = Wallet::firstOrCreate(
            ['user_id' => \App\Models\VendorProfile::find($vendorId)->user_id],
            ['balance' => 0]
            );

            $wallet->credit(
                $vendorEarnings,
                "Earnings from Order #{$order->order_number} (Commission: \${$commission})",
                $order->id
            );
        }
    }

    /**
     * Get wallet summary for a vendor.
     */
    public function getVendorWalletSummary(int $userId): array
    {
        $wallet = Wallet::where('user_id', $userId)->first();

        if (!$wallet) {
            return [
                'balance' => 0,
                'total_earned' => 0,
                'total_withdrawn' => 0,
                'transactions' => collect(),
            ];
        }

        return [
            'balance' => $wallet->balance,
            'total_earned' => $wallet->transactions()->where('type', 'credit')->sum('amount'),
            'total_withdrawn' => $wallet->transactions()->where('type', 'debit')->sum('amount'),
            'transactions' => $wallet->transactions()->latest()->take(20)->get(),
        ];
    }
}
