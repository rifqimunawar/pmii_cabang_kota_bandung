<?php

use Illuminate\Support\Facades\Route;
use Modules\Kaderisasi\Http\Controllers\AgendaController;
use Modules\Kaderisasi\Http\Controllers\KaderController;

Route::prefix('kaderisasi')->middleware('auth')->group(function () {

    Route::get('/kader', [KaderController::class, 'index'])->name('kader.index');
    Route::get('/kader/create', [KaderController::class, 'create'])->name('kader.create');
    Route::get('/kader/{uuid}', [KaderController::class, 'edit'])->name('kader.edit');
    Route::post('/kader/store', [KaderController::class, 'store'])->name('kader.store');
    Route::delete('/kader/{id}/del', [KaderController::class, 'destroy'])->name('kader.destroy');
    Route::get('/kader/export/excel', [KaderController::class, 'export'])->name('kader.export.excel');
    Route::get('/kader/export/pdf', [KaderController::class, 'pdf'])->name('kader.export.pdf');
    Route::get('/kader/export/print', [KaderController::class, 'print'])->name('kader.export.print');
    Route::get('/kader/import/excel', [KaderController::class, 'importExcel'])->name('kader.import.excel');
    Route::post('/kader/import/excel', [KaderController::class, 'importExcelStore'])->name('kader.import.excel.store');

    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::get('/agenda/data', [AgendaController::class, 'data'])->name('agenda.data');
    Route::get('/agenda/create', [AgendaController::class, 'create'])->name('agenda.create');
    Route::get('/agenda/{uuid}', [AgendaController::class, 'edit'])->name('agenda.edit');
    Route::get('/agenda/lap/{uuid}', [AgendaController::class, 'laporan'])->name('agenda.laporan');
    Route::get('/agenda/show/{uuid}', [AgendaController::class, 'show'])->name('agenda.show');
    Route::get('/agenda/update/{uuid}', [AgendaController::class, 'update'])->name('agenda.update');
    Route::post('/agenda/store', [AgendaController::class, 'store'])->name('agenda.store');
    Route::delete('/agenda/{id}/del', [AgendaController::class, 'destroy'])->name('agenda.destroy');

});
Route::get('/ajx_get/rayon_by_komi/{id}', [KaderController::class, 'get_rayon_by_komi']);
