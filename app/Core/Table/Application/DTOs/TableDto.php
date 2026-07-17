<?php

declare(strict_types=1);

namespace App\Core\Table\Application\DTOs;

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
