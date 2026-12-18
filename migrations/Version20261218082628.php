<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261218082628 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE espace (id INT AUTO_INCREMENT NOT NULL, nom_e VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE materiau (id INT AUTO_INCREMENT NOT NULL, nom_m VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE projet (id INT AUTO_INCREMENT NOT NULL, nom_p VARCHAR(255) NOT NULL, schema_p VARCHAR(255) NOT NULL, un_espace_id INT DEFAULT NULL, INDEX IDX_50159CA9DD0018B2 (un_espace_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE projet_materiau (projet_id INT NOT NULL, materiau_id INT NOT NULL, INDEX IDX_3F55B6A2C18272 (projet_id), INDEX IDX_3F55B6A2CE19B47A (materiau_id), PRIMARY KEY (projet_id, materiau_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_50159CA9DD0018B2 FOREIGN KEY (un_espace_id) REFERENCES espace (id)');
        $this->addSql('ALTER TABLE projet_materiau ADD CONSTRAINT FK_3F55B6A2C18272 FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE projet_materiau ADD CONSTRAINT FK_3F55B6A2CE19B47A FOREIGN KEY (materiau_id) REFERENCES materiau (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_50159CA9DD0018B2');
        $this->addSql('ALTER TABLE projet_materiau DROP FOREIGN KEY FK_3F55B6A2C18272');
        $this->addSql('ALTER TABLE projet_materiau DROP FOREIGN KEY FK_3F55B6A2CE19B47A');
        $this->addSql('DROP TABLE espace');
        $this->addSql('DROP TABLE materiau');
        $this->addSql('DROP TABLE projet');
        $this->addSql('DROP TABLE projet_materiau');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
