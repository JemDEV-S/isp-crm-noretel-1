<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\InventoryWebController;

/*
|--------------------------------------------------------------------------
| Web Routes - Inventory Module
|--------------------------------------------------------------------------
|
| Rutas web para el módulo de Inventario y Recursos
|
*/

Route::prefix('inventory')->name('inventory.')->group(function() {

    // Dashboard
    Route::get('/', [InventoryWebController::class, 'dashboard'])->name('dashboard');

    // Equipment Routes
    Route::prefix('equipment')->name('equipment.')->group(function() {
        Route::get('/', [InventoryWebController::class, 'equipmentIndex'])->name('index');
        Route::get('/low-stock', [InventoryWebController::class, 'equipmentLowStock'])->name('low-stock');
        Route::get('/{id}', [InventoryWebController::class, 'equipmentShow'])->name('show');
        // Placeholder routes para create y edit (implementar después)
        Route::get('/create', function() { return 'Create Equipment Form'; })->name('create');
        Route::get('/{id}/edit', function($id) { return 'Edit Equipment Form'; })->name('edit');
    });

    // Materials Routes
    Route::prefix('materials')->name('materials.')->group(function() {
        Route::get('/', [InventoryWebController::class, 'materialsIndex'])->name('index');
        Route::get('/low-stock', [InventoryWebController::class, 'materialsLowStock'])->name('low-stock');
        // Placeholder routes para create, show y edit (implementar después)
        Route::get('/create', function() { return 'Create Material Form'; })->name('create');
        Route::get('/{id}', function($id) { return 'Show Material'; })->name('show');
        Route::get('/{id}/edit', function($id) { return 'Edit Material Form'; })->name('edit');
    });

    // Maintenances Routes
    Route::prefix('maintenances')->name('maintenances.')->group(function() {
        Route::get('/', [InventoryWebController::class, 'maintenancesIndex'])->name('index');
        Route::get('/overdue', [InventoryWebController::class, 'maintenancesOverdue'])->name('overdue');
        Route::get('/upcoming', [InventoryWebController::class, 'maintenancesUpcoming'])->name('upcoming');
        Route::get('/{id}', [InventoryWebController::class, 'maintenancesShow'])->name('show');
        Route::post('/{id}/start', [InventoryWebController::class, 'maintenancesStart'])->name('start');
        // Placeholder routes para create y edit (implementar después)
        Route::get('/create', function() { return 'Create Maintenance Form'; })->name('create');
        Route::get('/{id}/edit', function($id) { return 'Edit Maintenance Form'; })->name('edit');
    });
});
