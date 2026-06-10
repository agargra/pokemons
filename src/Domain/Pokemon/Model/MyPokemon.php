<?php

declare(strict_types=1);

namespace Pokemons\Domain\Pokemon\Model;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Shared\ValueObject\HealthPoints;
use Pokemons\Domain\Shared\ValueObject\Level;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class MyPokemon
{
    /** @var Move[] */
    private array $moves;

    public function __construct(
        private Uuid $id,
        private Uuid $ownerId,
        private Pokemon $pokemon,
        private Level $level,
        private HealthPoints $hp,
        array $moves
    ) {
        if (count($moves) !== 4) {
            throw new \InvalidArgumentException("A Pokémon must have 4 moves");
        }

        $this->moves = $moves;
    }

    public function id(): Uuid
    {
        return $this->id;
    }
    public function ownerId(): Uuid
    {
        return $this->ownerId;
    }
    public function pokemon(): Pokemon
    {
        return $this->pokemon;
    }
    public function level(): Level
    {
        return $this->level;
    }
    public function hp(): HealthPoints
    {
        return $this->hp;
    }

    public function moves(): array
    {
        return $this->moves;
    }

    public function replaceMoves(array $moves): void
    {
        if (count($moves) !== 4) {
            throw new \DomainException("Must have exactly 4 moves");
        }

        $this->moves = $moves;
    }

    public function applyDamage(int $damage): void
    {
        $this->hp->applyDamage($damage);
    }
}
