<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\Delete;

use Pokemons\Domain\Bus\Command\Command;

final class DeleteMoveCommand extends Command
{
    public function __construct(
        public string $id
    ) {
    }
}
