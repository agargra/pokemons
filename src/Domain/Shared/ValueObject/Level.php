<?php

declare(strict_types=1);

namespace Pokemons\Domain\Shared\ValueObject;

use InvalidArgumentException;

final readonly class Level
{
    public function __construct(private int $value)
    {
        if ($value < 1 || $value > 100) {
            throw new InvalidArgumentException("Invalid level");
        }
    }

    public function value(): int
    {
        return $this->value;
    }
}
