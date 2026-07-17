<?php

use App\Core\Reservation\Infrastructure\Http\Controllers\ReservationController;
use App\Http\Controllers\ItemController;
use App\Core\Table\Infrastructure\Http\Controllers\TableController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Estas rutas se cargan con el prefijo "/api". El recurso "Item" existe
| únicamente como prueba de humo (no es indicativo de la arquitectura ni del
| estilo que buscamos): el candidato debe diseñar aquí las rutas del dominio
| de la prueba (salas y reservas).
|
*/

Route::get('/items', [ItemController::class, 'index']);

Route::post('/reservations/create', [ReservationController::class, 'create']);
Route::get('/reservations/{uuid}', [ReservationController::class, 'search']);
Route::patch('/reservations/{uuid}/confirm', [ReservationController::class, 'confirm']);
Route::patch('/reservations/{uuid}/cancel', [ReservationController::class, 'cancel']);

Route::post('/tables/create', [TableController::class, 'create']);
Route::get('/tables/{id}', [TableController::class, 'search']);
