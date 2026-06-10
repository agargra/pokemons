<?php

declare(strict_types=1);

namespace Pokemons\Domain\Bus\Port;

use Pokemons\Domain\Bus\Event\DomainEvent;
use Pokemons\Domain\Bus\Exception\EventBusException;

interface EventBus
{
    /** @throws EventBusException */
    public function publish(DomainEvent $domainEvent): void;
}
