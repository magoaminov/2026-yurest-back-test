<?php

declare(strict_types=1);

namespace App\Core\Table\Application\Mappers;

use App\Core\Table\Domain\Entities\Table;
use App\Core\Table\Application\DTOs\TableDto;

final class TableMapper
{
    public static function toDto(Table $table): TableDto
    {
        return new TableDto(
            uuid: $table->uuid()->value(),
            name: $table->name()->value(),
            capacity: $table->capacity()->value(),
            location: $table->location()->value,
            active: $table->isActive()->value()
        );
    }

    /**
     * @param array<Table> $tables
     * @return array<TableDto>
     */
    public static function toDtoCollection(array $tables): array
    {
        return array_map(
            fn(Table $table) => self::toDto($table),
            $tables
        );
    }
}
