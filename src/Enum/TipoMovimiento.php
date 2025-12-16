<?php

namespace App\Enum;

enum TipoMovimiento: string
{
    case ENTRADA = 'entrada';
    case SALIDA_VENTA = 'salida_venta';
    case AJUSTE = 'ajuste';
}
