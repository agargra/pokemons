<?php

declare(strict_types=1);

namespace Pokemons\Domain\Shared\Port;

interface LoggerInterface
{
    public function info(string $message, array $context = []): void;

    public function error(string $message, array $context = []): void;

    public function warning(string $message, array $context = []): void;

    public function logEvent(string $type, array $data): void;
}
