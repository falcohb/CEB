<?php

declare(strict_types=1);

namespace App\Service;

class EasterEggService
{
    public const KILLSTREAK_MESSAGES = [
        3 => ['message' => 'Scout Pulse activé ! Ennemis repérés !', 'icon' => '📡', 'style' => 'cod'],
        5 => ['message' => 'RC-XD déployé ! Boom !', 'icon' => '🚗', 'style' => 'cod'],
        7 => ['message' => 'D.A.W.G. lâché sur le terrain !', 'icon' => '🐕', 'style' => 'cod'],
        10 => ['message' => 'Hellstorm Missile en approche !', 'icon' => '🚀', 'style' => 'cod'],
        15 => ['message' => 'VTOL Warship déployé ! Black Ops !', 'icon' => '🛩️', 'style' => 'cod'],
        20 => ['message' => 'EMP SYSTEMS! TOUT EST DÉTRUIT! BLACK OPS !', 'icon' => '☢️', 'style' => 'nuke'],
    ];

    private const CORRECT_MESSAGES = [
        "GG bien joué !",
        "Robux mentaux +100 !",
        "Tu gères comme un pro Black Ops 7 !",
        "Jugger-Nog activé ! Tu es inarrêtable !",
        "Headshot ! Réponse parfaite !",
        "Oof! Pour les autres, pas pour toi !",
        "Speed Cola ! Tu réponds à la vitesse de l'éclair !",
        "+1 Kill confirmé !",
        "Pack-a-Punch ! Réponse surpuissante !",
        "Double Tap activé ! Double XP !",
        "Tu farm les réponses comme les Zombies dans Ashes of the Damned !",
        "Deadshot Daiquiri ! Précision parfaite !",
        "Care Package largué ! +XP !",
        "T.E.D.D. approuve depuis Ol' Tessie !",
    ];

    private const WRONG_MESSAGES = [
        "Oof ! Tu t'es fait éliminer, mais tu respawn !",
        "Down dans le Dark Aether, mais Quick Revive te sauve !",
        "T'inquiète, même Tank Dempsey se trompe parfois !",
        "Respawn dans 3... 2... 1...",
        "L'important c'est de loot de l'XP !",
        "Round perdu, mais la partie continue !",
        "Stamin-Up ! Relève-toi et continue !",
        "Même Richtofen n'avait pas toutes les réponses !",
    ];

    private const LEVEL_UP_MESSAGES = [
        2 => "Prestige 1 ! Tu montes en grade, Black Ops !",
        3 => "Prestige 2 ! Spécialité Sniper débloquée !",
        4 => "Prestige 3 ! Tes skills s'améliorent, Wildcard Gunfighter activé !",
        5 => "Prestige 4 ! Spécialité Recon débloquée ! Tu vois tout !",
        6 => "Prestige 5 ! Skin Canard débloqué !",
        7 => "Prestige 6 ! Spécialité bazooka ! Plus rien ne t'arrête !",
        8 => "PRESTIGE MASTER ! Rang 1000 ! Légende de Black Ops ! 🏆",
    ];

    /** @return ?array{message: string, icon: string, style: string} */
    public function getKillstreakMessage(int $streak): ?array
    {
        return self::KILLSTREAK_MESSAGES[$streak] ?? null;
    }

    public function getCorrectEncouragement(): string
    {
        return self::CORRECT_MESSAGES[array_rand(self::CORRECT_MESSAGES)];
    }

    public function getWrongEncouragement(): string
    {
        return self::WRONG_MESSAGES[array_rand(self::WRONG_MESSAGES)];
    }

    public function getLevelUpMessage(int $newLevel): string
    {
        return self::LEVEL_UP_MESSAGES[$newLevel] ?? "Level Up ! Tu es maintenant niveau $newLevel !";
    }

    public function getStreakEmoji(int $streak): string
    {
        return match (true) {
            $streak >= 20 => '☢️',
            $streak >= 15 => '🛩️',
            $streak >= 10 => '🚀',
            $streak >= 7 => '🐕',
            $streak >= 5 => '🚗',
            $streak >= 3 => '📡',
            default => '🔥',
        };
    }
}
