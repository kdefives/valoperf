<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20201219174328 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE game_statistic (id INT AUTO_INCREMENT NOT NULL, player_id INT NOT NULL, played_agent VARCHAR(50) NOT NULL, kill_counter SMALLINT NOT NULL, assist_counter SMALLINT NOT NULL, death_counter SMALLINT NOT NULL, score SMALLINT NOT NULL, headshot_rate SMALLINT NOT NULL, bodyshot_rate SMALLINT NOT NULL, legshot_rate SMALLINT NOT NULL, INDEX IDX_B63D879E99E6F5DF (player_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE player (id INT AUTO_INCREMENT NOT NULL, game_name VARCHAR(255) NOT NULL, tag_line VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE game_statistic ADD CONSTRAINT FK_B63D879E99E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_statistic DROP FOREIGN KEY FK_B63D879E99E6F5DF');
        $this->addSql('DROP TABLE game_statistic');
        $this->addSql('DROP TABLE player');
    }
}
