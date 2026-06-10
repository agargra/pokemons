<?php

declare(strict_types=1);

namespace Pokemons\Domain\Move\Port;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Shared\ValueObject\Uuid;

interface MoveRepository
{
    public function save(Move $move): void;

    public function getById(Uuid $id): Move;

    public function getByName(string $name): Move;

    public function getAll(): array;

    public function findByType(string $type): array;

    public function delete(Uuid $id): void;

    public function exists(Uuid $id): bool;
}
