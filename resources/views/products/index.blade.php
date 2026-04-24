@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Filters Sidebar --}}
        <div class="col-lg-3 mb-4">
            <div class="card p-3">
                <h6 class="fw-bold mb-3">Categories</h6>
                <ul class="list-unstyled">
                    <li class="mb-1">
                        <a href="{{ route('products.index') }}" class="text-decoration-none {{ !request('category') ? 'fw-bold text-primary' : 'text-dark' }}">All Categories</a>
                    </li>
                    @foreach($categories as $cat)
                        <li class="mb-1">
                            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="text-decoration-none {{ request('category') === $cat->slug ? 'fw-bold text-primary' : 'text-dark' }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <hr>
                <h6 class="fw-bold mb-3">Sort By</h6>
                <select class="form-select form-select-sm" onchange="window.location.href=this.value">
                    <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'newest'])) }}" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'name'])) }}" {{ request('sort') === 'name' ? 'selected' : '' }}>Name A-Z</option>
                </select>
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="col-lg-9">
            @if(request('search'))
                <p class="text-muted mb-3">Showing results for "<strong>{{ request('search') }}</strong>"</p>
            @endif

            @if($products->count())
                <div class="row g-4">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-search" style="font-size: 3rem; color: var(--text-muted);"></i>
                    <h5 class="mt-3">No products found</h5>
                    <p class="text-muted">Try different search terms or browse categories.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
