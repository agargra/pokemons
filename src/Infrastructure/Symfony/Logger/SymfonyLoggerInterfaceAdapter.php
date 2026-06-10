<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Logger;

use Psr\Log\LoggerInterface;
use Pokemons\Domain\Shared\Port\LoggerInterface as PokemonsLoggerInterface;

readonly class SymfonyLoggerInterfaceAdapter implements PokemonsLoggerInterface
{
    public function __construct(
        private LoggerInterface $logger
    ) {
    }

    public function info(string $message, array $context = []): void
    {
        $this->logger->info($message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->logger->error($message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->logger->warning($message, $context);
    }

    public function logEvent(string $type, array $data): void
    {
        $data = ['type' => $type, 'data' => $data];
        $this->info(json_encode($data));
    }
}
