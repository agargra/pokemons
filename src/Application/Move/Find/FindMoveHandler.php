<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\Find;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Move\Port\MoveRepository;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class FindMoveHandler
{
    public function __construct(
        private MoveRepository $repository
    ) {
    }

    public function __invoke(FindMoveCommand $command): Move
    {
        return $this->repository->getById(
            new Uuid($command->id)
        );
    }
}
