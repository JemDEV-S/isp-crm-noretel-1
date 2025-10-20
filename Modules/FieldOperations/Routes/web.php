<?php

use Illuminate\Support\Facades\Route;
use Modules\FieldOperations\Http\Controllers\RouteController;
use Modules\FieldOperations\Http\Controllers\InstallationController;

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

Route::prefix('field-operations')->middleware(['auth'])->group(function() {

    // Routes Management
    Route::prefix('routes')->name('field-operations.routes.')->group(function() {
        Route::get('/', [RouteController::class, 'index'])->name('index');
        Route::get('/create', [RouteController::class, 'create'])->name('create');
        Route::post('/', [RouteController::class, 'store'])->name('store');
        Route::get('/{id}', [RouteController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [RouteController::class, 'edit'])->name('edit');
        Route::put('/{id}', [RouteController::class, 'update'])->name('update');
        Route::delete('/{id}', [RouteController::class, 'destroy'])->name('destroy');
    });

    // Installations Management
    Route::prefix('installations')->name('field-operations.installations.')->group(function() {
        Route::get('/', [InstallationController::class, 'index'])->name('index');
        Route::get('/create', [InstallationController::class, 'create'])->name('create');
        Route::post('/', [InstallationController::class, 'store'])->name('store');
        Route::get('/{id}', [InstallationController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [InstallationController::class, 'edit'])->name('edit');
        Route::put('/{id}', [InstallationController::class, 'update'])->name('update');
        Route::delete('/{id}', [InstallationController::class, 'destroy'])->name('destroy');

        // Installation Actions
        Route::post('/{id}/start', [InstallationController::class, 'start'])->name('start');
        Route::post('/{id}/cancel', [InstallationController::class, 'cancel'])->name('cancel');
    });
});
