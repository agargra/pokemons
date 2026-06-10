<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Pokemons\Domain\Pokemon\Exception\PokemonNotFound;
use Pokemons\Domain\Pokemon\Model\Pokemon;
use Pokemons\Domain\Pokemon\Port\PokemonRepository;
use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Infrastructure\Persistence\Doctrine\Entity\PokemonEntity;
use Pokemons\Infrastructure\Persistence\Doctrine\Mapper\PokemonMapper;

final class DoctrinePokemonRepository implements PokemonRepository
{
    public function __construct(
        private EntityManagerInterface $em,
        private PokemonMapper $mapper
    ) {
    }

    public function save(Pokemon $pokemon): void
    {
        $entity = $this->mapper->toEntity($pokemon);

        $this->em->persist($entity);
        $this->em->flush();
    }

    public function getById(Uuid $id): Pokemon
    {
        $entity = $this->em->find(PokemonEntity::class, $id->value());

        if (!$entity) {
            throw PokemonNotFound::withId($id->value());
        }

        return $this->mapper->toDomain($entity);
    }

    public function getAll(): array
    {
        $entities = $this->em->getRepository(PokemonEntity::class)->findAll();

        return array_map(
            fn(PokemonEntity $entity) => $this->mapper->toDomain($entity),
            $entities
        );
    }

    public function delete(Uuid $id): void
    {
        $entity = $this->em->find(PokemonEntity::class, $id->value());

        if (!$entity) {
            throw PokemonNotFound::withId($id->value());
        }

        $this->em->remove($entity);
        $this->em->flush();
    }

    public function exists(Uuid $id): bool
    {
        return $this->em->find(PokemonEntity::class, $id->value()) !== null;
    }

    public function getLearnsetByType(string $type): array
    {
        // Query para obtener movimientos del learnset (type_learnset)
        // Movimientos de nivel 1 del mismo tipo
        $qb = $this->em->createQueryBuilder();
        $qb->select('m.id, m.name, m.type, m.power')
            ->from('Pokemons\Infrastructure\Persistence\Doctrine\Entity\MoveEntity', 'm')
            ->innerJoin(
                'Pokemons\Infrastructure\Persistence\Doctrine\Entity\TypeLearnsetEntity',
                'tl',
                \Doctrine\ORM\Query\Expr\Join::WITH,
                'tl.moveId = m.id'
            )
            ->where('tl.pokemonType = :type')
            ->andWhere('tl.requiredLevel = :level')
            ->setParameter('type', $type)
            ->setParameter('level', 1);

        return $qb->getQuery()->getArrayResult();
    }
}
