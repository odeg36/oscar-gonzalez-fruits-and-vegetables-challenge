<?php

declare(strict_types=1);

namespace App\Domain;

final class Item
{
    public function __construct(
        private string $name,
        private string $type, // 'fruit' or 'vegetable'
        private string $unit,
        private float $unitValue,
    ) {
        if ($this->unitValue < 0) {
            throw new \InvalidArgumentException('Grams must be non-negative');
        }
        if (!in_array($this->type, ['fruit', 'vegetable'], true)) {
            throw new \InvalidArgumentException('Type must be fruit or vegetable');
        }
        if (empty(trim($this->name))) {
            throw new \InvalidArgumentException('Name must not be empty');
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function getUnitValue(): float
    {
        return $this->unitValue;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'unit' => $this->unit,
            'unitValue' => $this->unitValue,
        ];
    }
}
