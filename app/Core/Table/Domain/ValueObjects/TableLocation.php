<?php

declare(strict_types=1);

namespace App\Core\Table\Domain\ValueObjects;

use App\Core\Table\Domain\Exceptions\InvalidTableLocationException;

enum TableLocation: string
{
    case Interior = 'interior';
    case Terrace = 'terrace';
    case PrivateRoom = 'privateRoom';
    case Bar = 'bar';

    /**
     * @throws InvalidTableLocationException
     */
    public static function fromString(string $value): self
    {
        $location = self::tryFrom($value);

        if ($location === null) {
            $allowedValues = array_map(fn(self $case) => $case->value, self::cases());

            throw InvalidTableLocationException::forValue($value, $allowedValues);
        }

        return $location;
    }
}
