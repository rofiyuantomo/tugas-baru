<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Penitip\DashboardController as PenitipDashboardController;
use App\Http\Controllers\Penitip\ProductController as PenitipProductController;
use App\Http\Controllers\Penitip\SalesController as PenitipSalesController;
use App\Http\Controllers\Penitip\WithdrawalController as PenitipWithdrawalController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');

// Gamer Profile
Route::get('/profile/onic-olu', function () {
    return view('profile-olu');
})->name('profile.onic-olu');

// Catalog
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Cart (session-based, no auth required but we'll require auth for checkout)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/update/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');

// Customer Routes (authenticated)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('customer.checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('customer.orders.store');
    Route::get('/orders', [OrderController::class, 'history'])->name('customer.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('customer.orders.show');
});

// Review (authenticated customer)
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::post('/katalog/{product}/review', [CatalogController::class, 'storeReview'])->name('catalog.review');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', AdminProductController::class);

    // Categories
    Route::resource('categories', AdminCategoryController::class);

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Withdrawals
    Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::patch('/withdrawals/{withdrawal}/status', [AdminWithdrawalController::class, 'updateStatus'])->name('withdrawals.updateStatus');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

// Penitip Routes
Route::middleware(['auth', 'role:penitip'])->prefix('penitip')->name('penitip.')->group(function () {
    Route::get('/dashboard', [PenitipDashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', PenitipProductController::class);

    // Sales Monitoring
    Route::get('/sales', [PenitipSalesController::class, 'index'])->name('sales.index');

    // Withdrawals
    Route::get('/withdrawals', [PenitipWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::get('/withdrawals/create', [PenitipWithdrawalController::class, 'create'])->name('withdrawals.create');
    Route::post('/withdrawals', [PenitipWithdrawalController::class, 'store'])->name('withdrawals.store');
});
