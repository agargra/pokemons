<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Listener;

use Pokemons\Domain\Bus\Exception\BusException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Pokemons\Domain\Shared\Exception\DomainException;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Throwable;

#[AsEventListener(event: 'kernel.exception', priority: 10)]
readonly class ApiExceptionListener
{
    public function __construct(#[Autowire('%kernel.environment%')] private string $environment)
    {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof BusException) {
            $exception = $exception->getPrevious() ?? $exception;
        }

        $responseException = $this->getResponseException($exception);

        if ($this->environment === 'dev') {
            $responseException->details = [
                'message' => $exception->getMessage(),
                'file'    => $exception->getFile(),
                'line'    => $exception->getLine(),
                'trace'   => $exception->getTraceAsString(),
            ];
        }

        $event->setResponse(new JsonResponse($responseException, $responseException->status));
    }

    private function getResponseException(Throwable $exception): ResponseExceptionDto
    {
        if ($exception instanceof DomainException) {
            return ResponseExceptionDto::fromDomainException($exception);
        }

        if ($exception instanceof HttpExceptionInterface) {
            return ResponseExceptionDto::fromHttpException($exception);
        }

        return ResponseExceptionDto::fromUnexpectedException($exception);
    }
}
