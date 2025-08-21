<?php

declare(strict_types=1);

namespace App\Domain;

final class VegetableCollection extends Collection
{
    public function add(Item $item): void
    {
        if ('vegetable' !== $item->getType()) {
            throw new \InvalidArgumentException('Only vegetables allowed');
        }
        parent::add($item);
    }
}
