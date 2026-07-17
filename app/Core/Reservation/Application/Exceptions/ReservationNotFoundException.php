<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\ResourceNotFoundException;
use App\Core\Reservation\Shared\ReservationUuid;

final class ReservationNotFoundException extends ResourceNotFoundException
{
    public static function withUuid(ReservationUuid $uuid): self
    {
        return new self($uuid);
    }
}
