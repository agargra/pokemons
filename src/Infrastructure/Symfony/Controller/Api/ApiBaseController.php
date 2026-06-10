<?php

namespace Pokemons\Infrastructure\Symfony\Controller\Api;

use Exception;
use Pokemons\Infrastructure\Symfony\Controller\BaseController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

abstract class ApiBaseController extends BaseController
{
    protected function ok(mixed $data, int $status = 200): JsonResponse
    {
        return $this->json($data);
    }

    protected function ko(array $errors, int $status = 400): JsonResponse
    {
        return $this->json(['errors' => $errors], $status);
    }

    protected function getRequestBody(): array
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null) {
            throw new Exception('Undefined Api Request');
        }
        $bodyData = $request->getContent();
        if (empty($bodyData)) {
            throw new Exception('Api Request Body is empty');
        }
        $data = json_decode($bodyData, true);
        if (!is_array($data)) {
            throw new Exception('Api Request Body is not a valid JSON');
        }
        return $data;
    }
}
