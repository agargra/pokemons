<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\Find;

use Pokemons\Domain\Bus\Command\Command;

final class FindPokemonCommand extends Command
{
    public function __construct(public string $id)
    {
    }
}
