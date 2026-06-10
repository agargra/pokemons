<?php

declare(strict_types=1);

namespace Pokemons\Domain\Shared\ValueObject;

final class HealthPoints
{
    public function __construct(
        private int $current,
        private int $max
    ) {
        if ($current < 0 || $max <= 0 || $current > $max) {
            throw new \InvalidArgumentException("Invalid HP");
        }
    }

    public function current(): int
    {
        return $this->current;
    }
    public function max(): int
    {
        return $this->max;
    }

    public function applyDamage(int $damage): void
    {
        $this->current = max(0, $this->current - $damage);
    }

    public function isFainted(): bool
    {
        return $this->current <= 0;
    }
}
