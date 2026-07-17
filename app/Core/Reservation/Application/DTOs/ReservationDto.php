<?php

declare(strict_types=1);

namespace App\Core\Reservation\Application\DTOs;

final class ReservationDto
{
    public function __construct(
        public readonly string $uuid,
        public readonly string $tableUuid,
        public readonly string $customerName,
        public readonly string $dateTime,
        public readonly int $guests,
        public readonly string $status,
        public readonly ?string $notes,
    ) {}
}
