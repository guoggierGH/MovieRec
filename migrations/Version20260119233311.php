<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260119233311 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE grupo_usuario (grupo_id INT NOT NULL, usuario_id INT NOT NULL, INDEX IDX_7D6C3EFA9C833003 (grupo_id), INDEX IDX_7D6C3EFADB38439E (usuario_id), PRIMARY KEY (grupo_id, usuario_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE usuario_recomendacion (usuario_id INT NOT NULL, recomendacion_id INT NOT NULL, INDEX IDX_85275A1FDB38439E (usuario_id), INDEX IDX_85275A1F955BE468 (recomendacion_id), PRIMARY KEY (usuario_id, recomendacion_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE grupo_usuario ADD CONSTRAINT FK_7D6C3EFA9C833003 FOREIGN KEY (grupo_id) REFERENCES grupo (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE grupo_usuario ADD CONSTRAINT FK_7D6C3EFADB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE usuario_recomendacion ADD CONSTRAINT FK_85275A1FDB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE usuario_recomendacion ADD CONSTRAINT FK_85275A1F955BE468 FOREIGN KEY (recomendacion_id) REFERENCES recomendacion (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE grupo ADD recomendacion_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE grupo ADD CONSTRAINT FK_8C0E9BD3955BE468 FOREIGN KEY (recomendacion_id) REFERENCES recomendacion (id)');
        $this->addSql('CREATE INDEX IDX_8C0E9BD3955BE468 ON grupo (recomendacion_id)');
        $this->addSql('ALTER TABLE recomendacion ADD pelicula_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE recomendacion ADD CONSTRAINT FK_739444C170713909 FOREIGN KEY (pelicula_id) REFERENCES peliculas (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_739444C170713909 ON recomendacion (pelicula_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE grupo_usuario DROP FOREIGN KEY FK_7D6C3EFA9C833003');
        $this->addSql('ALTER TABLE grupo_usuario DROP FOREIGN KEY FK_7D6C3EFADB38439E');
        $this->addSql('ALTER TABLE usuario_recomendacion DROP FOREIGN KEY FK_85275A1FDB38439E');
        $this->addSql('ALTER TABLE usuario_recomendacion DROP FOREIGN KEY FK_85275A1F955BE468');
        $this->addSql('DROP TABLE grupo_usuario');
        $this->addSql('DROP TABLE usuario_recomendacion');
        $this->addSql('ALTER TABLE grupo DROP FOREIGN KEY FK_8C0E9BD3955BE468');
        $this->addSql('DROP INDEX IDX_8C0E9BD3955BE468 ON grupo');
        $this->addSql('ALTER TABLE grupo DROP recomendacion_id');
        $this->addSql('ALTER TABLE recomendacion DROP FOREIGN KEY FK_739444C170713909');
        $this->addSql('DROP INDEX UNIQ_739444C170713909 ON recomendacion');
        $this->addSql('ALTER TABLE recomendacion DROP pelicula_id');
    }
}
