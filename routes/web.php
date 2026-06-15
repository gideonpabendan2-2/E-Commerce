<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Middleware\AdminMiddleware;

// Shop routes (public)
Route::name('shop.')->prefix('/')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('landing');
    Route::get('/search', [ShopController::class, 'search'])->name('search');
    Route::get('/bantuan', [ShopController::class, 'bantuan'])->name('bantuan');
    Route::get('/tentang-kami', [ShopController::class, 'about'])->name('about');
    Route::get('/product/{product:slug}', [ShopController::class, 'show'])->name('product.show');
});

// Cart & Checkout routes
Route::name('cart.')->prefix('/cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'store'])->name('store');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/remove', [CartController::class, 'destroy'])->name('destroy');
    Route::get('/checkout', [CartController::class, 'checkoutView'])->name('checkout.view');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/success', [CartController::class, 'checkoutSuccess'])->name('success');
});

// Auth routes
Route::name('auth.')->prefix('/admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin routes (protected)
Route::name('admin.')->prefix('/admin')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::get('/api/notifications', [\App\Http\Controllers\Admin\OrderController::class, 'getNotifications'])->name('api.notifications');
    
    // Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    
    // Products
    Route::name('products.')->prefix('/products')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // Orders
    Route::name('orders.')->prefix('/orders')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('show');
        Route::put('/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'update'])->name('update');
        Route::delete('/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('destroy');
    });

    // Customers
    Route::name('customers.')->prefix('/customers')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('index');
        Route::delete('/{user}', [\App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('destroy');
    });

    // Settings
    Route::name('settings.')->prefix('/settings')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('update');
    });
});
