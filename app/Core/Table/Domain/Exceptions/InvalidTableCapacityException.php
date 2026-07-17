<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\DomainBoundaryExceededException;

final class InvalidTableCapacityException extends DomainBoundaryExceededException
{
    public static function belowMinimum(int $attemptedCapacity): self
    {
        return new self(
            context: "table_capacity",
            boundary: 1,
            actualValue: $attemptedCapacity
        );
    }
}
