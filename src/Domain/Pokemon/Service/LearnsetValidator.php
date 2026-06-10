<?php

declare(strict_types=1);

namespace Pokemons\Domain\Pokemon\Service;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Pokemon\Model\MyPokemon;
use Pokemons\Domain\Pokemon\Model\Pokemon;

final class LearnsetValidator
{
    public static $REQUIRED_NUM_MOVES = 4;
    /**
     * @param Pokemon $pokemon
     * @param Move[] $moves
     * @return void
     * @throws \InvalidArgumentException Si los movimientos no son válidos
     */
    public function validateMovesForPokemon(Pokemon $pokemon, array $moves): void
    {
        if (count($moves) !== self::$REQUIRED_NUM_MOVES) {
            throw new \InvalidArgumentException('Pokemon must have exactly 4 moves');
        }

        // Aquí iría la validación para comprobar que los movimientos están en el learnset del Pokemon
        // y que tienen nivel 1. De esta forma, si se usa el learnset del Pokemon a la hora de crear un MyPokemon
        // nos aseguramos que serán compatibles, independientemente del nivel que tenga el MyPokemon
    }

    /**
     * @param MyPokemon $pokemon
     * @param Move[] $moves
     * @return void
     * @throws \InvalidArgumentException
     */
    public function validateMovesForMyPokemon(MyPokemon $pokemon, array $moves): void
    {
        if (count($moves) !== self::$REQUIRED_NUM_MOVES) {
            throw new \InvalidArgumentException('Pokemon must have exactly 4 moves');
        }

        // Aquí iría la validación para comprobar que los movimientos están en el learnset del Pokemon,
        // y que son tienen un nivel igual o inferior al del MyPokemon
    }
}
