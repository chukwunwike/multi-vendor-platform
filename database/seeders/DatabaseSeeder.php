<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\VendorProfile;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ──────────────────────────────────────
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@multivendor.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // ── Categories ──────────────────────────────────────
        $categories = [];
        foreach (['Electronics', 'Fashion', 'Home & Garden', 'Sports', 'Books', 'Toys'] as $name) {
            $categories[] = Category::create([
                'name' => $name,
                'description' => "Browse our {$name} collection",
                'is_active' => true,
            ]);
        }

        // ── Vendor 1: TechHub ───────────────────────────────
        $vendor1User = User::create([
            'name' => 'John Doe',
            'email' => 'vendor@multivendor.test',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'email_verified_at' => now(),
        ]);

        $vendor1 = VendorProfile::create([
            'user_id' => $vendor1User->id,
            'shop_name' => 'TechHub Store',
            'description' => 'Your one-stop shop for the latest tech gadgets and accessories.',
            'phone' => '+1-234-567-8901',
            'address' => '123 Tech Street',
            'city' => 'San Francisco',
            'state' => 'CA',
            'country' => 'USA',
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        Wallet::create(['user_id' => $vendor1User->id, 'balance' => 0]);

        $techProducts = [
            ['name' => 'Wireless Bluetooth Headphones', 'price' => 79.99, 'compare_price' => 99.99, 'stock' => 50],
            ['name' => 'Portable Power Bank 20000mAh', 'price' => 39.99, 'stock' => 100],
            ['name' => 'USB-C Hub 7-in-1', 'price' => 49.99, 'compare_price' => 69.99, 'stock' => 30],
            ['name' => 'Mechanical Gaming Keyboard', 'price' => 129.99, 'stock' => 25, 'is_featured' => true],
            ['name' => 'Smart Watch Fitness Tracker', 'price' => 199.99, 'compare_price' => 249.99, 'stock' => 40, 'is_featured' => true],
            ['name' => '4K Webcam with Microphone', 'price' => 89.99, 'stock' => 60],
        ];

        foreach ($techProducts as $p) {
            Product::create([
                'vendor_id' => $vendor1->id,
                'category_id' => $categories[0]->id, // Electronics
                'name' => $p['name'],
                'description' => "High-quality {$p['name']} with premium features. Perfect for everyday use.",
                'short_description' => "Premium {$p['name']}",
                'price' => $p['price'],
                'compare_price' => $p['compare_price'] ?? null,
                'stock' => $p['stock'],
                'status' => 'active',
                'is_featured' => $p['is_featured'] ?? false,
            ]);
        }

        // ── Vendor 2: FashionBoutique ───────────────────────
        $vendor2User = User::create([
            'name' => 'Jane Smith',
            'email' => 'vendor2@multivendor.test',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'email_verified_at' => now(),
        ]);

        $vendor2 = VendorProfile::create([
            'user_id' => $vendor2User->id,
            'shop_name' => 'Fashion Boutique',
            'description' => 'Trendy and affordable fashion for everyone.',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        Wallet::create(['user_id' => $vendor2User->id, 'balance' => 0]);

        $fashionProducts = [
            ['name' => 'Classic Denim Jacket', 'price' => 89.99, 'compare_price' => 119.99, 'stock' => 30, 'is_featured' => true],
            ['name' => 'Leather Crossbody Bag', 'price' => 59.99, 'stock' => 45],
            ['name' => 'Cotton Crew Neck T-Shirt Pack (3)', 'price' => 34.99, 'stock' => 100],
            ['name' => 'Running Sneakers', 'price' => 109.99, 'compare_price' => 139.99, 'stock' => 50, 'is_featured' => true],
        ];

        foreach ($fashionProducts as $p) {
            Product::create([
                'vendor_id' => $vendor2->id,
                'category_id' => $categories[1]->id, // Fashion
                'name' => $p['name'],
                'description' => "Stylish {$p['name']} made with premium materials.",
                'short_description' => "Trendy {$p['name']}",
                'price' => $p['price'],
                'compare_price' => $p['compare_price'] ?? null,
                'stock' => $p['stock'],
                'status' => 'active',
                'is_featured' => $p['is_featured'] ?? false,
            ]);
        }

        // ── Customer User ───────────────────────────────────
        User::create([
            'name' => 'Customer User',
            'email' => 'customer@multivendor.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        // ── Pending Vendor (for admin approval demo) ────────
        $pendingUser = User::create([
            'name' => 'Pending Vendor',
            'email' => 'pending@multivendor.test',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'email_verified_at' => now(),
        ]);

        VendorProfile::create([
            'user_id' => $pendingUser->id,
            'shop_name' => 'New Craft Store',
            'description' => 'Handmade crafts and artisan goods.',
            'city' => 'Austin',
            'state' => 'TX',
            'country' => 'USA',
            'status' => 'pending',
        ]);

        $this->command->info('Seeded: 1 admin, 2 approved vendors (10 products), 1 customer, 1 pending vendor');
    }
}
