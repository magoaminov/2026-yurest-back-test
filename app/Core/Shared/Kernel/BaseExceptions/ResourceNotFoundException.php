<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseExceptions;

use App\Core\Shared\Kernel\BaseValueObjects\Uuid;

abstract class ResourceNotFoundException extends DomainException
{
    protected Uuid $uuid;

    protected function __construct(Uuid $uuid, ?\Throwable $previous = null)
    {
        $this->uuid = $uuid;

        $resourceName = str_replace(['NotFound', 'Exception'], '', (new \ReflectionClass($this))->getShortName());
        $message = sprintf("%s with UUID '%s' was not found.", $resourceName, $uuid->value());

        parent::__construct($message, $previous);
    }

    public function uuid(): Uuid
    {
        return $this->uuid;
    }
}
