<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210213175759 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE player_requesters_contacted (player_id INT NOT NULL, player_requester_user_id INT NOT NULL, INDEX IDX_808041B999E6F5DF (player_id), INDEX IDX_808041B9DD446C64 (player_requester_user_id), PRIMARY KEY(player_id, player_requester_user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE player_requesters_contacted ADD CONSTRAINT FK_808041B999E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE player_requesters_contacted ADD CONSTRAINT FK_808041B9DD446C64 FOREIGN KEY (player_requester_user_id) REFERENCES player (id)');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE player_requesters_contacted');
    }
}
