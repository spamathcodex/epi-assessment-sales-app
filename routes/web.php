<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Customer\TransactionController as CustomerTransactionController;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Products
    Route::resource('products', AdminProductController::class);

    // Transactions
    Route::get('transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{transaction}', [AdminTransactionController::class, 'show'])->name('transactions.show');
});

// Customer routes
Route::prefix('customer')->name('customer.')->middleware(['auth', 'customer'])->group(function () {
    // Transactions
    Route::get('transactions', [CustomerTransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/create', [CustomerTransactionController::class, 'create'])->name('transactions.create');
    Route::post('transactions', [CustomerTransactionController::class, 'store'])->name('transactions.store');
    Route::get('transactions/{transaction}', [CustomerTransactionController::class, 'show'])->name('transactions.show');
});
