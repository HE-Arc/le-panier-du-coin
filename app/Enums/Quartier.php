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

    public static function tryFromLabel(?string $label): ?self
    {
        return match ($label) {
            'Centre-ville' => self::CentreVille,
            'Quartier des Tilleuls' => self::Tilleuls,
            'Faubourg Nord' => self::FaubourgNord,
            'Rue des Écoles' => self::RueDesEcoles,
            default => null,
        };
    }
}
