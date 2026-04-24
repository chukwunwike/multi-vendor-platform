<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()
            ->featured()
            ->inStock()
            ->with(['images', 'vendor', 'category'])
            ->take(8)
            ->get();

        $latestProducts = Product::active()
            ->inStock()
            ->with(['images', 'vendor', 'category'])
            ->latest()
            ->take(12)
            ->get();

        $categories = Category::active()
            ->parents()
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('featuredProducts', 'latestProducts', 'categories'));
    }

    public function productShow(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with(['images', 'vendor.user', 'category', 'reviews.user'])
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->inStock()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('images')
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function productIndex()
    {
        $query = Product::active()->inStock()->with(['images', 'vendor', 'category']);

        if ($search = request('search')) {
            $query->search($search);
        }

        if ($categorySlug = request('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
        }

        if ($sort = request('sort')) {
            match ($sort) {
                    'price_asc' => $query->orderBy('price', 'asc'),
                    'price_desc' => $query->orderBy('price', 'desc'),
                    'newest' => $query->latest(),
                    'name' => $query->orderBy('name'),
                    default => $query->latest(),
                };
        }
        else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->parents()->get();

        return view('products.index', compact('products', 'categories'));
    }
}
