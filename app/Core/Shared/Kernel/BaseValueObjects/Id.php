<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseValueObjects;

use App\Core\Shared\Kernel\BaseExceptions\InvalidUuidException;

abstract class Uuid
{
    protected string $value;

    protected function __construct(string $value)
    {
        if (empty(trim($value))) {
            throw InvalidUuidException::becauseItIsEmpty(static::class);
        }
        $this->value = $value;
    }

    public static function fromString(string $value): static
    {
        return new static($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(Uuid $other): bool
    {
        if (static::class !== get_class($other)) {
            return false;
        }

        return $this->value === $other->value();
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
