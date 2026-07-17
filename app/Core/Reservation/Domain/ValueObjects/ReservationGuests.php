<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\ValueObjects;

use App\Core\Reservation\Domain\Exceptions\InvalidReservationGuestsException;

final class ReservationGuests
{
    private int $value;

    private function __construct(int $value)
    {
        if ($value <= 0) {
            throw InvalidReservationGuestsException::belowMinimum($value);
        }

        $this->value = $value;
    }

    public static function of(int $value): self
    {
        return new self($value);
    }

    public function value(): int
    {
        return $this->value;
    }
}
