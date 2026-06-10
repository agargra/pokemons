<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Move\Exception;

use PHPUnit\Framework\TestCase;
use Pokemons\Domain\Move\Exception\MoveNotFound;

final class MoveNotFoundTest extends TestCase
{
    public function testWithIdContainsIdInMessage(): void
    {
        $ex = MoveNotFound::withId('abc-123');

        $this->assertStringContainsString('abc-123', $ex->getMessage());
    }

    public function testWithNameContainsNameInMessage(): void
    {
        $ex = MoveNotFound::withName('Thunder');

        $this->assertStringContainsString('Thunder', $ex->getMessage());
    }
}
