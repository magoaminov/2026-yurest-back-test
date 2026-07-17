<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseExceptions;

abstract class BusinessRuleValidationException extends DomainException
{
    protected mixed $invalidValue;

    protected function __construct(string $reason, mixed $invalidValue = null, ?\Throwable $previous = null)
    {
        $this->invalidValue = $invalidValue;
        $message = $invalidValue !== null
            ? sprintf("Business rule violated: %s (Provided value: '%s').", $reason, (string)$invalidValue)
            : sprintf("Business rule violated: %s.", $reason);

        parent::__construct($message, $previous);
    }
}
