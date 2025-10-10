<?php

use Illuminate\Support\Facades\Route;
use Modules\Publikasi\Http\Controllers\ArtikelController;
use Modules\Publikasi\Http\Controllers\EbookController;
use Modules\Publikasi\Http\Controllers\GaleriController;
use Modules\Publikasi\Http\Controllers\KategoriArtikelController;
use Modules\Publikasi\Http\Controllers\KategoriEbookController;

Route::prefix('publikasi')->middleware('auth')->group(function () {

  Route::get('/kategori_artikel', [KategoriArtikelController::class, 'index'])->name('kategori_artikel.index');
  Route::get('/kategori_artikel/create', [KategoriArtikelController::class, 'create'])->name('kategori_artikel.create');
  Route::get('/kategori_artikel/{uuid}', [KategoriArtikelController::class, 'edit'])->name('kategori_artikel.edit');
  Route::post('/kategori_artikel/store', [KategoriArtikelController::class, 'store'])->name('kategori_artikel.store');
  Route::delete('/kategori_artikel/{id}/del', [KategoriArtikelController::class, 'destroy'])->name('kategori_artikel.destroy');

  Route::get('/kategori_ebook', [KategoriEbookController::class, 'index'])->name('kategori_ebook.index');
  Route::get('/kategori_ebook/create', [KategoriEbookController::class, 'create'])->name('kategori_ebook.create');
  Route::get('/kategori_ebook/{uuid}', [KategoriEbookController::class, 'edit'])->name('kategori_ebook.edit');
  Route::post('/kategori_ebook/store', [KategoriEbookController::class, 'store'])->name('kategori_ebook.store');
  Route::delete('/kategori_ebook/{id}/del', [KategoriEbookController::class, 'destroy'])->name('kategori_ebook.destroy');

  Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
  Route::get('/artikel/create', [ArtikelController::class, 'create'])->name('artikel.create');
  Route::get('/artikel/{uuid}', [ArtikelController::class, 'edit'])->name('artikel.edit');
  Route::post('/artikel/store', [ArtikelController::class, 'store'])->name('artikel.store');
  Route::delete('/artikel/{id}/del', [ArtikelController::class, 'destroy'])->name('artikel.destroy');

  Route::get('/ebook', [EbookController::class, 'index'])->name('ebook.index');
  Route::get('/ebook/create', [EbookController::class, 'create'])->name('ebook.create');
  Route::get('/ebook/{uuid}', [EbookController::class, 'edit'])->name('ebook.edit');
  Route::post('/ebook/store', [EbookController::class, 'store'])->name('ebook.store');
  Route::delete('/ebook/{id}/del', [EbookController::class, 'destroy'])->name('ebook.destroy');

  Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
  Route::get('/galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
  Route::get('/galeri/{uuid}', [GaleriController::class, 'edit'])->name('galeri.edit');
  Route::post('/galeri/store', [GaleriController::class, 'store'])->name('galeri.store');
  Route::delete('/galeri/{id}/del', [GaleriController::class, 'destroy'])->name('galeri.destroy');


});
