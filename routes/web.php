<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Frontend (Public Website) & Backend (ERP Web Panel) routes
*/

// ========================
// 1. FRONTEND ROUTES (Public Website)
// ========================
Route::get('/', function () {
    return view('frontend.home.index');
})->name('frontend.home');

Route::get('/about', function () {
    return view('frontend.about.index');
})->name('frontend.about');

Route::get('/services', function () {
    return view('frontend.services.index');
})->name('frontend.services');

Route::get('/contact', function () {
    return view('frontend.contact.index');
})->name('frontend.contact');


// ========================
// 2. BACKEND ROUTES (ERP Web Panel)
// ========================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Sales & Billing Routes
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/invoices', [DashboardController::class, 'index'])->name('invoices.index');
        Route::get('/pos', [DashboardController::class, 'index'])->name('pos');
        Route::get('/quotations', [DashboardController::class, 'index'])->name('quotations.index');
        Route::get('/returns', [DashboardController::class, 'index'])->name('returns.index');
    });

    // Purchases Routes
    Route::prefix('purchases')->name('purchases.')->group(function () {
        Route::get('/bills', [DashboardController::class, 'index'])->name('bills.index');
        Route::get('/orders', [DashboardController::class, 'index'])->name('orders.index');
    });

    // Inventory & Catalog Routes
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/products', [DashboardController::class, 'index'])->name('products.index');
        Route::get('/stock-summary', [DashboardController::class, 'index'])->name('stock-summary');
        Route::get('/stock-ledger', [DashboardController::class, 'index'])->name('stock-ledger');
    });

    // Parties (Customers & Suppliers)
    Route::prefix('parties')->name('parties.')->group(function () {
        Route::get('/customers', [DashboardController::class, 'index'])->name('customers.index');
        Route::get('/suppliers', [DashboardController::class, 'index'])->name('suppliers.index');
    });

    // Accounting & Ledgers
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('/chart-of-accounts', [DashboardController::class, 'index'])->name('chart-of-accounts');
        Route::get('/vouchers', [DashboardController::class, 'index'])->name('vouchers.index');
        Route::get('/cash-bank', [DashboardController::class, 'index'])->name('cash-bank');
    });

    // GST & Statutory Tax
    Route::prefix('gst')->name('gst.')->group(function () {
        Route::get('/gstr1', [DashboardController::class, 'index'])->name('gstr1');
        Route::get('/gstr3b', [DashboardController::class, 'index'])->name('gstr3b');
        Route::get('/hsn-summary', [DashboardController::class, 'index'])->name('hsn-summary');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [DashboardController::class, 'index'])->name('sales');
        Route::get('/purchases', [DashboardController::class, 'index'])->name('purchases');
    });

    // Users & Roles
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/roles', [DashboardController::class, 'index'])->name('roles');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/company', [DashboardController::class, 'index'])->name('company');
        Route::get('/branches', [DashboardController::class, 'index'])->name('branches');
        Route::get('/financial-years', [DashboardController::class, 'index'])->name('financial-years');
    });
});
