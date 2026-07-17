<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\InvalidStateTransitionException;
use App\Core\Reservation\Domain\ValueObjects\ReservationStatus;

final class ReservationCannotBeConfirmedException extends InvalidStateTransitionException
{
    public static function fromStatus(ReservationStatus $status): self
    {
        return new self(
            currentState: $status->value,
            transitionToState: ReservationStatus::Confirmed->value
        );
    }
}
