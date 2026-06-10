<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\UpdateMoves;

final class UpdateMovesCommand
{
    public function __construct(
        public string $myPokemonId,
        public array $moveIds
    ) {
    }
}
