<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Pokemons\Domain\Battle\Service\TypeEffectivenessService;
use Pokemons\Domain\Shared\Enum\PokemonType;

final class DoctrineTypeEffectivenessService implements TypeEffectivenessService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
    }

    public function multiplier(
        PokemonType $attack,
        PokemonType $defense
    ): float {
        $result = $this->em->getConnection()->fetchOne(
            'SELECT multiplier
             FROM type_effectiveness
             WHERE attackType = :a AND defenseType = :d',
            [
                'a' => $attack->value,
                'd' => $defense->value
            ]
        );

        return $result !== false ? (float) $result : 1.0;
    }
}
