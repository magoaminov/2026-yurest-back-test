<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\DomainBoundaryExceededException;

final class InvalidReservationGuestsException extends DomainBoundaryExceededException
{
    public static function belowMinimum(int $attemptedGuests): self
    {
        return new self(
            context: "reservation_guests",
            boundary: 1,
            actualValue: $attemptedGuests
        );
    }
}
