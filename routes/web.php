<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerMessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QrBankController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleHistoryController;
use App\Http\Controllers\StaffMessageController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockMessageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot / reset password — customer accounts only
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Shop / home — sales users are redirected to Sale page inside controller
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/shop', [DashboardController::class, 'index'])->name('shop');

    // Sale History — all roles
    Route::get('/sale-history', [SaleHistoryController::class, 'index'])
        ->middleware('role:admin,sales,customer,manager')
        ->name('sale.history');

    // Sale page — admin, sales, manager
    Route::middleware('role:admin,sales,manager')->group(function () {
        Route::get('/sale', [SaleController::class, 'index'])->name('sale.index');
        Route::post('/sale', [SaleController::class, 'store'])->name('sale.store');

        // Customer orders awaiting payment confirmation
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::post('/orders/{order}/reject', [OrderController::class, 'reject'])->name('orders.reject');

        // Order pay-status messages (not ready pay / pay ready)
        Route::get('/order-messages', [StaffMessageController::class, 'index'])->name('staff-messages.index');
    });

    // Buy page — customer only
    Route::middleware('role:customer')->group(function () {
        Route::get('/buy', [BuyController::class, 'index'])->name('buy.index');
        Route::get('/buy/invoice/{order}', [BuyController::class, 'invoice'])->name('buy.invoice');
        Route::post('/buy/invoice/{order}/pay', [BuyController::class, 'markPayReady'])->name('buy.pay');
        Route::get('/buy/{product}', [BuyController::class, 'show'])->name('buy.show');
        Route::post('/buy', [BuyController::class, 'store'])->name('buy.store');
        Route::get('/messages', [CustomerMessageController::class, 'index'])->name('messages.index');
    });

    // Serve QR bank images (any logged-in user — needed on invoices)
    Route::get('/qr-bank/image/{qrBank}', [QrBankController::class, 'image'])->name('qr-bank.image');

    // Products — view for admin, manager, sales (manage routes listed first so /create wins)
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/product', [ProductController::class, 'store'])->name('product.store');
        Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update');
        Route::patch('/product/{product}', [ProductController::class, 'update']);
        Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');

        Route::resource('category', CategoryController::class);

        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/create', [StockController::class, 'create'])->name('stock.create');
        Route::post('/stock', [StockController::class, 'store'])->name('stock.store');
        Route::delete('/stock/{stock}', [StockController::class, 'destroy'])->name('stock.destroy');

        // Stock request messages inbox
        Route::get('/stock-messages', [StockMessageController::class, 'index'])->name('stock-messages.index');
        Route::patch('/stock-messages/{stockMessage}/read', [StockMessageController::class, 'markRead'])
            ->name('stock-messages.read');
        Route::patch('/stock-messages/{stockMessage}/done', [StockMessageController::class, 'markDone'])
            ->name('stock-messages.done');
    });

    Route::middleware('role:admin,manager,sales')->group(function () {
        Route::get('/product', [ProductController::class, 'index'])->name('product.index');
        Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
    });

    // Sales can send low-stock messages
    Route::post('/stock-messages', [StockMessageController::class, 'store'])
        ->middleware('role:sales')
        ->name('stock-messages.store');

    // Users + QR Bank — admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show']);

        Route::get('/qr-bank', [QrBankController::class, 'index'])->name('qr-bank.index');
        Route::get('/qr-bank/create', [QrBankController::class, 'create'])->name('qr-bank.create');
        Route::post('/qr-bank', [QrBankController::class, 'store'])->name('qr-bank.store');
        Route::get('/qr-bank/{qrBank}/edit', [QrBankController::class, 'edit'])->name('qr-bank.edit');
        Route::put('/qr-bank/{qrBank}', [QrBankController::class, 'update'])->name('qr-bank.update');
        Route::delete('/qr-bank/{qrBank}', [QrBankController::class, 'destroy'])->name('qr-bank.destroy');
    });
});
