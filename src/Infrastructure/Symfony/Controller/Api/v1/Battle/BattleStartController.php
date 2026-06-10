<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Battle;

use Pokemons\Application\Battle\Start\StartBattleCommand;
use Pokemons\Domain\Bus\Port\CommandBus;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/battle')]
final class BattleStartController extends ApiController
{
    public function __construct(
        private CommandBus $bus
    ) {
    }

    #[Route('/start', methods: ['POST'])]
    public function start(Request $request): JsonResponse
    {
        $body = $this->getRequestBody();
        $command = new StartBattleCommand(
            $body['battleId'],
            $body['pokemon1Id'],
            $body['pokemon2Id']
        );

        $this->bus->dispatch($command);

        return $this->ok(['status' => 'started']);
    }
}
