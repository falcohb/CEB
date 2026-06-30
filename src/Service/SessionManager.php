<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\GridRow;
use App\DTO\QuizAnswerData;
use App\DTO\QuizSessionData;
use App\Entity\Badge;
use App\Entity\Player;
use App\Entity\QuizSession;
use App\Entity\SessionAnswer;
use App\Repository\PlayerRepository;
use App\Repository\SessionAnswerRepository;
use Doctrine\ORM\EntityManagerInterface;

class SessionManager
{
    public function __construct(
        private QuestionLoader $questionLoader,
        private GamificationService $gamification,
        private EasterEggService $easterEggs,
        private EntityManagerInterface $em,
        private PlayerRepository $playerRepository,
        private SessionAnswerRepository $sessionAnswerRepository,
    ) {}

    public function createSession(string $subject): ?QuizSessionData
    {
        $player = $this->playerRepository->findDefaultPlayer();

        $data = new QuizSessionData();
        $data->subject = $subject;

        if ($subject === 'mixed') {
            $excludeIds = $player ? $this->sessionAnswerRepository->findCorrectQuestionIdsByPlayer($player) : [];
            $data->questions = $this->questionLoader->getRandomUnansweredQuestions(20, $excludeIds);
        } else {
            $excludeIds = $player ? $this->sessionAnswerRepository->findCorrectQuestionIdsByPlayerAndSubject($player, $subject) : [];
            $data->questions = $this->questionLoader->getRandomUnansweredQuestions(20, $excludeIds, $subject);
        }

        if (empty($data->questions)) {
            return null;
        }

        for ($i = 0; $i < count($data->questions); $i++) {
            $data->answers[$i] = new QuizAnswerData();
        }

        return $data;
    }

    /** @return array<string, array{total: int, answered: int, remaining: int, percentage: int, complete: bool}> */
    public function getSubjectProgress(): array
    {
        $player = $this->playerRepository->findDefaultPlayer();
        $subjects = $this->questionLoader->getAvailableSubjects();
        $progress = [];

        foreach ($subjects as $subject) {
            $total = count($this->questionLoader->loadBySubject($subject));
            $answered = $player ? count($this->sessionAnswerRepository->findCorrectQuestionIdsByPlayerAndSubject($player, $subject)) : 0;
            $remaining = max(0, $total - $answered);
            $progress[$subject] = [
                'total' => $total,
                'answered' => $answered,
                'remaining' => $remaining,
                'percentage' => $total > 0 ? (int) round($answered / $total * 100) : 0,
                'complete' => $remaining === 0,
            ];
        }

        // Mixed = all subjects combined
        $totalAll = array_sum(array_column($progress, 'total'));
        $answeredAll = array_sum(array_column($progress, 'answered'));
        $remainingAll = max(0, $totalAll - $answeredAll);
        $progress['mixed'] = [
            'total' => $totalAll,
            'answered' => $answeredAll,
            'remaining' => $remainingAll,
            'percentage' => $totalAll > 0 ? (int) round($answeredAll / $totalAll * 100) : 0,
            'complete' => $remainingAll === 0,
        ];

        return $progress;
    }

    public function persistSessionStart(QuizSessionData $data): QuizSession
    {
        $player = $this->playerRepository->findDefaultPlayer();
        $session = new QuizSession();
        $session->setPlayer($player);
        $session->setSubject($data->subject);
        $session->setTotalQuestions(count($data->questions));

        $this->em->persist($session);
        $this->em->flush();

        $data->sessionEntityId = $session->getId();

        return $session;
    }

    /** @return array{correct: bool, xpGained: int, streak: int, killstreak: ?array{message: string, icon: string, style: string}, encouragement: string, explanation: ?string} */
    public function checkAnswer(QuizSessionData $data): array
    {
        $question = $data->getCurrentQuestion();
        $answer = $data->getCurrentAnswer();

        $correct = match ($question->type) {
            'qcm_single', 'true_false' => $this->checkSingleChoice($answer, $question->getCorrectChoiceIndex()),
            'qcm_multiple' => $this->checkMultipleChoice($answer, $question->getCorrectChoiceIndices()),
            'grid' => $this->checkGrid($answer, $question->gridRows),
            'ordering' => $this->checkOrdering($answer, $question->correctOrder),
            default => false,
        };

        $answer->isCorrect = $correct;
        $answer->explanation = $question->explanation;

        // Store correct answer for display
        $answer->correctAnswer = match ($question->type) {
            'qcm_single', 'true_false' => $question->getCorrectChoiceIndex(),
            'qcm_multiple' => $question->getCorrectChoiceIndices(),
            'grid' => array_map(fn($r) => $r->correctColumns, $question->gridRows),
            'ordering' => $question->correctOrder,
            default => null,
        };

        $player = $this->playerRepository->findDefaultPlayer();
        $xpGained = 0;
        $killstreak = null;

        if ($correct) {
            $data->score++;
            $data->currentStreak++;
            if ($data->currentStreak > $data->bestStreakInSession) {
                $data->bestStreakInSession = $data->currentStreak;
            }

            $xpGained = $this->gamification->awardXpForCorrectAnswer($player, $data->currentStreak);
            $data->xpEarned += $xpGained;

            // Update player best streak
            if ($data->currentStreak > $player->getBestStreak()) {
                $player->setBestStreak($data->currentStreak);
            }
            $player->setCurrentStreak($data->currentStreak);

            $killstreak = $this->easterEggs->getKillstreakMessage($data->currentStreak);
            $encouragement = $this->easterEggs->getCorrectEncouragement();
        } else {
            $data->currentStreak = 0;
            $player->setCurrentStreak(0);
            $encouragement = $this->easterEggs->getWrongEncouragement();
        }

        $this->em->flush();

        return [
            'correct' => $correct,
            'xpGained' => $xpGained,
            'streak' => $data->currentStreak,
            'killstreak' => $killstreak,
            'encouragement' => $encouragement,
            'explanation' => $question->explanation,
        ];
    }

