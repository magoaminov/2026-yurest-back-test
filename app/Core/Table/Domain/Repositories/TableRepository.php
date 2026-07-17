<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\Repositories;

use App\Core\Table\Domain\Entities\Table;
use App\Core\Table\Shared\TableUuid;

interface TableRepository
{
    public function search(TableUuid $uuid): ?Table;
    public function save(Table $table): void;
}
