<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\UserLoginController;
use App\Http\Controllers\Auth\UserRegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Admin routes
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', fn()=>view('admin.dashboard'))->name('dashboard');
    Route::get('/ed', [ProductController::class, 'ed'])->name('ed');
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

    // CRUD produk
    Route::get('/products', [ProductController::class, 'index'])->name('products.index'); // list produk
    Route::get('/products/upload', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
//     Route::get('/dashboard', fn()=>view('admin.dashboard'))->name('dashboard');
//     Route::resource('/products', ProductController::class); // admin.products.*
//     Route::get('/upload', [ProductController::class, 'create'])->name('products.create');
//     Route::post('/upload', [ProductController::class, 'store'])->name('products.store');
//     Route::get('/ed', [ProductController::class, 'index'])->name('ed');
//     Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
//     Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
// });

/*
|--------------------------------------------------------------------------
| AUTH USER
|--------------------------------------------------------------------------
*/
Route::get('/users/login', [UserLoginController::class, 'showLoginForm'])->name('users.login');
Route::post('/users/login', [UserLoginController::class, 'login']);
Route::post('/users/logout', [UserLoginController::class, 'logout'])->name('users.logout');

Route::get('/users/register', [UserRegisterController::class, 'showRegisterForm'])->name('users.register');
Route::post('/users/register', [UserRegisterController::class, 'register']);

/*
|--------------------------------------------------------------------------
| USER FRONTEND
|--------------------------------------------------------------------------
*/
Route::get('/', [ProductController::class, 'showHome'])->name('user.home');

Route::get('/products', [ProductController::class, 'showProduct'])->name('users.products.index');
Route::get('/products/{id}', [ProductController::class, 'showDetail'])->whereNumber('id')->name('users.products.show');

// Route::get('/products', [ProductController::class, 'showProduct'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'showDetail'])->whereNumber('id')->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('users.dashboard');



/*
|--------------------------------------------------------------------------
| ALIAS LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');
