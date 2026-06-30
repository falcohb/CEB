<?php

declare(strict_types=1);

namespace App\DTO;

class QuizSessionData
{
    public int $currentStep = 0;
    public string $subject = '';

    /** @var Question[] */
    public array $questions = [];

    /** @var QuizAnswerData[] */
    public array $answers = [];

    public int $currentStreak = 0;
    public int $bestStreakInSession = 0;
    public int $score = 0;
    public int $xpEarned = 0;
    public ?int $sessionEntityId = null;

    public function getCurrentQuestion(): ?Question
    {
        return $this->questions[$this->currentStep] ?? null;
    }

    public function getCurrentAnswer(): QuizAnswerData
    {
        if (!isset($this->answers[$this->currentStep])) {
            $this->answers[$this->currentStep] = new QuizAnswerData();
        }
        return $this->answers[$this->currentStep];
    }

    public function isLastStep(): bool
    {
        return $this->currentStep >= count($this->questions) - 1;
    }

    public function getTotalQuestions(): int
    {
        return count($this->questions);
    }
}
