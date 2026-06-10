<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Move;

use Pokemons\Application\Move\Create\CreateMoveCommand;
use Pokemons\Domain\Bus\Port\CommandBus;
use Pokemons\Domain\Move\Exception\MoveNotFound;
use Pokemons\Domain\Move\Port\MoveRepository as DomainMoveRepository;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/moves')]
final class CreateMoveController extends ApiController
{
    public function __construct(
        private CommandBus $bus,
        private DomainMoveRepository $repository
    ) {
    }

    #[Route('', methods: ['POST'])]
    public function create(): JsonResponse
    {
        try {
            $body = $this->getRequestBody();

            if (empty($body['id'] ?? '') || empty($body['name'] ?? '') || empty($body['type'] ?? '')) {
                return $this->ko(['message' => 'id, name and type are required']);
            }

            $command = new CreateMoveCommand(
                $body['id'],
                $body['name'],
                $body['type'],
                (int) ($body['power'] ?? 0)
            );

            $this->bus->dispatch($command);

            // return created resource
            $move = $this->repository->getById(new \Pokemons\Domain\Shared\ValueObject\Uuid($body['id']));

            return $this->ok([
                'id' => $move->id()->value(),
                'name' => $move->name(),
                'type' => $move->type()->value,
                'power' => $move->power()
            ]);
        } catch (MoveNotFound $e) {
            return $this->ko(['message' => $e->getMessage()]);
        } catch (\InvalidArgumentException $e) {
            return $this->ko(['message' => $e->getMessage()]);
        }
    }
}
