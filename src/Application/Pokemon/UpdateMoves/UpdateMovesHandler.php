<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\UpdateMoves;

use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Application\Pokemon\MyPokemonRepository;
use Pokemons\Application\Move\MoveRepository;

final class UpdateMovesHandler
{
    public function __construct(
        private MyPokemonRepository $myPokemonRepository,
        private MoveRepository $moveRepository
    ) {
    }

    public function __invoke(UpdateMovesCommand $command): void
    {
        $myPokemon = $this->myPokemonRepository->getById(
            new Uuid($command->myPokemonId)
        );

        $moves = [];

        foreach ($command->moveIds as $moveId) {
            $moves[] = $this->moveRepository->getById(
                new Uuid($moveId)
            );
        }

        $myPokemon->replaceMoves($moves);

        $this->myPokemonRepository->save($myPokemon);
    }
}
