<?php

declare(strict_types=1);

namespace App\Core\Table\Application\UseCases;

use App\Core\Table\Domain\Entities\Table;
use App\Core\Table\Domain\Repositories\TableRepository;

use App\Core\Table\Application\DTOs\CreateTableInput;

final class CreateTableUseCase
{
    public function __construct(
        private TableRepository $repository
    ) {}

    public function execute(CreateTableInput $input): Table
    {
        $table = Table::create(
            uuid: \Illuminate\Support\Str::uuid()->toString(),
            name: $input->name,
            capacity: $input->capacity,
            location: $input->location,
            active: $input->active
        );

        $this->repository->save($table);

        return $table;
    }
}
