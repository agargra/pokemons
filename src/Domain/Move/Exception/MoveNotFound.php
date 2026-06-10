<?php

declare(strict_types=1);

namespace Pokemons\Domain\Move\Exception;

use RuntimeException;

final class MoveNotFound extends RuntimeException
{
    public static function withId(string $id): self
    {
        return new self(sprintf('Move with id "%s" not found', $id));
    }

    public static function withName(string $name): self
    {
        return new self(sprintf('Move with name "%s" not found', $name));
    }
}
