<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Service;

interface RandomGenerator
{
    public function between(int $min, int $max): int;
}
