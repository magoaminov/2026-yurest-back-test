<?php

declare(strict_types=1);

namespace App\Core\Reservation\Infrastructure\Adapters;

use App\Core\Reservation\Application\Providers\TableProvider;
use App\Core\Reservation\Application\Providers\TableDto;

use App\Core\Table\Application\UseCases\SearchTableByUuidUseCase;
use App\Core\Table\Application\DTOs\SearchTableByUuidInput;

final class TableAdapter implements TableProvider
{
    public function __construct(
        private SearchTableByUuidUseCase $searchTableByUuidUseCase
    ) {}

    public function search(string $uuid): ?TableDto
    {
        $table = $this->searchTableByUuidUseCase->execute(new SearchTableByUuidInput($uuid));

        if (!$table) {
            return null;
        }

        return new TableDto(
            uuid: $table->uuid,
            name: $table->name,
            capacity: $table->capacity,
            location: $table->location,
            active: $table->active
        );
    }
}
