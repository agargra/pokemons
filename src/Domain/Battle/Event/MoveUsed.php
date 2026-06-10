<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Event;

use Pokemons\Domain\Bus\Event\DomainEvent;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class MoveUsed extends DomainEvent
{
    public function __construct(
        public readonly Uuid $battleId,
        public readonly Uuid $attackerId,
        public readonly Uuid $moveId,
        public readonly int $damage
    ) {
    }
}
