<?php

declare(strict_types=1);

namespace App\Core\Table\Application\DTOs;

final class SearchTableByUuidInput
{
    public function __construct(
        public readonly string $uuid,
    ) {}
}
