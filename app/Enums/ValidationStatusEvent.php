<?php

namespace App\Enums;

enum ValidationStatusEvent:string
{
    case PROPOSITION = "Proposition";
    case VALIDE = "Déclaration validée";
    case ANNULE = "Annulé";
}
