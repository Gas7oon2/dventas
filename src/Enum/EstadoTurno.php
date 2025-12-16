<?php

namespace App\Enum;

/**
 * Define los estados posibles para la entidad Turno.
 */
enum EstadoTurno: string
{
    case ABIERTO = 'abierto';
    case CERRADO = 'cerrado';

}