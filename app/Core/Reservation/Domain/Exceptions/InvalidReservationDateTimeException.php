<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\BusinessRuleValidationException;

final class InvalidReservationDateTimeException extends BusinessRuleValidationException
{
    public static function forValue(string $invalidValue): self
    {
        return new self(
            reason: "The reservation date and time is not a valid date.",
            invalidValue: $invalidValue
        );
    }
}
