<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260610000002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Load pokemon type effectiveness configuration';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
        INSERT INTO type_effectiveness (
            attack_type,
            defense_type,
            multiplier
        ) VALUES
        
        -- ACERO
        ('acero','hielo',2.0),
        ('acero','roca',2.0),
        ('acero','hada',2.0),
        
        ('acero','acero',0.5),
        ('acero','agua',0.5),
        ('acero','electrico',0.5),
        ('acero','fuego',0.5),
        
        -- AGUA
        ('agua','fuego',2.0),
        ('agua','roca',2.0),
        ('agua','tierra',2.0),
        
        ('agua','agua',0.5),
        ('agua','dragon',0.5),
        ('agua','planta',0.5),
        
        -- BICHO
        ('bicho','planta',2.0),
        ('bicho','psiquico',2.0),
        ('bicho','siniestro',2.0),
        
        ('bicho','acero',0.5),
        ('bicho','fantasma',0.5),
        ('bicho','fuego',0.5),
        ('bicho','hada',0.5),
        ('bicho','lucha',0.5),
        ('bicho','veneno',0.5),
        ('bicho','volador',0.5),
        
        -- DRAGON
        ('dragon','dragon',2.0),
        
        ('dragon','acero',0.5),
        
        ('dragon','hada',0.0),
        
        -- ELECTRICO
        ('electrico','agua',2.0),
        ('electrico','volador',2.0),
        
        ('electrico','dragon',0.5),
        ('electrico','electrico',0.5),
        ('electrico','planta',0.5),
        
        ('electrico','tierra',0.0),
        
        -- FANTASMA
        ('fantasma','fantasma',2.0),
        ('fantasma','psiquico',2.0),
        
        ('fantasma','siniestro',0.5),
        
        ('fantasma','normal',0.0),
        
        -- FUEGO
        ('fuego','acero',2.0),
        ('fuego','bicho',2.0),
        ('fuego','hielo',2.0),
        ('fuego','planta',2.0),
        
        ('fuego','agua',0.5),
        ('fuego','dragon',0.5),
        ('fuego','fuego',0.5),
        ('fuego','roca',0.5),
        
        -- HADA
        ('hada','dragon',2.0),
        ('hada','lucha',2.0),
        ('hada','siniestro',2.0),
        
        ('hada','acero',0.5),
        ('hada','fuego',0.5),
        ('hada','veneno',0.5),
        
        -- HIELO
        ('hielo','dragon',2.0),
        ('hielo','planta',2.0),
        ('hielo','tierra',2.0),
        ('hielo','volador',2.0),
        
        ('hielo','acero',0.5),
        ('hielo','agua',0.5),
        ('hielo','fuego',0.5),
        ('hielo','hielo',0.5),
        
        -- LUCHA
        ('lucha','acero',2.0),
        ('lucha','hielo',2.0),
        ('lucha','normal',2.0),
        ('lucha','roca',2.0),
        ('lucha','siniestro',2.0),
        
        ('lucha','bicho',0.5),
        ('lucha','hada',0.5),
        ('lucha','psiquico',0.5),
        ('lucha','veneno',0.5),
        ('lucha','volador',0.5),
        
        ('lucha','fantasma',0.0),
        
        -- NORMAL
        ('normal','roca',0.5),
        ('normal','acero',0.5),
        
        ('normal','fantasma',0.0),
        
        -- PLANTA
        ('planta','agua',2.0),
        ('planta','roca',2.0),
        ('planta','tierra',2.0),
        
        ('planta','acero',0.5),
        ('planta','bicho',0.5),
        ('planta','dragon',0.5),
        ('planta','fuego',0.5),
        ('planta','planta',0.5),
        ('planta','veneno',0.5),
        ('planta','volador',0.5),
        
        -- PSIQUICO
        ('psiquico','lucha',2.0),
        ('psiquico','veneno',2.0),
        
        ('psiquico','acero',0.5),
        ('psiquico','psiquico',0.5),
        
        ('psiquico','siniestro',0.0),
        
        -- ROCA
        ('roca','bicho',2.0),
        ('roca','fuego',2.0),
        ('roca','hielo',2.0),
        ('roca','volador',2.0),
        
        ('roca','acero',0.5),
        ('roca','lucha',0.5),
        ('roca','tierra',0.5),
        
        -- SINIESTRO
        ('siniestro','fantasma',2.0),
        ('siniestro','psiquico',2.0),
        
        ('siniestro','hada',0.5),
        ('siniestro','lucha',0.5),
        ('siniestro','siniestro',0.5),
        
        -- TIERRA
        ('tierra','acero',2.0),
        ('tierra','electrico',2.0),
        ('tierra','fuego',2.0),
        ('tierra','roca',2.0),
        ('tierra','veneno',2.0),
        
        ('tierra','bicho',0.5),
        ('tierra','planta',0.5),
        
        ('tierra','volador',0.0),
        
        -- VENENO
        ('veneno','hada',2.0),
        ('veneno','planta',2.0),
        
        ('veneno','fantasma',0.5),
        ('veneno','roca',0.5),
        ('veneno','tierra',0.5),
        ('veneno','veneno',0.5),
        
        ('veneno','acero',0.0),
        
        -- VOLADOR
        ('volador','bicho',2.0),
        ('volador','lucha',2.0),
        ('volador','planta',2.0),
        
        ('volador','acero',0.5),
        ('volador','electrico',0.5),
        ('volador','roca',0.5)
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DELETE FROM type_effectiveness');
    }
}
