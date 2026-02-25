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
    Route::post('/kemasan-masuk', [InventoryController::class, 'kemasanMasukStore'])->name('kemasan-masuk.store');
    Route::put('/kemasan-masuk/{id}', [InventoryController::class, 'kemasanMasukUpdate'])->name('kemasan-masuk.update');
    Route::delete('/kemasan-masuk/{id}', [InventoryController::class, 'kemasanMasukDelete'])->name('kemasan-masuk.destroy');

    Route::get('/kemasan-keluar', [InventoryController::class, 'kemasanKeluar'])->name('kemasan-keluar');
    Route::post('/kemasan-keluar', [InventoryController::class, 'kemasanKeluarStore'])->name('kemasan-keluar.store');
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

    // API Routes
    Route::post('/api/contacts', [InventoryController::class, 'storeContact']);
    Route::delete('/api/contacts/{name}/{type}/{category}', [InventoryController::class, 'deleteContact']);
});
