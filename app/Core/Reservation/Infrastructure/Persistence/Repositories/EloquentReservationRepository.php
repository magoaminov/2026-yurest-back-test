<?php

declare(strict_types=1);

namespace App\Core\Reservation\Infrastructure\Persistence\Repositories;

use App\Core\Reservation\Domain\Entities\Reservation;
use App\Core\Reservation\Shared\ReservationUuid;
use App\Core\Table\Shared\TableUuid;
use App\Core\Reservation\Domain\ValueObjects\CustomerName;
use App\Core\Reservation\Domain\ValueObjects\ReservationDateTime;
use App\Core\Reservation\Domain\ValueObjects\ReservationGuests;
use App\Core\Reservation\Domain\ValueObjects\ReservationStatus;
use App\Core\Reservation\Domain\ValueObjects\ReservationNotes;
use App\Core\Reservation\Domain\Repositories\ReservationRepository;
use App\Core\Reservation\Infrastructure\Persistence\Models\ReservationModel;

final class EloquentReservationRepository implements ReservationRepository
{
    public function search(ReservationUuid $uuid): ?Reservation
    {
        $model = ReservationModel::find($uuid->value());

        if (!$model) {
            return null;
        }

        return new Reservation(
            ReservationUuid::fromString((int)$model->uuid),
            TableUuid::fromString((int)$model->table_uuid),
            CustomerName::of($model->customer_name),
            ReservationDateTime::fromString($model->date_time),
            ReservationGuests::of((int)$model->guests),
            ReservationStatus::fromString($model->status),
            $model->notes !== null ? ReservationNotes::of($model->notes) : null
        );
    }

    public function save(Reservation $reservation): void
    {
        ReservationModel::updateOrCreate(
            ['uuid' => $reservation->uuid()->value()],
            [
                'table_uuid'      => $reservation->tableUuid()->value(),
                'customer_name' => $reservation->customerName()->value(),
                'date_time'     => $reservation->dateTime()->toString(),
                'guests'        => $reservation->guests()->value(),
                'status'        => $reservation->status()->value,
                'notes'         => $reservation->notes()?->value(),
            ]
        );
    }
}
