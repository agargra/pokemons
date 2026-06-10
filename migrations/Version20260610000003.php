<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260610000003 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Load moves and type learnsets configuration';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
INSERT INTO move (
    id,
    name,
    type,
    power,
    created_at,
    updated_at
) VALUES

-- FUEGO
('01976b4d-8c6c-7f40-b001-000000000001','Ascuas','fuego',40,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000002','Giro Fuego','fuego',60,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000003','Lanzallamas','fuego',90,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000004','Sofoco','fuego',120,NOW(),NOW()),

-- AGUA
('01976b4d-8c6c-7f40-b001-000000000005','Pistola Agua','agua',40,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000006','Acua Cola','agua',60,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000007','Hidrobomba','agua',110,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000008','Surf','agua',90,NOW(),NOW()),

-- PLANTA
('01976b4d-8c6c-7f40-b001-000000000009','Latigo Cepa','planta',40,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000010','Hoja Afilada','planta',55,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000011','Energibola','planta',90,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000012','Rayo Solar','planta',120,NOW(),NOW()),

-- ELECTRICO
('01976b4d-8c6c-7f40-b001-000000000013','Impactrueno','electrico',40,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000014','Chispa','electrico',65,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000015','Rayo','electrico',90,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000016','Trueno','electrico',110,NOW(),NOW()),

-- ROCA
('01976b4d-8c6c-7f40-b001-000000000017','Lanzarrocas','roca',40,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000018','Avalancha','roca',75,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000019','Roca Afilada','roca',100,NOW(),NOW()),
('01976b4d-8c6c-7f40-b001-000000000020','Testarazo Roca','roca',120,NOW(),NOW())
SQL);

        $this->addSql(<<<'SQL'
INSERT INTO type_learnset (
    pokemon_type,
    move_id,
    required_level
) VALUES

-- FUEGO
('fuego','01976b4d-8c6c-7f40-b001-000000000001',1),
('fuego','01976b4d-8c6c-7f40-b001-000000000002',10),
('fuego','01976b4d-8c6c-7f40-b001-000000000003',20),
('fuego','01976b4d-8c6c-7f40-b001-000000000004',40),

-- AGUA
('agua','01976b4d-8c6c-7f40-b001-000000000005',1),
('agua','01976b4d-8c6c-7f40-b001-000000000006',10),
('agua','01976b4d-8c6c-7f40-b001-000000000007',20),
('agua','01976b4d-8c6c-7f40-b001-000000000008',40),

-- PLANTA
('planta','01976b4d-8c6c-7f40-b001-000000000009',1),
('planta','01976b4d-8c6c-7f40-b001-000000000010',10),
('planta','01976b4d-8c6c-7f40-b001-000000000011',20),
('planta','01976b4d-8c6c-7f40-b001-000000000012',40),

-- ELECTRICO
('electrico','01976b4d-8c6c-7f40-b001-000000000013',1),
('electrico','01976b4d-8c6c-7f40-b001-000000000014',10),
('electrico','01976b4d-8c6c-7f40-b001-000000000015',20),
('electrico','01976b4d-8c6c-7f40-b001-000000000016',40),

-- ROCA
('roca','01976b4d-8c6c-7f40-b001-000000000017',1),
('roca','01976b4d-8c6c-7f40-b001-000000000018',10),
('roca','01976b4d-8c6c-7f40-b001-000000000019',20),
('roca','01976b4d-8c6c-7f40-b001-000000000020',40)
SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql("
            DELETE FROM type_learnset
            WHERE move_id LIKE '01976b4d-8c6c-7f40-b001-%'
        ");

        $this->addSql("
            DELETE FROM move
            WHERE id LIKE '01976b4d-8c6c-7f40-b001-%'
        ");
    }
}
