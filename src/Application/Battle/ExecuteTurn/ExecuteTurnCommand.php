<?php

declare(strict_types=1);

namespace Pokemons\Application\Battle\ExecuteTurn;

use Pokemons\Domain\Bus\Command\Command;

final class ExecuteTurnCommand extends Command
{
    public function __construct(
        public string $battleId,
        public string $attackerId,
        public string $defenderId,
        public string $moveId
    ) {
    }
}
