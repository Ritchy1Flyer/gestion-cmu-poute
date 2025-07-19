<?php

namespace App\Enums\Prestations;

enum TypeDocument: string
{
    case BON_DE_PHARMACIE = 'bon_pharmacie';
    case ATTESTATION_DE_SOINS = 'attestation';
    case LETTRE_DE_GARANTIE = 'lettre_garantie';
}
