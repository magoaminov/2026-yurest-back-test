<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\Entities;

use App\Core\Shared\Kernel\BaseEntities\Entity;

use App\Core\Table\Shared\TableUuid;
use App\Core\Table\Domain\ValueObjects\TableName;
use App\Core\Table\Domain\ValueObjects\TableCapacity;
use App\Core\Table\Domain\ValueObjects\TableLocation;
use App\Core\Table\Domain\ValueObjects\TableActive;

use App\Core\Table\Domain\Exceptions\CannotChangeLocationOfActiveTable;

final class Table extends Entity
{
    private TableName $name;
    private TableCapacity $capacity;
    private TableLocation $location;
    private TableActive $active;

    public function __construct(
        TableUuid $uuid,
        TableName $name,
        TableCapacity $capacity,
        TableLocation $location,
        TableActive $active
    ) {
        parent::__construct($uuid);
        $this->name = $name;
        $this->capacity = $capacity;
        $this->location = $location;
        $this->active = $active;
    }

    public static function create(
        string $uuid,
        string $name,
        int $capacity,
        string $location,
        bool $active = true
    ): self {
        return new self(
            TableUuid::fromString($uuid),
            TableName::of($name),
            TableCapacity::of($capacity),
            TableLocation::fromString($location),
            TableActive::of($active)
        );
    }

    public function canSeat(int $guests): bool
    {
        return $this->active->value() && $guests <= $this->capacity->value();
    }

    public function name(): TableName
    {
        return $this->name;
    }

    public function capacity(): TableCapacity
    {
        return $this->capacity;
    }

    public function location(): TableLocation
    {
        return $this->location;
    }

    public function isActive(): TableActive
    {
        return $this->active;
    }

    public function changeLocation(TableLocation $newLocation): void
    {
        if ($this->active->value() === true) {
            throw CannotChangeLocationOfActiveTable::withUuid($this->uuid());
        }

        $this->location = $newLocation;
    }

    public function deactivate(): void
    {
        $this->active = TableActive::no();
    }
}
