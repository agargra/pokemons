<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\FindAll;

use Pokemons\Domain\Move\Port\MoveRepository;

final class FindAllMovesHandler
{
    public function __construct(
        private MoveRepository $repository
    ) {
    }

    public function __invoke(FindAllMovesCommand $command): array
    {
        return $this->repository->getAll();
    }
}
