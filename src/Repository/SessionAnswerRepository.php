<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Player;
use App\Entity\SessionAnswer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<SessionAnswer> */
class SessionAnswerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SessionAnswer::class);
    }

    /** @return string[] List of distinct questionIds answered correctly */
    public function findCorrectQuestionIdsByPlayer(Player $player): array
    {
        return $this->createQueryBuilder('a')
            ->select('DISTINCT a.questionId')
            ->join('a.session', 's')
            ->where('s.player = :player')
            ->andWhere('a.isCorrect = true')
            ->setParameter('player', $player)
            ->getQuery()
            ->getSingleColumnResult();
    }

    /** @return string[] List of distinct questionIds answered correctly for a given subject */
    public function findCorrectQuestionIdsByPlayerAndSubject(Player $player, string $subject): array
    {
        return $this->createQueryBuilder('a')
            ->select('DISTINCT a.questionId')
            ->join('a.session', 's')
            ->where('s.player = :player')
            ->andWhere('a.isCorrect = true')
            ->andWhere('a.subject = :subject')
            ->setParameter('player', $player)
            ->setParameter('subject', $subject)
            ->getQuery()
            ->getSingleColumnResult();
    }

    /** @return array{total: string, correct: string} */
    public function getSubjectStats(Player $player, string $subject): array
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as total, SUM(CASE WHEN a.isCorrect = true THEN 1 ELSE 0 END) as correct')
            ->join('a.session', 's')
            ->where('s.player = :player')
            ->andWhere('a.subject = :subject')
            ->setParameter('player', $player)
            ->setParameter('subject', $subject)
            ->getQuery()
            ->getSingleResult();
    }
}
