@extends('layouts.app')
@section('title', 'Order #' . $order->order_number)
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Order #{{ $order->order_number }}</h2>
        <span class="badge bg-{{ ['delivered' => 'success', 'pending' => 'warning', 'cancelled' => 'danger'][$order->status] ?? 'info' }} fs-6">{{ ucfirst($order->status) }}</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white fw-bold">Order Items</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="table-light"><tr><th>Product</th><th>Vendor</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->vendor?->shop_name }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->subtotal, 2) }}</td>
                                    <td><span class="badge bg-{{ $item->status === 'delivered' ? 'success' : 'info' }}">{{ ucfirst($item->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 mb-3">
                <h6 class="fw-bold">Payment Summary</h6>
                <div class="d-flex justify-content-between"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                <div class="d-flex justify-content-between"><span>Tax</span><span>${{ number_format($order->tax, 2) }}</span></div>
                <hr>
                <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
                @if($order->payment)
                    <div class="mt-2 small text-muted">Payment: <span class="badge bg-{{ $order->payment->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($order->payment->status) }}</span></div>
                @endif
            </div>

            <div class="card p-4 mb-3">
                <h6 class="fw-bold">Shipping Address</h6>
                <div>{{ $order->shipping_name }}</div>
                <div>{{ $order->shipping_address }}</div>
                <div>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</div>
                <div>{{ $order->shipping_country }}</div>
            </div>

            @if($order->canBeCancelled())
                <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?')">
                    @csrf
                    <button class="btn btn-outline-danger w-100">Cancel Order</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
