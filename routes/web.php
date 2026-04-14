<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BranchController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Transactions
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // CRUD APIs for frontend logic
    Route::resource('workers', WorkerController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('products', ProductController::class);
    
    // Inventory System
    Route::get('/products/movements/history', [ProductController::class, 'movementsIndex'])->name('products.movements');
    Route::post('/products/movements', [ProductController::class, 'storeMovement'])->name('products.store-movement');
    
    Route::resource('branches', BranchController::class)->middleware('role:super_admin');
    
    // Support page
    Route::get('/help', function() {
        return view('help');
    })->name('help');
});
