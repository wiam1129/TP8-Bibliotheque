<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivreController;

Route::get('/livres', [LivreController::class, 'index']);

Route::get('/livres/{livre}', [LivreController::class, 'show']);

Route::post('/livres', [LivreController::class, 'store']);