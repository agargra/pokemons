<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'my_pokemon')]
class MyPokemonEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string')]
    public string $id;

    #[ORM\Column(type: 'string')]
    public string $ownerId;

    #[ORM\Column(type: 'string')]
    public string $pokemonId;

    #[ORM\Column(type: 'integer')]
    public int $level;

    #[ORM\Column(type: 'integer')]
    public int $currentHealth;

    #[ORM\Column(type: 'integer')]
    public int $maxHealth;

    private function __construct(
        string $id = '',
        string $ownerId = '',
        string $pokemonId = '',
        int $level = 1,
        int $currentHealth = 0,
        int $maxHealth = 0
    ) {
        $this->id = $id;
        $this->ownerId = $ownerId;
        $this->pokemonId = $pokemonId;
        $this->level = $level;
        $this->currentHealth = $currentHealth;
        $this->maxHealth = $maxHealth;
    }

    public static function create(
        string $id,
        string $ownerId,
        string $pokemonId,
        int $level,
        int $currentHealth,
        int $maxHealth
    ): self {
        return new self($id, $ownerId, $pokemonId, $level, $currentHealth, $maxHealth);
    }
}
