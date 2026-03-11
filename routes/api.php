<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\UserController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return response()->json([
            'id' => $request->user()->id,
            'name' => $request->user()->name,
            'email' => $request->user()->email,
            'role' => $request->user()->role
        ]);
    });
    
    // User Management - Hanya Superadmin
    Route::middleware('superadmin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);
    });
    
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    Route::get('/asset-galon', [InventoryController::class, 'assetGalon']);
    Route::post('/asset-galon', [InventoryController::class, 'assetGalonStore']);
    Route::put('/asset-galon/{id}', [InventoryController::class, 'assetGalonUpdate']);
    Route::delete('/asset-galon/{id}', [InventoryController::class, 'assetGalonDelete']);
    
    Route::get('/kemasan-masuk', [InventoryController::class, 'kemasanMasuk']);
    Route::post('/kemasan-masuk', [InventoryController::class, 'kemasanMasukStore']);
    Route::put('/kemasan-masuk/{id}', [InventoryController::class, 'kemasanMasukUpdate']);
    Route::delete('/kemasan-masuk/{id}', [InventoryController::class, 'kemasanMasukDelete']);
    
    Route::get('/kemasan-keluar', [InventoryController::class, 'kemasanKeluar']);
    Route::post('/kemasan-keluar', [InventoryController::class, 'kemasanKeluarStore']);
    Route::put('/kemasan-keluar/{id}', [InventoryController::class, 'kemasanKeluarUpdate']);
    Route::delete('/kemasan-keluar/{id}', [InventoryController::class, 'kemasanKeluarDelete']);
    
    Route::get('/galon-masuk', [InventoryController::class, 'galonMasuk']);
    Route::post('/galon-masuk', [InventoryController::class, 'galonMasukStore']);
    Route::put('/galon-masuk/{id}', [InventoryController::class, 'galonMasukUpdate']);
    Route::delete('/galon-masuk/{id}', [InventoryController::class, 'galonMasukDelete']);
    
    Route::get('/galon-keluar', [InventoryController::class, 'galonKeluar']);
    Route::post('/galon-keluar', [InventoryController::class, 'galonKeluarStore']);
    Route::put('/galon-keluar/{id}', [InventoryController::class, 'galonKeluarUpdate']);
    Route::delete('/galon-keluar/{id}', [InventoryController::class, 'galonKeluarDelete']);
    
    Route::post('/contacts', [InventoryController::class, 'storeContact']);
    Route::delete('/contacts/{name}/{type}/{category}', [InventoryController::class, 'deleteContact']);
});
