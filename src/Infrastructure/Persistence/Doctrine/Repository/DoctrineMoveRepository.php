<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Pokemons\Domain\Move\Exception\MoveNotFound;
use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Move\Port\MoveRepository;
use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\MoveEntity;
use Pokemons\Infrastructure\Persistence\Doctrine\Mapper\MoveMapper;

final class DoctrineMoveRepository implements MoveRepository
{
    public function __construct(
        private EntityManagerInterface $em,
        private MoveMapper $mapper
    ) {
    }

    public function save(Move $move): void
    {
        $entity = $this->mapper->toEntity($move);

        // Si la entidad existe, actualizar; sino, insertarla
        $existingEntity = $this->em->find(MoveEntity::class, $move->id()->value());
        if ($existingEntity) {
            $existingEntity->name = $entity->name;
            $existingEntity->type = $entity->type;
            $existingEntity->power = $entity->power;
            $this->em->persist($existingEntity);
        } else {
            $this->em->persist($entity);
        }

        $this->em->flush();
    }

    public function getById(Uuid $id): Move
    {
        $entity = $this->em->find(MoveEntity::class, $id->value());

        if (!$entity) {
            throw MoveNotFound::withId($id->value());
        }

        return $this->mapper->toDomain($entity);
    }

    public function getByName(string $name): Move
    {
        $entity = $this->em->getRepository(MoveEntity::class)
            ->findOneBy(['name' => $name]);

        if (!$entity) {
            throw MoveNotFound::withName($name);
        }

        return $this->mapper->toDomain($entity);
    }

    public function getAll(): array
    {
        $entities = $this->em->getRepository(MoveEntity::class)
            ->findAll();

        return array_map(
            fn(MoveEntity $entity) => $this->mapper->toDomain($entity),
            $entities
        );
    }

    public function findByType(string $type): array
    {
        $entities = $this->em->getRepository(MoveEntity::class)
            ->findBy(['type' => $type]);

        return array_map(
            fn(MoveEntity $entity) => $this->mapper->toDomain($entity),
            $entities
        );
    }

    public function delete(Uuid $id): void
    {
        $entity = $this->em->find(MoveEntity::class, $id->value());

        if (!$entity) {
            throw MoveNotFound::withId($id->value());
        }

        $this->em->remove($entity);
        $this->em->flush();
    }

    public function exists(Uuid $id): bool
    {
        return $this->em->find(MoveEntity::class, $id->value()) !== null;
    }
}
