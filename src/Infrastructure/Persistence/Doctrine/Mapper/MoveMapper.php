<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Mapper;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\MoveEntity;

final class MoveMapper
{
    public function toDomain(MoveEntity $entity): Move
    {
        return Move::create(
            new Uuid($entity->id),
            $entity->name,
            PokemonType::from($entity->type),
            $entity->power
        );
    }

    public function toEntity(Move $move): MoveEntity
    {
        return MoveEntity::create(
            $move->id()->value(),
            $move->name(),
            $move->type()->value,
            $move->power()
        );
    }
}
