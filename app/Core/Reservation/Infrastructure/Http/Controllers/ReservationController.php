<?php

declare(strict_types=1);

namespace App\Core\Reservation\Infrastructure\Http\Controllers;

use App\Core\Reservation\Infrastructure\Http\DTOs\ReservationRequestDto;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Core\Reservation\Infrastructure\Services\ReservationService;

final class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService
    ) {}

    public function create(ReservationRequestDto $request): JsonResponse
    {
        $reservation = $this->reservationService->create($request->validated());

        return response()->json($reservation, 201);
    }

    public function search(string $uuid): JsonResponse
    {
        $reservation = $this->reservationService->search($uuid);

        return response()->json($reservation, 200);
    }

    public function confirm(string $uuid): JsonResponse
    {
        $reservation = $this->reservationService->confirm($uuid);

        return response()->json($reservation, 200);
    }

    public function cancel(string $uuid): JsonResponse
    {
        $reservation = $this->reservationService->cancel($uuid);

        return response()->json($reservation, 200);
    }
}
