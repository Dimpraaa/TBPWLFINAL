<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;

// --- PUBLIC ROUTES ---
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa Password
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');


// --- PROTECTED ROUTES (HARUS LOGIN) ---
Route::middleware(['auth'])->group(function () {
    
    // Profile Management
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Customer Routes
    // Customer Routes
    Route::get('/menu', [ProductController::class, 'index'])->name('menu');
    Route::post('/set-order-type', [OrderController::class, 'setOrderType'])->name('order.type');

    // Cart & Checkout
    Route::post('/cart/add/{id}', [OrderController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [OrderController::class, 'showCart'])->name('cart.show');
    Route::get('/checkout', [OrderController::class, 'checkoutPage'])->name('checkout.page');
    Route::post('/checkout', [OrderController::class, 'checkoutProcess'])->name('checkout.process');
    
    // Payment Routes
    Route::get('/orders/{order}/payment', [OrderController::class, 'showPayment'])->name('orders.payment');
    Route::post('/orders/{order}/pay', [OrderController::class, 'confirmPayment'])->name('orders.pay');
    Route::post('/orders/{order}/items/{item}/rate', [ReviewController::class, 'store'])->name('reviews.store');

    Route::patch('/cart/update', [OrderController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove', [OrderController::class, 'removeCart'])->name('cart.remove');

    // History Orders
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/my-orders/{order}/receive', [OrderController::class, 'markAsReceived'])->name('orders.receive');

    // Barista Routes
    Route::middleware(['barista'])->prefix('barista')->name('barista.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\BaristaController::class, 'index'])->name('dashboard');
        Route::patch('/orders/{order}', [App\Http\Controllers\BaristaController::class, 'updateStatus'])->name('orders.update');
    });

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/products', [ProductController::class, 'adminIndex'])->name('products.index');
        
        // User Management
        Route::resource('users', AdminUserController::class);
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        
        // Reports
        Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    });
});