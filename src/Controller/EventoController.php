<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints\Time;
use App\Entity\Evento;
use DateTime;

class EventoController extends AbstractController
{
    /**
     * @Route("/evento/{slug}", name="app_evento")
     */
    //public function eventoAction($slug) //: Response
    public function eventoAction(Request $request) //: Response
    {
        $slug = $request->attributes->get('slug');
        $em = $this->getDoctrine()->getManager();
        //$evento = $em->getRepository(Evento::class)->findOneBy(['slug' => $slug]);
        $evento = $em->getRepository(Evento::class)->findEventoConDisertantePorSlug($slug);

        if (!$evento) {
            throw $this->createNotFoundException('No existe el evento solicitado...');
        } else {
           
             // Obtenemos el nombre del evento (asumiendo que hay un método getNombre())
            $nombreEvento = $evento->getTitulo();
            
            // Obtenemos la hora actual en el formato solicitado (HH:MM:SS)
            $horaActual = (new \DateTime())->format('H:i:s');

            // Añadimos el mensaje flash a la sesión
            // 'success' es el "tipo" del mensaje, puede ser cualquier cosa como 'notice', 'warning', etc.
            $this->addFlash(
                'success',
                'Has leído sobre el evento \'' . $nombreEvento . '\' a las ' . $horaActual . '.'
            );

            return $this->render('evento/evento.html.twig', [
                'evento' => $evento
            ]);
        }
    }

    /**
     * @Route("/eventos", name="app_eventos")
     */
    public function eventosAction(): Response
    {
        // Obtener el EntityManager
        $em = $this->getDoctrine()->getManager();
        $eventos = $em->getRepository(Evento::class)->findEventosAlfabeticamente();

        return $this->render('evento/eventos.html.twig', [
                                'eventos' => $eventos]
                            );
    }
    
}
