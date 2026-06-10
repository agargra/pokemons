<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Move;

use Pokemons\Domain\Move\Port\MoveRepository as DomainMoveRepository;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/moves')]
final class ListMovesController extends ApiController
{
    public function __construct(private DomainMoveRepository $repository)
    {
    }

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $moves = $this->repository->getAll();

        $result = array_map(fn($m) => [
            'id' => $m->id()->value(),
            'name' => $m->name(),
            'type' => $m->type()->value,
            'power' => $m->power()
        ], $moves);

        return $this->ok($result);
    }
}
