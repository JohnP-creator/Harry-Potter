<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HarryPotterController;

// Nivel 1: Página principal con las casas
Route::get('/', [HarryPotterController::class, 'index'])->name('home');

// Nivel 2: Personajes de una casa específica
Route::get('/house/{house}', [HarryPotterController::class, 'house'])->name('house');

// Nivel 3: Detalle completo de un personaje
Route::get('/character/{id}', [HarryPotterController::class, 'character'])->name('character');