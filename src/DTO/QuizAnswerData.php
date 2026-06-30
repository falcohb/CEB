<?php

declare(strict_types=1);

namespace App\DTO;

class QuizAnswerData
{
    public ?int $selectedChoice = null;

    /** @var int[] */
    public array $selectedChoices = [];

    /** @var array<int, int[]> row index => selected column indices */
    public array $gridSelections = [];

    /** @var int[] */
    public array $orderingSequence = [];

    public ?bool $isCorrect = null;
    public ?string $explanation = null;
    public mixed $correctAnswer = null;
}
