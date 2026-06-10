<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Mapper;

use Pokemons\Domain\Pokemon\Model\Pokemon;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\PokemonEntity;

final class PokemonMapper
{
    public function toDomain(PokemonEntity $entity): Pokemon
    {
        return new Pokemon(
            new Uuid($entity->id),
            $entity->name,
            PokemonType::from($entity->type),
            $entity->baseAttack,
            $entity->baseDefense,
            $entity->baseSpAttack,
            $entity->baseSpDefense,
            $entity->baseSpeed,
            [] // learnset se resuelve en otra tabla (simplificado)
        );
    }

    public function toEntity(Pokemon $pokemon): PokemonEntity
    {
        return new PokemonEntity(
            $pokemon->id()->value(),
            $pokemon->name(),
            $pokemon->type()->value,
            $pokemon->baseAttack(),
            $pokemon->baseDefense(),
            $pokemon->baseSpAttack(),
            $pokemon->baseSpDefense(),
            $pokemon->baseSpeed()
        );
    }
}
