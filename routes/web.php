<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Inventory Routes
    Route::get('/asset-galon', [InventoryController::class, 'assetGalon'])->name('asset-galon');
    Route::get('/kemasan-masuk', [InventoryController::class, 'kemasanMasuk'])->name('kemasan-masuk');
    Route::post('/kemasan-masuk', [InventoryController::class, 'storeKemasanMasuk'])->name('kemasan-masuk.store');
    Route::get('/kemasan-masuk/{id}/edit', [InventoryController::class, 'editKemasanMasuk'])->name('kemasan-masuk.edit');
    Route::put('/kemasan-masuk/{id}', [InventoryController::class, 'updateKemasanMasuk'])->name('kemasan-masuk.update');
    Route::delete('/kemasan-masuk/{id}', [InventoryController::class, 'deleteKemasanMasuk'])->name('kemasan-masuk.delete');
    
    // API untuk dropdown options
    Route::post('/api/dropdown-option', [InventoryController::class, 'addDropdownOption'])->name('api.dropdown-option.add');
    Route::delete('/api/dropdown-option/delete', [InventoryController::class, 'deleteDropdownOption'])->name('api.dropdown-option.delete');
    
    Route::get('/kemasan-keluar', [InventoryController::class, 'kemasanKeluar'])->name('kemasan-keluar');
    Route::get('/galon-masuk', [InventoryController::class, 'galonMasuk'])->name('galon-masuk');
    Route::get('/galon-keluar', [InventoryController::class, 'galonKeluar'])->name('galon-keluar');
});