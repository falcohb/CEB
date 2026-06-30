<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PlayerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlayerRepository::class)]
class Player
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private string $name;

    #[ORM\Column]
    private int $totalXp = 0;

    #[ORM\Column]
    private int $level = 1;

    #[ORM\Column(length: 50)]
    private string $levelTitle = 'Recrue';

    #[ORM\Column]
    private int $currentStreak = 0;

    #[ORM\Column]
    private int $bestStreak = 0;

    #[ORM\Column]
    private int $totalSessions = 0;

    /** @var Collection<int, QuizSession> */
    #[ORM\OneToMany(targetEntity: QuizSession::class, mappedBy: 'player')]
    private Collection $sessions;

    public function __construct(string $name = 'Nolhan')
    {
        $this->name = $name;
        $this->sessions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getTotalXp(): int
    {
        return $this->totalXp;
    }

    public function setTotalXp(int $totalXp): static
    {
        $this->totalXp = $totalXp;
        return $this;
    }

    public function addXp(int $xp): static
    {
        $this->totalXp += $xp;
        return $this;
    }

    public function getLevel(): int
    {
        return $this->level;
    }

    public function setLevel(int $level): static
    {
        $this->level = $level;
        return $this;
    }

    public function getLevelTitle(): string
    {
        return $this->levelTitle;
    }

    public function setLevelTitle(string $levelTitle): static
    {
        $this->levelTitle = $levelTitle;
        return $this;
    }

    public function getCurrentStreak(): int
    {
        return $this->currentStreak;
    }

    public function setCurrentStreak(int $currentStreak): static
    {
        $this->currentStreak = $currentStreak;
        return $this;
    }

    public function getBestStreak(): int
    {
        return $this->bestStreak;
    }

    public function setBestStreak(int $bestStreak): static
    {
        $this->bestStreak = $bestStreak;
        return $this;
    }

    public function getTotalSessions(): int
    {
        return $this->totalSessions;
    }

    public function setTotalSessions(int $totalSessions): static
    {
        $this->totalSessions = $totalSessions;
        return $this;
    }

    public function incrementTotalSessions(): static
    {
        $this->totalSessions++;
        return $this;
    }

    /** @return Collection<int, QuizSession> */
    public function getSessions(): Collection
    {
        return $this->sessions;
    }
}
