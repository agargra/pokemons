<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'type_learnset')]
class TypeLearnsetEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string')]
    public string $pokemonType;

    #[ORM\Id]
    #[ORM\Column(type: 'string')]
    public string $moveId;

    #[ORM\Column(type: 'integer')]
    public int $requiredLevel;
}
