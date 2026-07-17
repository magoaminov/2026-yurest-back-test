<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\ValueObjects;

use App\Core\Table\Domain\Exceptions\InvalidTableCapacityException;

final class TableCapacity
{
    private int $value;

    private function __construct(int $value)
    {
        if ($value <= 0) {
            throw InvalidTableCapacityException::belowMinimum($value);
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
