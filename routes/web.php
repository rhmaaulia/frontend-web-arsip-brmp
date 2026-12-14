<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\JraController;
use App\Http\Controllers\KlasifikasiController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/login', 'auth.login')->name('login');
Route::get('/arsip-aktif', [ArsipController::class, 'indexAktif'])->name('arsip.aktif');
Route::get('/arsip-inaktif', [ArsipController::class, 'indexInaktif'])->name('arsip.inaktif');
Route::view('/arsip-inaktif/detail', 'arsip.inaktif-show')->name('arsip.inaktif.show');
Route::view('/arsip-detail', 'arsip.inaktif-show')->name('arsip.detail');
Route::view('/usul-serah', 'arsip.usul-serah')->name('arsip.usul-serah');
Route::view('/usul-musnah', 'arsip.usul-musnah')->name('arsip.usul-musnah');
Route::view('/arsip-serah', 'arsip.arsip-serah')->name('arsip.serah');
Route::view('/arsip-musnah', 'arsip.arsip-musnah')->name('arsip.musnah');
Route::get('/arsip/input', [ArsipController::class, 'create'])->name('arsip.create');
Route::post('/arsip/input', [ArsipController::class, 'store'])->name('arsip.store');
Route::get('/arsip/{id}', [ArsipController::class, 'show'])->whereNumber('id')->name('arsip.show');
Route::delete('/arsip/{id}', [ArsipController::class, 'destroy'])->whereNumber('id')->name('arsip.destroy');
Route::post('/arsip/{id}/isi-berkas', [ArsipController::class, 'storeIsiBerkas'])->whereNumber('id')->name('arsip.isi.store');
Route::delete('/arsip/{id}/isi-berkas/{itemIndex}', [ArsipController::class, 'destroyIsiBerkas'])
    ->whereNumber(['id', 'itemIndex'])
    ->name('arsip.isi.destroy');

Route::get('/jra/input', [JraController::class, 'create'])->name('jra.create');
Route::post('/jra/input', [JraController::class, 'store'])->name('jra.store');
Route::delete('/jra/input/{index}', [JraController::class, 'destroy'])->name('jra.destroy');

Route::get('/kode-klasifikasi/input', [KlasifikasiController::class, 'create'])->name('klasifikasi.create');
Route::post('/kode-klasifikasi/input', [KlasifikasiController::class, 'store'])->name('klasifikasi.store');
Route::delete('/kode-klasifikasi/input/{index}', [KlasifikasiController::class, 'destroy'])->name('klasifikasi.destroy');
