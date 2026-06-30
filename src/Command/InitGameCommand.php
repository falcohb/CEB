<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Badge;
use App\Entity\Player;
use App\Repository\BadgeRepository;
use App\Repository\PlayerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:init-game',
    description: 'Initialise le joueur Nolhan et tous les badges du jeu',
)]
class InitGameCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private PlayerRepository $playerRepository,
        private BadgeRepository $badgeRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('reset', null, InputOption::VALUE_NONE, 'Remet tout à zéro (scores, XP, badges, sessions)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if ($input->getOption('reset')) {
            return $this->resetGame($io);
        }

        $player = $this->playerRepository->findDefaultPlayer();
        if (!$player) {
            $player = new Player('Nolhan');
            $this->em->persist($player);
            $io->success('Joueur "Nolhan" créé !');
        } else {
            $io->note('Joueur "Nolhan" existe déjà.');
        }

        $badges = $this->getBadgeDefinitions();
        $created = 0;

        foreach ($badges as $def) {
            $existing = $this->badgeRepository->findByCode($def['code']);
            if ($existing) {
                $existing->setName($def['name'])
                    ->setDescription($def['description'])
                    ->setCategory($def['category'])
                    ->setIcon($def['icon'])
                    ->setEasterEgg($def['easterEgg']);
                continue;
            }

            $badge = new Badge();
            $badge->setCode($def['code'])
                ->setName($def['name'])
                ->setDescription($def['description'])
                ->setCategory($def['category'])
                ->setIcon($def['icon'])
                ->setEasterEgg($def['easterEgg']);

            $this->em->persist($badge);
            $created++;
        }

        $this->em->flush();

        if ($created > 0) {
            $io->success(sprintf('%d badge(s) créé(s) !', $created));
        } else {
            $io->note('Tous les badges existent déjà.');
        }

        $io->success('Initialisation terminée. Bonne chance Nolhan !');

        return Command::SUCCESS;
    }

    private function resetGame(SymfonyStyle $io): int
    {
        // Supprimer toutes les sessions et réponses
        $conn = $this->em->getConnection();
        $conn->executeStatement('DELETE FROM session_answer');
        $conn->executeStatement('DELETE FROM quiz_session');
        $io->success('Sessions et réponses supprimées.');

        // Reset le player
        $player = $this->playerRepository->findDefaultPlayer();
        if ($player) {
            $player->setTotalXp(0);
            $player->setLevel(1);
            $player->setLevelTitle('Recrue');
            $player->setCurrentStreak(0);
            $player->setBestStreak(0);
            $player->setTotalSessions(0);
            $io->success('Stats de Nolhan remises à zéro.');
        }

        // Re-lock tous les badges
        foreach ($this->badgeRepository->findAll() as $badge) {
            $badge->setUnlockedAt(null);
        }
        $io->success('Badges verrouillés.');

        $this->em->flush();
        $io->success('Reset complet ! Nolhan repart de zéro.');

        return Command::SUCCESS;
    }

    /** @return list<array{code: string, name: string, description: string, category: string, icon: string, easterEgg: string}> */
    private function getBadgeDefinitions(): array
    {
        return [
            [
                'code' => 'premier_pas',
                'name' => 'Premier pas',
                'description' => 'Termine ta première session de quiz',
                'category' => 'progression',
                'icon' => '👣',
                'easterEgg' => 'First Blood, Black Ops',
            ],
            [
                'code' => 'ceb_2022_complete',
                'name' => 'CEB 2022 complété',
                'description' => 'Réponds correctement à toutes les questions du CEB 2022',
                'category' => 'progression',
                'icon' => '📜',
                'easterEgg' => 'Nuketown déverrouillé ! Prestige mode !',
            ],
            [
                'code' => 'ceb_2023_complete',
                'name' => 'CEB 2023 complété',
                'description' => 'Réponds correctement à toutes les questions du CEB 2023',
                'category' => 'progression',
                'icon' => '📜',
                'easterEgg' => 'Round complété ! Accès à Warzone activé !',
            ],
            [
                'code' => 'ceb_2024_complete',
                'name' => 'CEB 2024 complété',
                'description' => 'Réponds correctement à toutes les questions du CEB 2024',
                'category' => 'progression',
                'icon' => '📜',
                'easterEgg' => 'Ashes of the Damned survécu !',
            ],
            [
                'code' => 'ceb_2025_complete',
                'name' => 'CEB 2025 complété',
                'description' => 'Réponds correctement à toutes les questions du CEB 2025',
                'category' => 'progression',
                'icon' => '📜',
                'easterEgg' => 'Dark Aether maîtrisé ! Black Ops !',
            ],
            [
                'code' => 'sans_faute',
                'name' => 'Sans faute',
                'description' => 'Obtiens un score parfait de 20/20 dans une session',
                'category' => 'performance',
                'icon' => '💯',
                'easterEgg' => 'EMP SYSTEMS ACTIVÉ! Black Ops !',
            ],
            [
                'code' => 'excellent',
                'name' => 'Excellent',
                'description' => 'Obtiens un score de 18/20 ou plus dans une session',
                'category' => 'performance',
                'icon' => '⭐',
                'easterEgg' => 'VTOL Warship mérité !',
            ],
            [
                'code' => 'perseverant',
                'name' => 'Persévérant',
                'description' => 'Termine 10 sessions de quiz',
                'category' => 'performance',
                'icon' => '💪',
                'easterEgg' => 'Prestige 1 débloqué ! Black Ops 7',
            ],
            [
                'code' => 'en_forme',
                'name' => 'En forme',
                'description' => 'Atteins une série de 5 bonnes réponses consécutives',
                'category' => 'streak',
                'icon' => '🔥',
                'easterEgg' => 'RC-XD déployé ! Black Ops',
            ],
            [
                'code' => 'inarretable',
                'name' => 'Inarrêtable',
                'description' => 'Atteins une série de 10 bonnes réponses consécutives',
                'category' => 'streak',
                'icon' => '🚀',
                'easterEgg' => 'Hellstorm Missile ! Black Ops !',
            ],
            [
                'code' => 'machine',
                'name' => 'Machine',
                'description' => 'Atteins une série de 20 bonnes réponses consécutives',
                'category' => 'streak',
                'icon' => '🤖',
                'easterEgg' => 'EMP SYSTEMS! PRESTIGE MASTER! Rang 1000!',
            ],
            [
                'code' => 'matheux',
                'name' => 'Matheux',
                'description' => 'Obtiens 90% ou plus en mathématiques',
                'category' => 'subject',
                'icon' => '🧮',
                'easterEgg' => 'Spécialité Recon activée !',
            ],
            [
                'code' => 'historien',
                'name' => 'Historien',
                'description' => 'Obtiens 90% ou plus en éveil (histoire/géo)',
                'category' => 'subject',
                'icon' => '🏛️',
                'easterEgg' => 'Richtofen approuve depuis le Dark Aether !',
            ],
            [
                'code' => 'scientifique',
                'name' => 'Scientifique',
                'description' => 'Obtiens 90% ou plus en sciences',
                'category' => 'subject',
                'icon' => '🔬',
                'easterEgg' => 'PhD Flopper activé ! Black Ops Zombies !',
            ],
        ];
    }
}
