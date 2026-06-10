<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Symfony\Listener;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\Response;
use Pokemons\Infrastructure\Symfony\Listener\ApiExceptionListener;
use Pokemons\Domain\Shared\Exception\DomainException;
use Pokemons\Domain\Bus\Exception\EventBusException;

class ApiExceptionListenerTest extends TestCase
{
    private MockObject $kernel;

    protected function setUp(): void
    {
        $this->kernel = $this->createMock(HttpKernelInterface::class);
    }

    public function testListenerHandlesDomainException(): void
    {
        $listener = new ApiExceptionListener('prod');
        $domainException = DomainException::fromMessage('Invalid operation');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $domainException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertEquals('Domain Error', $content['title']);
        $this->assertEquals('Invalid operation', $content['message']);
    }

    public function testListenerHandlesHttpException(): void
    {
        $listener = new ApiExceptionListener('prod');
        $httpException = new BadRequestHttpException('Bad request');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $httpException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertEquals('HTTP Error', $content['title']);
    }

    public function testListenerHandlesNotFoundHttpException(): void
    {
        $listener = new ApiExceptionListener('prod');
        $httpException = new NotFoundHttpException('Resource not found');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $httpException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $this->assertEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertEquals('HTTP Error', $content['title']);
    }

    public function testListenerHandlesUnexpectedException(): void
    {
        $listener = new ApiExceptionListener('prod');
        $unexpectedException = new \RuntimeException('Something went wrong');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $unexpectedException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_INTERNAL_SERVER_ERROR, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertEquals('Unexpected Error', $content['title']);
        $this->assertEquals('Try again or contact administrator', $content['message']);
    }

    public function testListenerAddsDetailsInDevEnvironment(): void
    {
        $listener = new ApiExceptionListener('dev');
        $domainException = DomainException::fromMessage('Invalid operation');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $domainException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $content = json_decode($response->getContent(), true);

        $this->assertArrayHasKey('details', $content);
        $this->assertArrayHasKey('message', $content['details']);
        $this->assertArrayHasKey('file', $content['details']);
        $this->assertArrayHasKey('line', $content['details']);
        $this->assertArrayHasKey('trace', $content['details']);
        $this->assertEquals('Invalid operation', $content['details']['message']);
    }

    public function testListenerDoesNotAddDetailsInProdEnvironment(): void
    {
        $listener = new ApiExceptionListener('prod');
        $domainException = DomainException::fromMessage('Invalid operation');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $domainException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $content = json_decode($response->getContent(), true);

        $this->assertEmpty($content['details']);
    }

    public function testListenerHandlesBusExceptionWithoutPrevious(): void
    {
        $listener = new ApiExceptionListener('prod');
        $exception = new \RuntimeException('Some error');
        $busException = EventBusException::fromThrowable($exception);
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $busException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $content = json_decode($response->getContent(), true);

        // The RuntimeException should be handled as unexpected
        $this->assertEquals('Unexpected Error', $content['title']);
    }

    public function testListenerPreservesResponseStructure(): void
    {
        $listener = new ApiExceptionListener('prod');
        $domainException = DomainException::fromMessage('Test message');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $domainException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $content = json_decode($response->getContent(), true);

        $this->assertArrayHasKey('status', $content);
        $this->assertArrayHasKey('title', $content);
        $this->assertArrayHasKey('message', $content);
        $this->assertArrayHasKey('details', $content);
    }

    public function testListenerHandlesExceptionWithDifferentMessages(): void
    {
        $listener = new ApiExceptionListener('prod');
        $messages = [
            'Movement cannot be associated',
            'Insufficient level',
            'Movement is already associated'
        ];

        foreach ($messages as $message) {
            $domainException = DomainException::fromMessage($message);
            $exceptionEvent = new ExceptionEvent(
                $this->kernel,
                new Request(),
                HttpKernelInterface::MAIN_REQUEST,
                $domainException
            );

            $listener($exceptionEvent);

            $response = $exceptionEvent->getResponse();
            $content = json_decode($response->getContent(), true);

            $this->assertEquals($message, $content['message']);
        }
    }

    public function testListenerIsInvokable(): void
    {
        $listener = new ApiExceptionListener('prod');
        $domainException = DomainException::fromMessage('Test');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $domainException
        );

        // The listener should be callable as a function
        $listener($exceptionEvent);

        $this->assertNotNull($exceptionEvent->getResponse());
    }

    public function testListenerHandlesHttpExceptionWithStatusCode(): void
    {
        $listener = new ApiExceptionListener('dev');
        $httpException = new BadRequestHttpException('Invalid input');
        $exceptionEvent = new ExceptionEvent(
            $this->kernel,
            new Request(),
            HttpKernelInterface::MAIN_REQUEST,
            $httpException
        );

        $listener($exceptionEvent);

        $response = $exceptionEvent->getResponse();
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('details', $content);
    }
}
