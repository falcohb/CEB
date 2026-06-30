<?php

declare(strict_types=1);

namespace App\Tests\DTO;

use App\DTO\Question;
use App\DTO\QuizAnswerData;
use App\DTO\QuizSessionData;
use PHPUnit\Framework\TestCase;

final class QuizSessionDataTest extends TestCase
{
    public function testGetCurrentQuestionFollowsStep(): void
    {
        $data = $this->makeData(3);

        self::assertSame('q0', $data->getCurrentQuestion()->id);

        $data->currentStep = 2;
        self::assertSame('q2', $data->getCurrentQuestion()->id);
    }

    public function testGetCurrentQuestionNullOutOfRange(): void
    {
        $data = $this->makeData(2);
        $data->currentStep = 5;

        self::assertNull($data->getCurrentQuestion());
    }

    public function testGetCurrentAnswerLazilyCreatesEntry(): void
    {
        $data = $this->makeData(2);
        $data->answers = [];
        $data->currentStep = 1;

        $answer = $data->getCurrentAnswer();

        self::assertInstanceOf(QuizAnswerData::class, $answer);
        // Same instance returned on a second call.
        self::assertSame($answer, $data->getCurrentAnswer());
    }

    public function testIsLastStep(): void
    {
        $data = $this->makeData(3);

        $data->currentStep = 1;
        self::assertFalse($data->isLastStep());

        $data->currentStep = 2;
        self::assertTrue($data->isLastStep());
    }

    public function testGetTotalQuestions(): void
    {
        self::assertSame(4, $this->makeData(4)->getTotalQuestions());
    }

    private function makeData(int $questionCount): QuizSessionData
    {
        $data = new QuizSessionData();
        for ($i = 0; $i < $questionCount; $i++) {
            $data->questions[] = new Question(
                id: "q{$i}",
                year: 2025,
                subject: 'sciences',
                type: 'qcm_single',
                points: 1,
                question: "Question {$i}?",
            );
            $data->answers[$i] = new QuizAnswerData();
        }

        return $data;
    }
}
