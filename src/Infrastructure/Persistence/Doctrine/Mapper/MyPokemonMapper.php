<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Mapper;

use Doctrine\ORM\EntityManagerInterface;
use Pokemons\Domain\Pokemon\Model\MyPokemon;
use Pokemons\Domain\Shared\ValueObject\HealthPoints;
use Pokemons\Domain\Shared\ValueObject\Level;
use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\MoveEntity;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\MyPokemonEntity;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\MyPokemonMoveEntity;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\PokemonEntity;

final class MyPokemonMapper
{
    public function __construct(
        private EntityManagerInterface $em,
        private PokemonMapper $pokemonMapper,
        private MoveMapper $moveMapper
    ) {
    }

    public function toDomain(MyPokemonEntity $entity): MyPokemon
    {
        // Cargar el Pokémon base
        $pokemonEntity = $this->em->find(PokemonEntity::class, $entity->pokemonId);
        if (!$pokemonEntity) {
            throw new \RuntimeException(sprintf('Pokemon with id "%s" not found', $entity->pokemonId));
        }

        $pokemon = $this->pokemonMapper->toDomain($pokemonEntity);

        // Cargar los movimientos ordenados por slot
        $myPokemonMoves = $this->em->getRepository(MyPokemonMoveEntity::class)
            ->findBy(['myPokemonId' => $entity->id], ['slot' => 'ASC']);

        $moves = [];
        foreach ($myPokemonMoves as $myPokemonMove) {
            $moveEntity = $this->em->find(MoveEntity::class, $myPokemonMove->moveId);
            if ($moveEntity) {
                $moves[] = $this->moveMapper->toDomain($moveEntity);
            }
        }

        if (count($moves) !== 4) {
            throw new \RuntimeException('MyPokemon must have exactly 4 moves');
        }

        return MyPokemon::create(
            new Uuid($entity->id),
            new Uuid($entity->ownerId),
            $pokemon,
            new Level($entity->level),
            new HealthPoints($entity->currentHealth, $entity->maxHealth),
            $moves
        );
    }

    public function toEntity(MyPokemon $myPokemon): MyPokemonEntity
    {
        return MyPokemonEntity::create(
            $myPokemon->id()->value(),
            $myPokemon->ownerId()->value(),
            $myPokemon->pokemon()->id()->value(),
            $myPokemon->level()->value(),
            $myPokemon->hp()->current(),
            $myPokemon->hp()->max()
        );
    }
}
