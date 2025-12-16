<?php

namespace App\Enum;

enum TipoMovimientoDinero: string
{
    case INGRESO = 'ingreso';
    case RETIRO = 'retiro';

}