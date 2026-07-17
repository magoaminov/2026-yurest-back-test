<?php

declare(strict_types=1);

namespace App\Core\Reservation\Domain\Entities;

use App\Core\Shared\Kernel\BaseEntities\Entity;

use App\Core\Reservation\Shared\ReservationUuid;
use App\Core\Table\Shared\TableUuid;
use App\Core\Reservation\Domain\ValueObjects\CustomerName;
use App\Core\Reservation\Domain\ValueObjects\ReservationDateTime;
use App\Core\Reservation\Domain\ValueObjects\ReservationGuests;
use App\Core\Reservation\Domain\ValueObjects\ReservationStatus;
use App\Core\Reservation\Domain\ValueObjects\ReservationNotes;

use App\Core\Reservation\Domain\Exceptions\ReservationCannotBeConfirmedException;
use App\Core\Reservation\Domain\Exceptions\ReservationCannotBeCancelledException;

final class Reservation extends Entity
{
    private TableUuid $tableUuid;
    private CustomerName $customerName;
    private ReservationDateTime $dateTime;
    private ReservationGuests $guests;
    private ReservationStatus $status;
    private ?ReservationNotes $notes;

    public function __construct(
        ReservationUuid $uuid,
        TableUuid $tableUuid,
        CustomerName $customerName,
        ReservationDateTime $dateTime,
        ReservationGuests $guests,
        ReservationStatus $status,
        ?ReservationNotes $notes = null
    ) {
        parent::__construct($uuid);
        $this->tableUuid = $tableUuid;
        $this->customerName = $customerName;
        $this->dateTime = $dateTime;
        $this->guests = $guests;
        $this->status = $status;
        $this->notes = $notes;
    }

    public static function create(
        string $uuid,
        string $tableUuid,
        string $customerName,
        string $dateTime,
        int $guests,
        string $status = ReservationStatus::Pending->value,
        ?string $notes = null
    ): self {
        return new self(
            ReservationUuid::fromString($uuid),
            TableUuid::fromString($tableUuid),
            CustomerName::of($customerName),
            ReservationDateTime::fromString($dateTime),
            ReservationGuests::of($guests),
            ReservationStatus::fromString($status),
            $notes !== null ? ReservationNotes::of($notes) : null
        );
    }

    public function canBeConfirmed(): bool
    {
        return $this->status === ReservationStatus::Pending;
    }

    public function canBeCancelled(): bool
    {
        return $this->status !== ReservationStatus::Cancelled;
    }

    public function confirm(): void
    {
        if (!$this->canBeConfirmed()) {
            throw ReservationCannotBeConfirmedException::fromStatus($this->status);
        }

        $this->status = ReservationStatus::Confirmed;
    }

    public function cancel(): void
    {
        if (!$this->canBeCancelled()) {
            throw ReservationCannotBeCancelledException::fromStatus($this->status);
        }

        $this->status = ReservationStatus::Cancelled;
    }

    public function tableUuid(): TableUuid
    {
        return $this->tableUuid;
    }

    public function customerName(): CustomerName
    {
        return $this->customerName;
    }

    public function dateTime(): ReservationDateTime
    {
        return $this->dateTime;
    }

    public function guests(): ReservationGuests
    {
        return $this->guests;
    }

    public function status(): ReservationStatus
    {
        return $this->status;
    }

    public function notes(): ?ReservationNotes
    {
        return $this->notes;
    }
}
