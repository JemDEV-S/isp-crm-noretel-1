<?php

use Illuminate\Support\Facades\Route;
use Modules\NetworkInfrastructure\Http\Controllers\Web\NodeWebController;
use Modules\NetworkInfrastructure\Http\Controllers\Web\EquipmentWebController;
use Modules\NetworkInfrastructure\Http\Controllers\Web\AlertWebController;
use Modules\NetworkInfrastructure\Http\Controllers\Web\DashboardWebController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth'])->prefix('network-infrastructure')->name('network-infrastructure.')->group(function() {

    // Dashboard
    Route::get('/', [DashboardWebController::class, 'index'])->name('dashboard');

    // Nodes Routes
    Route::resource('nodes', NodeWebController::class);

    // Equipment Routes
    Route::resource('equipment', EquipmentWebController::class);

    // Alerts Routes
    Route::prefix('alerts')->name('alerts.')->group(function () {
        Route::get('/', [AlertWebController::class, 'index'])->name('index');
        Route::get('/{id}', [AlertWebController::class, 'show'])->name('show');
        Route::post('/{id}/acknowledge', [AlertWebController::class, 'acknowledge'])->name('acknowledge');
        Route::post('/{id}/resolve', [AlertWebController::class, 'resolve'])->name('resolve');
        Route::post('/{id}/close', [AlertWebController::class, 'close'])->name('close');
    });
});
