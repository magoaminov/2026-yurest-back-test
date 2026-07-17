<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\InvalidStateTransitionException;
use App\Core\Table\Shared\TableUuid;

final class CannotChangeLocationOfActiveTable extends InvalidStateTransitionException
{
    public static function withUuid(TableUuid $uuid): self
    {
        return new self(currentState: 'active', transitionToState: 'changing_location');
    }
}
