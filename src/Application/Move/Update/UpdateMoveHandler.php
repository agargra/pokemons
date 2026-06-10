<?php

declare(strict_types=1);

namespace Pokemons\Application\Move\Update;

use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Move\Port\MoveRepository;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class UpdateMoveHandler
{
    public function __construct(
        private MoveRepository $repository
    ) {
    }

    public function __invoke(UpdateMoveCommand $command): void
    {
        // Obtener el movimiento existente para validar que existe
        $this->repository->getById(new Uuid($command->id));

        // Crear nuevo Move con los datos actualizados
        $move = Move::create(
            new Uuid($command->id),
            $command->name,
            PokemonType::from($command->type),
            $command->power
        );

        // Guardar (el repositorio hará UPDATE si el ID existe)
        $this->repository->save($move);
    }
}
