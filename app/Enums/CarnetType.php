<?php

namespace App\Enums;

enum CarnetType: string
{
    // case INDIVIDUEL = 'individuel';
    case FAMILIAL = 'familial';
    // case ENTREPRISE = 'entreprise';
    // case ELEVE = 'eleve';

    public function label(): string
    {
        return match ($this) {
            // self::INDIVIDUEL => 'Carnet Individuel',
            self::FAMILIAL => 'Carnet Familial',
            // self::ENTREPRISE => 'Carnet Entreprise',
            // self::ELEVE => 'Carnet Étudiant',
        };
    }

    public function description(): string
    {
        return match ($this) {
            // self::INDIVIDUEL => 'Carnet pour une personne seule',
            self::FAMILIAL => 'Carnet pour une famille (jusqu\'à 18 personnes)',
            // self::ENTREPRISE => 'Carnet pour les employés d\'une entreprise',
            // self::ELEVE => 'Carnet à tarif réduit pour les étudiants',
        };
    }

    public function couleur(): string
    {
        return match ($this) {
            // self::INDIVIDUEL => 'primary',
            self::FAMILIAL => 'success',
            // self::ENTREPRISE => 'warning',
            // self::ELEVE => 'info',
        };
    }
}
