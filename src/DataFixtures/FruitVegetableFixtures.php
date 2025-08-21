<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Fruit;
use App\Entity\Vegetable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FruitVegetableFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $file = __DIR__.'/../../assets/request.json';
        $data = json_decode(file_get_contents($file), true);
        foreach ($data as $item) {
            $type = $item['type'] ?? null;
            $name = $item['name'] ?? null;
            $quantity = $item['quantity'] ?? null;
            $unit = $item['unit'] ?? 'g';
            if ('fruit' === $type) {
                $fruit = new Fruit();
                $fruit->setName($name);
                $fruit->setGrams('kg' === $unit ? $quantity * 1000 : $quantity);
                $manager->persist($fruit);
            } elseif ('vegetable' === $type) {
                $veg = new Vegetable();
                $veg->setName($name);
                $veg->setGrams('kg' === $unit ? $quantity * 1000 : $quantity);
                $manager->persist($veg);
            }
        }
        $manager->flush();
    }
}
