<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\FindAll;

use Pokemons\Domain\Bus\Command\Command;

final class FindAllPokemonsCommand extends Command
{
    public function __construct()
    {
    }
}
