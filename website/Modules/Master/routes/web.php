<?php

use Illuminate\Support\Facades\Route;
use Modules\Master\Http\Controllers\KategoriAgendaController;
use Modules\Master\Http\Controllers\KomisariatController;
use Modules\Master\Http\Controllers\LevelKaderisasiController;
use Modules\Master\Http\Controllers\RayonController;
use Modules\Master\Http\Controllers\StatusLembagaController;
use Modules\Master\Http\Controllers\TahunController;
use Modules\Master\Http\Controllers\TemplateCrudController;

Route::prefix('master')->middleware('auth')->group(function () {
    Route::get('/level-kaderisasi', [LevelKaderisasiController::class, 'index'])->name('level_kaderisasi.index');
    Route::get('/level-kaderisasi/create', [LevelKaderisasiController::class, 'create'])->name('level_kaderisasi.create');
    Route::get('/level-kaderisasi/{uuid}', [LevelKaderisasiController::class, 'edit'])->name('level_kaderisasi.edit');
    Route::post('/level-kaderisasi/store', [LevelKaderisasiController::class, 'store'])->name('level_kaderisasi.store');
    Route::delete('/level-kaderisasi/{id}/del', [LevelKaderisasiController::class, 'destroy'])
        ->name('level_kaderisasi.destroy');

    Route::get('/komisariat', [KomisariatController::class, 'index'])->name('komisariat.index');
    Route::get('/komisariat/create', [KomisariatController::class, 'create'])->name('komisariat.create');
    Route::get('/komisariat/{uuid}', [KomisariatController::class, 'edit'])->name('komisariat.edit');
    Route::post('/komisariat/store', [KomisariatController::class, 'store'])->name('komisariat.store');
    Route::delete('/komisariat/{id}/del', [KomisariatController::class, 'destroy'])->name('komisariat.destroy');

    Route::get('/rayon', [RayonController::class, 'index'])->name('rayon.index');
    Route::get('/rayon/create', [RayonController::class, 'create'])->name('rayon.create');
    Route::get('/rayon/{uuid}', [RayonController::class, 'edit'])->name('rayon.edit');
    Route::post('/rayon/store', [RayonController::class, 'store'])->name('rayon.store');
    Route::delete('/rayon/{id}/del', [RayonController::class, 'destroy'])->name('rayon.destroy');

    Route::get('/kategori', [KategoriAgendaController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [KategoriAgendaController::class, 'create'])->name('kategori.create');
    Route::get('/kategori/{uuid}', [KategoriAgendaController::class, 'edit'])->name('kategori.edit');
    Route::post('/kategori/store', [KategoriAgendaController::class, 'store'])->name('kategori.store');
    Route::delete('/kategori/{id}/del', [KategoriAgendaController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/tahun', [TahunController::class, 'index'])->name('tahun.index');
    Route::get('/tahun/create', [TahunController::class, 'create'])->name('tahun.create');
    Route::get('/tahun/{uuid}', [TahunController::class, 'edit'])->name('tahun.edit');
    Route::post('/tahun/store', [TahunController::class, 'store'])->name('tahun.store');
    Route::delete('/tahun/{id}/del', [TahunController::class, 'destroy'])->name('tahun.destroy');

    Route::get('/status_lembaga', [StatusLembagaController::class, 'index'])->name('status_lembaga.index');
    Route::get('/status_lembaga/create', [StatusLembagaController::class, 'create'])->name('status_lembaga.create');
    Route::get('/status_lembaga/{uuid}', [StatusLembagaController::class, 'edit'])->name('status_lembaga.edit');
    Route::post('/status_lembaga/store', [StatusLembagaController::class, 'store'])->name('status_lembaga.store');
    Route::delete('/status_lembaga/{id}/del', [StatusLembagaController::class, 'destroy'])->name('status_lembaga.destroy');

    Route::get('/template_crud', [TemplateCrudController::class, 'index'])->name('template_crud.index');
    Route::get('/template_crud/data', [TemplateCrudController::class, 'data'])->name('template_crud.data');
    Route::get('/template_crud/create', [TemplateCrudController::class, 'create'])->name('template_crud.create');
    Route::get('/template_crud/{uuid}', [TemplateCrudController::class, 'edit'])->name('template_crud.edit');
    Route::get('/template_crud/lap/{uuid}', [TemplateCrudController::class, 'laporan'])->name('template_crud.laporan');
    Route::get('/template_crud/show/{uuid}', [TemplateCrudController::class, 'show'])->name('template_crud.show');
    Route::get('/template_crud/update/{uuid}', [TemplateCrudController::class, 'update'])->name('template_crud.update');
    Route::post('/template_crud/store', [TemplateCrudController::class, 'store'])->name('template_crud.store');
    Route::delete('/template_crud/{id}/del', [TemplateCrudController::class, 'destroy'])->name('template_crud.destroy');

});
