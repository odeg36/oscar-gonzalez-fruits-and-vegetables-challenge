<?php

declare(strict_types=1);

namespace App\Domain;

final class FruitCollection extends Collection
{
    public function add(Item $item): void
    {
        if ('fruit' !== $item->getType()) {
            throw new \InvalidArgumentException('Only fruits allowed');
        }
        parent::add($item);
    }
}
