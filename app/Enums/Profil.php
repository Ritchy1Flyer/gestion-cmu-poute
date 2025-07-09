<?php

namespace App\Enums;

enum Profil: string
{
    case Admin = "admin";
    case Gerant = "gerant";
    case President = "president";
    case Eleve = "eleve";
    case Adherant = "adherant";
    case Default = "beneficiaire";
}
