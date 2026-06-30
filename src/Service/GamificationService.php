<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Player;

class GamificationService
{
    public const XP_CORRECT = 10;
    public const XP_STREAK_5 = 20;
    public const XP_STREAK_10 = 50;
    public const XP_SESSION_COMPLETE = 30;
    public const XP_PERFECT = 100;

    public const LEVEL_THRESHOLDS = [
        1 => 0,
        2 => 100,
        3 => 300,
        4 => 600,
        5 => 1000,
        6 => 1500,
        7 => 2200,
        8 => 3000,
    ];

    public const LEVEL_TITLES = [
        1 => 'Recrue',
        2 => 'Soldat',
        3 => 'Caporal',
        4 => 'Sergent',
        5 => 'Lieutenant',
        6 => 'Capitaine',
        7 => 'Commandant',
        8 => 'Général',
    ];

    public function awardXpForCorrectAnswer(Player $player, int $streak): int
    {
        $xp = self::XP_CORRECT;

        if ($streak >= 10) {
            $xp += self::XP_STREAK_10;
        } elseif ($streak >= 5) {
            $xp += self::XP_STREAK_5;
        }

        $player->addXp($xp);
        return $xp;
    }

    public function awardSessionBonus(Player $player, int $score, int $total): int
    {
        $xp = self::XP_SESSION_COMPLETE;

        if ($score === $total) {
            $xp += self::XP_PERFECT;
        }

        $player->addXp($xp);
        return $xp;
    }

    /** @return array{leveledUp: bool, oldLevel: int, newLevel: int, title: string} */
    public function checkLevelUp(Player $player): array
    {
        $oldLevel = $player->getLevel();
        $newLevel = $this->calculateLevel($player->getTotalXp());

        if ($newLevel > $oldLevel) {
            $player->setLevel($newLevel);
            $player->setLevelTitle(self::LEVEL_TITLES[$newLevel] ?? 'Légende');
        }

        return [
            'leveledUp' => $newLevel > $oldLevel,
            'oldLevel' => $oldLevel,
            'newLevel' => $newLevel,
            'title' => self::LEVEL_TITLES[$newLevel] ?? 'Légende',
        ];
    }

    /** @return array{currentXp: int, nextLevelXp: int, progress: float, xpNeeded: int} */
    public function getXpForNextLevel(Player $player): array
    {
        $currentLevel = $player->getLevel();
        $currentXp = $player->getTotalXp();
        $currentThreshold = self::LEVEL_THRESHOLDS[$currentLevel] ?? 0;
        $nextThreshold = self::LEVEL_THRESHOLDS[$currentLevel + 1] ?? null;

        if ($nextThreshold === null) {
            return [
                'currentXp' => $currentXp,
                'nextLevelXp' => $currentXp,
                'progress' => 100.0,
                'xpNeeded' => 0,
            ];
        }

        $xpInLevel = $currentXp - $currentThreshold;
        $xpForLevel = $nextThreshold - $currentThreshold;
        $progress = ($xpForLevel > 0) ? ($xpInLevel / $xpForLevel) * 100 : 100;

        return [
            'currentXp' => $currentXp,
            'nextLevelXp' => $nextThreshold,
            'progress' => min(100.0, $progress),
            'xpNeeded' => max(0, $nextThreshold - $currentXp),
        ];
    }

    private function calculateLevel(int $xp): int
    {
        $level = 1;
        foreach (self::LEVEL_THRESHOLDS as $lvl => $threshold) {
            if ($xp >= $threshold) {
                $level = $lvl;
            }
        }
        return $level;
    }
}
