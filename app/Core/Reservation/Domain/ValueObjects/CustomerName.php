<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\ValueObjects;

use App\Core\Reservation\Domain\Exceptions\CustomerNameCannotBeEmptyException;

final class CustomerName
{
    private string $value;

    private function __construct(string $value)
    {
        $trimmed = trim($value);
        if (empty($trimmed)) {
            throw CustomerNameCannotBeEmptyException::withValue($value);
        }

        $this->value = $trimmed;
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
