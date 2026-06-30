<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BadgeRepository;
use App\Repository\PlayerRepository;
use App\Repository\QuizSessionRepository;
use App\Service\GamificationService;
use App\Service\QuestionLoader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(
        PlayerRepository $playerRepository,
        QuizSessionRepository $sessionRepository,
        BadgeRepository $badgeRepository,
        GamificationService $gamification,
        QuestionLoader $questionLoader,
    ): Response {
        $player = $playerRepository->findDefaultPlayer();

        if (!$player) {
            return $this->render('dashboard/index.html.twig', [
                'player' => null,
            ]);
        }

        $xpProgress = $gamification->getXpForNextLevel($player);
        $recentBadges = $badgeRepository->findRecentlyUnlocked(3);
        $recentSessions = $sessionRepository->findCompletedByPlayer($player);
        $subjects = $questionLoader->getAvailableSubjects();

        return $this->render('dashboard/index.html.twig', [
            'player' => $player,
            'xpProgress' => $xpProgress,
            'recentBadges' => $recentBadges,
            'recentSessions' => array_slice($recentSessions, 0, 5),
            'subjects' => $subjects,
        ]);
    }
}
