<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\EntityManager\TurnoManager;




Class TurnoController extends AbstractController{
    

   #[Route('/turno/abrir', name: 'app_abrir_turno', methods: ['POST'])]
   public function abrir(Request $request, TurnoManager $turnoManager): Response 
    {
        //Es un metodo de AbstractController bloquea ataques externos. Genera un Token unico para que el controller lo lea y si es necesario bloquee
        if (!$this->isCsrfTokenValid('abrir_turno',$request->request->get('_token')))  
            {
             throw $this->createAccessDeniedException('Token CSRF inválido');
            }

     try {
           $turnoManager->abrirTurno($this->getUser());
           $this->addFlash('success', 'Turno abierto con éxito');
         } catch (\LogicException $e) {

           throw $this->createAccessDeniedException($e->getMessage());

         }

        return $this->redirectToRoute('app_menu');
    }

    #[Route('/turno/cerrar', name: 'app_cerrar_turno', methods: ['POST'])]
    public function cerrar(TurnoManager $turnoManager): Response
    {
       try {
          $turnoManager->cerrarTurno($this->getUser());

          $this->addFlash('success','Turno cerrado con éxito. Realizá el balance.');
         } catch (\LogicException $e) {
            throw $this->createAccessDeniedException($e->getMessage());
         }

         return $this->redirectToRoute('app_menu');
    } 

}