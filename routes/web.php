<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialAuthController;


Route::get('/', function () {
    return view('landing');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/verify-otp', [OTPController::class, 'showVerifyForm'])->name('otp.verify');
Route::post('/verify-otp', [OTPController::class, 'verify'])->middleware('throttle:5,1');
Route::post('/resend-otp', [OTPController::class, 'resend'])->middleware('throttle:3,1')->name('otp.resend');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Google Social Authentication
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');



    // Products
    Route::get('products/trash', [ProductController::class, 'trash'])->name('products.trash');
    Route::post('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force-delete');
    Route::get('products/export', [ProductController::class, 'export'])->name('products.export');
    Route::post('products/import', [ProductController::class, 'import'])->name('products.import');
    Route::resource('products', ProductController::class);

    // Categories
    Route::get('categories/trash', [CategoryController::class, 'trash'])->name('categories.trash');
    Route::post('categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('categories/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.force-delete');
    Route::get('categories/export', [CategoryController::class, 'export'])->name('categories.export');
    Route::post('categories/import', [CategoryController::class, 'import'])->name('categories.import');
    Route::resource('categories', CategoryController::class);

    // Suppliers
    Route::get('suppliers/trash', [SupplierController::class, 'trash'])->name('suppliers.trash');
    Route::post('suppliers/{id}/restore', [SupplierController::class, 'restore'])->name('suppliers.restore');
    Route::delete('suppliers/{id}/force-delete', [SupplierController::class, 'forceDelete'])->name('suppliers.force-delete');
    Route::get('suppliers/export', [SupplierController::class, 'export'])->name('suppliers.export');
    Route::post('suppliers/import', [SupplierController::class, 'import'])->name('suppliers.import');
    Route::resource('suppliers', SupplierController::class);

    // Stock Reports
    Route::get('/reports', [StockLogController::class, 'index'])->name('reports');
    Route::post('/reports', [StockLogController::class, 'store'])->name('reports.store');
    Route::get('reports/export', [StockLogController::class, 'export'])->name('reports.export');

    // Shops Distribution
    Route::resource('shops', ShopController::class);
    Route::post('shops/{shop}/assign', [ShopController::class, 'assignProduct'])->name('shops.assign');
    Route::post('shops/{shop}/payment', [ShopController::class, 'recordPayment'])->name('shops.payment');

    // Ledgers
    Route::get('ledgers', [LedgerController::class, 'index'])->name('ledgers.index');
    Route::get('ledgers/create', [LedgerController::class, 'create'])->name('ledgers.create');
    Route::post('ledgers', [LedgerController::class, 'store'])->name('ledgers.store');
    Route::get('ledgers/shop/{shop}', [LedgerController::class, 'shopLedger'])->name('ledgers.shop');
    Route::get('ledgers/supplier/{supplier}', [LedgerController::class, 'supplierLedger'])->name('ledgers.supplier');
});
