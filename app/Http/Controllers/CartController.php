<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cartService)
    {
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $cart->load('items.product.images', 'items.product.vendor');

        return view('cart.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1|max:50',
        ]);

        $product = Product::active()->findOrFail($request->product_id);

        try {
            $this->cartService->addItem($product, $request->integer('quantity', 1));
            return redirect()->route('cart.index')->with('success', 'Product added to cart!');
        }
        catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, int $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:50',
        ]);

        $cart = $this->cartService->getCart();
        $item = $cart->items()->findOrFail($itemId);

        try {
            $this->cartService->updateQuantity($item, $request->integer('quantity'));
            return back()->with('success', 'Cart updated.');
        }
        catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $itemId)
    {
        $cart = $this->cartService->getCart();
        $item = $cart->items()->findOrFail($itemId);
        $this->cartService->removeItem($item);

        return back()->with('success', 'Item removed from cart.');
    }
}
