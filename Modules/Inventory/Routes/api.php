<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\EquipmentController;
use Modules\Inventory\Http\Controllers\MaterialController;
use Modules\Inventory\Http\Controllers\MaintenanceController;
use Modules\Inventory\Http\Controllers\MaintenanceTypeController;

/*
|--------------------------------------------------------------------------
| API Routes - Inventory Module
|--------------------------------------------------------------------------
|
| Rutas API para el módulo de Inventario y Recursos
|
*/

Route::prefix('inventory')->group(function () {

    // Equipment Routes
    Route::prefix('equipment')->group(function () {
        Route::get('/', [EquipmentController::class, 'index']);
        Route::post('/', [EquipmentController::class, 'store']);
        Route::get('/available', [EquipmentController::class, 'available']);
        Route::get('/low-stock', [EquipmentController::class, 'lowStock']);
        Route::get('/stock-alerts', [EquipmentController::class, 'stockAlerts']);
        Route::get('/type/{type}', [EquipmentController::class, 'byType']);
        Route::get('/{id}', [EquipmentController::class, 'show']);
        Route::put('/{id}', [EquipmentController::class, 'update']);
        Route::delete('/{id}', [EquipmentController::class, 'destroy']);
        Route::post('/{id}/adjust-stock', [EquipmentController::class, 'adjustStock']);
    });

    // Material Routes
    Route::prefix('materials')->group(function () {
        Route::get('/', [MaterialController::class, 'index']);
        Route::post('/', [MaterialController::class, 'store']);
        Route::get('/low-stock', [MaterialController::class, 'lowStock']);
        Route::get('/inventory-value', [MaterialController::class, 'inventoryValue']);
        Route::get('/stock-alerts', [MaterialController::class, 'stockAlerts']);
        Route::get('/type/{type}', [MaterialController::class, 'byType']);
        Route::get('/{id}', [MaterialController::class, 'show']);
        Route::put('/{id}', [MaterialController::class, 'update']);
        Route::delete('/{id}', [MaterialController::class, 'destroy']);
        Route::post('/{id}/adjust-stock', [MaterialController::class, 'adjustStock']);
    });

    // Maintenance Routes
    Route::prefix('maintenances')->group(function () {
        Route::get('/', [MaintenanceController::class, 'index']);
        Route::post('/', [MaintenanceController::class, 'store']);
        Route::get('/scheduled', [MaintenanceController::class, 'scheduled']);
        Route::get('/overdue', [MaintenanceController::class, 'overdue']);
        Route::get('/upcoming', [MaintenanceController::class, 'upcoming']);
        Route::get('/statistics', [MaintenanceController::class, 'statistics']);
        Route::get('/equipment/{equipmentId}', [MaintenanceController::class, 'byEquipment']);
        Route::get('/{id}', [MaintenanceController::class, 'show']);
        Route::put('/{id}', [MaintenanceController::class, 'update']);
        Route::delete('/{id}', [MaintenanceController::class, 'destroy']);
        Route::post('/{id}/complete', [MaintenanceController::class, 'complete']);
        Route::post('/{id}/start', [MaintenanceController::class, 'start']);
        Route::post('/{id}/cancel', [MaintenanceController::class, 'cancel']);
    });

    // Maintenance Type Routes
    Route::prefix('maintenance-types')->group(function () {
        Route::get('/', [MaintenanceTypeController::class, 'index']);
        Route::post('/', [MaintenanceTypeController::class, 'store']);
        Route::get('/active', [MaintenanceTypeController::class, 'active']);
        Route::get('/{id}', [MaintenanceTypeController::class, 'show']);
        Route::put('/{id}', [MaintenanceTypeController::class, 'update']);
        Route::delete('/{id}', [MaintenanceTypeController::class, 'destroy']);
    });
});
