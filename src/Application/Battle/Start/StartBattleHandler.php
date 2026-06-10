<?php

declare(strict_types=1);

namespace Pokemons\Application\Battle\Start;

use Pokemons\Application\Pokemon\MyPokemonRepository;
use Pokemons\Domain\Battle\Model\Battle;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class StartBattleHandler
{
    public function __construct(
        private MyPokemonRepository $myPokemonRepository,
        private BattleRepository $battleRepository
    ) {
    }

    public function __invoke(StartBattleCommand $command): void
    {
        $p1 = $this->myPokemonRepository->getById(
            new Uuid($command->pokemon1Id)
        );

        $p2 = $this->myPokemonRepository->getById(
            new Uuid($command->pokemon2Id)
        );

        $battle = Battle::create(
            new Uuid($command->battleId),
            [$p1,$p2]
        );

        $battle->start();

        $this->battleRepository->save($battle);
    }
}
