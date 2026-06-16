<?php

use App\Http\Controllers\ItemController;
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
