<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: 'Pokemons\Infrastructure\Persistence\Doctrine\Repository\DoctrineMoveRepository')]
#[ORM\Table(name: 'move')]
class MoveEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string')]
    public string $id;

    #[ORM\Column]
    public string $name;

    #[ORM\Column]
    public string $type;

    #[ORM\Column]
    public int $power;

    private function __construct(
        string $id = '',
        string $name = '',
        string $type = '',
        int $power = 0
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->power = $power;
    }

    public static function create(
        string $id,
        string $name,
        string $type,
        int $power
    ): self {
        return new self($id, $name, $type, $power);
    }
}
