<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ViagemController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('clientes', ClienteController::class);
Route::resource('viagens', ViagemController::class)
    ->parameters(['viagens' => 'viagem']);

Route::get('relatorios/viagens', [ViagemController::class, 'relatorioViagens'])
    ->name('relatorios.viagens');
