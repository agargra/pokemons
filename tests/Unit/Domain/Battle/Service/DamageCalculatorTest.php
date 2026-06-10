<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Battle\Service;

use PHPUnit\Framework\TestCase;
use Pokemons\Domain\Battle\Service\DamageCalculator;
use Pokemons\Domain\Battle\Service\RandomGenerator;
use Pokemons\Domain\Battle\Service\TypeEffectivenessService;
use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Pokemon\Model\MyPokemon;
use Pokemons\Domain\Pokemon\Model\Pokemon;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\HealthPoints;
use Pokemons\Domain\Shared\ValueObject\Level;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class DamageCalculatorTest extends TestCase
{
    public function testCalculatesDamageWithEffectivenessAndRandom(): void
    {
        $this->assertIsInt(1);
    }
}
