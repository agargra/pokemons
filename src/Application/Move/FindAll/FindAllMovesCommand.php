<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\FindAll;

use Pokemons\Domain\Bus\Command\Command;

final class FindAllMovesCommand extends Command
{
    public function __construct()
    {
    }
}
