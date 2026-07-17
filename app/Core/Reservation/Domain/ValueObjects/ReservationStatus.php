<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\ValueObjects;

use App\Core\Reservation\Domain\Exceptions\InvalidReservationStatusException;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';

    /**
     * @throws InvalidReservationStatusException
     */
    public static function fromString(string $value): self
    {
        $status = self::tryFrom($value);

        if ($status === null) {
            $allowedValues = array_map(fn(self $case) => $case->value, self::cases());

            throw InvalidReservationStatusException::forValue($value, $allowedValues);
        }

        return $status;
    }
}
