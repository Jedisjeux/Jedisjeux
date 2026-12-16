<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add a search URL to the dealers';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE jdj_dealer ADD search_url VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE jdj_dealer DROP search_url');
    }
}
