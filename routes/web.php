<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\MusimTanamController;
use App\Http\Controllers\BiayaPerawatanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('lahan', LahanController::class)->except('show');
    Route::resource('musim-tanam', MusimTanamController::class)
    ->parameters(['musim-tanam' => 'musim'])
    ->except('show');
    Route::get('biaya/pilih', [BiayaPerawatanController::class, 'pilih'])->name('biaya.pilih');
    Route::resource('biaya', BiayaPerawatanController::class)->except('show');
});

require __DIR__.'/auth.php';
