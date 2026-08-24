<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Middleware\CheckRole;

// 1. Landing Page (Publik)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// 2. Guest Routes (Hanya jika BELUM login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login.post');
});

// 3. Authenticated Routes (Semua User Login)
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Route Profile (Daftarkan Terpisah Agar Kedua Nama Aktif)
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [HomeController::class, 'profile'])->name('profile.edit');
    Route::post('/profile/update', [HomeController::class, 'updateProfile'])->name('profile.update');

    Route::get('/products', function () {
        return view('products');
    })->name('products.index');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// 4. Fitur Pembeli / User (Role: user)
Route::middleware(['auth', CheckRole::class . ':user'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::post('/pesanan-saya/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
});

// 5. Fitur Admin (Role: admin)
Route::middleware(['auth', CheckRole::class . ':admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [AdminProductController::class, 'index'])->name('dashboard');

    // CRUD Produk
    Route::resource('products', AdminProductController::class);

    // Kelola Pesanan
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/confirm', [AdminOrderController::class, 'confirm'])->name('orders.confirm');
    Route::patch('/orders/{id}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
    Route::put('/orders/{order}/ship', [AdminOrderController::class, 'ship'])->name('orders.ship');
});

// Fallback Alias Route 'dashboard' bawaan Breeze
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

Route::get('/orders', function () {
    $orders = [
        ['id' => 1, 'status' => 'Belum Dibayar', 'badge_class' => 'text-shopee', 'price' => 45000, 'qty' => 1, 'image' => 21],
        ['id' => 2, 'status' => 'Sedang Dikemas', 'badge_class' => 'text-shopee', 'price' => 90000, 'qty' => 1, 'image' => 22],
        ['id' => 3, 'status' => 'Selesai', 'badge_class' => 'text-success', 'price' => 135000, 'qty' => 2, 'image' => 23],
    ];

    return view('orders', compact('orders'));
})->name('orders.index');
