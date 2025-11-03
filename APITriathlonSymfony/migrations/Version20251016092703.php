<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251016092703 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE concurrent (
                    dossard_c VARCHAR(6) NOT NULL, 
                    nom_c VARCHAR(50) NOT NULL, 
                    genre_c VARCHAR(10) NOT NULL, 
                    categorie_c VARCHAR(3) NOT NULL, 
                    natation_c DOUBLE PRECISION NOT NULL, 
                    cyclisme_c DOUBLE PRECISION NOT NULL, 
                    course_c DOUBLE PRECISION NOT NULL, 
                    PRIMARY KEY(dossard_c)) 
                    DEFAULT CHARACTER SET utf8mb4 
                    COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE concurrent');
    }
}
