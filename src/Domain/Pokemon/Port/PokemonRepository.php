<?php

declare(strict_types=1);

namespace Pokemons\Domain\Pokemon\Port;

use Pokemons\Domain\Pokemon\Model\Pokemon;
use Pokemons\Domain\Shared\ValueObject\Uuid;

interface PokemonRepository
{
    public function save(Pokemon $pokemon): void;

    public function getById(Uuid $id): Pokemon;

    public function getAll(): array;

    public function delete(Uuid $id): void;

    public function exists(Uuid $id): bool;

    /**
     * Obtiene los movimientos disponibles en el learnset para un tipo de Pokémon.
     * Retorna movimientos de nivel 1 del mismo tipo.
+     *
+     * @return array{id: string, name: string, type: string, power: int}[]
     */
    public function getLearnsetByType(string $type): array;
}
