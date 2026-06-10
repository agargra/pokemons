<?php

declare(strict_types=1);

namespace Pokemons\Domain\Bus\Exception;

use Exception;
use Throwable;

abstract class BusException extends Exception
{
    protected function __construct(
        string $message,
        int $code,
        ?Throwable $previous,
        private readonly Throwable $originalException
    ) {
        parent::__construct($message, $code, $previous);
    }

    abstract public static function fromThrowable(Throwable $exception): self;

    public function originalException(): Throwable
    {
        return $this->originalException;
    }
}
