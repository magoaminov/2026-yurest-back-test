<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\ValueObjects;

use App\Core\Reservation\Domain\Exceptions\InvalidReservationDateTimeException;

final class ReservationDateTime
{
    private \DateTimeImmutable $value;

    private function __construct(\DateTimeImmutable $value)
    {
        $this->value = $value;
    }

    public static function of(\DateTimeImmutable $value): self
    {
        return new self($value);
    }

    /**
     * @throws InvalidReservationDateTimeException
     */
    public static function fromString(string $value): self
    {
        try {
            return new self(new \DateTimeImmutable($value));
        } catch (\Exception $exception) {
            throw InvalidReservationDateTimeException::forValue($value);
        }
    }

    public function value(): \DateTimeImmutable
    {
        return $this->value;
    }

    public function toString(): string
    {
        return $this->value->format('Y-m-d H:i:s');
    }
}
