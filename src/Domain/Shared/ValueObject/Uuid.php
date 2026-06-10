<?php

declare(strict_types=1);

namespace Pokemons\Domain\Shared\ValueObject;

use InvalidArgumentException;

final readonly class Uuid
{
    public function __construct(
        private string $value
    ) {
        if (!self::isValid($value)) {
            throw new InvalidArgumentException("Invalid UUID: $value");
        }
    }

    public static function generate(): self
    {
        return new self(self::uuidv30());
    }

    public function value(): string
    {
        return $this->value;
    }

    private static function isValid(string $uuid): bool
    {
        return (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $uuid
        );
    }

    private static function uuidv30(): string
    {
        return \sprintf(
            '%s-%s-%s-%s-%s',
            substr(bin2hex(random_bytes(8)), 0, 8),
            substr(bin2hex(random_bytes(4)), 0, 4),
            substr(bin2hex(random_bytes(4)), 0, 4),
            substr(bin2hex(random_bytes(4)), 0, 4),
            substr(bin2hex(random_bytes(12)), 0, 12),
        );
    }
}
