<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseExceptions;

abstract class ResourceConflictException extends DomainException
{
    protected string $field;
    protected mixed $value;

    protected function __construct(string $field, mixed $value, ?\Throwable $previous = null)
    {
        $this->field = $field;
        $this->value = $value;

        $message = sprintf("There is already a record with the field '%s' equal to '%s'.", $field, (string)$value);

        parent::__construct($message, $previous);
    }
}
