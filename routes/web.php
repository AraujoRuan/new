<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParceiroController;
use App\Http\Controllers\PremioController;
use App\Http\Controllers\PontoController;
use App\Http\Controllers\ResgateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rotas para Parceiros
    Route::get('/parceiros/buscar', [ParceiroController::class, 'buscar'])->name('parceiros.buscar');
    Route::resource('parceiros', ParceiroController::class);

    // Rotas para Prêmios
    Route::resource('premios', PremioController::class);

    // Rotas para Pontos
    Route::resource('pontos', PontoController::class);

    // Rotas para Resgates
    Route::post('/resgates/{resgate}/status', [ResgateController::class, 'updateStatus'])->name('resgates.updateStatus');
    Route::resource('resgates', ResgateController::class);
});

require __DIR__.'/auth.php';