<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Badge;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Badge> */
class BadgeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Badge::class);
    }

    public function findByCode(string $code): ?Badge
    {
        return $this->findOneBy(['code' => $code]);
    }

    /** @return Badge[] */
    public function findUnlocked(): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.unlockedAt IS NOT NULL')
            ->orderBy('b.unlockedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return Badge[] */
    public function findLocked(): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.unlockedAt IS NULL')
            ->orderBy('b.category', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** @return Badge[] */
    public function findRecentlyUnlocked(int $limit = 3): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.unlockedAt IS NOT NULL')
            ->orderBy('b.unlockedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
