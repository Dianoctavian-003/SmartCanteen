<?php

use App\Http\Controllers\Buyer\AccessController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\HomeController;
use App\Http\Controllers\Buyer\OnboardingController;
use App\Http\Controllers\Buyer\TenantBrowseController;
use App\Http\Controllers\Kasir\KasirAuthController;
use App\Http\Controllers\Kasir\KasirDashboardController;
use App\Http\Controllers\Kasir\ReportController;
use App\Http\Controllers\Kasir\TransactionController;
use App\Http\Controllers\Tenant\MenuController;
use App\Http\Controllers\Tenant\TenantAuthController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OnboardingController::class, 'intro'])->name('onboarding');
Route::get('/scan', [OnboardingController::class, 'scan'])->name('scan');
Route::get('/scan/kamera', [OnboardingController::class, 'camera'])->name('scan.camera');
Route::get('/meja', [OnboardingController::class, 'table'])->name('table.input');
Route::post('/meja', [OnboardingController::class, 'setTable'])->name('table.set');
Route::get('/m/{table}', [OnboardingController::class, 'fromQr'])->name('table.qr');

Route::get('/akses', [AccessController::class, 'index'])->name('access');

Route::get('/beranda', [HomeController::class, 'index'])->name('home');
Route::get('/tenant/{tenant}', [TenantBrowseController::class, 'show'])->name('tenant.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/keranjang/hapus', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/bayar', [CheckoutController::class, 'qris'])->name('checkout.qris');
Route::post('/bayar/konfirmasi', [CheckoutController::class, 'pay'])->name('checkout.pay');
Route::get('/pesanan/{order}/sukses', [CheckoutController::class, 'success'])->name('checkout.success');

Route::prefix('tenant-admin')->name('tenant.')->group(function () {
    Route::get('login', [TenantAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [TenantAuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [TenantAuthController::class, 'logout'])->name('logout');

    Route::middleware('role:tenant')->group(function () {
        Route::get('dashboard', [TenantDashboardController::class, 'index'])->name('dashboard');
        Route::post('status-toko', [TenantDashboardController::class, 'toggleStatus'])->name('status.toggle');

        Route::get('pesanan', [TenantOrderController::class, 'index'])->name('orders');
        Route::get('pesanan/{order}', [TenantOrderController::class, 'show'])->name('orders.show');
        Route::post('pesanan/{order}/terima', [TenantOrderController::class, 'accept'])->name('orders.accept');
        Route::post('pesanan/{order}/tolak', [TenantOrderController::class, 'reject'])->name('orders.reject');
        Route::post('pesanan/{order}/siap', [TenantOrderController::class, 'ready'])->name('orders.ready');
        Route::post('pesanan/{order}/selesai', [TenantOrderController::class, 'complete'])->name('orders.done');

        Route::get('menu', [MenuController::class, 'index'])->name('menu');
        Route::get('menu/tambah', [MenuController::class, 'create'])->name('menu.create');
        Route::post('menu', [MenuController::class, 'store'])->name('menu.store');
        Route::get('menu/sukses', [MenuController::class, 'success'])->name('menu.success');
        Route::post('menu/{menu}/toggle', [MenuController::class, 'toggle'])->name('menu.toggle');
    });
});

Route::prefix('kasir')->name('kasir.')->group(function () {
    Route::get('login', [KasirAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [KasirAuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [KasirAuthController::class, 'logout'])->name('logout');

    Route::middleware('role:kasir')->group(function () {
        Route::get('dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');
        Route::get('transaksi', [TransactionController::class, 'index'])->name('transactions');
        Route::get('transaksi/{order}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('laporan', [ReportController::class, 'index'])->name('report');
    });
});
