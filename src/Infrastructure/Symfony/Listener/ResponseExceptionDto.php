<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Listener;

use Pokemons\Domain\Shared\Exception\DomainException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ResponseExceptionDto
{
    private function __construct(
        public readonly int $status,
        public readonly string $title,
        public readonly string $message,
        public array $details = [],
    ) {
    }

    public static function fromDomainException(DomainException $exception): self
    {
        return new self(
            status: Response::HTTP_BAD_REQUEST,
            title: 'Domain Error',
            message: $exception->getMessage(),
        );
    }

    public static function fromHttpException(HttpExceptionInterface $exception): self
    {
        return new self(
            status: $exception->getStatusCode(),
            title: 'HTTP Error',
            message: $exception->getMessage(),
        );
    }

    public static function fromUnexpectedException(Throwable $exception): self
    {
        return new self(
            status: Response::HTTP_INTERNAL_SERVER_ERROR,
            title: 'Unexpected Error',
            message: 'Try again or contact administrator',
        );
    }
}
