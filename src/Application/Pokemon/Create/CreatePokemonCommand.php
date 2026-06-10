<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\Create;

use Pokemons\Domain\Bus\Command\Command;

final class CreatePokemonCommand extends Command
{
    public function __construct(
        public string $id,
        public string $name,
        public string $type,
        public int $attack,
        public int $defense,
        public int $spAttack,
        public int $spDefense,
        public int $speed,
        public array $moveIds
    ) {
    }
}
