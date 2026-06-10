<?php

declare(strict_types=1);

namespace Pokemons\Application\Stats\Subscriber;

use Pokemons\Domain\Battle\Event\MoveUsed;
use Pokemons\Domain\Shared\Port\LoggerInterface;

final class MoveUsedSubscriber
{
    public function __construct(
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(MoveUsed $event): void
    {
        $data = [
            'battleId' => $event->battleId->value(),
            'attackerId' => $event->attackerId->value(),
            'moveId' => $event->moveId->value(),
            'damage' => $event->damage,
        ];
        $this->logger->logEvent('battle-move-used', $data);
    }
}
