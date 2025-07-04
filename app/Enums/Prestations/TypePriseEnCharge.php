<?php

namespace App\Enums\Prestations;


enum TypePriseEnCharge: string
{
    case PARTIELLE = "Partielle";
    case CONDITIONNELLE = "Conditionnelle";
    case TOTAL = "TOTAL";
}
