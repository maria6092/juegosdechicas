<?php

use App\Http\Controllers\VideojuegoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/videojuegos');

// index, create, store, edit, update, destroy (no hay vista "show")
Route::resource('videojuegos', VideojuegoController::class)->except(['show']);
