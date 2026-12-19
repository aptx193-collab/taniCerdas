<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\MusimTanamController;
use App\Http\Controllers\BiayaPerawatanController;
use App\Http\Controllers\CatatanAiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('lahan', LahanController::class)->except('show');
    Route::resource('musim-tanam', MusimTanamController::class)
    ->parameters(['musim-tanam' => 'musim'])
    ->except('show');
    Route::post('musim-tanam/{musim}/selesai', [MusimTanamController::class, 'selesai'])->name('musim-tanam.selesai');
    Route::get('biaya/pilih', [BiayaPerawatanController::class, 'pilih'])->name('biaya.pilih');
    Route::resource('biaya', BiayaPerawatanController::class)->except('show');
    Route::resource('panen', PanenController::class)->except('show');
    Route::get('catat', [CatatanAiController::class, 'index'])->name('catat.index');
    Route::post('catat/proses', [CatatanAiController::class, 'proses'])->middleware('throttle:10,1')->name('catat.proses');
    Route::post('catat/simpan', [CatatanAiController::class, 'simpan'])->name('catat.simpan');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');

});

require __DIR__.'/auth.php';
