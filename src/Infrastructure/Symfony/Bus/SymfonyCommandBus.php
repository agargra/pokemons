<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Bus;

use Pokemons\Domain\Bus\Command\Command;
use Pokemons\Domain\Bus\Command\CommandBusResponse;
use Pokemons\Domain\Bus\Port\CommandBus;
use Pokemons\Domain\Bus\Exception\CommandBusException;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Throwable;

final class SymfonyCommandBus implements CommandBus
{
    use HandleTrait;

    public function __construct(
        private readonly MessageBusInterface $bus,
    ) {
        $this->messageBus = $bus;
    }

    public function dispatch(Command $command): void
    {
        try {
            $this->bus->dispatch($command);
        } catch (Throwable $exception) {
            throw CommandBusException::fromThrowable($exception);
        }
    }

    public function handledDispatch(Command $command): CommandBusResponse
    {
        try {
            return $this->handle($command);
        } catch (Throwable $exception) {
            throw CommandBusException::fromThrowable($exception);
        }
    }
}
