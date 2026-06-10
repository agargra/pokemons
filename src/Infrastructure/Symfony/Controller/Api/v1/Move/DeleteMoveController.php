<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Move;

use Pokemons\Application\Move\Delete\DeleteMoveCommand;
use Pokemons\Domain\Bus\Port\CommandBus;
use Pokemons\Domain\Move\Exception\MoveNotFound;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/moves')]
final class DeleteMoveController extends ApiController
{
    public function __construct(private CommandBus $bus)
    {
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(string $id): JsonResponse
    {
        try {
            $command = new DeleteMoveCommand($id);
            $this->bus->dispatch($command);

            return $this->ok(['status' => 'deleted']);
        } catch (MoveNotFound $e) {
            return $this->ko(['message' => $e->getMessage()]);
        }
    }
}
