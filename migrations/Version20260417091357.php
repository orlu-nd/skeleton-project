<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260417091357 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE claim ADD COLUMN created_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__claim AS SELECT id, summary FROM claim');
        $this->addSql('DROP TABLE claim');
        $this->addSql('CREATE TABLE claim (id VARCHAR(255) NOT NULL, summary CLOB DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('INSERT INTO claim (id, summary) SELECT id, summary FROM __temp__claim');
        $this->addSql('DROP TABLE __temp__claim');
    }
}
