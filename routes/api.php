<?php

use App\Http\Controllers\Api\v1\StationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('auth.api_key')->group(function () {
    Route::get('/stations', [StationController::class, 'index']);
    Route::get('/station/{id}/last_5_minutes', [StationController::class, 'show']);
});
