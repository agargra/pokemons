<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'pokemon')]
class PokemonEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string')]
    public string $id;

    #[ORM\Column]
    public string $name;

    #[ORM\Column]
    public string $type;

    #[ORM\Column]
    public int $baseAttack;

    #[ORM\Column]
    public int $baseDefense;

    #[ORM\Column]
    public int $baseSpAttack;

    #[ORM\Column]
    public int $baseSpDefense;

    #[ORM\Column]
    public int $baseSpeed;

    public function __construct(
        string $id = '',
        string $name = '',
        string $type = '',
        int $baseAttack = 0,
        int $baseDefense = 0,
        int $baseSpAttack = 0,
        int $baseSpDefense = 0,
        int $baseSpeed = 0
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->baseAttack = $baseAttack;
        $this->baseDefense = $baseDefense;
        $this->baseSpAttack = $baseSpAttack;
        $this->baseSpDefense = $baseSpDefense;
        $this->baseSpeed = $baseSpeed;
    }
}
