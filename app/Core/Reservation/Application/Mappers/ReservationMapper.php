<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\Mappers;

use App\Core\Reservation\Domain\Entities\Reservation;
use App\Core\Reservation\Application\DTOs\ReservationDto;

final class ReservationMapper
{
    public static function toDto(Reservation $reservation): ReservationDto
    {
        return new ReservationDto(
            uuid: $reservation->uuid()->value(),
            tableUuid: $reservation->tableUuid()->value(),
            customerName: $reservation->customerName()->value(),
            dateTime: $reservation->dateTime()->toString(),
            guests: $reservation->guests()->value(),
            status: $reservation->status()->value,
            notes: $reservation->notes()?->value()
        );
    }

    /**
     * @param array<Reservation> $reservations
     * @return array<ReservationDto>
     */
    public static function toDtoCollection(array $reservations): array
    {
        return array_map(
            fn(Reservation $reservation) => self::toDto($reservation),
            $reservations
        );
    }
}
