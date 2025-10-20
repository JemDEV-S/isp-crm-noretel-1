<?php

use Illuminate\Support\Facades\Route;
use Modules\NetworkInfrastructure\Http\Controllers\NodeController;
use Modules\NetworkInfrastructure\Http\Controllers\NetworkEquipmentController;
use Modules\NetworkInfrastructure\Http\Controllers\NetworkAlertController;
use Modules\NetworkInfrastructure\Http\Controllers\NetworkMonitoringController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('network-infrastructure')->group(function () {

    // Nodes Routes
    Route::apiResource('nodes', NodeController::class);

    // Network Equipment Routes
    Route::apiResource('equipment', NetworkEquipmentController::class);

    // Network Alerts Routes
    Route::prefix('alerts')->group(function () {
        Route::get('/', [NetworkAlertController::class, 'index']);
        Route::post('/', [NetworkAlertController::class, 'store']);
        Route::get('/open', [NetworkAlertController::class, 'getOpenAlerts']);
        Route::get('/{id}', [NetworkAlertController::class, 'show']);
        Route::put('/{id}', [NetworkAlertController::class, 'update']);
        Route::delete('/{id}', [NetworkAlertController::class, 'destroy']);
        Route::patch('/{id}/acknowledge', [NetworkAlertController::class, 'acknowledge']);
        Route::patch('/{id}/resolve', [NetworkAlertController::class, 'resolve']);
        Route::patch('/{id}/close', [NetworkAlertController::class, 'close']);
    });

    // Network Monitoring Routes
    Route::apiResource('monitoring', NetworkMonitoringController::class);
});