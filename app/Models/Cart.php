<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'session_id'];

    // ── Helpers ──────────────────────────────────────────────
    public function totalAmount(): float
    {
        return $this->items->sum(fn($item) => $item->product->price * $item->quantity);
    }

    public function totalItems(): int
    {
        return $this->items->sum('quantity');
    }

    public function itemsByVendor(): \Illuminate\Support\Collection
    {
        return $this->items->groupBy(fn($item) => $item->product->vendor_id);
    }

    // ── Relationships ───────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}
