<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LogAiController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\BiayaPerawatanController;
use App\Http\Controllers\CatatanAiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MusimTanamController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\HanyaAdmin;
use App\Http\Middleware\HanyaPetani;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Akun: untuk semua peran.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur petani. Admin dialihkan ke Ringkasan admin.
    Route::middleware(HanyaPetani::class)->group(function () {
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

    // Halaman admin: petani mendapat 403.
    Route::middleware(HanyaAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('log-ai', [LogAiController::class, 'index'])->name('log-ai.index');
    });
});

require __DIR__.'/auth.php';