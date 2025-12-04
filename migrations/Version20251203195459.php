<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251203195459 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_3170B74B6DB828FB');
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_3170B74B3256915B');
        $this->addSql('DROP INDEX IDX_3170B74B6DB828FB ON ligne_commande');
        $this->addSql('DROP INDEX IDX_3170B74B3256915B ON ligne_commande');
        $this->addSql('ALTER TABLE ligne_commande ADD commande_id INT NOT NULL, ADD livre_id INT NOT NULL, DROP relation_id, DROP reelation_id, CHANGE sous_total sous_total DOUBLE PRECISION NOT NULL');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_3170B74B82EA2E54 FOREIGN KEY (commande_id) REFERENCES commande (id)');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_3170B74B37D925CB FOREIGN KEY (livre_id) REFERENCES livre (id)');
        $this->addSql('CREATE INDEX IDX_3170B74B82EA2E54 ON ligne_commande (commande_id)');
        $this->addSql('CREATE INDEX IDX_3170B74B37D925CB ON ligne_commande (livre_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_3170B74B82EA2E54');
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_3170B74B37D925CB');
        $this->addSql('DROP INDEX IDX_3170B74B82EA2E54 ON ligne_commande');
        $this->addSql('DROP INDEX IDX_3170B74B37D925CB ON ligne_commande');
        $this->addSql('ALTER TABLE ligne_commande ADD relation_id INT NOT NULL, ADD reelation_id INT NOT NULL, DROP commande_id, DROP livre_id, CHANGE sous_total sous_total DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_3170B74B6DB828FB FOREIGN KEY (reelation_id) REFERENCES livre (id)');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_3170B74B3256915B FOREIGN KEY (relation_id) REFERENCES commande (id)');
        $this->addSql('CREATE INDEX IDX_3170B74B6DB828FB ON ligne_commande (reelation_id)');
        $this->addSql('CREATE INDEX IDX_3170B74B3256915B ON ligne_commande (relation_id)');
    }
}
