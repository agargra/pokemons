<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\Find;

use Pokemons\Domain\Bus\Command\Command;

final class FindMoveCommand extends Command
{
    public function __construct(
        public string $id
    ) {
    }
}
