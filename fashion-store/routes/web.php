<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;


use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// AJAX Public Routes
Route::get('/products/filter', [ProductController::class, 'filter'])
    ->name('products.filter');

Route::get('/products/{product}/quick-view', [ProductController::class, 'quickView'])
    ->name('products.quick-view');

Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

// Authenticated routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add');

    Route::put('/cart/update/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    // AJAX Cart
    Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])
        ->name('cart.update.quantity');

    Route::post('/cart/save-for-later/{id}', [CartController::class, 'saveForLater'])
        ->name('cart.save');

    Route::post('/cart/move-to-cart/{id}', [CartController::class, 'moveToCart'])
        ->name('cart.move');

    Route::post('/apply-coupon', [CartController::class, 'applyCoupon'])
        ->name('cart.coupon');

    // Checkout & Orders
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout');

    Route::post('/checkout', [CheckoutController::class, 'process'])
        ->name('checkout.process');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::get('/order/invoice/{order}', [OrderController::class, 'invoice'])
        ->name('orders.invoice');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist');

    Route::post('/wishlist/add', [WishlistController::class, 'add'])
        ->name('wishlist.add');

    Route::delete('/wishlist/remove/{product}', [WishlistController::class, 'remove'])
        ->name('wishlist.remove');

    // Reviews
    Route::post('/products/{product}/review', [ReviewController::class, 'store'])
        ->name('reviews.store');

    // Brand Follow
    Route::post('/brands/{brand}/follow', [BrandController::class, 'follow'])
        ->name('brands.follow');

        // Admin CRUD Blade manual. Filament memakai prefix /admin.
        Route::middleware(['admin'])->prefix('manage')->name('admin.')->group(function () {
            Route::resource('products', AdminProductController::class)->except(['show']);
        });
});

require __DIR__.'/auth.php';
