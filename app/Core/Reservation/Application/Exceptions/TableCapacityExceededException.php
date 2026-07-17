<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\DomainBoundaryExceededException;

final class TableCapacityExceededException extends DomainBoundaryExceededException
{
    public static function withGuests(int $capacity, int $guests): self
    {
        return new self(
            context: "table_capacity",
            boundary: $capacity,
            actualValue: $guests
        );
    }
}
