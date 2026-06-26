<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{AdminAuthController, DashboardController, CategoryController, ProductController, OrderController, UserController};

// Admin Auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });
});

// Redirect root to admin
Route::get('/', fn() => redirect('/admin/login'));
