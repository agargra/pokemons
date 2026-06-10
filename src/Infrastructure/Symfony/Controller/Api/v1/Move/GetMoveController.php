<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Move;

use Pokemons\Domain\Move\Exception\MoveNotFound;
use Pokemons\Domain\Move\Port\MoveRepository as DomainMoveRepository;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/moves')]
final class GetMoveController extends ApiController
{
    public function __construct(private DomainMoveRepository $repository)
    {
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(string $id): JsonResponse
    {
        try {
            $move = $this->repository->getById(new \Pokemons\Domain\Shared\ValueObject\Uuid($id));

            return $this->ok([
                'id' => $move->id()->value(),
                'name' => $move->name(),
                'type' => $move->type()->value,
                'power' => $move->power()
            ]);
        } catch (MoveNotFound $e) {
            return $this->ko(['message' => $e->getMessage()]);
        }
    }
}
