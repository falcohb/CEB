<?php

declare(strict_types=1);

namespace App\DTO;

class Question
{
    /**
     * @param Choice[] $choices
     * @param string[] $images
     * @param string[] $gridColumns
     * @param GridRow[] $gridRows
     * @param int[] $correctOrder
     */
    public function __construct(
        public readonly string $id,
        public readonly int $year,
        public readonly string $subject,
        public readonly string $type,
        public readonly int $points,
        public readonly string $question,
        public readonly array $choices = [],
        public readonly ?string $explanation = null,
        public readonly array $images = [],
        public readonly array $gridColumns = [],
        public readonly array $gridRows = [],
        public readonly bool $gridMultiple = false,
        public readonly array $correctOrder = [],
    ) {}

    public function getCorrectChoiceIndex(): ?int
    {
        foreach ($this->choices as $i => $choice) {
            if ($choice->correct) {
                return $i;
            }
        }
        return null;
    }

    /** @return int[] */
    public function getCorrectChoiceIndices(): array
    {
        $indices = [];
        foreach ($this->choices as $i => $choice) {
            if ($choice->correct) {
                $indices[] = $i;
            }
        }
        return $indices;
    }
}
