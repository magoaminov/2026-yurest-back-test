<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\UseCases;

use App\Core\Reservation\Shared\ReservationUuid;
use App\Core\Reservation\Domain\Repositories\ReservationRepository;

use App\Core\Reservation\Application\Exceptions\ReservationNotFoundException;
use App\Core\Reservation\Application\DTOs\SearchReservationByUuidInput;
use App\Core\Reservation\Application\DTOs\ReservationDto;
use App\Core\Reservation\Application\Mappers\ReservationMapper;

final class SearchReservationByUuidUseCase
{
    public function __construct(
        private ReservationRepository $repository
    ) {}

    public function execute(SearchReservationByUuidInput $input): ReservationDto
    {
        $reservationUuid = ReservationUuid::fromString($input->uuid);

        $reservation = $this->repository->search($reservationUuid);

        if ($reservation === null) {
            throw ReservationNotFoundException::withUuid($reservationUuid);
        }

        return ReservationMapper::toDto($reservation);
    }
}
