<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('game'))->name('home');

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game}', [GameController::class, 'show'])
    ->whereNumber('game')
    ->name('games.show');

Route::post('/games', [GameController::class, 'store'])->name('games.store');
Route::post('/step/{game}', [GameController::class, 'step'])
    ->whereNumber('game')
    ->name('games.step');
