<?php

namespace App\Enums;

enum Quartier: string
{
    case CentreVille = 'centre-ville';
    case Tilleuls = 'tilleuls';
    case FaubourgNord = 'faubourg-nord';
    case RueDesEcoles = 'rue-des-ecoles';

    public function label(): string
    {
        return match ($this) {
            self::CentreVille => 'Centre-ville',
            self::Tilleuls => 'Quartier des Tilleuls',
            self::FaubourgNord => 'Faubourg Nord',
            self::RueDesEcoles => 'Rue des Écoles',
        };
    }
}
