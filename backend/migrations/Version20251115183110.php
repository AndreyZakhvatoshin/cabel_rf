<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251115183110 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE character (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, gender VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, url VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE episode (id SERIAL NOT NULL, title VARCHAR(255) NOT NULL, release_date DATE NOT NULL, season INT NOT NULL, episode_number INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE review (id SERIAL NOT NULL, episode_id_id INT NOT NULL, author VARCHAR(255) NOT NULL, text TEXT NOT NULL, publication_date DATE NOT NULL, rating NUMERIC(10, 5) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_794381C6444E6803 ON review (episode_id_id)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C6444E6803 FOREIGN KEY (episode_id_id) REFERENCES episode (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE review DROP CONSTRAINT FK_794381C6444E6803');
        $this->addSql('DROP TABLE character');
        $this->addSql('DROP TABLE episode');
        $this->addSql('DROP TABLE review');
    }
}
