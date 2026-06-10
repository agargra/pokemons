<?php

declare(strict_types=1);

namespace Pokemons\Application\Battle\ExecuteTurn;

use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Domain\Battle\Service\DamageCalculator;
use Pokemons\Application\Battle\BattleRepository;
use Pokemons\Application\Move\MoveRepository;
use Pokemons\Application\Pokemon\MyPokemonRepository;

final class ExecuteTurnHandler
{
    public function __construct(
        private BattleRepository $battleRepository,
        private MyPokemonRepository $myPokemonRepository,
        private MoveRepository $moveRepository,
        private DamageCalculator $damageCalculator,
        private \Pokemons\Application\Shared\Bus\EventDispatcher $dispatcher
    ) {
    }

    public function __invoke(ExecuteTurnCommand $command): void
    {
        $battle = $this->battleRepository->getById(
            new Uuid($command->battleId)
        );

        $attacker = $this->myPokemonRepository->getById(
            new Uuid($command->attackerId)
        );

        $defender = $this->myPokemonRepository->getById(
            new Uuid($command->defenderId)
        );

        $move = $this->moveRepository->getById(
            new Uuid($command->moveId)
        );

        $damage = $this->damageCalculator->calculate(
            $attacker,
            $defender,
            $move
        );

        $battle->executeTurn(
            $attacker,
            $defender,
            $move,
            $damage
        );

        foreach ($battle->pullEvents() as $event) {
            $this->dispatcher->dispatch($event);
        }

        $this->battleRepository->save($battle);
    }
}
