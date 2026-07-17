<?php

declare(strict_types=1);

namespace App\Core\Table\Application\UseCases;

use App\Core\Table\Shared\TableUuid;
use App\Core\Table\Domain\Repositories\TableRepository;

use App\Core\Table\Application\Exceptions\TableNotFoundException;
use App\Core\Table\Application\DTOs\SearchTableByUuidInput;
use App\Core\Table\Application\DTOs\TableDto;
use App\Core\Table\Application\Mappers\TableMapper;

final class SearchTableByUuidUseCase
{
    public function __construct(
        private TableRepository $repository
    ) {}

    public function execute(SearchTableByUuidInput $input): TableDto
    {
        $tableUuid = TableUuid::fromString($input->uuid);

        $table = $this->repository->search($tableUuid);

        if ($table === null) {
            throw TableNotFoundException::withUuid($tableUuid);
        }

        return TableMapper::toDto($table);
    }
}
