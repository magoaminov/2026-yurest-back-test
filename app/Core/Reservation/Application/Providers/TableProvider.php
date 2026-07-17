<?php

namespace App\Core\Reservation\Application\Providers;

use App\Core\Reservation\Application\Providers\TableDto;
use App\Core\Table\Shared\TableUuid;

interface TableProvider
{
    public function search(string $uuid): ?TableDto;
}
