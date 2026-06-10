<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Move;

use Pokemons\Application\Move\Update\UpdateMoveCommand;
use Pokemons\Domain\Bus\Port\CommandBus;
use Pokemons\Domain\Move\Exception\MoveNotFound;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/moves')]
final class UpdateMoveController extends ApiController
{
    public function __construct(private CommandBus $bus)
    {
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(string $id): JsonResponse
    {
        try {
            $body = $this->getRequestBody();

            if (empty($body['name'] ?? '') || empty($body['type'] ?? '')) {
                return $this->ko(['message' => 'name and type are required']);
            }

            $command = new UpdateMoveCommand(
                $id,
                $body['name'],
                $body['type'],
                (int) ($body['power'] ?? 0)
            );

            $this->bus->dispatch($command);

            return $this->ok(['status' => 'updated']);
        } catch (MoveNotFound $e) {
            return $this->ko(['message' => $e->getMessage()]);
        } catch (\InvalidArgumentException $e) {
            return $this->ko(['message' => $e->getMessage()]);
        }
    }
}
