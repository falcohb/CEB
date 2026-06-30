<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\DTO\Choice;
use App\DTO\GridRow;
use App\DTO\Question;
use App\DTO\QuizAnswerData;
use App\DTO\QuizSessionData;
use App\Entity\Player;
use App\Repository\PlayerRepository;
use App\Repository\SessionAnswerRepository;
use App\Service\EasterEggService;
use App\Service\GamificationService;
use App\Service\QuestionLoader;
use App\Service\SessionManager;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

final class SessionManagerTest extends TestCase
{
    private Player $player;
    private SessionManager $manager;

    protected function setUp(): void
    {
        $this->player = new Player();

        $playerRepository = $this->createStub(PlayerRepository::class);
        $playerRepository->method('findDefaultPlayer')->willReturn($this->player);

        $em = $this->createStub(EntityManagerInterface::class);

        $this->manager = new SessionManager(
            new QuestionLoader(\dirname(__DIR__, 2) . '/data/questions'),
            new GamificationService(),
            new EasterEggService(),
            $em,
            $playerRepository,
            $this->createStub(SessionAnswerRepository::class),
        );
    }

    public function testCorrectSingleChoiceIsScored(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'qcm_single', points: 1,
            question: 'Q?',
            choices: [new Choice('A', false), new Choice('B', true), new Choice('C', false)],
        );
        $answer = new QuizAnswerData();
        $answer->selectedChoice = 1;

        $result = $this->manager->checkAnswer($this->wrap($question, $answer));

        self::assertTrue($result['correct']);
        self::assertSame(GamificationService::XP_CORRECT, $result['xpGained']);
        self::assertSame(1, $result['streak']);
    }

    public function testWrongSingleChoiceResetsStreak(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'qcm_single', points: 1,
            question: 'Q?',
            choices: [new Choice('A', false), new Choice('B', true)],
        );
        $answer = new QuizAnswerData();
        $answer->selectedChoice = 0;

        $data = $this->wrap($question, $answer);
        $data->currentStreak = 4;

        $result = $this->manager->checkAnswer($data);

        self::assertFalse($result['correct']);
        self::assertSame(0, $result['xpGained']);
        self::assertSame(0, $result['streak']);
    }

    public function testTrueFalseCorrect(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'true_false', points: 1,
            question: 'Q?',
            choices: [new Choice('Vrai', false), new Choice('Faux', true)],
        );
        $answer = new QuizAnswerData();
        $answer->selectedChoice = 1;

        self::assertTrue($this->manager->checkAnswer($this->wrap($question, $answer))['correct']);
    }

    public function testMultipleChoiceCorrectRegardlessOfOrder(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'qcm_multiple', points: 2,
            question: 'Q?',
            choices: [new Choice('A', true), new Choice('B', false), new Choice('C', true), new Choice('D', false)],
        );
        $answer = new QuizAnswerData();
        $answer->selectedChoices = [2, 0]; // unordered, indices 0 and 2 are correct

        self::assertTrue($this->manager->checkAnswer($this->wrap($question, $answer))['correct']);
    }

    public function testMultipleChoicePartialSelectionIsWrong(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'qcm_multiple', points: 2,
            question: 'Q?',
            choices: [new Choice('A', true), new Choice('B', false), new Choice('C', true)],
        );
        $answer = new QuizAnswerData();
        $answer->selectedChoices = [0]; // missing index 2

        self::assertFalse($this->manager->checkAnswer($this->wrap($question, $answer))['correct']);
    }

    public function testGridCorrectWhenEveryRowMatches(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'grid', points: 2,
            question: 'Q?',
            gridColumns: ['Col1', 'Col2', 'Col3'],
            gridRows: [new GridRow('Row1', [0, 1]), new GridRow('Row2', [2])],
        );
        $answer = new QuizAnswerData();
        $answer->gridSelections = [0 => [1, 0], 1 => [2]]; // unordered within row

        self::assertTrue($this->manager->checkAnswer($this->wrap($question, $answer))['correct']);
    }

    public function testGridWrongWhenOneRowMismatches(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'grid', points: 2,
            question: 'Q?',
            gridColumns: ['Col1', 'Col2'],
            gridRows: [new GridRow('Row1', [0]), new GridRow('Row2', [1])],
        );
        $answer = new QuizAnswerData();
        $answer->gridSelections = [0 => [0], 1 => [0]]; // second row wrong

        self::assertFalse($this->manager->checkAnswer($this->wrap($question, $answer))['correct']);
    }

    public function testOrderingCorrectSequence(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'ordering', points: 2,
            question: 'Q?',
            correctOrder: [2, 0, 1],
        );
        $answer = new QuizAnswerData();
        $answer->orderingSequence = [2, 0, 1];

        self::assertTrue($this->manager->checkAnswer($this->wrap($question, $answer))['correct']);
    }

    public function testOrderingWrongSequence(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'ordering', points: 2,
            question: 'Q?',
            correctOrder: [2, 0, 1],
        );
        $answer = new QuizAnswerData();
        $answer->orderingSequence = [0, 1, 2];

        self::assertFalse($this->manager->checkAnswer($this->wrap($question, $answer))['correct']);
    }

    public function testKillstreakMessageEmittedAtThreeStreak(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'qcm_single', points: 1,
            question: 'Q?',
            choices: [new Choice('A', true)],
        );
        $answer = new QuizAnswerData();
        $answer->selectedChoice = 0;

        $data = $this->wrap($question, $answer);
        $data->currentStreak = 2; // becomes 3 after a correct answer

        $result = $this->manager->checkAnswer($data);

        self::assertSame(3, $result['streak']);
        self::assertIsArray($result['killstreak']);
    }

    public function testPlayerBestStreakIsUpdated(): void
    {
        $question = new Question(
            id: 'q', year: 2025, subject: 'sciences', type: 'qcm_single', points: 1,
            question: 'Q?',
            choices: [new Choice('A', true)],
        );
        $answer = new QuizAnswerData();
        $answer->selectedChoice = 0;

        $data = $this->wrap($question, $answer);
        $data->currentStreak = 6; // becomes 7

        $this->manager->checkAnswer($data);

        self::assertSame(7, $this->player->getBestStreak());
        self::assertSame(7, $this->player->getCurrentStreak());
    }

    private function wrap(Question $question, QuizAnswerData $answer): QuizSessionData
    {
        $data = new QuizSessionData();
        $data->subject = $question->subject;
        $data->currentStep = 0;
        $data->questions = [$question];
        $data->answers = [$answer];

        return $data;
    }
}
