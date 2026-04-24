@extends('layouts.app')
@section('title', 'My Orders')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">My Orders</h2>
    @forelse($orders as $order)
        <div class="card mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <span class="badge bg-{{ ['delivered' => 'success', 'pending' => 'warning', 'cancelled' => 'danger', 'refunded' => 'secondary'][$order->status] ?? 'info' }} ms-2">{{ ucfirst($order->status) }}</span>
                </div>
                <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small>
            </div>
            <div class="card-body">
                @foreach($order->items->take(3) as $item)
                    <div class="d-flex align-items-center mb-2">
                        <span class="flex-grow-1">{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>${{ number_format($item->subtotal, 2) }}</span>
                    </div>
                @endforeach
                @if($order->items->count() > 3)
                    <small class="text-muted">+ {{ $order->items->count() - 3 }} more items</small>
                @endif
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <strong>Total: ${{ number_format($order->total, 2) }}</strong>
                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="bi bi-bag-x" style="font-size: 3rem; color: var(--text-muted);"></i>
            <h5 class="mt-3">No orders yet</h5>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Start Shopping</a>
        </div>
    @endforelse
    {{ $orders->links() }}
</div>
@endsection
