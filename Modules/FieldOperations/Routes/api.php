<?php

use Illuminate\Support\Facades\Route;
use Modules\FieldOperations\Http\Controllers\Api\RouteController;
use Modules\FieldOperations\Http\Controllers\Api\InstallationController;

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

Route::prefix('field-operations')->middleware(['auth:api'])->group(function () {

    // Routes Management
    Route::prefix('routes')->group(function () {
        Route::get('/', [RouteController::class, 'index'])->name('field-operations.routes.index');
        Route::post('/', [RouteController::class, 'store'])->name('field-operations.routes.store');
        Route::get('/pending', [RouteController::class, 'pending'])->name('field-operations.routes.pending');
        Route::get('/by-zone/{zone}', [RouteController::class, 'byZone'])->name('field-operations.routes.by-zone');
        Route::get('/by-date', [RouteController::class, 'byDate'])->name('field-operations.routes.by-date');
        Route::get('/{id}', [RouteController::class, 'show'])->name('field-operations.routes.show');
        Route::put('/{id}', [RouteController::class, 'update'])->name('field-operations.routes.update');
        Route::delete('/{id}', [RouteController::class, 'destroy'])->name('field-operations.routes.destroy');
    });

    // Installations Management
    Route::prefix('installations')->group(function () {
        Route::get('/', [InstallationController::class, 'index'])->name('field-operations.installations.index');
        Route::post('/', [InstallationController::class, 'store'])->name('field-operations.installations.store');
        Route::get('/statistics', [InstallationController::class, 'statistics'])->name('field-operations.installations.statistics');
        Route::get('/technician/{technicianId}', [InstallationController::class, 'byTechnician'])->name('field-operations.installations.by-technician');
        Route::get('/technician/{technicianId}/today', [InstallationController::class, 'todayByTechnician'])->name('field-operations.installations.today-by-technician');
        Route::get('/{id}', [InstallationController::class, 'show'])->name('field-operations.installations.show');
        Route::put('/{id}', [InstallationController::class, 'update'])->name('field-operations.installations.update');
        Route::delete('/{id}', [InstallationController::class, 'destroy'])->name('field-operations.installations.destroy');

        // Installation Actions
        Route::post('/{id}/start', [InstallationController::class, 'start'])->name('field-operations.installations.start');
        Route::post('/{id}/complete', [InstallationController::class, 'complete'])->name('field-operations.installations.complete');
        Route::post('/{id}/cancel', [InstallationController::class, 'cancel'])->name('field-operations.installations.cancel');
        Route::post('/{id}/reschedule', [InstallationController::class, 'reschedule'])->name('field-operations.installations.reschedule');

        // Equipment and Materials
        Route::post('/{id}/equipment', [InstallationController::class, 'addEquipment'])->name('field-operations.installations.add-equipment');
        Route::post('/{id}/materials', [InstallationController::class, 'addMaterials'])->name('field-operations.installations.add-materials');

        // Photos
        Route::post('/{id}/photos', [InstallationController::class, 'uploadPhoto'])->name('field-operations.installations.upload-photo');
    });
});