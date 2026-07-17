<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\ValueObjects;

final class TableActive
{
    private bool $value;

    private function __construct(bool $value)
    {
        $this->value = $value;
    }

    public static function of(bool $value): self
    {
        return new self($value);
    }

    public static function yes(): self
    {
        return new self(true);
    }

    public static function no(): self
    {
        return new self(false);
    }

    public function value(): bool
    {
        return $this->value;
    }
}
