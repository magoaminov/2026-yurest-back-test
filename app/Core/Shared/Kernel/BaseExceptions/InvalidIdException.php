<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseExceptions;

final class InvalidUuidException extends BusinessRuleValidationException
{
    public static function becauseItIsEmpty(string $className): self
    {
        return new self(
            sprintf("The identifier for the class '%s' cannot be empty.", $className),
            $className
        );
    }

    public static function invalidFormat(string $className, string $value): self
    {
        return new self(
            sprintf("The value '%s' is not a valid identifier format for '%s'.", $value, $className),
            $value
        );
    }
}
