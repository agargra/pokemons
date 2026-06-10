<?php

declare(strict_types=1);

namespace Pokemons\Domain\Bus\Exception;

use Throwable;

final class CommandBusException extends BusException
{
    private function __construct(
        string $message,
        int $code,
        ?Throwable $previous,
        Throwable $originalException
    ) {
        parent::__construct($message, $code, $previous, $originalException);
    }

    public static function fromThrowable(Throwable $exception): self
    {
        $previousException = $exception->getPrevious();
        if (!\is_null($previousException)) {
            return new self(
                $previousException->getMessage(),
                $previousException->getCode(),
                $previousException->getPrevious(),
                $previousException
            );
        }

        return new self(
            $exception->getMessage(),
            $exception->getCode(),
            $exception->getPrevious(),
            $exception
        );
    }
}
