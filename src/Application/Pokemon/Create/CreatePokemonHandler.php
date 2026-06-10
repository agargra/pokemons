<?php

declare(strict_types=1);

namespace Pokemons\Application\Pokemon\Create;

use Pokemons\Domain\Move\Port\MoveRepository;
use Pokemons\Domain\Pokemon\Model\Pokemon;
use Pokemons\Domain\Pokemon\Port\PokemonRepository;
use Pokemons\Domain\Pokemon\Service\LearnsetValidator;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class CreatePokemonHandler
{
    public function __construct(
        private PokemonRepository $repository,
        private MoveRepository $moveRepository,
        private LearnsetValidator $validator
    ) {
    }

    public function __invoke(CreatePokemonCommand $command): void
    {
        $moveIds = $command->moveIds;

        // Cargar los movimientos
        $moves = [];
        foreach ($moveIds as $moveId) {
            $moves[] = $this->moveRepository->getById(new Uuid($moveId));
        }

        // Crear el Pokemon
        $pokemon = Pokemon::create(
            new Uuid($command->id),
            $command->name,
            PokemonType::from($command->type),
            $command->attack,
            $command->defense,
            $command->spAttack,
            $command->spDefense,
            $command->speed,
            $moves
        );

        // Validar movimientos
        $this->validator->validateMovesForPokemon($pokemon, $moves);

        // Persistir
        $this->repository->save($pokemon);
    }
}
