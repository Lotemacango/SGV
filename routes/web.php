<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ViagemController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('clientes', ClienteController::class);
Route::resource('viagens', ViagemController::class)
    ->parameters(['viagens' => 'viagem']);

Route::get('relatorios/viagens', [ViagemController::class, 'relatorioViagens'])
    ->name('relatorios.viagens');
