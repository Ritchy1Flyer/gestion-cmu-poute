<?php

namespace App\Enums\Prestations;

enum TypeStructureSanitaire: string
{
    case HOPITAL = "Hôpital";
    case CENTRE_DE_SANTE = "Centre de santé";
    case POSTE_DE_SANTE = "Poste de santé";
    case PHARMACIE = "Pharmacie";
}
