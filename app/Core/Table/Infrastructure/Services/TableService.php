<?php

declare(strict_types=1);

namespace App\Core\Table\Infrastructure\Services;

use App\Core\Table\Application\UseCases\CreateTableUseCase;
use App\Core\Table\Application\DTOs\CreateTableInput;
use App\Core\Table\Application\DTOs\TableDto;
use App\Core\Table\Application\UseCases\SearchTableByUuidUseCase;
use App\Core\Table\Application\DTOs\SearchTableByUuidInput;

final class TableService
{
    public function __construct(
        private CreateTableUseCase $createTableUseCase,
        private SearchTableByUuidUseCase $searchTableByUuidUseCase
    ) {}

    public function create(array $data)
    {
        $input = new CreateTableInput(
            name: (string)$data['name'],
            capacity: (int)$data['capacity'],
            location: (string)$data['location'],
            active: (bool)($data['active'] ?? true)
        );

        $created = $this->createTableUseCase->execute($input);

        return [
            'id' => $created->uuid()->value()
        ];
    }

    public function search(string $uuid): TableDto
    {
        return $this->searchTableByUuidUseCase->execute(new SearchTableByUuidInput($uuid));
    }
}
