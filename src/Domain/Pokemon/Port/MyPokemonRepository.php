<?php

declare(strict_types=1);

namespace Pokemons\Domain\Pokemon\Port;

use Pokemons\Domain\Pokemon\Model\MyPokemon;
use Pokemons\Domain\Shared\ValueObject\Uuid;

interface MyPokemonRepository
{
    public function save(MyPokemon $myPokemon): void;

    public function getById(Uuid $id): MyPokemon;

    public function getAll(): array;

    public function findByOwnerId(Uuid $ownerId): array;

    public function delete(Uuid $id): void;

    public function exists(Uuid $id): bool;
}
