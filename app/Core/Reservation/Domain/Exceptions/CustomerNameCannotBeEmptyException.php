<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\BusinessRuleValidationException;

final class CustomerNameCannotBeEmptyException extends BusinessRuleValidationException
{
    public static function withValue(string $invalidValue): self
    {
        return new self(
            reason: "The name of the customer cannot be empty.",
            invalidValue: $invalidValue
        );
    }
}
