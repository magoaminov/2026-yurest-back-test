<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\BusinessRuleValidationException;

final class TableNameCannotBeEmptyException extends BusinessRuleValidationException
{
    public static function withValue(string $invalidValue): self
    {
        return new self(
            reason: "The name of the table cannot be empty.",
            invalidValue: $invalidValue
        );
    }
}
