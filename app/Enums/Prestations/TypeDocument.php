<?php

namespace App\Enums\Prestations;

enum TypeDocument: string
{
    case ATTESTATION_DE_SOINS = 'Attestation de soins';
    case LETTRE_DE_GARANTIE = 'Lettre de garantie';
    case BON_DE_PHARMACIE = 'Bon de pharmacie';
}
