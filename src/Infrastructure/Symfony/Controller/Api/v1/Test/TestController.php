<?php

declare(strict_types=1);

namespace Pokemons\Infrastructure\Symfony\Controller\Api\v1\Test;

use Exception;
use Pokemons\Infrastructure\Symfony\Controller\Api\v1\ApiController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/tests')]
class TestController extends ApiController
{
    #[Route('/ping', methods: ['GET'])]
    public function ping(): JsonResponse
    {
        $response = ['rs' => 'ok'];
        return $this->ok($response);
    }
}
