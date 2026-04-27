<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderAdminController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kitchen Display (KDS)
    Route::get('/kitchen', [OrderAdminController::class, 'kitchen'])->name('kitchen');

    // Orders
    Route::get('/orders', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/receipt', [OrderAdminController::class, 'receipt'])->name('orders.receipt');
    Route::patch('/orders/{order}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/orders/{order}/kitchen', [OrderAdminController::class, 'kitchenStatus'])->name('orders.kitchen');

    // Tables
    Route::resource('tables', \App\Http\Controllers\Admin\TableAdminController::class);

    // Menus
    Route::resource('menus', \App\Http\Controllers\Admin\MenuAdminController::class);
});
