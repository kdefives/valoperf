<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20201221184744 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_statistic ADD headshot_counter SMALLINT NOT NULL, ADD bodyshot_counter SMALLINT NOT NULL, ADD legshot_counter SMALLINT NOT NULL, DROP headshot_rate, DROP bodyshot_rate, DROP legshot_rate');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_statistic ADD headshot_rate SMALLINT NOT NULL, ADD bodyshot_rate SMALLINT NOT NULL, ADD legshot_rate SMALLINT NOT NULL, DROP headshot_counter, DROP bodyshot_counter, DROP legshot_counter');
    }
}
