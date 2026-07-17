<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseEntities;

use App\Core\Shared\Kernel\BaseValueObjects\Uuid;

abstract class Entity
{
    protected Uuid $uuid;

    protected function __construct(Uuid $uuid)
    {
        $this->uuid = $uuid;
    }

    public function uuid(): Uuid
    {
        return $this->uuid;
    }

    public function equals(Entity $other): bool
    {
        if (static::class !== get_class($other)) {
            return false;
        }

        return $this->uuid->equals($other->uuid());
    }
}
