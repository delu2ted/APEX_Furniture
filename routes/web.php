<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\ProductionTaskController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialUsageController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientPortalController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile: all authenticated users
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Client Management
    Route::middleware('role:administrator,sales_manager')->group(function () {
        Route::resource('clients', ClientController::class);
    });

    // Categories
    Route::middleware('role:administrator,sales_manager,designer')->group(function () {
        Route::resource('categories', CategoryController::class);
    });

    // Orders
    Route::middleware('role:administrator,sales_manager')->group(function () {
        Route::resource('orders', OrderController::class);
    });

    // Designs
    Route::middleware('role:administrator,designer')->group(function () {
        Route::resource('designs', DesignController::class);
    });

    // Production
    Route::middleware('role:administrator,craftsman')->group(function () {
        Route::resource('production-tasks', ProductionTaskController::class);
    });

    // Inventory
    Route::middleware('role:administrator,craftsman')->group(function () {
        Route::resource('materials', MaterialController::class);

        Route::resource('material-usages', MaterialUsageController::class)
            ->only(['index', 'create', 'store', 'show']);
    });

    // Invoices and payments
    Route::middleware('role:administrator,accountant')->group(function () {
        Route::resource('invoices', InvoiceController::class);
        Route::resource('payments', PaymentController::class);
    });

    // Reports
    Route::middleware('role:administrator,sales_manager,accountant')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
    });

    Route::middleware('role:client')->prefix('my-account')->name('client.')->group(function () {

    Route::get('/orders', [ClientPortalController::class, 'orders'])
        ->name('orders');

    Route::get('/orders/{id}', [ClientPortalController::class, 'showOrder'])
        ->name('orders.show');

    Route::get('/invoices', [ClientPortalController::class, 'invoices'])
        ->name('invoices');

    Route::get('/invoices/{id}', [ClientPortalController::class, 'showInvoice'])
        ->name('invoices.show');

});

});

require __DIR__.'/auth.php';