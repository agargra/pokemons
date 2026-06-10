<?php

declare(strict_types=1);

namespace Pokemons\Domain\Pokemon\Exception;

use RuntimeException;

final class PokemonNotFound extends RuntimeException
{
    public static function withId(string $id): self
    {
        return new self(sprintf('Pokemon with id "%s" not found', $id));
    }
}
