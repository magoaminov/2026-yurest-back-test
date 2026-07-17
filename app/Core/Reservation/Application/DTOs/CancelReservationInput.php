<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\DTOs;

final class CancelReservationInput
{
    public function __construct(
        public readonly string $uuid,
    ) {}
}
