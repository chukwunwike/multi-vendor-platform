<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VendorProductController extends Controller
{
    public function index()
    {
        $vendor = auth()->user()->vendorProfile;
        $products = $vendor->products()
            ->with('images', 'category')
            ->latest()
            ->paginate(15);

        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('vendor.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0.01',
            'compare_price' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:draft,active',
            'is_featured' => 'boolean',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $vendor = auth()->user()->vendorProfile;

        $product = $vendor->products()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'price' => $validated['price'],
            'compare_price' => $validated['compare_price'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'stock' => $validated['stock'],
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products/' . $product->id, 'public');
                $product->images()->create([
                    'path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()
            ->route('vendor.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $this->authorizeVendorProduct($product);
        $categories = Category::active()->get();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeVendorProduct($product);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0.01',
            'compare_price' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:draft,active,inactive',
            'is_featured' => 'boolean',
            'new_images' => 'nullable|array|max:5',
            'new_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'exists:product_images,id',
        ]);

        $product->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'description' => $validated['description'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'price' => $validated['price'],
            'compare_price' => $validated['compare_price'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'stock' => $validated['stock'],
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        // Remove specified images
        if (!empty($validated['remove_images'])) {
            $images = ProductImage::whereIn('id', $validated['remove_images'])
                ->where('product_id', $product->id)
                ->get();
            foreach ($images as $img) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }

        // Add new images
        if ($request->hasFile('new_images')) {
            $maxSort = $product->images()->max('sort_order') ?? 0;
            foreach ($request->file('new_images') as $index => $image) {
                $path = $image->store('products/' . $product->id, 'public');
                $product->images()->create([
                    'path' => $path,
                    'sort_order' => $maxSort + $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('vendor.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $this->authorizeVendorProduct($product);
        $product->delete(); // Soft delete

        return redirect()
            ->route('vendor.products.index')
            ->with('success', 'Product deleted.');
    }

    private function authorizeVendorProduct(Product $product): void
    {
        if ($product->vendor_id !== auth()->user()->vendorProfile->id) {
            abort(403, 'You do not own this product.');
        }
    }
}
