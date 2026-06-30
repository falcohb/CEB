<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\QuizSessionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: QuizSessionRepository::class)]
#[ORM\Table(name: 'quiz_session')]
class QuizSession
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Player::class, inversedBy: 'sessions')]
    #[ORM\JoinColumn(nullable: false)]
    private Player $player;

    #[ORM\Column]
    private \DateTimeImmutable $startedAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $completedAt = null;

    #[ORM\Column(length: 50)]
    private string $subject;

    #[ORM\Column]
    private int $score = 0;

    #[ORM\Column]
    private int $totalQuestions = 20;

    #[ORM\Column]
    private int $xpEarned = 0;

    #[ORM\Column]
    private bool $completed = false;

    #[ORM\Column]
    private int $bestStreakInSession = 0;

    /** @var Collection<int, SessionAnswer> */
    #[ORM\OneToMany(targetEntity: SessionAnswer::class, mappedBy: 'session', cascade: ['persist', 'remove'])]
    private Collection $answers;

    public function __construct()
    {
        $this->startedAt = new \DateTimeImmutable();
        $this->answers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlayer(): Player
    {
        return $this->player;
    }

    public function setPlayer(Player $player): static
    {
        $this->player = $player;
        return $this;
    }

    public function getStartedAt(): \DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function getCompletedAt(): ?\DateTimeImmutable
    {
        return $this->completedAt;
    }

    public function setCompletedAt(\DateTimeImmutable $completedAt): static
    {
        $this->completedAt = $completedAt;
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

    public function getScore(): int
    {
        return $this->score;
    }

    public function setScore(int $score): static
    {
        $this->score = $score;
        return $this;
    }

    public function incrementScore(): static
    {
        $this->score++;
        return $this;
    }

    public function getTotalQuestions(): int
    {
        return $this->totalQuestions;
    }

    public function setTotalQuestions(int $totalQuestions): static
    {
        $this->totalQuestions = $totalQuestions;
        return $this;
    }

    public function getXpEarned(): int
    {
        return $this->xpEarned;
    }

    public function setXpEarned(int $xpEarned): static
    {
        $this->xpEarned = $xpEarned;
        return $this;
    }

    public function addXpEarned(int $xp): static
    {
        $this->xpEarned += $xp;
        return $this;
    }

    public function isCompleted(): bool
    {
        return $this->completed;
    }

    public function setCompleted(bool $completed): static
    {
        $this->completed = $completed;
        return $this;
    }

    public function getBestStreakInSession(): int
    {
        return $this->bestStreakInSession;
    }

    public function setBestStreakInSession(int $bestStreakInSession): static
    {
        $this->bestStreakInSession = $bestStreakInSession;
        return $this;
    }

    /** @return Collection<int, SessionAnswer> */
    public function getAnswers(): Collection
    {
        return $this->answers;
    }

    public function addAnswer(SessionAnswer $answer): static
    {
        if (!$this->answers->contains($answer)) {
            $this->answers->add($answer);
            $answer->setSession($this);
        }
        return $this;
    }
}
