<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\Find;

use Pokemons\Domain\Pokemon\Model\Pokemon;
use Pokemons\Domain\Pokemon\Port\PokemonRepository;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class FindPokemonHandler
{
    public function __construct(private PokemonRepository $repository)
    {
    }

    public function __invoke(FindPokemonCommand $command): Pokemon
    {
        return $this->repository->getById(new Uuid($command->id));
    }
}
