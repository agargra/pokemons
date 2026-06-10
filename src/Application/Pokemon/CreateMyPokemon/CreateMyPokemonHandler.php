<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\CreateMyPokemon;

use Pokemons\Domain\Pokemon\Model\MyPokemon;
use Pokemons\Domain\Pokemon\Port\MyPokemonRepository;
use Pokemons\Domain\Pokemon\Port\PokemonRepository;
use Pokemons\Domain\Shared\ValueObject\HealthPoints;
use Pokemons\Domain\Shared\ValueObject\Level;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class CreateMyPokemonHandler
{
    public function __construct(
        private PokemonRepository $pokemonRepository,
        private MyPokemonRepository $myPokemonRepository
    ) {
    }

    public function __invoke(CreateMyPokemonCommand $command): void
    {
        $pokemon = $this->pokemonRepository->getById(
            new Uuid($command->pokemonId)
        );

        $level = new Level($command->level);

        $moves = $this->selectInitialMoves($pokemon, $level);

        $myPokemon = new MyPokemon(
            new Uuid($command->id),
            new Uuid($command->ownerId),
            $pokemon,
            $level,
            new HealthPoints(100, 100),
            $moves
        );

        $this->myPokemonRepository->save($myPokemon);
    }
}
