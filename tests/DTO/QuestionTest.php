<?php

declare(strict_types=1);

namespace App\Tests\DTO;

use App\DTO\Choice;
use App\DTO\Question;
use PHPUnit\Framework\TestCase;

final class QuestionTest extends TestCase
{
    public function testCorrectChoiceIndexFindsFirstCorrect(): void
    {
        $question = $this->makeQuestion([
            new Choice('A', false),
            new Choice('B', true),
            new Choice('C', false),
        ]);

        self::assertSame(1, $question->getCorrectChoiceIndex());
    }

    public function testCorrectChoiceIndexNullWhenNoneCorrect(): void
    {
        $question = $this->makeQuestion([
            new Choice('A', false),
            new Choice('B', false),
        ]);

        self::assertNull($question->getCorrectChoiceIndex());
    }

    public function testCorrectChoiceIndicesReturnsAllCorrect(): void
    {
        $question = $this->makeQuestion([
            new Choice('A', true),
            new Choice('B', false),
            new Choice('C', true),
            new Choice('D', false),
        ]);

        self::assertSame([0, 2], $question->getCorrectChoiceIndices());
    }

    public function testCorrectChoiceIndicesEmptyWhenNoneCorrect(): void
    {
        $question = $this->makeQuestion([
            new Choice('A', false),
        ]);

        self::assertSame([], $question->getCorrectChoiceIndices());
    }

    /** @param Choice[] $choices */
    private function makeQuestion(array $choices): Question
    {
        return new Question(
            id: 'test_01',
            year: 2025,
            subject: 'sciences',
            type: 'qcm_single',
            points: 1,
            question: 'Question?',
            choices: $choices,
        );
    }
}
