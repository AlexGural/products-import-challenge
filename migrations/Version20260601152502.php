<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260601152502 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE products (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, 
            created_at DATETIME NOT NULL, 
            updated_at DATETIME NOT NULL, 
            sku_variant VARCHAR(64) NOT NULL, 
            sku VARCHAR(64) NOT NULL, 
            name VARCHAR(255) NOT NULL, 
            description CLOB DEFAULT NULL, 
            origin_country VARCHAR(128) DEFAULT NULL, 
            origin_region VARCHAR(128) DEFAULT NULL, 
            origin_farm VARCHAR(255) DEFAULT NULL, 
            origin_altitude_m INTEGER DEFAULT NULL, 
            origin_process VARCHAR(64) DEFAULT NULL, 
            roast_level VARCHAR(64) DEFAULT NULL, 
            roast_roasted_on VARCHAR(32) DEFAULT NULL, 
            roast_roaster VARCHAR(128) DEFAULT NULL, 
            flavor_notes CLOB DEFAULT NULL, 
            tags CLOB DEFAULT NULL, 
            acidity INTEGER DEFAULT NULL, 
            body INTEGER DEFAULT NULL, 
            sweetness INTEGER DEFAULT NULL, 
            aroma INTEGER DEFAULT NULL, 
            bitterness INTEGER DEFAULT NULL, 
            in_stock BOOLEAN NOT NULL, 
            size VARCHAR(32) DEFAULT NULL, 
            grind VARCHAR(64) DEFAULT NULL, 
            price_eur DOUBLE PRECISION NOT NULL, 
            stock INTEGER NOT NULL)'
        );
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B3BA5A5A7F5D7DBA ON products (sku_variant)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE products');
    }
}
