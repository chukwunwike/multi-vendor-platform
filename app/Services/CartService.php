<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    /**
     * Get or create the current user's cart.
     */
    public function getCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(
            ['user_id' => Auth::id()],
            ['session_id' => null]
            );
        }

        $sessionId = session()->getId();
        return Cart::firstOrCreate(
        ['session_id' => $sessionId],
        ['user_id' => null]
        );
    }

    /**
     * Add a product to the cart or increment quantity.
     */
    public function addItem(Product $product, int $quantity = 1): CartItem
    {
        $cart = $this->getCart();

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $newQty = $item->quantity + $quantity;
            if ($product->track_stock && $newQty > $product->stock) {
                throw new \RuntimeException("Only {$product->stock} items available in stock.");
            }
            $item->update(['quantity' => $newQty]);
            return $item->fresh();
        }

        if ($product->track_stock && $quantity > $product->stock) {
            throw new \RuntimeException("Only {$product->stock} items available in stock.");
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);
    }

    /**
     * Update item quantity.
     */
    public function updateQuantity(CartItem $item, int $quantity): CartItem
    {
        $product = $item->product;
        if ($product->track_stock && $quantity > $product->stock) {
            throw new \RuntimeException("Only {$product->stock} items available in stock.");
        }

        $item->update(['quantity' => $quantity]);
        return $item->fresh();
    }

    /**
     * Remove an item from the cart.
     */
    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    /**
     * Clear all items from the cart.
     */
    public function clearCart(): void
    {
        $this->getCart()->items()->delete();
    }

    /**
     * Merge guest cart into user cart on login.
     */
    public function mergeGuestCart(): void
    {
        if (!Auth::check())
            return;

        $sessionId = session()->getId();
        $guestCart = Cart::where('session_id', $sessionId)->first();
        if (!$guestCart)
            return;

        $userCart = Cart::firstOrCreate(
        ['user_id' => Auth::id()],
        ['session_id' => null]
        );

        foreach ($guestCart->items as $guestItem) {
            $existing = $userCart->items()
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($existing) {
                $existing->update([
                    'quantity' => $existing->quantity + $guestItem->quantity,
                ]);
            }
            else {
                $guestItem->update(['cart_id' => $userCart->id]);
            }
        }

        $guestCart->delete();
    }
}
