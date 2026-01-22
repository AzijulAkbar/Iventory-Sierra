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
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Inventory Routes
Route::get('/asset-galon', [InventoryController::class, 'assetGalon'])->name('asset-galon');
Route::get('/kemasan-masuk', [InventoryController::class, 'kemasanMasuk'])->name('kemasan-masuk');
Route::get('/kemasan-keluar', [InventoryController::class, 'kemasanKeluar'])->name('kemasan-keluar');
Route::get('/galon-masuk', [InventoryController::class, 'galonMasuk'])->name('galon-masuk');
Route::get('/galon-keluar', [InventoryController::class, 'galonKeluar'])->name('galon-keluar');
