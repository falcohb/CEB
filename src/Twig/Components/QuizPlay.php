<?php

declare(strict_types=1);

namespace App\Twig\Components;

use App\DTO\Question;
use App\DTO\QuizSessionData;
use App\Service\BadgeChecker;
use App\Service\SessionManager;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class QuizPlay
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public ?int $selectedChoice = null;

    /** @var int[] */
    #[LiveProp(writable: true)]
    public array $selectedChoices = [];

    #[LiveProp(writable: true)]
    public string $gridData = '';

    #[LiveProp(writable: true)]
    public string $orderingData = '';

    #[LiveProp]
    public bool $showFeedback = false;

    /** @var ?array<string, mixed> */
    #[LiveProp]
    public ?array $feedback = null;

    #[LiveProp]
    public bool $finished = false;

    #[LiveProp]
    public ?int $resultSessionId = null;

    public function __construct(
        private RequestStack $requestStack,
        private SessionManager $sessionManager,
        private BadgeChecker $badgeChecker,
    ) {}

    public function mount(): void
    {
        $this->initOrderingData();
    }

    public function getQuizData(): ?QuizSessionData
    {
        return $this->requestStack->getSession()->get('quiz_data');
    }

    public function getQuestion(): ?Question
    {
        return $this->getQuizData()?->getCurrentQuestion();
    }

    public function getStep(): int
    {
        $data = $this->getQuizData();

        return $data !== null ? $data->currentStep : 0;
    }

    public function getTotalSteps(): int
    {
        $data = $this->getQuizData();

        return $data !== null ? count($data->questions) : 0;
    }

    /** @return array<int, int[]> */
    public function getParsedGrid(): array
    {
        return $this->parseGridData();
    }

    public function getData(): ?QuizSessionData
    {
        return $this->getQuizData();
    }

    #[LiveAction]
    public function check(): void
    {
        $data = $this->getQuizData();
        if (!$data) {
            return;
        }

        $question = $data->getCurrentQuestion();
        $answer = $data->getCurrentAnswer();

        match ($question->type) {
            'qcm_single', 'true_false' => $answer->selectedChoice = $this->selectedChoice,
            'qcm_multiple' => $answer->selectedChoices = $this->selectedChoices,
            'grid' => $answer->gridSelections = $this->parseGridData(),
            'ordering' => $answer->orderingSequence = $this->parseOrderingData(),
            default => null,
        };

        $this->feedback = $this->sessionManager->checkAnswer($data);
        $this->showFeedback = true;

        $this->requestStack->getSession()->set('quiz_data', $data);
    }

    #[LiveAction]
    public function next(): void
    {
        $data = $this->getQuizData();
        if (!$data) {
            return;
        }

        $data->currentStep++;
        $this->requestStack->getSession()->set('quiz_data', $data);

        if ($data->currentStep >= count($data->questions)) {
            $this->finishQuiz($data);
            return;
        }

        $this->resetAnswerState();
    }

    #[LiveAction]
    public function finish(): void
    {
        $data = $this->getQuizData();
        if (!$data) {
            return;
        }

        $this->finishQuiz($data);
    }

    private function finishQuiz(QuizSessionData $data): void
    {
        $result = $this->sessionManager->finalizeSession($data, $this->badgeChecker);
        $this->requestStack->getSession()->remove('quiz_data');

        $this->finished = true;
        $this->resultSessionId = $result['session']->getId();

        // Store level up info for the results page
        if ($result['levelUp']['leveledUp']) {
            $this->requestStack->getSession()->set(
                '_level_up_' . $this->resultSessionId,
                $result['levelUp']
            );
        }
    }

    private function resetAnswerState(): void
    {
        $this->selectedChoice = null;
        $this->selectedChoices = [];
        $this->gridData = '';
        $this->orderingData = '';
        $this->showFeedback = false;
        $this->feedback = null;

        $this->initOrderingData();
    }

    private function initOrderingData(): void
    {
        $question = $this->getQuestion();
        if ($question && $question->type === 'ordering' && $this->orderingData === '') {
            $indices = range(0, count($question->choices) - 1);
            // Shuffle until the order differs from the correct answer
            do {
                shuffle($indices);
            } while ($indices === $question->correctOrder && count($indices) > 1);

            $this->orderingData = implode(',', $indices);
        }
    }

    /** @return array<int, int[]> */
    private function parseGridData(): array
    {
        if (!$this->gridData) {
            return [];
        }

        $decoded = json_decode($this->gridData, true);
        if (!is_array($decoded)) {
            return [];
        }

        $result = [];
        foreach ($decoded as $row => $cols) {
            $result[(int) $row] = is_array($cols) ? array_map('intval', $cols) : [(int) $cols];
        }

        return $result;
    }

    /** @return int[] */
    private function parseOrderingData(): array
    {
        if (!$this->orderingData) {
            return [];
        }

        return array_map('intval', explode(',', $this->orderingData));
    }
}
