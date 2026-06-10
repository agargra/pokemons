<?php

declare(strict_types=1);

namespace Pokemons\Domain\Shared\Enum;

enum PokemonType: string
{
    case ACERO = 'acero';
    case AGUA = 'agua';
    case BICHO = 'bicho';
    case DRAGON = 'dragon';
    case ELECTRICO = 'electrico';
    case FANTASMA = 'fantasma';
    case FUEGO = 'fuego';
    case HADA = 'hada';
    case HIELO = 'hielo';
    case LUCHA = 'lucha';
    case NORMAL = 'normal';
    case PLANTA = 'planta';
    case PSIQUICO = 'psiquico';
    case ROCA = 'roca';
    case SINIESTRO = 'siniestro';
    case TIERRA = 'tierra';
    case VENENO = 'veneno';
    case VOLADOR = 'volador';
}
