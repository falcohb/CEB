<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\SessionAnswerRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SessionAnswerRepository::class)]
class SessionAnswer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: QuizSession::class, inversedBy: 'answers')]
    #[ORM\JoinColumn(nullable: false)]
    private QuizSession $session;

    #[ORM\Column(length: 100)]
    private string $questionId;

    #[ORM\Column]
    private int $stepNumber;

    #[ORM\Column]
    private bool $isCorrect;

    /** @var array<string, mixed> */
    #[ORM\Column(type: 'json')]
    private array $answerGiven = [];

    /** @var array<string|int, mixed> */
    #[ORM\Column(type: 'json')]
    private array $correctAnswer = [];

    #[ORM\Column(length: 30)]
    private string $questionType;

    #[ORM\Column(length: 50)]
    private string $subject;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $explanation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSession(): QuizSession
    {
        return $this->session;
    }

    public function setSession(QuizSession $session): static
    {
        $this->session = $session;
        return $this;
    }

    public function getQuestionId(): string
    {
        return $this->questionId;
    }

    public function setQuestionId(string $questionId): static
    {
        $this->questionId = $questionId;
        return $this;
    }

    public function getStepNumber(): int
    {
        return $this->stepNumber;
    }

    public function setStepNumber(int $stepNumber): static
    {
        $this->stepNumber = $stepNumber;
        return $this;
    }

    public function isCorrect(): bool
    {
        return $this->isCorrect;
    }

    public function setIsCorrect(bool $isCorrect): static
    {
        $this->isCorrect = $isCorrect;
        return $this;
    }

    /** @return array<string, mixed> */
    public function getAnswerGiven(): array
    {
        return $this->answerGiven;
    }

    /** @param array<string, mixed> $answerGiven */
    public function setAnswerGiven(array $answerGiven): static
    {
        $this->answerGiven = $answerGiven;
        return $this;
    }

    /** @return array<string|int, mixed> */
    public function getCorrectAnswer(): array
    {
        return $this->correctAnswer;
    }

    /** @param array<string|int, mixed> $correctAnswer */
    public function setCorrectAnswer(array $correctAnswer): static
    {
        $this->correctAnswer = $correctAnswer;
        return $this;
    }

    public function getQuestionType(): string
    {
        return $this->questionType;
    }

    public function setQuestionType(string $questionType): static
    {
        $this->questionType = $questionType;
        return $this;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function setSubject(string $subject): static
    {
        $this->subject = $subject;
        return $this;
    }

    public function getExplanation(): ?string
    {
        return $this->explanation;
    }

    public function setExplanation(?string $explanation): static
    {
        $this->explanation = $explanation;
        return $this;
    }
}
