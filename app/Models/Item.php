<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Recurso de ejemplo (NEUTRO).
 *
 * Existe sólo como prueba de humo para confirmar que el sistema se ha levantado
 * correctamente. No es indicativo de la arquitectura ni del estilo que buscamos,
 * y no forma parte del dominio de la prueba (salas y reservas): el candidato
 * debe modelar ese dominio por su cuenta.
 */
class Item extends Model
{
    /**
     * Atributos asignables de forma masiva.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];
}
