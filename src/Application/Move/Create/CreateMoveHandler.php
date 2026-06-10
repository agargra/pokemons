<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\Create;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Move\Port\MoveRepository;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class CreateMoveHandler
{
    public function __construct(
        private MoveRepository $repository
    ) {
    }

    public function __invoke(CreateMoveCommand $command): void
    {
        $move = Move::create(
            new Uuid($command->id),
            $command->name,
            PokemonType::from($command->type),
            $command->power
        );

        $this->repository->save($move);
    }
}
