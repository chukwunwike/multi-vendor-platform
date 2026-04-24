<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VendorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'shop_name', 'slug', 'description', 'logo', 'banner',
        'phone', 'address', 'city', 'state', 'country',
        'status', 'rejection_reason', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (VendorProfile $vendor) {
            if (empty($vendor->slug)) {
                $vendor->slug = Str::slug($vendor->shop_name) . '-' . Str::random(5);
            }
        });
    }

    // ── Scopes ──────────────────────────────────────────────
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // ── Helpers ──────────────────────────────────────────────
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    // ── Relationships ───────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class , 'vendor_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class , 'vendor_id');
    }
}
