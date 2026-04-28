<?php

namespace App\Repository;

use App\Entity\Suivijournalierstand;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Suivijournalierstand>
 */
class SuivijournalierstandRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Suivijournalierstand::class);
    }

    public function findByEventAndDate(?int $evenementId,$date): array
    {
        $qb = $this->createQueryBuilder('s')
            ->leftJoin('s.evenement', 'e')
            ->addSelect('e')
            ->leftJoin('s.hall', 'h')
            ->addSelect('h')
            ->leftJoin('s.stand', 'st')
            ->addSelect('st');

        if ($evenementId) {
            $qb->andWhere('e.id = :evenement')
                ->setParameter('evenement', $evenementId);
        }

        if ($date) {
            $qb->andWhere('s.date = :date')
                ->setParameter('date', $date);
        }

        return $qb->getQuery()->getResult();
    }
    
     /**
     * Retourne tous les suivis d'un événement jusqu'à une date incluse
     */
    public function findCumulByEventAndDate(?int $evenementId, $date): array
    {
        $qb = $this->createQueryBuilder('s')
            ->leftJoin('s.evenement', 'e')
            ->addSelect('e');

        if ($evenementId) {
            $qb->andWhere('e.id = :evenement')
                ->setParameter('evenement', $evenementId);
        }

        if ($date) {
            $qb->andWhere('s.date <= :date')
                ->setParameter('date', $date);
        }

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Suivijournalierstand[] Returns an array of Suivijournalierstand objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Suivijournalierstand
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
