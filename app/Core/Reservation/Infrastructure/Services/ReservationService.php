<?php

declare(strict_types=1);

namespace App\Core\Reservation\Infrastructure\Services;

use App\Core\Reservation\Application\UseCases\CreateReservationUseCase;
use App\Core\Reservation\Application\DTOs\CreateReservationInput;
use App\Core\Reservation\Application\DTOs\ReservationDto;
use App\Core\Reservation\Application\UseCases\SearchReservationByUuidUseCase;
use App\Core\Reservation\Application\DTOs\SearchReservationByUuidInput;
use App\Core\Reservation\Application\UseCases\ConfirmReservationUseCase;
use App\Core\Reservation\Application\DTOs\ConfirmReservationInput;
use App\Core\Reservation\Application\UseCases\CancelReservationUseCase;
use App\Core\Reservation\Application\DTOs\CancelReservationInput;

final class ReservationService
{
    public function __construct(
        private CreateReservationUseCase $createReservationUseCase,
        private SearchReservationByUuidUseCase $searchReservationByUuidUseCase,
        private ConfirmReservationUseCase $confirmReservationUseCase,
        private CancelReservationUseCase $cancelReservationUseCase
    ) {}

    public function create(array $data)
    {
        $input = new CreateReservationInput(
            tableUuid: (string)$data['table_uuid'],
            customerName: (string)$data['customer_name'],
            dateTime: (string)$data['date_time'],
            guests: (int)$data['guests'],
            notes: isset($data['notes']) ? (string)$data['notes'] : null
        );

        $created = $this->createReservationUseCase->execute($input);

        return [
            'id' => $created->uuid()->value()
        ];
    }

    public function search(string $uuid): ReservationDto
    {
        return $this->searchReservationByUuidUseCase->execute(new SearchReservationByUuidInput($uuid));
    }

    public function confirm(string $uuid): ReservationDto
    {
        return $this->confirmReservationUseCase->execute(new ConfirmReservationInput($uuid));
    }

    public function cancel(string $uuid): ReservationDto
    {
        return $this->cancelReservationUseCase->execute(new CancelReservationInput($uuid));
    }
}
