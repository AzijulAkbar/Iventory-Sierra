<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventory Routes
    Route::get('/asset-galon', [InventoryController::class, 'assetGalon'])->name('asset-galon');
    Route::post('/asset-galon', [InventoryController::class, 'assetGalonStore'])->name('asset-galon.store');
    Route::put('/asset-galon/{id}', [InventoryController::class, 'assetGalonUpdate'])->name('asset-galon.update');
    Route::delete('/asset-galon/{id}', [InventoryController::class, 'assetGalonDelete'])->name('asset-galon.destroy');

    // Kemasan Masuk
    Route::get('/kemasan-masuk', [InventoryController::class, 'kemasanMasuk'])->name('kemasan-masuk');
    Route::post('/kemasan-masuk', [InventoryController::class, 'storeKemasanMasuk'])->name('kemasan-masuk.store');
    Route::get('/kemasan-masuk/{id}/edit', [InventoryController::class, 'editKemasanMasuk'])->name('kemasan-masuk.edit');
    Route::put('/kemasan-masuk/{id}', [InventoryController::class, 'updateKemasanMasuk'])->name('kemasan-masuk.update');
    Route::delete('/kemasan-masuk/{id}', [InventoryController::class, 'deleteKemasanMasuk'])->name('kemasan-masuk.delete');

    Route::get('/kemasan-keluar', [InventoryController::class, 'kemasanKeluar'])->name('kemasan-keluar');
    Route::post('/kemasan-keluar', [InventoryController::class, 'kemasanKeluarStore'])->name('kemasan-keluar.store');
    Route::get('/kemasan-keluar/{id}/edit', [InventoryController::class, 'kemasanKeluarEdit'])->name('kemasan-keluar.edit');
    Route::put('/kemasan-keluar/{id}', [InventoryController::class, 'kemasanKeluarUpdate'])->name('kemasan-keluar.update');
    Route::delete('/kemasan-keluar/{id}', [InventoryController::class, 'kemasanKeluarDelete'])->name('kemasan-keluar.destroy');

    Route::get('/hpp-calculator', [InventoryController::class, 'hppCalculator'])->name('hpp-calculator');

    Route::get('/galon-masuk', [InventoryController::class, 'galonMasuk'])->name('galon-masuk');
    Route::post('/galon-masuk', [InventoryController::class, 'galonMasukStore'])->name('galon-masuk.store');
    Route::put('/galon-masuk/{id}', [InventoryController::class, 'galonMasukUpdate'])->name('galon-masuk.update');
    Route::delete('/galon-masuk/{id}', [InventoryController::class, 'galonMasukDelete'])->name('galon-masuk.destroy');

    Route::get('/galon-keluar', [InventoryController::class, 'galonKeluar'])->name('galon-keluar');
    Route::post('/galon-keluar', [InventoryController::class, 'galonKeluarStore'])->name('galon-keluar.store');
    Route::put('/galon-keluar/{id}', [InventoryController::class, 'galonKeluarUpdate'])->name('galon-keluar.update');
    Route::delete('/galon-keluar/{id}', [InventoryController::class, 'galonKeluarDelete'])->name('galon-keluar.destroy');

    // API untuk dropdown options
    Route::post('/api/dropdown-option', [InventoryController::class, 'addDropdownOption'])->name('api.dropdown-option.add');
    Route::delete('/api/dropdown-option/delete', [InventoryController::class, 'deleteDropdownOption'])->name('api.dropdown-option.delete');
    
    // API untuk contacts
    Route::post('/api/contacts', [InventoryController::class, 'storeContact'])->name('api.contacts.store');
    Route::delete('/api/contacts/{name}/{type}/{category}', [InventoryController::class, 'deleteContact'])->name('api.contacts.delete');

    // Account Management (Profile & Admin Users)
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    
    // Product Management (Settings)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/categories', [ProductController::class, 'addCategory'])->name('products.categories.add');
    Route::delete('/products/categories/{name}', [ProductController::class, 'deleteCategory'])->name('products.categories.delete');
    
    // Protected Account Management Routes (Superadmin only)
    Route::middleware(['superadmin'])->group(function () {
        Route::post('/account', [AccountController::class, 'store'])->name('account.store');
        Route::put('/account/{id}', [AccountController::class, 'update'])->name('account.update');
        Route::delete('/account/{id}', [AccountController::class, 'destroy'])->name('account.destroy');
    });
});
