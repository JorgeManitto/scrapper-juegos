<?php

use App\Http\Controllers\JuegoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JuegoController::class, 'index'])->name('juegos.index');