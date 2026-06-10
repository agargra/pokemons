<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Service;

use Pokemons\Domain\Shared\Enum\PokemonType;

interface TypeEffectivenessService
{
    public function multiplier(
        PokemonType $attack,
        PokemonType $defense
    ): float;
}
