<?php

use App\Http\Controllers\CafeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CafeController::class, 'index'])->name('cafe.index');

Route::post('/reservations', [CafeController::class, 'storeReservation'])->name('reservations.store');

Route::patch('/reservations/{reservation}/status', [CafeController::class, 'updateStatus'])
    ->name('reservations.updateStatus');

Route::patch('/tables/{cafeTable}/status', [CafeController::class, 'updateTableStatus'])
    ->name('tables.updateStatus');

Route::post('/games', [CafeController::class, 'storeGame'])
    ->name('games.store');

Route::patch('/games/{boardGame}', [CafeController::class, 'updateGame'])
    ->name('games.update');