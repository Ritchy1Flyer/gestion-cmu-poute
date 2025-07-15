<?php

namespace App\Enums\Prestations;

enum ServiceGarantie: string
{
    // Centre de Santé / Hôpital
    case LABORATOIRE = 'laboratoire';
    case RADIOLOGIE = 'radiologie';
    case URGENCES = 'urgences';
    case HOSPITALISATION = 'hospitalisation';
    case ACCOUCHEMENT_COMPLIQUE = 'accouchement_complique';
    case CHIRURGIE_MINEURE = 'chirurgie_mineure';
    case MEDECINE_GENERALE = 'medecine_generale';

        // Hôpital uniquement
    case CHIRURGIE_MAJEURE = 'chirurgie_majeure';
    case SPECIALISTE = 'consultation_specialiste';
    case IMAGERIE_AVANCEE = 'imagerie_avancee';
    case SOINS_INTENSIFS = 'soins_intensifs';

    public function label(): string
    {
        return match ($this) {
            self::LABORATOIRE => 'Examens de laboratoire',
            self::RADIOLOGIE => 'Radiologie',
            self::URGENCES => 'Soins d’urgence',
            self::HOSPITALISATION => 'Hospitalisation',
            self::ACCOUCHEMENT_COMPLIQUE => 'Accouchement compliqué',
            self::CHIRURGIE_MINEURE => 'Chirurgie mineure',
            self::MEDECINE_GENERALE => 'Médecine générale',

            self::CHIRURGIE_MAJEURE => 'Chirurgie majeure',
            self::SPECIALISTE => 'Consultation avec spécialiste',
            self::IMAGERIE_AVANCEE => 'Imagerie médicale avancée (scanner, IRM)',
            self::SOINS_INTENSIFS => 'Soins intensifs',
        };
    }
}
