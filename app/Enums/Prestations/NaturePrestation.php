<?php

namespace App\Enums\Prestations;

enum NaturePrestation: string
{
    case CONSULTATION_CURATIVE = 'Consultation curative';
    case SOINS_INFIRMIERS = 'Soins infirmiers';
    case SANTE_MATERNELLE_INFANTILE = 'Santé maternelle et infantile (SMI)';
    case VACCINATION = 'Vaccination (PEV)';
    case PLANIFICATION_FAMILIALE = 'Planification familiale';
    case SANTE_COMMUNAUTAIRE = 'Santé communautaire';
    case DEPISTAGE_SURVEILLANCE = 'Dépistage et surveillance';
        // case ACTIVITES_SCOLAIRES = 'Activités scolaires';
        // case REFERENCEMENT = 'Référencement';
        // case ACCOUCHEMENT = 'Accouchement';
        // case PETITE_CHIRURGIE = 'Petite chirurgie';
    case CONSULTATION_PRENATALE = 'Consultation prénatale';
    case CONSULTATION_POSTNATALE = 'Consultation postnatale';
    case SUIVI_NUTRITIONNEL = 'Suivi nutritionnel';
    case CONSULTATION_DENTAIRE = 'Consultation dentaire';
}
