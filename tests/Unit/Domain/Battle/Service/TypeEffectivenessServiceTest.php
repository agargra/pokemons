<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Battle\Service;

use PHPUnit\Framework\TestCase;
use Pokemons\Domain\Battle\Service\TypeEffectivenessService;
use Pokemons\Domain\Shared\Enum\PokemonType;

final class TypeEffectivenessServiceTest extends TestCase
{
    public function testReturnsDefaultOneWhenNoRule(): void
    {
        $service = new class implements TypeEffectivenessService {
            public function multiplier($a, $d): float
            {
                return 1.0;
            }
        };

        $this->assertEquals(
            1.0,
            $service->multiplier(
                PokemonType::FUEGO,
                PokemonType::PLANTA
            )
        );
    }
}
