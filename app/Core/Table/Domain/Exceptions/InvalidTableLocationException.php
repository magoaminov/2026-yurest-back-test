<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\BusinessRuleValidationException;

final class InvalidTableLocationException extends BusinessRuleValidationException
{
    /**
     * @param string[] $allowedValues
     */
    public static function forValue(string $invalidValue, array $allowedValues): self
    {
        return new self(
            sprintf(
                "The location '%s' is not valid. The allowed values are: %s.",
                $invalidValue,
                implode(', ', $allowedValues)
            ),
            $invalidValue
        );
    }
}
