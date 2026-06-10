<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260610000004 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Load some pokemons';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(
            <<<'SQL'
            INSERT INTO pokemon (
                id,
                name,
                type,
                base_attack,
                base_defense,
                base_special_attack,
                base_special_defense,
                base_speed,
                created_at,
                updated_at
            ) VALUES
            
            (
                '01976b4d-8c6c-7f40-b002-000000000001',
                'Charmander',
                'fuego',
                52,
                43,
                60,
                50,
                65,
                NOW(),
                NOW()
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000002',
                'Squirtle',
                'agua',
                48,
                65,
                50,
                64,
                43,
                NOW(),
                NOW()
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000003',
                'Bulbasaur',
                'planta',
                49,
                49,
                65,
                65,
                45,
                NOW(),
                NOW()
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000004',
                'Pikachu',
                'electrico',
                55,
                40,
                50,
                50,
                90,
                NOW(),
                NOW()
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000005',
                'Geodude',
                'roca',
                80,
                100,
                30,
                30,
                20,
                NOW(),
                NOW()
            )
            SQL
        );

        $this->addSql(
            <<<'SQL'
            INSERT INTO pokemon_move (
                pokemon_id,
                move_id,
                slot
            ) VALUES
            -- Charmander
            (
                '01976b4d-8c6c-7f40-b002-000000000001',
                '01976b4d-8c6c-7f40-b001-000000000001',
                1
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000001',
                '01976b4d-8c6c-7f40-b001-000000000002',
                2
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000001',
                '01976b4d-8c6c-7f40-b001-000000000003',
                3
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000001',
                '01976b4d-8c6c-7f40-b001-000000000004',
                4
            )
            SQL
        );

        $this->addSql(
            <<<'SQL'
            INSERT INTO pokemon_move (
                pokemon_id,
                move_id,
                slot
            ) VALUES
            -- Squirtle
            (
                '01976b4d-8c6c-7f40-b002-000000000002',
                '01976b4d-8c6c-7f40-b001-000000000005',
                1
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000002',
                '01976b4d-8c6c-7f40-b001-000000000006',
                2
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000002',
                '01976b4d-8c6c-7f40-b001-000000000007',
                3
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000002',
                '01976b4d-8c6c-7f40-b001-000000000008',
                4
            )
            SQL
        );

        $this->addSql(
            <<<'SQL'
            INSERT INTO pokemon_move (
                pokemon_id,
                move_id,
                slot
            ) VALUES
            -- Bulbasaur
            (
                '01976b4d-8c6c-7f40-b002-000000000003',
                '01976b4d-8c6c-7f40-b001-000000000009',
                1
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000003',
                '01976b4d-8c6c-7f40-b001-000000000010',
                2
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000003',
                '01976b4d-8c6c-7f40-b001-000000000011',
                3
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000003',
                '01976b4d-8c6c-7f40-b001-000000000012',
                4
            )
            SQL
        );

        $this->addSql(
            <<<'SQL'
            INSERT INTO pokemon_move (
                pokemon_id,
                move_id,
                slot
            ) VALUES
            -- Pikachu
            (
                '01976b4d-8c6c-7f40-b002-000000000004',
                '01976b4d-8c6c-7f40-b001-000000000013',
                1
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000004',
                '01976b4d-8c6c-7f40-b001-000000000014',
                2
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000004',
                '01976b4d-8c6c-7f40-b001-000000000015',
                3
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000004',
                '01976b4d-8c6c-7f40-b001-000000000016',
                4
            )
            SQL
        );

        $this->addSql(
            <<<'SQL'
            INSERT INTO pokemon_move (
                pokemon_id,
                move_id,
                slot
            ) VALUES
            -- Geodude
            (
                '01976b4d-8c6c-7f40-b002-000000000005',
                '01976b4d-8c6c-7f40-b001-000000000017',
                1
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000005',
                '01976b4d-8c6c-7f40-b001-000000000018',
                2
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000005',
                '01976b4d-8c6c-7f40-b001-000000000019',
                3
            ),
            
            (
                '01976b4d-8c6c-7f40-b002-000000000005',
                '01976b4d-8c6c-7f40-b001-000000000020',
                4
            )
            SQL
        );

    }

    public function down(Schema $schema): void
    {
        $this->addSql("
            DELETE FROM pokemon
            WHERE id LIKE '01976b4d-8c6c-7f40-b002-%'
        ");
    }
}
