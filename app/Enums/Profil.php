<?php
namespace App\Enums;


Enum Profil: string
{
    case Admin = "admin";
    case Gerant = "gerant";
    case President = "president";
    case VicePresident = "vice-president";
    case Eleve = "eleve";
    case AdherantPrincipal = "adherantPrincipal";
    case Default = "adherant";

}