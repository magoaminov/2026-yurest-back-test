<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\Providers;

final class TableDto
{
    public function __construct(
        public readonly string $uuid,
        public readonly string $name,
        public readonly int $capacity,
        public readonly string $location,
        public readonly bool $active,
    ) {}
}
