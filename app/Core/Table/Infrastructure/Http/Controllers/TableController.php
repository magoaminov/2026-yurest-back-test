<?php

declare(strict_types=1);

namespace App\Core\Table\Infrastructure\Http\Controllers;

use App\Core\Table\Infrastructure\Http\DTOs\TableRequestDto;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Core\Table\Infrastructure\Services\TableService;

final class TableController extends Controller
{
    public function __construct(
        private TableService $tableService
    ) {}

    public function create(TableRequestDto $request): JsonResponse
    {
        $table = $this->tableService->create($request->validated());

        return response()->json($table, 201);
    }

    public function search(string $uuid): JsonResponse
    {
        $table = $this->tableService->search($uuid);

        return response()->json($table, 200);
    }
}
