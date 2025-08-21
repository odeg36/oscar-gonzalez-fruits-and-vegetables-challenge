<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Fruit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class FruitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fruit::class);
    }

    public function search(?string $name = null, ?int $minGrams = null, ?int $maxGrams = null): array
    {
        $qb = $this->createQueryBuilder('f');
        if ($name) {
            $qb->andWhere('f.name LIKE :name')->setParameter('name', '%'.$name.'%');
        }
        if (null !== $minGrams) {
            $qb->andWhere('f.grams >= :minGrams')->setParameter('minGrams', $minGrams);
        }
        if (null !== $maxGrams) {
            $qb->andWhere('f.grams <= :maxGrams')->setParameter('maxGrams', $maxGrams);
        }

        return $qb->getQuery()->getResult();
    }
}
