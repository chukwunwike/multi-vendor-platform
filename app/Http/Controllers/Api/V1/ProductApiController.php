<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->inStock()->with(['images', 'vendor.user', 'category']);

        if ($search = $request->get('search')) {
            $query->search($search);
        }

        if ($category = $request->get('category_id')) {
            $query->where('category_id', $category);
        }

        if ($vendor = $request->get('vendor_id')) {
            $query->where('vendor_id', $vendor);
        }

        if ($minPrice = $request->get('min_price')) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice = $request->get('max_price')) {
            $query->where('price', '<=', $maxPrice);
        }

        $sort = $request->get('sort', 'newest');
        match ($sort) {
                'price_asc' => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'name' => $query->orderBy('name'),
                default => $query->latest(),
            };

        return ProductResource::collection(
            $query->paginate($request->integer('per_page', 15))
        );
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with(['images', 'vendor.user', 'category', 'reviews.user'])
            ->firstOrFail();

        return new ProductResource($product);
    }

    public function featured()
    {
        $products = Product::active()
            ->featured()
            ->inStock()
            ->with(['images', 'vendor'])
            ->take(8)
            ->get();

        return ProductResource::collection($products);
    }
}
