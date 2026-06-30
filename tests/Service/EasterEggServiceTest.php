<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\EasterEggService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EasterEggServiceTest extends TestCase
{
    private EasterEggService $service;

    protected function setUp(): void
    {
        $this->service = new EasterEggService();
    }

    public function testKillstreakMessageReturnedOnExactThreshold(): void
    {
        $message = $this->service->getKillstreakMessage(3);

        self::assertIsArray($message);
        self::assertArrayHasKey('message', $message);
        self::assertArrayHasKey('icon', $message);
        self::assertArrayHasKey('style', $message);
    }

    public function testKillstreakMessageNullOffThreshold(): void
    {
        self::assertNull($this->service->getKillstreakMessage(4));
        self::assertNull($this->service->getKillstreakMessage(1));
    }

    public function testNukeKillstreakAtTwenty(): void
    {
        $message = $this->service->getKillstreakMessage(20);

        self::assertIsArray($message);
        self::assertSame('nuke', $message['style']);
    }

    #[DataProvider('streakEmojiProvider')]
    public function testStreakEmoji(int $streak, string $expected): void
    {
        self::assertSame($expected, $this->service->getStreakEmoji($streak));
    }

    /** @return array<string, array{int, string}> */
    public static function streakEmojiProvider(): array
    {
        return [
            'no streak' => [0, '🔥'],
            'under 3'   => [2, '🔥'],
            'at 3'      => [3, '📡'],
            'at 5'      => [5, '🚗'],
            'at 7'      => [7, '🐕'],
            'at 10'     => [10, '🚀'],
            'at 15'     => [15, '🛩️'],
            'at 20'     => [20, '☢️'],
            'above 20'  => [42, '☢️'],
        ];
    }

    public function testKnownLevelUpMessage(): void
    {
        self::assertStringContainsString('Prestige', $this->service->getLevelUpMessage(2));
    }

    public function testUnknownLevelUpMessageFallback(): void
    {
        $message = $this->service->getLevelUpMessage(99);

        self::assertStringContainsString('99', $message);
    }

    public function testEncouragementsAreNonEmptyStrings(): void
    {
        self::assertNotEmpty($this->service->getCorrectEncouragement());
        self::assertNotEmpty($this->service->getWrongEncouragement());
    }
}
