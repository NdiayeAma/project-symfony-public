<?php

namespace App\Repository;

use App\Entity\Formulairemillenium;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Formulairemillenium>
 */
class FormulairemilleniumRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Formulairemillenium::class);
    }

    //    /**
    //     * @return Formulairemillenium[] Returns an array of Formulairemillenium objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('f.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Formulairemillenium
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function findByDate($date): array
    {



        $qb = $this->createQueryBuilder('e')
            ->Select('e')  // Sélectionner aussi les informations de l'auteur
            ->where('e.date BETWEEN :startDate AND :endDate')
            ->setParameter('startDate',$date)
            ->setParameter('endDate', $date)
            ->orderBy('e.auteur', 'ASC')
            ->addOrderBy('e.id', 'ASC');

        return $qb->getQuery()->getResult();
    }
}
