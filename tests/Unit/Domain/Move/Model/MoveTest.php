<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Move\Model;

use PHPUnit\Framework\TestCase;
use Pokemons\Domain\Move\Model\Move;
use Pokemons\Domain\Shared\Enum\PokemonType;
use Pokemons\Domain\Shared\ValueObject\Uuid;

final class MoveTest extends TestCase
{
    private const VALID_UUID = '01976b4d-8c6c-7f40-b001-000000000001';

    public function testCreateWithValidData(): void
    {
        $move = Move::create(
            new Uuid(self::VALID_UUID),
            'Ascuas',
            PokemonType::FUEGO,
            40
        );

        $this->assertSame(self::VALID_UUID, $move->id()->value());
        $this->assertSame('Ascuas', $move->name());
        $this->assertSame(PokemonType::FUEGO, $move->type());
        $this->assertSame(40, $move->power());
    }

    public function testCreateWithEmptyNameThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Move::create(
            new Uuid(self::VALID_UUID),
            '',
            PokemonType::FUEGO,
            40
        );
    }
}
