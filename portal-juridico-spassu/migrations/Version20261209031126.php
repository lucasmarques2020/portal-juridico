<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209031126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE movimentacao (id INT AUTO_INCREMENT NOT NULL, titulo VARCHAR(200) NOT NULL, data_movimentacao DATETIME NOT NULL, descricao LONGTEXT NOT NULL, processo_id INT NOT NULL, INDEX IDX_C1BF366AAAA822D2 (processo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parte (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(200) NOT NULL, polo VARCHAR(20) NOT NULL, processo_id INT NOT NULL, INDEX IDX_9D9412AFAAA822D2 (processo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE processo (id INT AUTO_INCREMENT NOT NULL, numero_processo VARCHAR(30) NOT NULL, classe VARCHAR(100) NOT NULL, assunto VARCHAR(200) NOT NULL, situacao VARCHAR(30) NOT NULL, data_distribuicao DATE NOT NULL, descricao LONGTEXT NOT NULL, UNIQUE INDEX UNIQ_16E5B82DB7F27F4D (numero_processo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE movimentacao ADD CONSTRAINT FK_C1BF366AAAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id)');
        $this->addSql('ALTER TABLE parte ADD CONSTRAINT FK_9D9412AFAAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE movimentacao DROP FOREIGN KEY FK_C1BF366AAAA822D2');
        $this->addSql('ALTER TABLE parte DROP FOREIGN KEY FK_9D9412AFAAA822D2');
        $this->addSql('DROP TABLE movimentacao');
        $this->addSql('DROP TABLE parte');
        $this->addSql('DROP TABLE processo');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
