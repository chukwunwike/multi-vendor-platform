@extends('layouts.app')
@section('title', 'MultiVendor Marketplace — Shop from Multiple Vendors')
@section('meta_description', 'Discover unique products from verified vendors on our marketplace')

@section('content')
{{-- Hero Section --}}
<section class="bg-white py-5 border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-3">Shop from <span style="color: var(--primary)">Hundreds</span> of Verified Vendors</h1>
                <p class="lead text-muted mb-4">Discover unique products, competitive prices, and trusted sellers — all in one marketplace.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4 me-2">
                    <i class="bi bi-bag"></i> Shop Now
                </a>
                <a href="{{ route('vendor.register') }}" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="bi bi-shop-window"></i> Start Selling
                </a>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <div class="p-4 rounded-4" style="background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);">
                    <i class="bi bi-bag-check" style="font-size: 8rem; color: var(--primary); opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Categories --}}
@if($categories->count())
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">Shop by Category</h2>
        <div class="row g-3">
            @foreach($categories as $category)
            <div class="col-6 col-md-3">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                    <div class="card text-center p-4 h-100">
                        <i class="bi bi-grid fs-1 mb-2" style="color: var(--primary);"></i>
                        <h6 class="mb-1">{{ $category->name }}</h6>
                        <small class="text-muted">{{ $category->products_count }} products</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Featured Products --}}
@if($featuredProducts->count())
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Featured Products</h2>
            <a href="{{ route('products.index') }}" class="text-decoration-none">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Latest Products --}}
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">New Arrivals</h2>
        <div class="row g-4">
            @foreach($latestProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endsection
