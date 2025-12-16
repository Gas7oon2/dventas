<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\EntityManager\TurnoManager;


class MenuController extends AbstractController
{
    

    #[Route('/menu', name: 'app_menu',methods : ['GET'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')] // Solo usuarios logueados
    public function getMenu(TurnoManager $turnoManager): Response
    {
        $user = $this->getUser();
        
        // Obtiene el turno activo y si el usuario actual es el dueño
        $turnoActivo = $turnoManager->getTurnoActivo();
        $puedeAbrirTurno = $turnoManager->puedeAbrirTurno($user);
        
        //Le pasa los parametros a menu.html.twig
        return $this->render('menu/menu.html.twig', [
            'turno_activo' => $turnoActivo,
            'puede_abrir_turno' => $puedeAbrirTurno,
        ]);
    }
}