<?php

namespace App\EntityManager;

use App\Entity\Turno;
use App\Repository\TurnoRepository;
use App\Entity\User;
use App\Enum\EstadoTurno;
use Doctrine\ORM\EntityManagerInterface; // Inyectamos el EntityManager para persistir

class TurnoManager
{
    private TurnoRepository $turnoRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(TurnoRepository $turnoRepository, EntityManagerInterface $entityManager)
    {
        $this->turnoRepository = $turnoRepository;
        $this->entityManager = $entityManager;
    }

    public function getTurnoActivo(): ?Turno
    {
        return $this->turnoRepository->findTurnoActivo();
        
    }

     public function puedeAbrirTurno(User $user): bool
    {
        //Si no hay turno activo, cualquiera puede abrir
        return $this->getTurnoActivo() === null;
    }

    
    public function abrirTurno(User $usuario): Turno
  {
    if (!$this->puedeAbrirTurno($usuario)) {
        throw new \LogicException('No se puede abrir un turno porque ya existe uno activo.');
    }

    $turno = new Turno();
    $turno->setUser($usuario);
    $turno->setFechaApertura(new \DateTimeImmutable());
    $turno->setHoraInicio(new \DateTimeImmutable());
    $turno->setEstado(EstadoTurno::ABIERTO);

    $this->entityManager->persist($turno);
    $this->entityManager->flush();

    return $turno;
  }


    /**
     * Implementa la lógica de negocio para Cerrar un Turno.
     */
     public function cerrarTurno(User $user): void
    {
        $turno = $this->getTurnoActivo();

        if (!$turno) {
            throw new \LogicException('No hay ningún turno activo.');
        }

        if (!$this->esDueñoDelTurno($user)) {
            throw new \LogicException('Solo el usuario que abrió el turno puede cerrarlo.');
        }

        $now = new \DateTime();

        $turno->setHoraCierre(new \DateTimeImmutable());
        $turno->setFechaCierre(new \DateTimeImmutable());
        $turno->setEstado(EstadoTurno::CERRADO);

        $this->entityManager->flush();
    }
    
    
    private function esDueñoDelTurno(User $user): bool
    {
        $turnoActivo = $this->getTurnoActivo();
        if (!$turnoActivo) {
            return false;
        }
        return $turnoActivo->getUser()->getId() === $user->getId();
    }

   

}