<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20201227101133 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_statistic ADD queue_id VARCHAR(50) NOT NULL, ADD game_start_millis BIGINT NOT NULL, ADD season VARCHAR(50) NOT NULL, ADD won TINYINT(1) NOT NULL, CHANGE playtime_millis playtime_millis BIGINT NOT NULL');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_statistic DROP queue_id, DROP game_start_millis, DROP season, DROP won, CHANGE playtime_millis playtime_millis INT NOT NULL');
    }
}
