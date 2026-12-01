<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\KoordinatorController;
use App\Http\Controllers\RtController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RtController::class, 'index'])->name('rt.index');
Route::get('/daftar-rt', [RtController::class, 'daftar'])->name('rt.daftar');

Route::post('/rt/{rt}/kosongkan', [RtController::class, 'kosongkan'])->name('rt.kosongkan');
Route::resource('rt', RtController::class)->except(['index', 'show']);
Route::get('/daftar-koordinator', [KoordinatorController::class, 'index'])->name('koordinator.index');
Route::resource('koordinator', KoordinatorController::class)
    ->except(['index', 'show'])
    ->parameters(['koordinator' => 'koordinator']);
Route::get('anggota/import', [AnggotaController::class, 'importForm'])->name('anggota.import.form');
Route::post('anggota/import', [AnggotaController::class, 'import'])->name('anggota.import');
Route::get('anggota/template', [AnggotaController::class, 'template'])->name('anggota.import.template');
Route::resource('anggota', AnggotaController::class)
    ->except(['index', 'show'])
    ->parameters(['anggota' => 'anggota']);
