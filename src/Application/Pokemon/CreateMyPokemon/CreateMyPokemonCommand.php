<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\CreateMyPokemon;

final class CreateMyPokemonCommand
{
    public function __construct(
        public string $id,
        public string $ownerId,
        public string $pokemonId,
        public int $level
    ) {
    }
}
