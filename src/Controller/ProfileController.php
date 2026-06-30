<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BadgeRepository;
use App\Repository\PlayerRepository;
use App\Repository\QuizSessionRepository;
use App\Repository\SessionAnswerRepository;
use App\Service\GamificationService;
use App\Service\QuestionLoader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'profile')]
    public function index(
        PlayerRepository $playerRepository,
        QuizSessionRepository $sessionRepository,
        BadgeRepository $badgeRepository,
        SessionAnswerRepository $answerRepository,
        GamificationService $gamification,
        QuestionLoader $questionLoader,
    ): Response {
        $player = $playerRepository->findDefaultPlayer();

        if (!$player) {
            return $this->redirectToRoute('dashboard');
        }

        $sessions = $sessionRepository->findCompletedByPlayer($player);
        $unlockedBadges = $badgeRepository->findUnlocked();
        $lockedBadges = $badgeRepository->findLocked();
        $xpProgress = $gamification->getXpForNextLevel($player);

        // Subject stats
        $subjectStats = [];
        foreach ($questionLoader->getAvailableSubjects() as $subject) {
            $total = count($questionLoader->loadBySubject($subject));
            $correct = count($answerRepository->findCorrectQuestionIdsByPlayerAndSubject($player, $subject));
            $subjectStats[$subject] = [
                'total' => $total,
                'correct' => $correct,
                'percentage' => $total > 0 ? (int) round(($correct / $total) * 100) : 0,
                'label' => QuestionLoader::getSubjectLabel($subject),
                'icon' => QuestionLoader::getSubjectIcon($subject),
            ];
        }

        return $this->render('profile/index.html.twig', [
            'player' => $player,
            'sessions' => $sessions,
            'unlockedBadges' => $unlockedBadges,
            'lockedBadges' => $lockedBadges,
            'xpProgress' => $xpProgress,
            'subjectStats' => $subjectStats,
        ]);
    }
}
