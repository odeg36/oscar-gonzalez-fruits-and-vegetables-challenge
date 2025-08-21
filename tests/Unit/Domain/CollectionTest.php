<?php

declare(strict_types=1);

namespace App\Tests\Domain;

use App\Domain\FruitCollection;
use App\Domain\Item;
use App\Domain\VegetableCollection;
use PHPUnit\Framework\TestCase;

class CollectionTest extends TestCase
{
    public function testAddAndRemove(): void
    {
        $collection = new FruitCollection();
        $item = new Item('Banana', 'fruit', 'grams', 120);
        $collection->add($item);
        $this->assertCount(1, $collection->list());
        $collection->remove('Banana');
        $this->assertCount(0, $collection->list());
    }

    public function testSearch(): void
    {
        $collection = new VegetableCollection();
        $collection->add(new Item('Carrot', 'vegetable', 'grams', 100));
        $collection->add(new Item('Potato', 'vegetable', 'grams', 200));
        $results = $collection->search(['name' => 'Carrot', 'minGrams' => null, 'maxGrams' => null]);
        $this->assertCount(1, $results);
        $this->assertSame('Carrot', $results[array_key_first($results)]->getName());
    }
}
