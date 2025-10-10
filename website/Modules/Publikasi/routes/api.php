<?php

use Illuminate\Support\Facades\Route;
use Modules\Publikasi\Http\Controllers\PublikasiController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('publikasis', PublikasiController::class)->names('publikasi');
});
