<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\BadgeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BadgeRepository::class)]
class Badge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private string $code;

    #[ORM\Column(length: 100)]
    private string $name;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(length: 30)]
    private string $category;

    #[ORM\Column(length: 10)]
    private string $icon;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $unlockedAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $easterEgg = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;
        return $this;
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;
        return $this;
    }

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function setIcon(string $icon): static
    {
        $this->icon = $icon;
        return $this;
    }

    public function getUnlockedAt(): ?\DateTimeImmutable
    {
        return $this->unlockedAt;
    }

    public function setUnlockedAt(?\DateTimeImmutable $unlockedAt): static
    {
        $this->unlockedAt = $unlockedAt;
        return $this;
    }

    public function isUnlocked(): bool
    {
        return $this->unlockedAt !== null;
    }

    public function unlock(): static
    {
        $this->unlockedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getEasterEgg(): ?string
    {
        return $this->easterEgg;
    }

    public function setEasterEgg(?string $easterEgg): static
    {
        $this->easterEgg = $easterEgg;
        return $this;
    }
}
