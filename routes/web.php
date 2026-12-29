<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservasiController;

Route::get('/', [ReservasiController::class, 'index'])
    ->name('reservasi.index');

Route::post('/reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store');

Route::delete('/reservasi/{id}', [ReservasiController::class, 'destroy'])
    ->name('reservasi.destroy');
    
Route::patch('/reservasi/{id}/status', [ReservasiController::class, 'updateStatus'])
    ->name('reservasi.updateStatus');
