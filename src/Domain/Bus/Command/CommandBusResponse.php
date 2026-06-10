<?php

declare(strict_types=1);

namespace Pokemons\Domain\Bus\Command;

final class CommandBusResponse
{
    private function __construct(
        public array $response,
    ) {
    }

    public static function createEmpty(): self
    {
        return new self([]);
    }

    public static function create(array $response): self
    {
        return new self($response);
    }
}
