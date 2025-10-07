<?php

use Illuminate\Support\Facades\Route;
use Modules\Kaderisasi\Http\Controllers\KaderisasiController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('kaderisasis', KaderisasiController::class)->names('kaderisasi');
});
