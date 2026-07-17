<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\Repositories;

use App\Core\Reservation\Domain\Entities\Reservation;
use App\Core\Reservation\Shared\ReservationUuid;

interface ReservationRepository
{
    public function search(ReservationUuid $uuid): ?Reservation;
    public function save(Reservation $reservation): void;
}
