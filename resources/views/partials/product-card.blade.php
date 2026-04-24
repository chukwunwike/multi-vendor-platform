<div class="col-lg-3 col-md-4 col-6">
    <div class="card product-card h-100">
        @php $primaryImage = $product->primaryImage(); @endphp
        <a href="{{ route('products.show', $product->slug) }}">
            @if($primaryImage)
                <img src="{{ asset('storage/' . $primaryImage->path) }}" class="card-img-top" alt="{{ $product->name }}">
            @else
                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 220px;">
                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                </div>
            @endif
        </a>
        <div class="card-body d-flex flex-column">
            <small class="text-muted">{{ $product->vendor?->shop_name }}</small>
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark">
                <h6 class="card-title mt-1 mb-2">{{ Str::limit($product->name, 45) }}</h6>
            </a>
            <div class="mt-auto">
                <div class="d-flex align-items-center gap-2">
                    <span class="price">${{ number_format($product->price, 2) }}</span>
                    @if($product->hasDiscount())
                        <span class="price-old">${{ number_format($product->compare_price, 2) }}</span>
                        <span class="badge bg-danger">-{{ $product->discountPercentage() }}%</span>
                    @endif
                </div>
                @if(!$product->isInStock())
                    <span class="badge bg-secondary mt-2">Out of Stock</span>
                @endif
            </div>
        </div>
    </div>
</div>
