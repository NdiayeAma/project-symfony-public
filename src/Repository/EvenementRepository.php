<?php

namespace App\Repository;

use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 *
 * @method Evenement|null find($id, $lockMode = null, $lockVersion = null)
 * @method Evenement|null findOneBy(array $criteria, array $orderBy = null)
 * @method Evenement[]    findAll()
 * @method Evenement[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    /**
     * Retourne jusqu'à $limit événements en cours pour la date donnée.
     */
    public function findEventsForHome(\DateTimeInterface $date, int $limit = 3): array
    {
        $qb = $this->createQueryBuilder('e')
            ->andWhere('e.datedebut <= :current')
            ->andWhere('e.datefin >= :current')
            ->setParameter('current', $date)
            ->orderBy('e.datedebut', 'ASC')
            ->setMaxResults($limit);

        return $qb->getQuery()->getResult();
    }
    
    public function getHallsForEvent(int $eventId)
    {
        // Récupérer l'événement par son ID
        $event = $this->find($eventId);

        if (!$event) {
            throw new \Exception('Événement non trouvé');
        }

        // Retourner les halls de l'événement
        return $event->getLeshalls();
    }

    //    /**
    //     * @return Evenement[] Returns an array of Evenement objects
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

    //    public function findOneBySomeField($value): ?Evenement
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
