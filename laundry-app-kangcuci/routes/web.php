<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\Client\ClientOrderController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminComplaintController;
use App\Http\Controllers\ClientDashboardController;

// ===== HALAMAN PUBLIC (Tanpa Login) =====
Route::get('/', function () {
    return view('landing');
});

// ===== AUTH ROUTES (Login, Register, dll) =====
require __DIR__ . '/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ===== CLIENT ROUTES =====
Route::middleware(['auth', 'role:client'])->group(function () {
    // Dashboard Client
    // Dashboard Client
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');

    // // Profile Client
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Create Order (Client buat order baru)
    Route::prefix('client')->name('client.')->group(function () {
        Route::resource('orders', ClientOrderController::class);
    });

    // Status Laundry Client (Lihat status laundry sendiri)
    Route::get('/status', [StatusController::class, 'index'])->name('status.index');
    Route::get('/status/{id}', [StatusController::class, 'show'])->name('status.show');

    // Complaints Client (Buat & kelola complaint sendiri)
    Route::prefix('complaints')->name('complaints.')->group(function () {
        Route::get('/', [ComplaintController::class, 'index'])->name('index');
        Route::get('/create', [ComplaintController::class, 'create'])->name('create');
        Route::post('/', [ComplaintController::class, 'store'])->name('store');
        Route::get('/{complaint}/edit', [ComplaintController::class, 'edit'])->name('edit');
        Route::put('/{complaint}', [ComplaintController::class, 'update'])->name('update');
        Route::delete('/{complaint}', [ComplaintController::class, 'destroy'])->name('destroy');
    });
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Management Orders (Admin bisa CRUD semua orders)
    Route::resource('orders', OrderController::class);
    
    // Management Services
    Route::resource('services', ServicesController::class);
    
    // Management Users
    Route::resource('users', UserController::class);
    
    // Management Drivers
    Route::resource('drivers', DriverController::class);
    Route::get('drivers/{id}/capacity', [DriverController::class, 'checkCapacity'])->name('drivers.capacity');
    
    // Management Transaksi
    Route::resource('transaksis', TransactionController::class);
    Route::get('/transactions/export/excel', [TransactionController::class, 'exportAllExcel'])->name('transactions.export.excel');
    
    // Payment Confirmation
    Route::get('orders/{order}/confirm-payment', [TransactionController::class, 'createPaymentConfirmation'])->name('orders.confirm_payment');
    Route::post('orders/{order}/store-payment', [TransactionController::class, 'storePaymentConfirmation'])->name('orders.store_payment');

    // Complaints Admin (Lihat & respond semua complaint)
    Route::prefix('complaints')->name('complaints.')->group(function () {
        Route::get('/', [AdminComplaintController::class, 'index'])->name('index');
        Route::get('/{complaint}', [AdminComplaintController::class, 'show'])->name('show');
        Route::post('/{id}', [AdminComplaintController::class, 'respond'])->name('respond');
        Route::put('/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{complaint}', [AdminComplaintController::class, 'destroy'])->name('destroy');
    });

    // Status Management (Admin bisa lihat semua status laundry user)
    Route::get('/status', [StatusController::class, 'index'])->name('status.index');
    Route::get('/status/{id}', [StatusController::class, 'show'])->name('status.show');
});