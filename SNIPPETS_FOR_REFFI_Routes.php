<?php
// ============================================================================
// FILE: routes/web.php
// INSTRUKSI: TAMBAHKAN route ini di dalam group middleware auth
// LOKASI: Setelah route dropdown-option yang sudah ada
// ============================================================================

// API untuk contact management (kemasan-keluar modal)
Route::post('/api/contacts', [InventoryController::class, 'storeContact'])->name('api.contacts.store');
Route::delete('/api/contacts/{name}/{type}/{category}', [InventoryController::class, 'deleteContact'])->name('api.contacts.delete');
