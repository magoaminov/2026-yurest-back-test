<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseExceptions;

abstract class DomainException extends \Exception
{
    protected function __construct(string $message, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
