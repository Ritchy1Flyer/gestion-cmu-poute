<?php

namespace App\Enums\Prestations;

enum TypeDocument: string
{
    case ATTESTATION_DE_SOINS = 'attestation_de_soins';
    case LETTRE_DE_GARANTIE = 'lettre_de_garantie';
    case BON_DE_PHARMACIE = 'bon_de_pharmacie';
}
