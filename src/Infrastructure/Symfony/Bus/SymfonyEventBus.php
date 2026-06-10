<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Bus;

use Pokemons\Domain\Bus\Event\DomainEvent;
use Pokemons\Domain\Bus\Port\EventBus;
use Pokemons\Domain\Bus\Exception\EventBusException;
use Symfony\Component\Messenger\MessageBusInterface;
use Throwable;

final class SymfonyEventBus implements EventBus
{
    public function __construct(
        private readonly MessageBusInterface $bus
    ) {
    }

    public function publish(DomainEvent $domainEvent): void
    {
        try {
            $this->bus->dispatch($domainEvent);
        } catch (Throwable $exception) {
            throw EventBusException::fromThrowable($exception);
        }
    }
}
