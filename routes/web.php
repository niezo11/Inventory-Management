<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Protected routes for authenticated users
Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products routes
    Route::resource('products', ProductController::class);

    // Categories routes
    Route::resource('categories', CategoryController::class);

    // Suppliers routes
    Route::resource('suppliers', SupplierController::class);

    // Stock Movements routes
    Route::resource('stock-movements', StockMovementController::class)->except(['edit', 'update']);

    // Reports routes
    Route::get('/reports/stock-summary', [ReportController::class, 'stockSummary'])->name('reports.stock-summary');
    Route::get('/reports/movement-history', [ReportController::class, 'movementHistory'])->name('reports.movement-history');
    Route::post('/reports/filter-movements', [ReportController::class, 'filterMovements'])->name('reports.filter-movements');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
});

require __DIR__.'/auth.php';
