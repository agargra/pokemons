<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'type_effectiveness')]
class TypeEffectivenessEntity
{
    #[ORM\Id]
    #[ORM\Column]
    public string $attackType;

    #[ORM\Id]
    #[ORM\Column]
    public string $defenseType;

    #[ORM\Column(type: 'float')]
    public float $multiplier;
}
