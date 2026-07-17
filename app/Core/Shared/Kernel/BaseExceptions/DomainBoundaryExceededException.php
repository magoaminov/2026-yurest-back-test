<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseExceptions;

abstract class DomainBoundaryExceededException extends DomainException
{
    protected int|float $boundary;
    protected int|float $actualValue;

    protected function __construct(string $context, int|float $boundary, int|float $actualValue, ?\Throwable $previous = null)
    {
        $this->boundary = $boundary;
        $this->actualValue = $actualValue;

        $message = sprintf(
            "Domain limit exceeded by '%s'. Maximum/Minimum allowed: %s, received: %s.",
            $context,
            (string)$boundary,
            (string)$actualValue
        );

        parent::__construct($message, $previous);
    }
}
