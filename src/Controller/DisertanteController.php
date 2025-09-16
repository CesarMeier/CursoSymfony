<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use DateTime;
use Symfony\Component\Validator\Constraints\Time;
use App\Repository;
use App\Entity\Disertante;
use App\Repository\DisertanteRepository;

class DisertanteController extends AbstractController
{
    
    /**
     * @Route("/disertantes", name="app_disertantes")
     */
    public function disertantesAction(): Response
    {
        // Obtener el EntityManager
        $em = $this->getDoctrine()->getManager();
        $disertantes = $em->getRepository(Disertante::class)->findDisertantesAlfabeticamente();

        return $this->render('disertante/disertantes.html.twig', array(
                                'disertantes' => $disertantes
                            ));
    }

    /**
     * @Route("/disertante/{id}", name="app_disertante")
     */
    public function disertanteAction($id)
    {
        // Obtener el EntityManager
        $em = $this->getDoctrine()->getManager();
        // Obtener el repositorio de Disertante
        $disertanteRepository = $em->getRepository(Disertante::class);
        // Obtener todos los disertantes
        $disertante = $disertanteRepository->find($id);
        //dump($disertante);exit;

        return $this->render('disertante/disertante.html.twig',array(
                                'disertante' => $disertante,
                            ));
    }

}
