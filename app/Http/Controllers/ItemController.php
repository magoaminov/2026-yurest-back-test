<?php

namespace App\Http\Controllers;

use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ItemController extends Controller
{
    /**
     * Devuelve el listado de items.
     *
     * Endpoint de ejemplo (GET /api/items). Es solo una prueba de humo para
     * comprobar que el sistema responde; no es indicativo de la arquitectura ni
     * del estilo que buscamos.
     */
    public function index(): AnonymousResourceCollection
    {
        $items = Item::query()->latest()->get();

        return ItemResource::collection($items);
    }
}
