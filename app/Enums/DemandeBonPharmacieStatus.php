<?php

namespace App\Enums;

enum DemandeBonPharmacieStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case COMPLETED = 'completed'; // Lorsque le bon a été utilisé
    case CANCELED = 'canceled';
}
