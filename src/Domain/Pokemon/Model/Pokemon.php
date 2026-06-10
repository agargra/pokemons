<?php

declare(strict_types=1);

namespace Pokemons\Domain\Pokemon\Model;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class Pokemon
{
    public function __construct(
        private Uuid $id,
        private string $name,
        private PokemonType $type,
        private int $baseAttack,
        private int $baseDefense,
        private int $baseSpAttack,
        private int $baseSpDefense,
        private int $baseSpeed,
        /** @var Move[] */
        private array $learnset
    ) {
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
    public function baseAttack(): int
    {
        return $this->baseAttack;
    }
    public function baseDefense(): int
    {
        return $this->baseDefense;
    }
    public function baseSpAttack(): int
    {
        return $this->baseSpAttack;
    }
    public function baseSpDefense(): int
    {
        return $this->baseSpDefense;
    }
    public function baseSpeed(): int
    {
        return $this->baseSpeed;
    }
    public function learnset(): array
    {
        return $this->learnset;
    }
}
