<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260729104748 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE templates ADD Model_template_ID INT DEFAULT NULL');
        $this->addSql('ALTER TABLE templates ADD CONSTRAINT FK_2BEA6361EB9100C4 FOREIGN KEY (Model_template_ID) REFERENCES MODEL_TEMPLATES (MODEL_TEMPLATES_ID) ON DELETE CASCADE NOT DEFERRABLE');
        $this->addSql('CREATE INDEX IDX_2BEA6361EB9100C4 ON templates (Model_template_ID)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE TEMPLATES DROP CONSTRAINT FK_2BEA6361EB9100C4');
        $this->addSql('DROP INDEX IDX_2BEA6361EB9100C4');
        $this->addSql('ALTER TABLE TEMPLATES DROP Model_template_ID');
    }
}
