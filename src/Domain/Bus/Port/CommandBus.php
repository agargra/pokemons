<?php

declare(strict_types=1);

namespace Pokemons\Domain\Bus\Port;

use Pokemons\Domain\Bus\Command\Command;
use Pokemons\Domain\Bus\Command\CommandBusResponse;
use Pokemons\Domain\Bus\Exception\CommandBusException;

interface CommandBus
{
    /** @throws CommandBusException */
    public function dispatch(Command $command): void;

    /** @throws CommandBusException */
    public function handledDispatch(Command $command): CommandBusResponse;
}
