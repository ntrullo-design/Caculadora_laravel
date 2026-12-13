<?php

use App\Http\Controllers\CalculadoraController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CalculadoraController::class, 'index'])
    ->name('home');

Route::get('/calculadora', [CalculadoraController::class, 'index'])
    ->name('calculadora.index');

Route::post('/calculadora', [CalculadoraController::class, 'calcular'])
    ->name('calculadora.calcular');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
