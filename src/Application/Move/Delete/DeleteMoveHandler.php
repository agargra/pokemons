<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\Delete;

use Pokemons\Domain\Move\Port\MoveRepository;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class DeleteMoveHandler
{
    public function __construct(
        private MoveRepository $repository
    ) {
    }

    public function __invoke(DeleteMoveCommand $command): void
    {
        $this->repository->delete(
            new Uuid($command->id)
        );
    }
}
