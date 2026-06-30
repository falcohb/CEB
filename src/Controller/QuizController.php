<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\PlayerRepository;
use App\Repository\QuizSessionRepository;
use App\Service\EasterEggService;
use App\Service\GamificationService;
use App\Service\QuestionLoader;
use App\Service\SessionManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class QuizController extends AbstractController
{
    #[Route('/quiz/start', name: 'quiz_start')]
    public function start(Request $request, QuestionLoader $questionLoader, SessionManager $sessionManager): Response
    {
        $subjects = $questionLoader->getAvailableSubjects();

        if ($request->isMethod('POST')) {
            $subject = $request->request->get('subject', '');

            if (!in_array($subject, $subjects, true) && $subject !== 'mixed') {
                $this->addFlash('error', 'Matière invalide.');
                return $this->redirectToRoute('quiz_start');
            }

            $sessionData = $sessionManager->createSession($subject);

            if ($sessionData === null) {
                $this->addFlash('success', 'Mission accomplie ! Toutes les questions de cette matière sont maîtrisées. 🎖️');
                return $this->redirectToRoute('quiz_start');
            }

            $sessionManager->persistSessionStart($sessionData);
            $request->getSession()->set('quiz_data', $sessionData);

            return $this->redirectToRoute('quiz_play');
        }

        $progress = $sessionManager->getSubjectProgress();

        return $this->render('quiz/start.html.twig', [
            'subjects' => $subjects,
            'progress' => $progress,
        ]);
    }

    #[Route('/quiz/play', name: 'quiz_play')]
    public function play(Request $request): Response
    {
        if (!$request->getSession()->get('quiz_data')) {
            return $this->redirectToRoute('quiz_start');
        }

        return $this->render('quiz/play.html.twig');
    }

    #[Route('/quiz/results/{id}', name: 'quiz_results')]
    public function results(
        int $id,
        Request $request,
        QuizSessionRepository $repo,
        GamificationService $gamification,
        PlayerRepository $playerRepo,
        EasterEggService $easterEggs,
    ): Response {
        $quizSession = $repo->find($id);
        if (!$quizSession) {
            throw $this->createNotFoundException('Session introuvable.');
        }

        $player = $playerRepo->findDefaultPlayer();
        $xpProgress = $gamification->getXpForNextLevel($player);
        $levelUp = $request->getSession()->get('_level_up_' . $id);

        return $this->render('quiz/results.html.twig', [
            'session' => $quizSession,
            'player' => $player,
            'xpProgress' => $xpProgress,
            'levelUp' => $levelUp,
            'easterEggs' => $easterEggs,
        ]);
    }
}
