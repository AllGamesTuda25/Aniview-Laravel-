<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Página inicial
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('animes.index');
});

/*
|--------------------------------------------------------------------------
| Animes (CRUD)
|--------------------------------------------------------------------------
*/
Route::resource('animes', AnimeController::class);

/*
|--------------------------------------------------------------------------
| Reviews
|--------------------------------------------------------------------------
| Apenas POST (não existe GET para review)
*/
Route::post('/animes/{anime}/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store');

