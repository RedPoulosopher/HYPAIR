<?php

use App\Http\Controllers\ControllerAccesAPIController;
use Illuminate\Support\Facades\Route;

Route::middleware(['badgeuse', 'throttle:120,1'])->prefix("badgeuse")->group(function () {
    Route::get('/users', [ControllerAccesAPIController::class, 'users_list']);
    Route::post('/releves', [ControllerAccesAPIController::class, 'store_releve']);
    Route::post('/releves/batch', [ControllerAccesAPIController::class, 'batch']);
    Route::post('/heartbeat', [ControllerAccesAPIController::class, 'store_heartbeat']);
    Route::get('/demande-distance', [ControllerAccesAPIController::class, 'demande_distance']);
});
