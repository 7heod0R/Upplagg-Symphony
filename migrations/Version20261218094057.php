<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261218094057 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE l_acces (id INT AUTO_INCREMENT NOT NULL, libelle_a VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_3A748FC0B352D5C2 (libelle_a), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE l_controleur (id INT AUTO_INCREMENT NOT NULL, nom_c VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_57A0E9362AF2F06E (nom_c), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE l_log (id INT AUTO_INCREMENT NOT NULL, date_heure DATETIME NOT NULL, message LONGTEXT DEFAULT NULL, un_utilisateur_id INT NOT NULL, un_controleur_id INT NOT NULL, une_table_id INT DEFAULT NULL, un_acces_id INT NOT NULL, INDEX IDX_79F0C372B0141749 (un_utilisateur_id), INDEX IDX_79F0C372291C2024 (un_controleur_id), INDEX IDX_79F0C372D6663B13 (une_table_id), INDEX IDX_79F0C3721F1095FD (un_acces_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE l_table (id INT AUTO_INCREMENT NOT NULL, nom_t VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_1CA93B96A92175A9 (nom_t), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE l_utilisateur (id INT AUTO_INCREMENT NOT NULL, login VARCHAR(50) NOT NULL, role VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_A3493205AA08CB10 (login), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE l_log ADD CONSTRAINT FK_79F0C372B0141749 FOREIGN KEY (un_utilisateur_id) REFERENCES l_utilisateur (id)');
        $this->addSql('ALTER TABLE l_log ADD CONSTRAINT FK_79F0C372291C2024 FOREIGN KEY (un_controleur_id) REFERENCES l_controleur (id)');
        $this->addSql('ALTER TABLE l_log ADD CONSTRAINT FK_79F0C372D6663B13 FOREIGN KEY (une_table_id) REFERENCES l_table (id)');
        $this->addSql('ALTER TABLE l_log ADD CONSTRAINT FK_79F0C3721F1095FD FOREIGN KEY (un_acces_id) REFERENCES l_acces (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE l_log DROP FOREIGN KEY FK_79F0C372B0141749');
        $this->addSql('ALTER TABLE l_log DROP FOREIGN KEY FK_79F0C372291C2024');
        $this->addSql('ALTER TABLE l_log DROP FOREIGN KEY FK_79F0C372D6663B13');
        $this->addSql('ALTER TABLE l_log DROP FOREIGN KEY FK_79F0C3721F1095FD');
        $this->addSql('DROP TABLE l_acces');
        $this->addSql('DROP TABLE l_controleur');
        $this->addSql('DROP TABLE l_log');
        $this->addSql('DROP TABLE l_table');
        $this->addSql('DROP TABLE l_utilisateur');
    }
}
