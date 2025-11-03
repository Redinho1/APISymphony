<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251103083912 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE concurrent 
        CHANGE natation_c natation_c DOUBLE PRECISION DEFAULT \'0\' NOT NULL, 
        CHANGE cyclisme_c cyclisme_c DOUBLE PRECISION DEFAULT \'0\' NOT NULL, 
        CHANGE course_c course_c DOUBLE PRECISION DEFAULT \'0\' NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE concurrent 
        CHANGE natation_c natation_c DOUBLE PRECISION NOT NULL, 
        CHANGE cyclisme_c cyclisme_c DOUBLE PRECISION NOT NULL, 
        CHANGE course_c course_c DOUBLE PRECISION NOT NULL');
    }
}
