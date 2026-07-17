<?php

declare(strict_types=1);

namespace App\Core\Reservation\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;

final class ReservationModel extends Model
{
    protected $table = 'reservations';

    protected $fillable = [
        'uuid',
        'table_uuid',
        'customer_name',
        'date_time',
        'guests',
        'status',
        'notes'
    ];

    public $timestamps = false;
}
