<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Vegetable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class VegetableRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vegetable::class);
    }

    public function search(?string $name = null, ?int $minGrams = null, ?int $maxGrams = null): array
    {
        $qb = $this->createQueryBuilder('v');
        if ($name) {
            $qb->andWhere('v.name LIKE :name')->setParameter('name', '%'.$name.'%');
        }
        if (null !== $minGrams) {
            $qb->andWhere('v.grams >= :minGrams')->setParameter('minGrams', $minGrams);
        }
        if (null !== $maxGrams) {
            $qb->andWhere('v.grams <= :maxGrams')->setParameter('maxGrams', $maxGrams);
        }

        return $qb->getQuery()->getResult();
    }
}
