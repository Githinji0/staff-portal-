<?php

use App\Http\Controllers\ExternalSyncController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('sync')->group(function () {
        Route::post('hris', [ExternalSyncController::class, 'hrisSync'])->name('api.sync.hris');
        Route::get('comms', [ExternalSyncController::class, 'commsSync'])->name('api.sync.comms');
        Route::get('itsm', [ExternalSyncController::class, 'itsmSync'])->name('api.sync.itsm');
    });
});