    /** @return array{session: QuizSession, xpBonus: int, levelUp: array{leveledUp: bool, oldLevel: int, newLevel: int, title: string}, newBadges: Badge[]} */
    public function finalizeSession(QuizSessionData $data, BadgeChecker $badgeChecker): array
    {
        $player = $this->playerRepository->findDefaultPlayer();
        $session = $data->sessionEntityId !== null
            ? $this->em->find(QuizSession::class, $data->sessionEntityId)
            : null;

        if ($session === null) {
            $session = new QuizSession();
            $session->setPlayer($player);
            $session->setSubject($data->subject);
            $session->setTotalQuestions(count($data->questions));
            $this->em->persist($session);
        }

        $session->setScore($data->score);
        $session->setXpEarned($data->xpEarned);
        $session->setBestStreakInSession($data->bestStreakInSession);
        $session->setCompleted(true);
        $session->setCompletedAt(new \DateTimeImmutable());

        // Persist each answer
        foreach ($data->questions as $i => $question) {
            $answerData = $data->answers[$i] ?? null;
            if (!$answerData || $answerData->isCorrect === null) {
                continue;
            }

            $sa = new SessionAnswer();
            $sa->setSession($session);
            $sa->setQuestionId($question->id);
            $sa->setStepNumber($i);
            $sa->setIsCorrect($answerData->isCorrect);
            $sa->setAnswerGiven($this->serializeAnswer($answerData));
            $sa->setCorrectAnswer($answerData->correctAnswer !== null ? (is_array($answerData->correctAnswer) ? $answerData->correctAnswer : [$answerData->correctAnswer]) : []);
            $sa->setQuestionType($question->type);
            $sa->setSubject($question->subject);
            $sa->setExplanation($question->explanation);

            $this->em->persist($sa);
        }

        // Session bonus XP
        $xpBonus = $this->gamification->awardSessionBonus($player, $data->score, count($data->questions));
        $data->xpEarned += $xpBonus;
        $session->setXpEarned($data->xpEarned);

        $player->incrementTotalSessions();

        $levelUp = $this->gamification->checkLevelUp($player);
        $newBadges = $badgeChecker->checkBadges($player, $session);

        $this->em->flush();

        return [
            'session' => $session,
            'xpBonus' => $xpBonus,
            'levelUp' => $levelUp,
            'newBadges' => $newBadges,
        ];
    }

    private function checkSingleChoice(QuizAnswerData $answer, ?int $correctIndex): bool
    {
        return $answer->selectedChoice !== null && $answer->selectedChoice === $correctIndex;
    }

    /** @param int[] $correctIndices */
    private function checkMultipleChoice(QuizAnswerData $answer, array $correctIndices): bool
    {
        $selected = array_map('intval', $answer->selectedChoices);
        sort($selected);
        sort($correctIndices);
        return $selected === $correctIndices;
    }

    /** @param GridRow[] $gridRows */
    private function checkGrid(QuizAnswerData $answer, array $gridRows): bool
    {
        foreach ($gridRows as $i => $row) {
            $selected = $answer->gridSelections[$i] ?? [];
            sort($selected);
            $correct = $row->correctColumns;
            sort($correct);
            if ($selected !== $correct) {
                return false;
            }
        }
        return true;
    }

    /** @param int[] $correctOrder */
    private function checkOrdering(QuizAnswerData $answer, array $correctOrder): bool
    {
        return $answer->orderingSequence === $correctOrder;
    }

    /** @return array<string, mixed> */
    private function serializeAnswer(QuizAnswerData $answer): array
    {
        return [
            'selectedChoice' => $answer->selectedChoice,
            'selectedChoices' => $answer->selectedChoices,
            'gridSelections' => $answer->gridSelections,
            'orderingSequence' => $answer->orderingSequence,
        ];
    }
}
