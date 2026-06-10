<?php

declare(strict_types=1);

namespace Pokemons\Domain\Battle\Model;

use Pokemons\Domain\Battle\Event\BattleStarted;
use Pokemons\Domain\Battle\Event\MoveUsed;
use Pokemons\Domain\Shared\Exception\DomainException;
use Pokemons\Domain\Shared\ValueObject\Uuid;
use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Pokemon\Model\MyPokemon;
use Pokemons\Domain\Shared\Model\AggregateRoot;

final class Battle extends AggregateRoot
{
    private function __construct(
        private Uuid $id,
        private MyPokemon $p1,
        private MyPokemon $p2,
        private BattleStatus $status = BattleStatus::CREATED,
        private int $turn = 1,
        private ?Uuid $winner = null
    ) {
    }

    /**
     * @throws DomainException
     */
    public static function create(Uuid $id, ...$pokemons): self
    {
        try {
            return new self($id, $pokemons[0], $pokemons[1]);
        } catch (\InvalidArgumentException $e) {
            throw DomainException::fromMessage("Wrong number of Pokémons for the battle");
        }
    }

    public function start(): void
    {
        $this->status = BattleStatus::IN_PROGRESS;
        $this->record(new BattleStarted($this->id));
    }

    public function executeTurn(
        MyPokemon $attacker,
        MyPokemon $defender,
        Move $move,
        int $damage
    ): void {
        $defender->applyDamage($damage);

        $this->record(new MoveUsed(
            $this->id,
            $attacker->id(),
            $move->id(),
            $damage
        ));

        if ($defender->hp()->isFainted()) {
            $this->finish($attacker->id());
        }

        $this->turn++;
    }

    private function finish(Uuid $winner): void
    {
        $this->status = BattleStatus::FINISHED;
        $this->winner = $winner;

        $this->record(new \Pokemons\Domain\Battle\Event\BattleFinished(
            $this->id,
            $winner
        ));
    }
}
