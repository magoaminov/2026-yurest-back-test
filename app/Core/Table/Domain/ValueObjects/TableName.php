<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\ValueObjects;

use App\Core\Table\Domain\Exceptions\TableNameCannotBeEmptyException;

final class TableName
{
    private string $value;

    private function __construct(string $value)
    {
        $trimmed = trim($value);
        if (empty($trimmed)) {
            throw TableNameCannotBeEmptyException::withValue($value);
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
