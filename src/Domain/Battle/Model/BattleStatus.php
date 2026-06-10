<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Model;

enum BattleStatus: string
{
    case CREATED = 'created';
    case IN_PROGRESS = 'in_progress';
    case FINISHED = 'finished';
}
