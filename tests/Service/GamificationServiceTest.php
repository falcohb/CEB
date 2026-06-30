<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Entity\Player;
use App\Service\GamificationService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class GamificationServiceTest extends TestCase
{
    private GamificationService $gamification;

    protected function setUp(): void
    {
        $this->gamification = new GamificationService();
    }

    public function testCorrectAnswerWithoutStreakAwardsBaseXp(): void
    {
        $player = new Player();

        $xp = $this->gamification->awardXpForCorrectAnswer($player, streak: 1);

        self::assertSame(GamificationService::XP_CORRECT, $xp);
        self::assertSame(GamificationService::XP_CORRECT, $player->getTotalXp());
    }

    public function testStreakOfFiveAddsStreak5Bonus(): void
    {
        $player = new Player();

        $xp = $this->gamification->awardXpForCorrectAnswer($player, streak: 5);

        self::assertSame(GamificationService::XP_CORRECT + GamificationService::XP_STREAK_5, $xp);
    }

    public function testStreakOfTenAddsStreak10BonusOnly(): void
    {
        $player = new Player();

        $xp = $this->gamification->awardXpForCorrectAnswer($player, streak: 12);

        // The 10-streak bonus replaces the 5-streak bonus, never stacks.
        self::assertSame(GamificationService::XP_CORRECT + GamificationService::XP_STREAK_10, $xp);
    }

    public function testSessionBonusWithoutPerfectScore(): void
    {
        $player = new Player();

        $xp = $this->gamification->awardSessionBonus($player, score: 15, total: 20);

        self::assertSame(GamificationService::XP_SESSION_COMPLETE, $xp);
    }

    public function testPerfectSessionAddsPerfectBonus(): void
    {
        $player = new Player();

        $xp = $this->gamification->awardSessionBonus($player, score: 20, total: 20);

        self::assertSame(GamificationService::XP_SESSION_COMPLETE + GamificationService::XP_PERFECT, $xp);
    }

    #[DataProvider('levelThresholdProvider')]
    public function testCheckLevelUpComputesExpectedLevel(int $totalXp, int $expectedLevel, string $expectedTitle): void
    {
        $player = new Player();
        $player->setTotalXp($totalXp);

        $result = $this->gamification->checkLevelUp($player);

        self::assertSame($expectedLevel, $result['newLevel']);
        self::assertSame($expectedTitle, $result['title']);
        self::assertSame($expectedLevel, $player->getLevel());
        self::assertSame($expectedTitle, $player->getLevelTitle());
    }

    /** @return array<string, array{int, int, string}> */
    public static function levelThresholdProvider(): array
    {
        return [
            'start'              => [0, 1, 'Recrue'],
            'just below level 2' => [99, 1, 'Recrue'],
            'exactly level 2'    => [100, 2, 'Soldat'],
            'level 3'            => [300, 3, 'Caporal'],
            'level 5'            => [1000, 5, 'Lieutenant'],
            'max level 8'        => [3000, 8, 'Général'],
            'beyond max'         => [99999, 8, 'Général'],
        ];
    }

    public function testCheckLevelUpFlagsTransition(): void
    {
        $player = new Player();
        $player->setTotalXp(150); // level 2

        $result = $this->gamification->checkLevelUp($player);

        self::assertTrue($result['leveledUp']);
        self::assertSame(1, $result['oldLevel']);
        self::assertSame(2, $result['newLevel']);
    }

    public function testCheckLevelUpDoesNotFlagWhenStaying(): void
    {
        $player = new Player();
        $player->setLevel(2);
        $player->setTotalXp(150); // still level 2

        $result = $this->gamification->checkLevelUp($player);

        self::assertFalse($result['leveledUp']);
        self::assertSame(2, $result['oldLevel']);
        self::assertSame(2, $result['newLevel']);
    }

    public function testXpForNextLevelMidLevel(): void
    {
        $player = new Player();
        $player->setLevel(1);
        $player->setTotalXp(50); // halfway to level 2 (threshold 100)

        $info = $this->gamification->getXpForNextLevel($player);

        self::assertSame(50, $info['currentXp']);
        self::assertSame(100, $info['nextLevelXp']);
        self::assertSame(50, $info['xpNeeded']);
        self::assertEqualsWithDelta(50.0, $info['progress'], 0.001);
    }

    public function testXpForNextLevelAtMaxLevelIsFull(): void
    {
        $player = new Player();
        $player->setLevel(8);
        $player->setTotalXp(3500);

        $info = $this->gamification->getXpForNextLevel($player);

        self::assertSame(0, $info['xpNeeded']);
        self::assertSame(100.0, $info['progress']);
    }
}
