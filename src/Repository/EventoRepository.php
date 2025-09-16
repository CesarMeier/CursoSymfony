<?php

namespace App\Repository;

use App\Entity\Evento;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evento>
 *
 * @method Evento|null find($id, $lockMode = null, $lockVersion = null)
 * @method Evento|null findOneBy(array $criteria, array $orderBy = null)
 * @method Evento[]    findAll()
 * @method Evento[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EventoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evento::class);
    }

    // Función personalizada que hace una consulta DQL para traer los eventos ordenados alfabéticamente - 19/08/2025
    public function queryEventosAlfabeticamente()
    {
        $em = $this->getEntityManager();
        //En repositori extiende de otro lugar; cuando creo en Controller, AbstractController usa getDoctrine y GetManager.
        //Desde repository, utiliza otras librerías, por eso solo usa getEntityManager solamente.

        $dql = "SELECT e,u FROM App\Entity\Evento e JOIN e.usuarios u ORDER BY e.titulo ASC";
        
        return $em->createQuery($dql);
    }

    public function findEventosAlfabeticamente()
    {
        return $this->queryEventosAlfabeticamente()->getResult(); //Con getResult obtenemos el resultado de la consulta.
    }

    public function findEventoConDisertantePorSlug($slug) 
    {
        $consulta = $this->getEntityManager()->createQuery('SELECT e,d FROM App\Entity\Evento e JOIN e.disertante d WHERE e.slug = :slug');
        return $consulta->setParameter('slug', $slug)->getOneOrNullResult();
    }

    public function findEventoConUsuariosPorId($id) 
    {
        $consulta = $this->getEntityManager()->createQuery('SELECT e,u FROM App\Entity\Evento e JOIN e.usuarios u WHERE e.id = :id');
        return $consulta->setParameter('id', $id)->getOneOrNullResult();
    }

        public function add(Evento $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Evento $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return Evento[] Returns an array of Evento objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Evento
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
