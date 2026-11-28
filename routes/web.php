<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\PrediksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/prediksi/create', [PrediksiController::class, 'create'])->name('prediksi.create');
Route::post('/prediksi', [PrediksiController::class, 'store'])->name('prediksi.store');
Route::get('/prediksi', [PrediksiController::class, 'index'])->name('prediksi.index');
Route::get('/prediksi/{id}', [PrediksiController::class, 'show'])->whereNumber('id')->name('prediksi.show');
Route::delete('/prediksi/{id}', [PrediksiController::class, 'destroy'])->whereNumber('id')->name('prediksi.destroy');

Route::get('/laptop', [LaptopController::class, 'index'])->name('laptop.index');
Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
