<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260209121254 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE badge (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(50) NOT NULL, name VARCHAR(100) NOT NULL, description LONGTEXT NOT NULL, category VARCHAR(30) NOT NULL, icon VARCHAR(10) NOT NULL, unlocked_at DATETIME DEFAULT NULL, easter_egg VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_FEF0481D77153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE player (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, total_xp INT NOT NULL, level INT NOT NULL, level_title VARCHAR(50) NOT NULL, current_streak INT NOT NULL, best_streak INT NOT NULL, total_sessions INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE quiz_session (id INT AUTO_INCREMENT NOT NULL, started_at DATETIME NOT NULL, completed_at DATETIME DEFAULT NULL, subject VARCHAR(50) NOT NULL, score INT NOT NULL, total_questions INT NOT NULL, xp_earned INT NOT NULL, completed TINYINT NOT NULL, best_streak_in_session INT NOT NULL, player_id INT NOT NULL, INDEX IDX_C21E787499E6F5DF (player_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE session_answer (id INT AUTO_INCREMENT NOT NULL, question_id VARCHAR(100) NOT NULL, step_number INT NOT NULL, is_correct TINYINT NOT NULL, answer_given JSON NOT NULL, correct_answer JSON NOT NULL, question_type VARCHAR(30) NOT NULL, subject VARCHAR(50) NOT NULL, explanation LONGTEXT DEFAULT NULL, session_id INT NOT NULL, INDEX IDX_B5B6407C613FECDF (session_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE quiz_session ADD CONSTRAINT FK_C21E787499E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE session_answer ADD CONSTRAINT FK_B5B6407C613FECDF FOREIGN KEY (session_id) REFERENCES quiz_session (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE quiz_session DROP FOREIGN KEY FK_C21E787499E6F5DF');
        $this->addSql('ALTER TABLE session_answer DROP FOREIGN KEY FK_B5B6407C613FECDF');
        $this->addSql('DROP TABLE badge');
        $this->addSql('DROP TABLE player');
        $this->addSql('DROP TABLE quiz_session');
        $this->addSql('DROP TABLE session_answer');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
