<?php

declare(strict_types=1);

namespace Pokemons\Domain\Shared\Model;

abstract class AggregateRoot
{
    private array $events = [];

    protected function record(object $event): void
    {
        $this->events[] = $event;
    }

    public function pullEvents(): array
    {
        $events = $this->events;
        $this->events = [];
        return $events;
    }
}
