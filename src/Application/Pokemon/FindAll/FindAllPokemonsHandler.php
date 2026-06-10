<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\FindAll;

use Pokemons\Domain\Pokemon\Port\PokemonRepository;

final class FindAllPokemonsHandler
{
    public function __construct(private PokemonRepository $repository)
    {
    }

    public function __invoke(FindAllPokemonsCommand $command): array
    {
        return $this->repository->getAll();
    }
}
