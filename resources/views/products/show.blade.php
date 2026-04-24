@extends('layouts.app')
@section('title', $product->meta_title ?? $product->name)
@section('meta_description', $product->meta_description ?? $product->short_description)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        {{-- Images --}}
        <div class="col-lg-6">
            <div class="card p-3">
                @php $images = $product->images; $primary = $product->primaryImage(); @endphp
                @if($primary)
                    <img id="mainImage" src="{{ asset('storage/' . $primary->path) }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height: 450px; object-fit: contain; width: 100%;">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-light rounded" style="height: 400px;">
                        <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                    </div>
                @endif
                @if($images->count() > 1)
                    <div class="d-flex gap-2 mt-3 overflow-auto">
                        @foreach($images as $img)
                            <img src="{{ asset('storage/' . $img->path) }}" class="rounded border" style="width: 70px; height: 70px; object-fit: cover; cursor: pointer;"
                                 onclick="document.getElementById('mainImage').src = this.src" alt="">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Product Info --}}
        <div class="col-lg-6">
            <small class="text-muted">Sold by <a href="#">{{ $product->vendor?->shop_name }}</a></small>
            <h1 class="h2 fw-bold mt-1">{{ $product->name }}</h1>

            {{-- Rating --}}
            @php $avgRating = $product->averageRating(); $reviewCount = $product->reviews->where('is_approved', true)->count(); @endphp
            <div class="d-flex align-items-center gap-2 my-2">
                @for($i = 1; $i <= 5; $i++)
                    <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }}" style="color: #f59e0b;"></i>
                @endfor
                <span class="text-muted">({{ $reviewCount }} reviews)</span>
            </div>

            {{-- Price --}}
            <div class="my-3">
                <span class="price" style="font-size: 2rem;">${{ number_format($product->price, 2) }}</span>
                @if($product->hasDiscount())
                    <span class="price-old ms-2" style="font-size: 1.2rem;">${{ number_format($product->compare_price, 2) }}</span>
                    <span class="badge bg-danger ms-2">Save {{ $product->discountPercentage() }}%</span>
                @endif
            </div>

            {{-- Stock --}}
            @if($product->isInStock())
                <span class="badge bg-success"><i class="bi bi-check-circle"></i> In Stock ({{ $product->stock }} available)</span>
            @else
                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Out of Stock</span>
            @endif

            {{-- Description --}}
            @if($product->short_description)
                <p class="mt-3 text-muted">{{ $product->short_description }}</p>
            @endif

            {{-- Add to Cart --}}
            @if($product->isInStock())
                <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="d-flex align-items-center gap-3">
                        <div class="input-group" style="max-width: 130px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="this.nextElementSibling.stepDown()">-</button>
                            <input type="number" name="quantity" class="form-control text-center" value="1" min="1" max="{{ $product->stock }}">
                            <button class="btn btn-outline-secondary" type="button" onclick="this.previousElementSibling.stepUp()">+</button>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </form>
            @endif

            {{-- SKU & Category --}}
            <div class="mt-4 small text-muted">
                @if($product->sku)<div><strong>SKU:</strong> {{ $product->sku }}</div>@endif
                @if($product->category)<div><strong>Category:</strong> {{ $product->category->name }}</div>@endif
            </div>
        </div>
    </div>

    {{-- Full Description --}}
    @if($product->description)
        <div class="card mt-5 p-4">
            <h4 class="fw-bold">Product Description</h4>
            <hr>
            <div>{!! nl2br(e($product->description)) !!}</div>
        </div>
    @endif

    {{-- Reviews --}}
    @if($reviewCount > 0)
        <div class="card mt-4 p-4">
            <h4 class="fw-bold">Customer Reviews</h4>
            <hr>
            @foreach($product->reviews->where('is_approved', true) as $review)
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $review->user->name }}</strong>
                            <div>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}" style="color: #f59e0b; font-size: 0.8rem;"></i>
                                @endfor
                            </div>
                        </div>
                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                    @if($review->comment)
                        <p class="mt-2 mb-0">{{ $review->comment }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Related Products --}}
    @if($relatedProducts->count())
        <div class="mt-5">
            <h4 class="fw-bold mb-4">Related Products</h4>
            <div class="row g-4">
                @foreach($relatedProducts as $relProduct)
                    @include('partials.product-card', ['product' => $relProduct])
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
