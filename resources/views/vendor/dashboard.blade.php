@extends('layouts.app')
@section('title', 'Vendor Dashboard')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-lg-2 sidebar py-3">
            <h6 class="px-3 text-muted text-uppercase small">Vendor Panel</h6>
            <nav class="nav flex-column">
                <a class="nav-link active" href="{{ route('vendor.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link" href="{{ route('vendor.products.index') }}"><i class="bi bi-box"></i> Products</a>
                <a class="nav-link" href="{{ route('vendor.orders.index') }}"><i class="bi bi-bag"></i> Orders</a>
                <a class="nav-link" href="{{ route('vendor.products.create') }}"><i class="bi bi-plus-circle"></i> Add Product</a>
            </nav>
        </div>

        {{-- Main Content --}}
        <div class="col-lg-10 p-4">
            <h3 class="fw-bold mb-4">Dashboard</h3>

            {{-- Stats --}}
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-label">Total Products</div>
                        <div class="stat-value">{{ $stats['total_products'] }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value">{{ $stats['total_orders'] }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-label">Revenue</div>
                        <div class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-label">Wallet Balance</div>
                        <div class="stat-value text-success">${{ number_format($walletSummary['balance'], 2) }}</div>
                    </div>
                </div>
            </div>

            {{-- Revenue Chart --}}
            <div class="card p-4 mb-4">
                <h5 class="fw-bold">Monthly Revenue</h5>
                <canvas id="revenueChart" height="100"></canvas>
            </div>

            {{-- Recent Orders --}}
            <div class="card">
                <div class="card-header bg-white fw-bold">Recent Orders</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Order</th><th>Customer</th><th>Product</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $item)
                                <tr>
                                    <td><a href="{{ route('vendor.orders.show', $item->id) }}">#{{ $item->order->order_number }}</a></td>
                                    <td>{{ $item->order->user->name }}</td>
                                    <td>{{ Str::limit($item->product_name, 30) }}</td>
                                    <td>${{ number_format($item->subtotal, 2) }}</td>
                                    <td><span class="badge bg-{{ $item->status === 'delivered' ? 'success' : ($item->status === 'pending' ? 'warning' : 'info') }}">{{ ucfirst($item->status) }}</span></td>
                                    <td>{{ $item->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Wallet Transactions --}}
            <div class="card mt-4">
                <div class="card-header bg-white fw-bold">Wallet Transactions</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Type</th><th>Amount</th><th>Balance After</th><th>Description</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @forelse($walletSummary['transactions'] as $txn)
                                <tr>
                                    <td><span class="badge bg-{{ $txn->type === 'credit' ? 'success' : 'danger' }}">{{ ucfirst($txn->type) }}</span></td>
                                    <td>${{ number_format($txn->amount, 2) }}</td>
                                    <td>${{ number_format($txn->balance_after, 2) }}</td>
                                    <td>{{ $txn->description }}</td>
                                    <td>{{ $txn->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No transactions yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: @json($monthlyRevenue->keys()),
            datasets: [{
                label: 'Revenue ($)',
                data: @json($monthlyRevenue->values()),
                backgroundColor: 'rgba(79, 70, 229, 0.6)',
                borderRadius: 8,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
</script>
@endpush
@endsection
