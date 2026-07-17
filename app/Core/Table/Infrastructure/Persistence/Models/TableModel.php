<?php

declare(strict_types=1);

namespace App\Core\Table\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;

final class TableModel extends Model
{
    protected $table = 'tables';

    protected $fillable = [
        'id',
        'name',
        'capacity',
        'location',
        'active'
    ];

    public $timestamps = false;
}
