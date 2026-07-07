<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PenjualController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Catalog / Products
Route::get('/', [PembeliController::class, 'index'])->name('home');
Route::get('/product/{slug}', [PembeliController::class, 'showProduct'])->name('pembeli.product.show');

// Auth Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Auth Routes (All Logged-in Users)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Report Downloads (Auth checked inside controller for specific permissions)
    Route::prefix('report')->name('report.')->group(function () {
        Route::get('/invoice/{id}', [ReportController::class, 'invoicePdf'])->name('invoice');
        Route::get('/surat-jalan/{id}', [ReportController::class, 'suratJalanPdf'])->name('surat-jalan');
        Route::get('/stock/pdf', [ReportController::class, 'stockPdf'])->name('stock.pdf');
        Route::get('/stock/excel', [ReportController::class, 'stockExcel'])->name('stock.excel');
        Route::get('/sales', [ReportController::class, 'salesExcel'])->name('sales');
        Route::get('/customers', [ReportController::class, 'customersExcel'])->name('customers');
    });

    // ==========================================
    // Pembeli (Buyer) Routes
    // ==========================================
    Route::middleware('role:pembeli')->group(function () {
        Route::get('/pembeli/dashboard', [PembeliController::class, 'dashboard'])->name('pembeli.dashboard');
        Route::get('/pembeli/order/{id}', [PembeliController::class, 'showOrder'])->name('pembeli.order.show');
        Route::post('/pembeli/order/{id}/payment', [PembeliController::class, 'uploadPayment'])->name('pembeli.payment.upload');
        Route::post('/pembeli/order/{id}/complete', [PembeliController::class, 'completeOrder'])->name('pembeli.order.complete');
        Route::post('/pembeli/order/{id}/return', [PembeliController::class, 'submitReturn'])->name('pembeli.order.return');
        Route::post('/pembeli/review', [PembeliController::class, 'submitReview'])->name('pembeli.review.submit');

        // Cart & Checkout
        Route::get('/cart', [PembeliController::class, 'cart'])->name('pembeli.cart');
        Route::post('/cart/add', [PembeliController::class, 'addToCart'])->name('pembeli.cart.add');
        Route::post('/cart/update', [PembeliController::class, 'updateCart'])->name('pembeli.cart.update');
        Route::delete('/cart/remove/{key}', [PembeliController::class, 'removeFromCart'])->name('pembeli.cart.remove');
        Route::post('/checkout', [PembeliController::class, 'checkout'])->name('pembeli.checkout');
    });

    // ==========================================
    // Penjual (Seller) Routes
    // ==========================================
    Route::middleware('role:penjual')->prefix('penjual')->name('penjual.')->group(function () {
        Route::get('/dashboard', [PenjualController::class, 'dashboard'])->name('dashboard');
        
        // Settings
        Route::get('/settings', [PenjualController::class, 'settingsForm'])->name('settings');
        Route::post('/settings', [PenjualController::class, 'updateSettings'])->name('settings.update');

        // Product CRUD
        Route::get('/products', [PenjualController::class, 'products'])->name('products');
        Route::get('/products/create', [PenjualController::class, 'createProductForm'])->name('products.create');
        Route::post('/products/create', [PenjualController::class, 'storeProduct']);
        Route::get('/products/{id}/edit', [PenjualController::class, 'editProductForm'])->name('products.edit');
        Route::post('/products/{id}/edit', [PenjualController::class, 'updateProduct']);
        Route::delete('/products/{id}', [PenjualController::class, 'deleteProduct'])->name('products.delete');
        Route::delete('/variant/{id}', [PenjualController::class, 'deleteVariant'])->name('variant.delete');

        // Orders Management
        Route::get('/orders', [PenjualController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [PenjualController::class, 'showOrder'])->name('orders.show');
        Route::post('/orders/{id}/process', [PenjualController::class, 'processOrder'])->name('orders.process');
        Route::post('/orders/{id}/ship', [PenjualController::class, 'shipOrder'])->name('orders.ship');
        Route::post('/orders/{id}/return', [PenjualController::class, 'handleReturn'])->name('orders.return');

        // Vouchers Management
        Route::get('/vouchers', [PenjualController::class, 'vouchers'])->name('vouchers');
        Route::post('/vouchers', [PenjualController::class, 'createVoucher'])->name('vouchers.store');
        Route::delete('/vouchers/{id}', [PenjualController::class, 'deleteVoucher'])->name('vouchers.delete');
    });

    // ==========================================
    // Admin Routes
    // ==========================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Review Moderation
        Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
        Route::post('/reviews/{id}/moderate', [AdminController::class, 'moderateReview'])->name('reviews.moderate');
        Route::delete('/reviews/{id}', [AdminController::class, 'deleteReview'])->name('reviews.delete');

        // Payment Reconciliation
        Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
        Route::post('/payments/{id}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
        Route::post('/payments/{id}/reject', [AdminController::class, 'rejectPayment'])->name('payments.reject');
    });
});
