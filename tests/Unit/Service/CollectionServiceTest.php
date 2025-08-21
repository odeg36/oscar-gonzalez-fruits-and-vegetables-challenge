<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Repository\FruitRepository;
use App\Repository\VegetableRepository;
use App\Service\CollectionService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class CollectionServiceTest extends TestCase
{
    private CollectionService $service;
    private FruitRepository|MockObject $fruitRepo;
    private VegetableRepository|MockObject $vegetableRepo;
    private EntityManagerInterface|MockObject $em;
    private \App\Service\CollectionFilterValidator $filterValidator;

    protected function setUp(): void
    {
        $this->fruitRepo = $this->createMock(FruitRepository::class);
        $this->vegetableRepo = $this->createMock(VegetableRepository::class);
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->filterValidator = new \App\Service\CollectionFilterValidator();
    }

    public function testAddAndListFruit(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $fruit = new \App\Entity\Fruit();
        $fruit->setName('Apple');
        $fruit->setGrams(150);
        $this->fruitRepo->method('findAll')->willReturn([$fruit]);
        $items = $this->service->list('fruit', 'grams');
        $this->assertCount(1, $items);
        $this->assertSame('Apple', $items[0]['name']);
        $this->assertEquals(150, $items[0]['unitValue']);
    }

    public function testUnitConversion(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $veg = new \App\Entity\Vegetable();
        $veg->setName('Carrot');
        $veg->setGrams(1000);
        $this->vegetableRepo->method('findAll')->willReturn([$veg]);
        $items = $this->service->list('vegetable', 'kilograms');
        $this->assertEquals(1.0, $items[0]['unitValue'], '', 0.0001);
    }

    public function testAddItemWithNegativeGramsThrowsException(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $this->expectException(\InvalidArgumentException::class);
        $this->service->add('fruit', 'Apple', -50);
    }

    public function testAddItemWithInvalidTypeThrowsException(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $this->expectException(\InvalidArgumentException::class);
        $this->service->add('invalidType', 'Apple', 100);
    }

    public function testAddItemWithMissingNameThrowsException(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $this->expectException(\InvalidArgumentException::class);
        $this->service->add('fruit', '', 100);
    }

    public function testAddItemWithZeroGrams(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        // Assuming zero grams is valid; adjust if business rules differ
        $fruit = new \App\Entity\Fruit();
        $fruit->setName('Pear');
        $fruit->setGrams(0);
        $this->fruitRepo->method('findAll')->willReturn([$fruit]);
        $items = $this->service->list('fruit', 'grams');
        $this->assertCount(1, $items);
        $this->assertEquals(0, $items[0]['unitValue']);
    }

    public function testListItemsFromEmptyCollectionReturnsEmptyArray(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $items = $this->service->list('vegetable', 'grams');
        $this->assertIsArray($items);
        $this->assertCount(0, $items);
    }

    public function testAddAndListMultipleItems(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $apple = new \App\Entity\Fruit();
        $apple->setName('Apple');
        $apple->setGrams(100);
        $banana = new \App\Entity\Fruit();
        $banana->setName('Banana');
        $banana->setGrams(150);
        $carrot = new \App\Entity\Vegetable();
        $carrot->setName('Carrot');
        $carrot->setGrams(200);
        $this->fruitRepo->method('findAll')->willReturn([$apple, $banana]);
        $this->vegetableRepo->method('findAll')->willReturn([$carrot]);
        $fruitItems = $this->service->list('fruit', 'grams');
        $vegetableItems = $this->service->list('vegetable', 'grams');
        $this->assertCount(2, $fruitItems);
        $this->assertCount(1, $vegetableItems);
    }

    public function testAddDuplicateItemThrowsException(): void
    {
        $this->service = new CollectionService($this->fruitRepo, $this->vegetableRepo, $this->em, $this->filterValidator);
        $apple = new \App\Entity\Fruit();
        $apple->setName('Apple');
        $apple->setGrams(100);
        $this->fruitRepo->method('findAll')->willReturn([$apple]);
        $this->expectException(\RuntimeException::class);
        // Simulate duplicate by checking if entity with same name exists
        $this->service->add('fruit', 'Apple', 100);
    }
}
