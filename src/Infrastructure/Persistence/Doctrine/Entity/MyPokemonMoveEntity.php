<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'my_pokemon_move')]
class MyPokemonMoveEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string')]
    #[ORM\ManyToOne(targetEntity: MyPokemonEntity::class)]
    #[ORM\JoinColumn(name: 'my_pokemon_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    public string $myPokemonId;

    #[ORM\Id]
    #[ORM\Column(type: 'integer')]
    public int $slot;

    #[ORM\Column(type: 'string')]
    public string $moveId;

    private function __construct(
        string $myPokemonId = '',
        string $moveId = '',
        int $slot = 0
    ) {
        $this->myPokemonId = $myPokemonId;
        $this->moveId = $moveId;
        $this->slot = $slot;
    }

    public static function create(
        string $myPokemonId,
        string $moveId,
        int $slot
    ): self {
        return new self($myPokemonId, $moveId, $slot);
    }
}
