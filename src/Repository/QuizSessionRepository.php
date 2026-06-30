<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Player;
use App\Entity\QuizSession;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<QuizSession> */
class QuizSessionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, QuizSession::class);
    }

    /** @return QuizSession[] */
    public function findCompletedByPlayer(Player $player): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.player = :player')
            ->andWhere('s.completed = true')
            ->setParameter('player', $player)
            ->orderBy('s.completedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return QuizSession[] */
    public function findByPlayerAndSubject(Player $player, string $subject): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.player = :player')
            ->andWhere('s.subject = :subject')
            ->andWhere('s.completed = true')
            ->setParameter('player', $player)
            ->setParameter('subject', $subject)
            ->orderBy('s.completedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
