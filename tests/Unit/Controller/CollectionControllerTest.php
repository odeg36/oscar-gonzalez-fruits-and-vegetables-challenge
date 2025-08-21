<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Controller\CollectionController;
use App\Service\CollectionService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class CollectionControllerTest extends TestCase
{
    private CollectionService|MockObject $service;

    protected function setUp(): void
    {
        $this->service = $this->createMock(CollectionService::class);
    }

    public function testAddCallsService(): void
    {
        $this->service->expects($this->once())
            ->method('add')
            ->with('fruit', 'Apple', 150);
        $controller = new CollectionController($this->service);
        $request = new Request([], [], [], [], [], [], json_encode([
            'name' => 'Apple',
            'grams' => 150,
        ]));
        $response = $controller->add('fruit', $request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testListCallsService(): void
    {
        $this->service->expects($this->once())
            ->method('list')
            ->with('fruit', 'grams', $this->anything())
            ->willReturn([
                ['name' => 'Apple', 'type' => 'fruit', 'grams' => 150],
            ]);
        $controller = new CollectionController($this->service);
        $request = new Request();
        $response = $controller->list('fruit', $request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertCount(1, $data);
        $this->assertSame('Apple', $data[0]['name']);
    }
}
