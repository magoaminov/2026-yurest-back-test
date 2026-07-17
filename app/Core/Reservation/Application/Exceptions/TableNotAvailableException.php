<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\BusinessRuleValidationException;
use App\Core\Table\Shared\TableUuid;

final class TableNotAvailableException extends BusinessRuleValidationException
{
    public static function withUuid(TableUuid $uuid): self
    {
        return new self(
            reason: "The table is not available for reservations.",
            invalidValue: $uuid->value()
        );
    }
}
