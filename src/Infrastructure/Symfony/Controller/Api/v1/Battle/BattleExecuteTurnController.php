<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Battle;

use Pokemons\Application\Battle\ExecuteTurn\ExecuteTurnCommand;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/battle')]
final class BattleExecuteTurnController extends ApiController
{
    #[Route('/turn', methods: ['POST'])]
    public function turn(Request $request): JsonResponse
    {
         $body = $this->getRequestBody();
         $command = new ExecuteTurnCommand(
             $body['battleId'],
             $body['attackerId'],
             $body['defenderId'],
             $body['moveId']
         );

         $this->bus->dispatch($command);

         return new JsonResponse(['status' => 'ok']);
    }
}
