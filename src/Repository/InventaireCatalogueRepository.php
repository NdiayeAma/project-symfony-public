<?php

namespace App\Repository;

use App\Entity\InventaireCatalogue;
use App\Entity\Evenement;
use App\Entity\Hall;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InventaireCatalogue>
 */
class InventaireCatalogueRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InventaireCatalogue::class);
    }
    
    /**
     * Recherche les inventaires catalogue par différents critères
     */
    public function findByFilters(?Evenement $evenement = null, ?Hall $hall = null, ?string $titre = null): array
    {
        $qb = $this->createQueryBuilder('ic');
        
        // Filtrer par événement
        if ($evenement !== null) {
            $qb->andWhere('ic.evenement = :evenement')
               ->setParameter('evenement', $evenement);
        }
        
        // Filtrer par hall
        if ($hall !== null) {
            $qb->andWhere('ic.hall = :hall')
               ->setParameter('hall', $hall);
        }
        
        // Filtrer par titre (recherche partielle)
        if ($titre !== null) {
            $qb->andWhere('ic.titre LIKE :titre')
               ->setParameter('titre', '%' . $titre . '%');
        }
        
        return $qb->orderBy('ic.id', 'DESC')
                 ->getQuery()
                 ->getResult();
    }
    
    /**
     * Recherche les inventaires par événement avec statistiques
     */
    public function findByEvenementWithStats(?Evenement $evenement = null): array
    {
        $qb = $this->createQueryBuilder('ic')
                   ->select('ic.hall', 'COUNT(ic.id) as total', 'SUM(ic.quantite) as quantite_total');
        
        if ($evenement !== null) {
            $qb->andWhere('ic.evenement = :evenement')
               ->setParameter('evenement', $evenement);
        }
        
        $qb->groupBy('ic.hall')
           ->orderBy('quantite_total', 'DESC');
        
        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return InventaireCatalogue[] Returns an array of InventaireCatalogue objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?InventaireCatalogue
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
