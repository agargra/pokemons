<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Port;

use Pokemons\Domain\Battle\Model\Battle;
use Pokemons\Domain\Shared\ValueObject\Uuid;

interface BattleRepository
{
    public function save(Battle $battle): void;

    public function getById(Uuid $id): Battle;
}
