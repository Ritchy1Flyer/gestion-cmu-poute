<?php

namespace App\Enums;

enum LigneDemandeBonPharmacieStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case PARTIALLY_APPROVED = 'partially_approved'; // Si une partie de la quantité est approuvée
}
