<?php

declare(strict_types=1);

namespace Pokemons\Domain\Shared\Exception;

use Exception;

class DomainException extends Exception
{
    protected function __construct($message)
    {
        parent::__construct($message);
    }

    public static function fromMessage(string $message): DomainException
    {
        return new static($message);
    }
}
