<?php

declare(strict_types=1);

namespace App\Core\Shared\Kernel\BaseExceptions;

abstract class InvalidStateTransitionException extends DomainException
{
    protected string $currentState;
    protected string $transitionToState;

    protected function __construct(string $currentState, string $transitionToState, ?\Throwable $previous = null)
    {
        $this->currentState = $currentState;
        $this->transitionToState = $transitionToState;

        $message = sprintf(
            "The transition to '%s' status cannot be performed because the entity is currently in '%s' status.",
            $transitionToState,
            $currentState
        );

        parent::__construct($message, $previous);
    }
}
