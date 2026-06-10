<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\Create;

use Pokemons\Domain\Bus\Command\Command;

final class CreateMoveCommand extends Command
{
    public function __construct(
        public string $id,
        public string $name,
        public string $type,
        public int $power
    ) {
    }
}
