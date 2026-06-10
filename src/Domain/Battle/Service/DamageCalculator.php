<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Service;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Pokemon\Model\MyPokemon;

final class DamageCalculator
{
    public function __construct(
        private TypeEffectivenessService $effectiveness,
        private RandomGenerator $random
    ) {
    }

    public function calculate(
        MyPokemon $attacker,
        MyPokemon $defender,
        Move $move
    ): int {
        $level = $attacker->level()->value();

        $base =
            ((2 * $level / 5 + 2)
                * $attacker->pokemon()->baseAttack()
                * $move->power()
                / $defender->pokemon()->baseDefense()) / 50;

        $effectiveness = $this->effectiveness->multiplier(
            $move->type(),
            $defender->pokemon()->type()
        );

        $random = $this->random->between(85, 100) / 100;

        return (int) ($base * $effectiveness * $random);
    }
}
