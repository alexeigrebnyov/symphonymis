<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260729080244 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE templates DROP CONSTRAINT fk_2bea6361eb9100c4');
        $this->addSql('DROP INDEX idx_2bea6361eb9100c4');
        $this->addSql('ALTER TABLE templates DROP model_template_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE TEMPLATES ADD model_template_id INT NOT NULL');
        $this->addSql('ALTER TABLE TEMPLATES ADD CONSTRAINT fk_2bea6361eb9100c4 FOREIGN KEY (model_template_id) REFERENCES model_templates (model_templates_id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_2bea6361eb9100c4 ON TEMPLATES (model_template_id)');
    }
}
