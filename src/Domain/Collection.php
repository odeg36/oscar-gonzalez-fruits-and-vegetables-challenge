<?php

declare(strict_types=1);

namespace App\Domain;

abstract class Collection
{
    /** @var Item[] */
    protected array $items = [];

    public function add(Item $item): void
    {
        foreach ($this->items as $existing) {
            if ($existing->getName() === $item->getName() && $existing->getType() === $item->getType()) {
                throw new \RuntimeException('Duplicate item not allowed');
            }
        }
        $this->items[] = $item;
    }

    public function remove(string $name): void
    {
        $this->items = array_filter(
            $this->items,
            fn (Item $item) => $item->getName() !== $name
        );
    }

    /**
     * @return Item[]
     */
    public function list(): array
    {
        return $this->items;
    }

    /**
     * @return Item[]
     */
    public function search(array $filters): array
    {
        $name = isset($filters['name']) ? mb_strtolower($filters['name']) : null;
        $exactName = isset($filters['exactName']) ? mb_strtolower($filters['exactName']) : null;
        $unit = isset($filters['unit']) ? mb_strtolower($filters['unit']) : null;
        $minUnitValue = $filters['minUnitValue'] ?? null;
        $maxUnitValue = $filters['maxUnitValue'] ?? null;

        return array_filter($this->items, function (Item $item) use ($name, $exactName, $unit, $minUnitValue, $maxUnitValue) {
            $itemName = mb_strtolower($item->getName());
            $itemUnit = mb_strtolower($item->getUnit());
            $itemValue = $item->getUnitValue();
            if ($name && false === mb_strpos($itemName, $name)) {
                return false;
            }
            if ($exactName && $itemName !== $exactName) {
                return false;
            }
            if ($unit && $itemUnit !== $unit) {
                return false;
            }
            if (null !== $minUnitValue && $itemValue < $minUnitValue) {
                return false;
            }
            if (null !== $maxUnitValue && $itemValue > $maxUnitValue) {
                return false;
            }

            return true;
        });
    }
}
