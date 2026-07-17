<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\Exceptions;

use App\Core\Shared\Kernel\BaseExceptions\ResourceNotFoundException;
use App\Core\Table\Shared\TableUuid;

final class TableNotFoundException extends ResourceNotFoundException
{
    public static function withUuid(TableUuid $uuid): self
    {
        return new self($uuid);
    }
}
