<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductionTaskController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MaterialUsageController;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('clients', ClientController::class);
Route::resource('categories', CategoryController::class);
Route::resource('orders', OrderController::class);
Route::resource('production-tasks', ProductionTaskController::class);
Route::resource('materials', MaterialController::class);
Route::resource('material-usages', MaterialUsageController::class)
    ->only(['index', 'create', 'store', 'show']);
Route::resource('invoices', InvoiceController::class);
Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'show']);
Route::resource('designs', DesignController::class);

Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');