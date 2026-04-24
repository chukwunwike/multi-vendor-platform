@extends('layouts.app')
@section('title', 'Manage Vendors')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-2 sidebar py-3">
            <h6 class="px-3 text-muted text-uppercase small">Admin Panel</h6>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link active" href="{{ route('admin.vendors.index') }}"><i class="bi bi-shop"></i> Vendors</a>
            </nav>
        </div>

        <div class="col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Vendors</h3>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary {{ !request('status') ? 'active' : '' }}">All</a>
                    <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}" class="btn btn-outline-warning {{ request('status') === 'pending' ? 'active' : '' }}">Pending</a>
                    <a href="{{ route('admin.vendors.index', ['status' => 'approved']) }}" class="btn btn-outline-success {{ request('status') === 'approved' ? 'active' : '' }}">Approved</a>
                    <a href="{{ route('admin.vendors.index', ['status' => 'rejected']) }}" class="btn btn-outline-danger {{ request('status') === 'rejected' ? 'active' : '' }}">Rejected</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Shop Name</th><th>Owner</th><th>Email</th><th>Status</th><th>Applied</th><th>Actions</th></tr></thead>
                        <tbody>
                            @forelse($vendors as $vendor)
                                <tr>
                                    <td class="fw-semibold">{{ $vendor->shop_name }}</td>
                                    <td>{{ $vendor->user->name }}</td>
                                    <td>{{ $vendor->user->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ ['approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger', 'suspended' => 'secondary'][$vendor->status] }}">
                                            {{ ucfirst($vendor->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $vendor->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @if($vendor->status === 'pending')
                                            <form action="{{ route('admin.vendors.approve', $vendor) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-success btn-sm">Approve</button>
                                            </form>
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $vendor->id }}">Reject</button>
                                            {{-- Reject Modal --}}
                                            <div class="modal fade" id="rejectModal{{ $vendor->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('admin.vendors.reject', $vendor) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header"><h5 class="modal-title">Reject {{ $vendor->shop_name }}</h5></div>
                                                            <div class="modal-body">
                                                                <label class="form-label">Reason for rejection</label>
                                                                <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-danger">Reject</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($vendor->status === 'approved')
                                            <form action="{{ route('admin.vendors.suspend', $vendor) }}" method="POST" class="d-inline" onsubmit="return confirm('Suspend this vendor?')">
                                                @csrf
                                                <button class="btn btn-outline-danger btn-sm">Suspend</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No vendors found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $vendors->links() }}
        </div>
    </div>
</div>
@endsection
