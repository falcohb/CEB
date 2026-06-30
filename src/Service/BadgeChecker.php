<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Badge;
use App\Entity\Player;
use App\Entity\QuizSession;
use App\Repository\BadgeRepository;
use App\Repository\SessionAnswerRepository;
use Doctrine\ORM\EntityManagerInterface;

class BadgeChecker
{
    public function __construct(
        private BadgeRepository $badgeRepository,
        private SessionAnswerRepository $answerRepository,
        private QuestionLoader $questionLoader,
        private EntityManagerInterface $em,
    ) {}

    /** @return Badge[] newly unlocked badges */
    public function checkBadges(Player $player, QuizSession $session): array
    {
        $newBadges = [];

        // Premier pas : first completed session
        $newBadges = array_merge($newBadges, $this->checkPremierPas($player));

        // Sans faute : perfect 20/20
        $newBadges = array_merge($newBadges, $this->checkSansFaute($session));

        // Excellent : 18+/20
        $newBadges = array_merge($newBadges, $this->checkExcellent($session));

        // Persévérant : 10 sessions
        $newBadges = array_merge($newBadges, $this->checkPerseverant($player));

        // Streak badges
        $newBadges = array_merge($newBadges, $this->checkStreakBadges($player));

        // Subject badges (90%+)
        $newBadges = array_merge($newBadges, $this->checkSubjectBadges($player));

        // CEB year complete
        $newBadges = array_merge($newBadges, $this->checkYearComplete($player));

        $this->em->flush();

        return $newBadges;
    }

    /** @return Badge[] */
    private function checkPremierPas(Player $player): array
    {
        return $this->tryUnlock('premier_pas', $player->getTotalSessions() >= 1);
    }

    /** @return Badge[] */
    private function checkSansFaute(QuizSession $session): array
    {
        return $this->tryUnlock('sans_faute', $session->getScore() === $session->getTotalQuestions());
    }

    /** @return Badge[] */
    private function checkExcellent(QuizSession $session): array
    {
        return $this->tryUnlock('excellent', $session->getScore() >= 18);
    }

    /** @return Badge[] */
    private function checkPerseverant(Player $player): array
    {
        return $this->tryUnlock('perseverant', $player->getTotalSessions() >= 10);
    }

    /** @return Badge[] */
    private function checkStreakBadges(Player $player): array
    {
        $badges = [];
        $best = $player->getBestStreak();

        if ($best >= 5) {
            $badges = array_merge($badges, $this->tryUnlock('en_forme'));
        }
        if ($best >= 10) {
            $badges = array_merge($badges, $this->tryUnlock('inarretable'));
        }
        if ($best >= 20) {
            $badges = array_merge($badges, $this->tryUnlock('machine'));
        }

        return $badges;
    }

    /** @return Badge[] */
    private function checkSubjectBadges(Player $player): array
    {
        $badges = [];
        $subjectBadgeMap = [
            'mathematiques' => 'matheux',
            'eveil_histoire_geo' => 'historien',
            'sciences' => 'scientifique',
        ];

        foreach ($subjectBadgeMap as $subject => $badgeCode) {
            $stats = $this->answerRepository->getSubjectStats($player, $subject);
            $total = (int) $stats['total'];
            $correct = (int) $stats['correct'];

            if ($total >= 10 && $correct / $total >= 0.9) {
                $badges = array_merge($badges, $this->tryUnlock($badgeCode));
            }
        }

        return $badges;
    }

    /** @return Badge[] */
    private function checkYearComplete(Player $player): array
    {
        $badges = [];
        $yearBadgeMap = [
            2022 => 'ceb_2022_complete',
            2023 => 'ceb_2023_complete',
            2024 => 'ceb_2024_complete',
            2025 => 'ceb_2025_complete',
        ];

        $answeredIds = $this->answerRepository->findCorrectQuestionIdsByPlayer($player);

        foreach ($yearBadgeMap as $year => $badgeCode) {
            $yearQuestions = $this->questionLoader->loadByYear($year);
            if (empty($yearQuestions)) {
                continue;
            }

            $allAnswered = true;
            foreach ($yearQuestions as $q) {
                if (!in_array($q->id, $answeredIds, true)) {
                    $allAnswered = false;
                    break;
                }
            }

            if ($allAnswered) {
                $badges = array_merge($badges, $this->tryUnlock($badgeCode));
            }
        }

        return $badges;
    }

    /** @return Badge[] */
    private function tryUnlock(string $code, bool $condition = true): array
    {
        if (!$condition) {
            return [];
        }

        $badge = $this->badgeRepository->findByCode($code);
        if (!$badge || $badge->isUnlocked()) {
            return [];
        }

        $badge->unlock();
        return [$badge];
    }
}
