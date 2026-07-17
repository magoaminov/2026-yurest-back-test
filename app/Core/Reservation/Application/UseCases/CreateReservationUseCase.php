<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\UseCases;

use App\Core\Reservation\Domain\Entities\Reservation;
use App\Core\Reservation\Domain\Repositories\ReservationRepository;

use App\Core\Reservation\Application\DTOs\CreateReservationInput;
use App\Core\Reservation\Application\Exceptions\TableCapacityExceededException;
use App\Core\Reservation\Application\Exceptions\TableNotAvailableException;
use App\Core\Reservation\Application\Exceptions\TableNotFoundException;
use App\Core\Reservation\Application\Providers\TableProvider;
use App\Core\Table\Shared\TableUuid;

final class CreateReservationUseCase
{
    public function __construct(
        private ReservationRepository $repository,
        private TableProvider $tableProvider
    ) {}

    public function execute(CreateReservationInput $input): Reservation
    {
        $table = $this->tableProvider->search($input->tableUuid);

        if ($table === null) {
            throw TableNotFoundException::withUuid(TableUuid::fromString($input->tableUuid));
        }

        if (!$table->active) {
            throw TableNotAvailableException::withUuid(TableUuid::fromString($input->tableUuid));
        }

        if ($input->guests > $table->capacity) {
            throw TableCapacityExceededException::withGuests($table->capacity, $input->guests);
        }


        $reservation = Reservation::create(
            uuid: \Illuminate\Support\Str::uuid()->toString(),
            tableUuid: $input->tableUuid,
            customerName: $input->customerName,
            dateTime: $input->dateTime,
            guests: $input->guests,
            notes: $input->notes
        );

        $this->repository->save($reservation);

        return $reservation;
    }
}
