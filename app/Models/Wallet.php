<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'balance'];

    protected function casts(): array
    {
        return ['balance' => 'decimal:2'];
    }

    /**
     * Credit the wallet atomically with transaction safety.
     */
    public function credit(float $amount, string $description, ?int $orderId = null): WalletTransaction
    {
        return DB::transaction(function () use ($amount, $description, $orderId) {
            $this->lockForUpdate();
            $this->increment('balance', $amount);
            $this->refresh();

            return $this->transactions()->create([
                'type' => 'credit',
                'amount' => $amount,
                'balance_after' => $this->balance,
                'description' => $description,
                'order_id' => $orderId,
                'reference' => 'TXN-' . strtoupper(uniqid()),
            ]);
        });
    }

    /**
     * Debit the wallet atomically. Throws if insufficient balance.
     */
    public function debit(float $amount, string $description, ?int $orderId = null): WalletTransaction
    {
        return DB::transaction(function () use ($amount, $description, $orderId) {
            $this->lockForUpdate();

            if ($this->balance < $amount) {
                throw new \RuntimeException('Insufficient wallet balance.');
            }

            $this->decrement('balance', $amount);
            $this->refresh();

            return $this->transactions()->create([
                'type' => 'debit',
                'amount' => $amount,
                'balance_after' => $this->balance,
                'description' => $description,
                'order_id' => $orderId,
                'reference' => 'TXN-' . strtoupper(uniqid()),
            ]);
        });
    }

    // ── Relationships ───────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class)->orderByDesc('created_at');
    }
}
