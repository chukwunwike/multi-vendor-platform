@extends('layouts.app')
@section('title', 'Shopping Cart')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3"></i> Shopping Cart</h2>

    @if($cart->items->count())
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cart->items as $item)
                            <div class="d-flex gap-3 {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                                @php $img = $item->product->primaryImage(); @endphp
                                <div style="width: 80px; height: 80px;" class="flex-shrink-0">
                                    @if($img)
                                        <img src="{{ asset('storage/' . $img->path) }}" class="rounded" style="width: 80px; height: 80px; object-fit: cover;" alt="">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none text-dark fw-semibold">{{ $item->product->name }}</a>
                                    <div class="small text-muted">{{ $item->product->vendor?->shop_name }}</div>
                                    <div class="price mt-1">${{ number_format($item->product->price, 2) }}</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center">
                                        @csrf @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="50" class="form-control form-control-sm text-center" style="width: 65px;" onchange="this.form.submit()">
                                    </form>
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                                <div class="text-end" style="min-width: 80px;">
                                    <strong>${{ number_format($item->subtotal(), 2) }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5 class="fw-bold">Order Summary</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Items ({{ $cart->totalItems() }})</span>
                        <span>${{ number_format($cart->totalAmount(), 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (5%)</span>
                        <span>${{ number_format($cart->totalAmount() * 0.05, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span>${{ number_format($cart->totalAmount() * 1.05, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 mt-3">
                        <i class="bi bi-credit-card"></i> Proceed to Checkout
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 4rem; color: var(--text-muted);"></i>
            <h4 class="mt-3">Your cart is empty</h4>
            <p class="text-muted">Browse our products and start shopping!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Browse Products</a>
        </div>
    @endif
</div>
@endsection
