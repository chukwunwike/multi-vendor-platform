@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-2 sidebar py-3">
            <h6 class="px-3 text-muted text-uppercase small">Admin Panel</h6>
            <nav class="nav flex-column">
                <a class="nav-link active" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link" href="{{ route('admin.vendors.index') }}"><i class="bi bi-shop"></i> Vendors</a>
                <a class="nav-link" href="{{ route('admin.vendors.index', ['status' => 'pending']) }}"><i class="bi bi-clock"></i> Pending Vendors</a>
            </nav>
        </div>

        <div class="col-lg-10 p-4">
            <h3 class="fw-bold mb-4">Admin Dashboard</h3>
            <div class="row g-3 mb-4">
                <div class="col-md-2"><div class="stat-card"><div class="stat-label">Users</div><div class="stat-value">{{ $stats['total_users'] }}</div></div></div>
                <div class="col-md-2"><div class="stat-card"><div class="stat-label">Vendors</div><div class="stat-value">{{ $stats['total_vendors'] }}</div></div></div>
                <div class="col-md-2"><div class="stat-card"><div class="stat-label">Pending</div><div class="stat-value text-warning">{{ $stats['pending_vendors'] }}</div></div></div>
                <div class="col-md-2"><div class="stat-card"><div class="stat-label">Products</div><div class="stat-value">{{ $stats['total_products'] }}</div></div></div>
                <div class="col-md-2"><div class="stat-card"><div class="stat-label">Orders</div><div class="stat-value">{{ $stats['total_orders'] }}</div></div></div>
                <div class="col-md-2"><div class="stat-card"><div class="stat-label">Revenue</div><div class="stat-value text-success">${{ number_format($stats['total_revenue'], 2) }}</div></div></div>
            </div>

            <div class="card">
                <div class="card-header bg-white fw-bold">Recent Orders</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                            @foreach($stats['recent_orders'] as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td><span class="badge bg-{{ ['delivered' => 'success', 'pending' => 'warning', 'cancelled' => 'danger'][$order->status] ?? 'info' }}">{{ ucfirst($order->status) }}</span></td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
