<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\Collection;
use App\Domain\FruitCollection;
use App\Domain\Item;
use App\Domain\VegetableCollection;
use App\Entity\Fruit;
use App\Entity\Vegetable;
use App\Repository\FruitRepository;
use App\Repository\VegetableRepository;
use Doctrine\ORM\EntityManagerInterface;

class CollectionService
{
    /** @var array<string,object> */
    private array $repoMap;
    private EntityManagerInterface $em;
    private CollectionFilterValidator $filterValidator;

    public function __construct(
        FruitRepository $fruitRepository,
        VegetableRepository $vegetableRepository,
        EntityManagerInterface $em,
        CollectionFilterValidator $filterValidator,
    ) {
        $this->repoMap = [
            'fruit' => $fruitRepository,
            'vegetable' => $vegetableRepository,
        ];
        $this->em = $em;
        $this->filterValidator = $filterValidator;
    }

    /**
     * Returns a domain collection (FruitCollection or VegetableCollection) from entities in the database.
     */
    private function loadDomainCollection(string $type, string $unit): Collection
    {
        $repo = $this->repoMap[$type] ?? null;
        if (!$repo) {
            throw new \InvalidArgumentException('Type must be fruit or vegetable');
        }
        $entities = $repo->findAll();
        $collection = 'fruit' === $type ? new FruitCollection() : new VegetableCollection();
        foreach ($entities as $entity) {
            $value = $entity->getGrams();
            $unitValue = ('kilograms' === $unit) ? $value / 1000 : $value;
            $collection->add(new Item(
                $entity->getName(),
                $type,
                $unit,
                $unitValue
            ));
        }

        return $collection;
    }

    /**
     * List items using domain logic, with optional filters.
     */
    /**
     * List items using domain logic, with optional filters. Accepts raw query params, validates/maps them.
     */
    public function list(string $type, string $unit, ?array $queryParams = null): array
    {
        $collection = $this->loadDomainCollection($type, $unit);
        $filters = $queryParams ? $this->filterValidator->validate($queryParams) : null;
        if ($filters) {
            $items = $collection->search($filters);
        } else {
            $items = $collection->list();
        }

        return array_map(fn (Item $item) => $item->toArray(), $items);
    }

    /**
     * Add an item using domain validation and mapping to entity for persistence.
     */
    public function add(string $type, string $name, int $grams): void
    {
        $collection = $this->loadDomainCollection($type, 'grams');
        $item = new Item($name, $type, 'grams', $grams);
        $collection->add($item); // domain validation
        $repo = $this->repoMap[$type] ?? null;
        if ($repo) {
            $existing = $repo->search($item->getName());
            if (count($existing) > 0) {
                throw new \RuntimeException('Duplicate item not allowed');
            }
        }
        $entity = 'fruit' === $type ? new Fruit() : new Vegetable();
        $entity->setName($item->getName());
        $entity->setGrams((int) $item->getUnitValue());
        $this->em->persist($entity);
        $this->em->flush();
    }

    /**
     * Remove an item by name using domain logic and persistence.
     */
    public function remove(string $type, string $name): void
    {
        $repo = $this->repoMap[$type] ?? null;
        if (!$repo) {
            throw new \InvalidArgumentException('Type must be fruit or vegetable');
        }
        $entities = $repo->search($name);
        foreach ($entities as $entity) {
            $this->em->remove($entity);
        }
        $this->em->flush();
    }
}
