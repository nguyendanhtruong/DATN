<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Models\Product;
use App\Models\Order;

// =============================
// TRANG KHÁCH (PUBLIC)
// =============================

Route::get('/', [SiteController::class, 'home'])->name('home');

Route::get('/san-pham', [ProductController::class, 'index'])->name('products.index');
Route::get('/san-pham/{product}', [ProductController::class, 'show'])->name('products.show');

// =============================
// GIỎ HÀNG & THANH TOÁN (CẦN ĐĂNG NHẬP)
// =============================
Route::middleware('auth')->group(function () {
    Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/gio-hang/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/gio-hang/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/gio-hang/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/thanh-toan', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/thanh-toan', [OrderController::class, 'processCheckout'])->name('checkout.process');

    Route::get('/don-hang', [OrderController::class, 'orders'])->name('orders.index');
    Route::get('/don-hang/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// =============================
// ADMIN PANEL (CHỈ ADMIN MỚI VÀO ĐƯỢC)
// =============================
Route::middleware(['auth', \App\Http\Middleware\Admin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard với thống kê đầy đủ
        Route::get('/', function () {
            $totalProducts = Product::count();
            $totalOrders = Order::count();
            $pendingOrders = Order::where('status', 'pending')->count();
            $todayRevenue = Order::whereDate('created_at', today())->sum('total_amount');

            return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'pendingOrders', 'todayRevenue'));
        })->name('dashboard');

        // Quản lý sản phẩm
        Route::resource('products', App\Http\Controllers\Admin\ProductAdminController::class);

        // Quản lý danh mục
        Route::resource('categories', App\Http\Controllers\Admin\CategoryAdminController::class);

        // Quản lý thương hiệu
        Route::resource('brands', App\Http\Controllers\Admin\BrandAdminController::class);

        // Quản lý đơn hàng (chỉ index, show, update trạng thái)
        Route::resource('orders', App\Http\Controllers\Admin\OrderAdminController::class)->only([
            'index', 'show', 'update'
        ]);
    });

// =============================
// PROFILE & AUTH
// =============================

// Profile tạm thời (link cứng /profile)
Route::get('/profile', function () {
    return view('profile');
})->middleware(['auth'])->name('profile');

// Auth routes từ Breeze
require __DIR__.'/auth.php';

// Redirect /dashboard về home (tránh lỗi Breeze)
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');