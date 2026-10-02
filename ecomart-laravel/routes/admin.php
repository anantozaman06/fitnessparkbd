<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CourierController;
use App\Http\Controllers\Admin\PaymentController;

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');

    // Product Management
    Route::resource('products', ProductController::class);
    Route::post('products/bulk-upload', [ProductController::class, 'bulkUpload'])->name('products.bulk');
    Route::post('products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle');

    // Order Management & Fraud Check
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{id}/verify', [OrderController::class, 'verifyOrder'])->name('orders.verify');
    Route::post('orders/{id}/fraud-check', [OrderController::class, 'runFraudCheck'])->name('orders.fraud');
    Route::post('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('orders/incomplete', [OrderController::class, 'incompleteOrders'])->name('orders.incomplete');

    // Customer Management
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
    Route::post('customers/{id}/block', [CustomerController::class, 'block'])->name('customers.block');
    Route::post('customers/{id}/unblock', [CustomerController::class, 'unblock'])->name('customers.unblock');

    // Courier Integration (Steadfast)
    Route::get('courier', [CourierController::class, 'index'])->name('courier.index');
    Route::post('courier/sync', [CourierController::class, 'syncOrders'])->name('courier.sync');
    Route::post('courier/generate-slip/{id}', [CourierController::class, 'generateSlip'])->name('courier.slip');

    // Payment Gateway Config (bKash, Nagad)
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments/update', [PaymentController::class, 'update'])->name('payments.update');
});
