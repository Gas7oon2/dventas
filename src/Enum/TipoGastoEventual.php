<?php

namespace App\Enum;

enum TipoGastoEventual: string
{
    case PROVEEDOR = 'proveedor';
    case EMPLEADO = 'empleado';
    case OTRO = 'otro';
}
