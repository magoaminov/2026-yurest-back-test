<?php

declare(strict_types=1);

namespace App\Core\Table\Infrastructure\Persistence\Repositories;

use App\Core\Table\Domain\Entities\Table;
use App\Core\Table\Shared\TableUuid;
use App\Core\Table\Domain\ValueObjects\TableName;
use App\Core\Table\Domain\ValueObjects\TableCapacity;
use App\Core\Table\Domain\ValueObjects\TableLocation;
use App\Core\Table\Domain\ValueObjects\TableActive;
use App\Core\Table\Domain\Repositories\TableRepository;
use App\Core\Table\Infrastructure\Persistence\Models\TableModel;

final class EloquentTableRepository implements TableRepository
{
    public function search(TableUuid $uuid): ?Table
    {
        $model = TableModel::find($uuid->value());

        if (!$model) {
            return null;
        }

        return new Table(
            TableUuid::fromString((int)$model->uuid),
            TableName::of($model->name),
            TableCapacity::of((int)$model->capacity),
            TableLocation::fromString($model->location),
            TableActive::of((bool)$model->active)
        );
    }

    public function save(Table $table): void
    {
        TableModel::updateOrCreate(
            ['id' => $table->uuid()->value()],
            [
                'name'     => $table->name()->value(),
                'capacity' => $table->capacity()->value(),
                'location' => $table->location()->value,
                'active'   => $table->isActive()->value(),
            ]
        );
    }
}
