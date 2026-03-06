<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinoController;
use App\Http\Controllers\ReservaController; 


Route::get('/destinos', [DestinoController::class, 'index']);
Route::get('/destinos/create', [DestinoController::class, 'create']);
Route::post('/destinos', [DestinoController::class, 'store']);
Route::get('/destinos/show/{destino}', [DestinoController::class, 'show']);
Route::get('/destinos/edit/{destino}', [DestinoController::class, 'edit']);
Route::put('/destinos/update/{destino}', [DestinoController::class, 'update']);
Route::delete('/destinos/delete/{destino}', [DestinoController::class, 'destroy']);    



// Rotas para reservas
Route::get('/reservas', [ReservaController::class, 'index']);
Route::get('/reservas/create', [ReservaController::class, 'create']);
Route::post('/reservas', [ReservaController::class, 'store']);
Route::get('/reservas/show/{reserva}', [ReservaController::class, 'show']);
Route::get('/reservas/edit/{reserva}', [ReservaController::class, 'edit']);
Route::put('/reservas/update/{reserva}', [ReservaController::class, 'update']);   
Route::delete('/reservas/delete/{reserva}', [ReservaController::class, 'destroy']);   

