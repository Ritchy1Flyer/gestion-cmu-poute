<?php

namespace App\Enums\Cotisations;


enum PeriodiciteCotisation: string
{
    case Annuelle = "Annuelle";
    case Semestrielle = "Semestrielle";
    case Droit_Adhesion = "Droit_Adhesion";
}
