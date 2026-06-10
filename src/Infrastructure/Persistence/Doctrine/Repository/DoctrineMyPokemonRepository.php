<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Pokemons\Domain\Pokemon\Exception\MyPokemonNotFound;
use Pokemons\Domain\Pokemon\Model\MyPokemon;
use Pokemons\Domain\Pokemon\Port\MyPokemonRepository;
use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\MyPokemonEntity;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\MyPokemonMoveEntity;
use Pokemons\Infrastructure\Persistence\Doctrine\Mapper\MyPokemonMapper;

final class DoctrineMyPokemonRepository implements MyPokemonRepository
{
    public function __construct(
        private EntityManagerInterface $em,
        private MyPokemonMapper $mapper
    ) {
    }

    public function save(MyPokemon $myPokemon): void
    {
        // Limpiar movimientos anteriores si existen
        $existingMoves = $this->em->getRepository(MyPokemonMoveEntity::class)
            ->findBy(['myPokemonId' => $myPokemon->id()->value()]);

        foreach ($existingMoves as $move) {
            $this->em->remove($move);
        }

        // Persistir la entidad principal
        $entity = $this->mapper->toEntity($myPokemon);
        $this->em->persist($entity);

        // Persistir los movimientos
        foreach ($myPokemon->moves() as $index => $move) {
            $myPokemonMove = MyPokemonMoveEntity::create(
                $myPokemon->id()->value(),
                $move->id()->value(),
                $index + 1  // Los slots empiezan en 1
            );
            $this->em->persist($myPokemonMove);
        }

        $this->em->flush();
    }

    public function getById(Uuid $id): MyPokemon
    {
        $entity = $this->em->find(MyPokemonEntity::class, $id->value());

        if (!$entity) {
            throw MyPokemonNotFound::withId($id->value());
        }

        return $this->mapper->toDomain($entity);
    }

    public function getAll(): array
    {
        $entities = $this->em->getRepository(MyPokemonEntity::class)->findAll();

        return array_map(
            fn(MyPokemonEntity $entity) => $this->mapper->toDomain($entity),
            $entities
        );
    }

    public function findByOwnerId(Uuid $ownerId): array
    {
        $entities = $this->em->getRepository(MyPokemonEntity::class)
            ->findBy(['ownerId' => $ownerId->value()]);

        return array_map(
            fn(MyPokemonEntity $entity) => $this->mapper->toDomain($entity),
            $entities
        );
    }

    public function delete(Uuid $id): void
    {
        $entity = $this->em->find(MyPokemonEntity::class, $id->value());

        if (!$entity) {
            throw MyPokemonNotFound::withId($id->value());
        }

        // Eliminar movimientos asociados
        $moves = $this->em->getRepository(MyPokemonMoveEntity::class)
            ->findBy(['myPokemonId' => $id->value()]);

        foreach ($moves as $move) {
            $this->em->remove($move);
        }

        $this->em->remove($entity);
        $this->em->flush();
    }

    public function exists(Uuid $id): bool
    {
        return $this->em->find(MyPokemonEntity::class, $id->value()) !== null;
    }
}
