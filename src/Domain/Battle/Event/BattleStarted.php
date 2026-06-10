<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Event;

use Pokemons\Domain\Bus\Event\DomainEvent;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class BattleStarted extends DomainEvent
{
    public function __construct(
        public readonly Uuid $battleId,
    ) {
    }
}
