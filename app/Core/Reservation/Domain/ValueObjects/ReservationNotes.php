<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\ValueObjects;

final class ReservationNotes
{
    private string $value;

    private function __construct(string $value)
    {
        $this->value = trim($value);
    }

    public static function of(string $value): self
    {
        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
