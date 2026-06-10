<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260610000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Initial schema';
    }

    public function up(Schema $schema): void
    {
        // ------------------------------------------------------------------
        // POKEMON
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE pokemon (
                id CHAR(36) NOT NULL,
                name VARCHAR(100) NOT NULL,
                type VARCHAR(20) NOT NULL,
                base_attack SMALLINT UNSIGNED NOT NULL,
                base_defense SMALLINT UNSIGNED NOT NULL,
                base_special_attack SMALLINT UNSIGNED NOT NULL,
                base_special_defense SMALLINT UNSIGNED NOT NULL,
                base_speed SMALLINT UNSIGNED NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,

                PRIMARY KEY (id),
                UNIQUE KEY uk_pokemon_name (name),
                KEY idx_pokemon_type (type)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // POKEMON_MOVE
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE pokemon_move (
                pokemon_id CHAR(36) NOT NULL,
                move_id CHAR(36) NOT NULL,
                slot TINYINT UNSIGNED NOT NULL,
                
                PRIMARY KEY (
                    pokemon_id,
                    slot
                ),
                
                UNIQUE KEY uk_pokemon_move (
                    pokemon_id,
                    move_id
                ),
                
                KEY idx_pokemon_move_move (move_id),
                
                CONSTRAINT fk_pokemon_move_pokemon
                  FOREIGN KEY (pokemon_id)
                      REFERENCES pokemon(id)
                      ON DELETE CASCADE,
                
                CONSTRAINT fk_pokemon_move_move
                  FOREIGN KEY (move_id)
                      REFERENCES move(id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // MOVE
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE move (
                id CHAR(36) NOT NULL,
                name VARCHAR(100) NOT NULL,
                type VARCHAR(20) NOT NULL,
                power SMALLINT UNSIGNED NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,

                PRIMARY KEY (id),
                UNIQUE KEY uk_move_name (name),
                KEY idx_move_type (type)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // TYPE_LEARNSET
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE type_learnset (
                pokemon_type VARCHAR(20) NOT NULL,
                move_id CHAR(36) NOT NULL,
                required_level TINYINT UNSIGNED NOT NULL,

                PRIMARY KEY (
                    pokemon_type,
                    move_id
                ),

                KEY idx_type_learnset_move (move_id),
                KEY idx_type_learnset_level (required_level),

                CONSTRAINT fk_type_learnset_move
                    FOREIGN KEY (move_id)
                    REFERENCES move(id)
                    ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // MY_POKEMON
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE my_pokemon (
                id CHAR(36) NOT NULL,
                owner_id CHAR(36) NOT NULL,
                pokemon_id CHAR(36) NOT NULL,

                level TINYINT UNSIGNED NOT NULL,

                current_health SMALLINT UNSIGNED NOT NULL,
                max_health SMALLINT UNSIGNED NOT NULL,

                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,

                PRIMARY KEY (id),

                KEY idx_my_pokemon_owner (owner_id),
                KEY idx_my_pokemon_pokemon (pokemon_id),

                CONSTRAINT fk_my_pokemon_pokemon
                    FOREIGN KEY (pokemon_id)
                    REFERENCES pokemon(id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // MY_POKEMON_MOVE
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE my_pokemon_move (
                my_pokemon_id CHAR(36) NOT NULL,
                move_id CHAR(36) NOT NULL,
                slot TINYINT UNSIGNED NOT NULL,

                PRIMARY KEY (
                    my_pokemon_id,
                    slot
                ),

                UNIQUE KEY uk_my_pokemon_move (
                    my_pokemon_id,
                    move_id
                ),

                KEY idx_my_pokemon_move_move (move_id),

                CONSTRAINT fk_my_pokemon_move_pokemon
                    FOREIGN KEY (my_pokemon_id)
                    REFERENCES my_pokemon(id)
                    ON DELETE CASCADE,

                CONSTRAINT fk_my_pokemon_move_move
                    FOREIGN KEY (move_id)
                    REFERENCES move(id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // TYPE_EFFECTIVENESS
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE type_effectiveness (
                attack_type VARCHAR(20) NOT NULL,
                defense_type VARCHAR(20) NOT NULL,
                multiplier DECIMAL(3,1) NOT NULL,

                PRIMARY KEY (
                    attack_type,
                    defense_type
                )
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // BATTLE
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE battle (
                id CHAR(36) NOT NULL,

                pokemon_1_id CHAR(36) NOT NULL,
                pokemon_2_id CHAR(36) NOT NULL,

                status VARCHAR(20) NOT NULL,

                current_turn INT UNSIGNED NOT NULL,

                winner_id CHAR(36) DEFAULT NULL,

                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,

                PRIMARY KEY (id),

                KEY idx_battle_status (status),

                CONSTRAINT fk_battle_pokemon_1
                    FOREIGN KEY (pokemon_1_id)
                    REFERENCES my_pokemon(id),

                CONSTRAINT fk_battle_pokemon_2
                    FOREIGN KEY (pokemon_2_id)
                    REFERENCES my_pokemon(id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );

        // ------------------------------------------------------------------
        // BATTLE_TURN
        // ------------------------------------------------------------------

        $this->addSql(
            <<<SQL
            CREATE TABLE battle_turn (
                id CHAR(36) NOT NULL,

                battle_id CHAR(36) NOT NULL,

                turn_number INT UNSIGNED NOT NULL,

                attacker_id CHAR(36) NOT NULL,
                defender_id CHAR(36) NOT NULL,

                move_id CHAR(36) NOT NULL,

                damage INT UNSIGNED NOT NULL,

                remaining_health INT UNSIGNED NOT NULL,

                created_at DATETIME NOT NULL,

                PRIMARY KEY (id),

                KEY idx_battle_turn_battle (
                    battle_id,
                    turn_number
                ),

                KEY idx_battle_turn_attacker (attacker_id),
                KEY idx_battle_turn_defender (defender_id),
                KEY idx_battle_turn_move (move_id),

                CONSTRAINT fk_battle_turn_battle
                    FOREIGN KEY (battle_id)
                    REFERENCES battle(id)
                    ON DELETE CASCADE,

                CONSTRAINT fk_battle_turn_attacker
                    FOREIGN KEY (attacker_id)
                    REFERENCES my_pokemon(id),

                CONSTRAINT fk_battle_turn_defender
                    FOREIGN KEY (defender_id)
                    REFERENCES my_pokemon(id),

                CONSTRAINT fk_battle_turn_move
                    FOREIGN KEY (move_id)
                    REFERENCES move(id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE battle_turn');
        $this->addSql('DROP TABLE battle');
        $this->addSql('DROP TABLE type_effectiveness');
        $this->addSql('DROP TABLE my_pokemon_move');
        $this->addSql('DROP TABLE my_pokemon');
        $this->addSql('DROP TABLE type_learnset');
        $this->addSql('DROP TABLE pokemon_move');
        $this->addSql('DROP TABLE move');
        $this->addSql('DROP TABLE pokemon');
    }
}