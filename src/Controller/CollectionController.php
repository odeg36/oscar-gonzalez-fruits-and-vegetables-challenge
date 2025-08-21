<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CollectionService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CollectionController extends AbstractController
{
    public function __construct(private CollectionService $service)
    {
    }

    #[Route('/api/collections/{type}', methods: ['GET'])]
    public function list(string $type, Request $request): JsonResponse
    {
        $unit = $request->query->get('unit', 'grams');
        $queryParams = $request->query->all();
        $items = $this->service->list($type, $unit, $queryParams);

        return new JsonResponse($items);
    }

    #[Route('/api/collections/{type}', methods: ['POST'])]
    public function add(string $type, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['name'], $data['grams'])) {
            return new JsonResponse(['error' => 'Missing name or grams'], Response::HTTP_BAD_REQUEST);
        }
        try {
            $this->service->add($type, $data['name'], (int) $data['grams']);
        } catch (\Throwable $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        return new JsonResponse(['status' => 'ok']);
    }
}
