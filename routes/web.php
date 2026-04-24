<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\VendorRegistrationController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Vendor\VendorProductController;
use App\Http\Controllers\Vendor\VendorOrderController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminVendorController;
use Illuminate\Support\Facades\Route;

/* |-------------------------------------------------------------------------- | Public Routes |-------------------------------------------------------------------------- */
Route::get('/', [HomeController::class , 'index'])->name('home');
Route::get('/products', [HomeController::class , 'productIndex'])->name('products.index');
Route::get('/products/{slug}', [HomeController::class , 'productShow'])->name('products.show');

/* |-------------------------------------------------------------------------- | Cart Routes (Guest + Auth) |-------------------------------------------------------------------------- */
Route::get('/cart', [CartController::class , 'index'])->name('cart.index');
Route::post('/cart', [CartController::class , 'store'])->name('cart.store');
Route::put('/cart/{item}', [CartController::class , 'update'])->name('cart.update');
Route::delete('/cart/{item}', [CartController::class , 'destroy'])->name('cart.destroy');

/* |-------------------------------------------------------------------------- | Authenticated Customer Routes |-------------------------------------------------------------------------- */
Route::middleware('auth')->group(function () {
    // Checkout
    Route::get('/checkout', [CheckoutController::class , 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class , 'store'])->name('checkout.store');

    // Orders
    Route::get('/orders', [OrderController::class , 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class , 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class , 'cancel'])->name('orders.cancel');

    // Vendor Registration
    Route::get('/become-vendor', [VendorRegistrationController::class , 'create'])->name('vendor.register');
    Route::post('/become-vendor', [VendorRegistrationController::class , 'store'])->name('vendor.register.store');
});

/* |-------------------------------------------------------------------------- | Vendor Routes (Requires Auth + Vendor Role) |-------------------------------------------------------------------------- */
Route::prefix('vendor')->name('vendor.')->middleware(['auth', 'role:vendor'])->group(function () {
    Route::get('/pending', [VendorDashboardController::class , 'pending'])->name('pending');

    // Approved vendor routes
    Route::middleware('vendor.approved')->group(function () {
            Route::get('/dashboard', [VendorDashboardController::class , 'index'])->name('dashboard');

            // Product CRUD
            Route::resource('products', VendorProductController::class)->except(['show']);

            // Orders
            Route::get('/orders', [VendorOrderController::class , 'index'])->name('orders.index');
            Route::get('/orders/{orderItem}', [VendorOrderController::class , 'show'])->name('orders.show');
            Route::put('/orders/{orderItem}/status', [VendorOrderController::class , 'updateStatus'])->name('orders.updateStatus');
        }
        );    });

/* |-------------------------------------------------------------------------- | Admin Routes (Requires Auth + Admin Role) |-------------------------------------------------------------------------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class , 'index'])->name('dashboard');

    // Vendor Management
    Route::get('/vendors', [AdminVendorController::class , 'index'])->name('vendors.index');
    Route::get('/vendors/{vendor}', [AdminVendorController::class , 'show'])->name('vendors.show');
    Route::post('/vendors/{vendor}/approve', [AdminVendorController::class , 'approve'])->name('vendors.approve');
    Route::post('/vendors/{vendor}/reject', [AdminVendorController::class , 'reject'])->name('vendors.reject');
    Route::post('/vendors/{vendor}/suspend', [AdminVendorController::class , 'suspend'])->name('vendors.suspend');
});

/* |-------------------------------------------------------------------------- | Auth Routes (Laravel Breeze) |-------------------------------------------------------------------------- */
require __DIR__ . '/auth.php';
