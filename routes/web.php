<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KoordinatorController;
use App\Http\Controllers\PublicShareController;
use App\Http\Controllers\RtController;
use Illuminate\Support\Facades\Route;

Route::get('/share/all/{token}', [PublicShareController::class, 'all'])->name('share.all');
Route::get('/share/rt/{token}', [PublicShareController::class, 'rt'])->name('share.rt');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [RtController::class, 'index'])->name('rt.index');
    Route::get('/daftar-rt', [RtController::class, 'daftar'])->name('rt.daftar');
    Route::get('/daftar-koordinator', [KoordinatorController::class, 'index'])->name('koordinator.index');

    Route::post('/rt/share/regenerate', [RtController::class, 'regenerateGlobalShare'])->name('rt.share.regenerate');
    Route::post('/rt/{rt}/share/regenerate', [RtController::class, 'regenerateShare'])->name('rt.share.regenerate.single');
    Route::post('/rt/{rt}/kosongkan', [RtController::class, 'kosongkan'])->name('rt.kosongkan');
    Route::resource('rt', RtController::class)->except(['index', 'show']);

    Route::resource('koordinator', KoordinatorController::class)
        ->except(['index', 'show'])
        ->parameters(['koordinator' => 'koordinator']);

    Route::get('anggota/import', [AnggotaController::class, 'importForm'])->name('anggota.import.form');
    Route::post('anggota/import', [AnggotaController::class, 'import'])->name('anggota.import');
    Route::get('anggota/template', [AnggotaController::class, 'template'])->name('anggota.import.template');
    Route::post('anggota/bulk-move', [AnggotaController::class, 'bulkMove'])->name('anggota.bulk-move');
    Route::resource('anggota', AnggotaController::class)
        ->except(['index', 'show'])
        ->parameters(['anggota' => 'anggota']);
});
