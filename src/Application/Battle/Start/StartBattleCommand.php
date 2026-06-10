<?php

declare(strict_types=1);

namespace Pokemons\Application\Battle\Start;

use Pokemons\Domain\Bus\Command\Command;

final class StartBattleCommand extends Command
{
    public function __construct(
        public string $battleId,
        public string $pokemon1Id,
        public string $pokemon2Id
    ) {
    }
}
