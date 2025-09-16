<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Evento;

class AdminEventoController extends AbstractController
{
   /**
     * @Route("admin/evento/listar", name="app_admin_evento_listar")
     */
    public function listarAction(): Response
    {
        // Obtener el EntityManager
        $em = $this->getDoctrine()->getManager();
        $eventos = $em->getRepository(Evento::class)->findEventosAlfabeticamente();

        return $this->render('adminEvento/eventos.html.twig', [
                                'eventos' => $eventos]
                            );
    }

   /**
     * @Route("admin/evento/inscriptos/{id}", name="app_admin_evento_inscriptos")
     */
    public function inscriptosAction($id) {
        // Obtener el EntityManager
        $em = $this->getDoctrine()->getManager();
        //$evento = $em->getRepository(Evento::class)->find($id);
        $evento = $em->getRepository(Evento::class)->findEventoConUsuariosPorId($id);

        return $this->render('adminEvento/inscriptos.html.twig', [
                                'evento' => $evento]
                            );
    }

    /**
     * @Route("admin/evento/borrar/{id}", name="app_admin_evento_borrar")
     */
    public function borrarAction($id) {
    // Obtener el EntityManager
    $em = $this->getDoctrine()->getManager();
    $evento = $em->getRepository(Evento::class)->findEventoConUsuariosPorId($id);

    if (null == $evento) {
        // Mensaje flash de error si no se encuentra el evento
        $this->addFlash('error', 'No existe el evento solicitado.');
        return $this->redirectToRoute('admin_evento_listar');
    }

    // Guardar el título antes de eliminar
    $tituloEvento = $evento->getTitulo(); // o getNombre() si se llama distinto

    // Eliminar el evento
    $em->remove($evento);
    $em->flush();

    // Agregar mensaje flash de éxito
    $this->addFlash('success', "El evento '$tituloEvento' se ha borrado correctamente.");

    // Redirigir a la portada del backend (listado de eventos)
    return $this->redirectToRoute('admin_evento_listar');
}


    
}
