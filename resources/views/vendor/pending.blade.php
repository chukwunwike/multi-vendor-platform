@extends('layouts.app')
@section('title', 'Vendor Application Pending')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <i class="bi bi-hourglass-split" style="font-size: 4rem; color: var(--warning);"></i>
            <h3 class="mt-3 fw-bold">Application Under Review</h3>
            @if($profile)
                <p class="text-muted">Your vendor application for <strong>"{{ $profile->shop_name }}"</strong> is currently <span class="badge bg-{{ $profile->status === 'pending' ? 'warning' : 'danger' }}">{{ ucfirst($profile->status) }}</span>.</p>
                @if($profile->status === 'rejected' && $profile->rejection_reason)
                    <div class="alert alert-danger text-start">
                        <strong>Rejection Reason:</strong> {{ $profile->rejection_reason }}
                    </div>
                @endif
            @else
                <p class="text-muted">You haven't submitted a vendor application yet.</p>
                <a href="{{ route('vendor.register') }}" class="btn btn-primary">Apply Now</a>
            @endif
        </div>
    </div>
</div>
@endsection
