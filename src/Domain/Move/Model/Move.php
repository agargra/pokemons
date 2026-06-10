<?php

declare(strict_types=1);

namespace Pokemons\Domain\Move\Model;

use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class Move
{
    private function __construct(
        private Uuid $id,
        private string $name,
        private PokemonType $type,
        private int $power
    ) {
        $this->validate();
    }

    public static function create(
        Uuid $id,
        string $name,
        PokemonType $type,
        int $power
    ): self {
        return new self($id, $name, $type, $power);
    }

    private function validate(): void
    {
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Move name cannot be empty');
        }

        if ($this->power < 0 || $this->power > 150) {
            throw new \InvalidArgumentException('Move power must be between 0 and 150');
        }
    }

    public function id(): Uuid
    {
        return $this->id;
    }
    public function name(): string
    {
        return $this->name;
    }
    public function type(): PokemonType
    {
        return $this->type;
    }
    public function power(): int
    {
        return $this->power;
    }
}
