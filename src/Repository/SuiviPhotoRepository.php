<?php

namespace App\Repository;

use App\Entity\SuiviPhoto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SuiviPhoto>
 */
class SuiviPhotoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SuiviPhoto::class);
    }

    //    /**
    //     * @return SuiviPhoto[] Returns an array of SuiviPhoto objects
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

    //    public function findOneBySomeField($value): ?SuiviPhoto
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findPhotosByIds(array $photoIds): array
    {
        $qb = $this->createQueryBuilder('sp')
            ->select('sp', 'p')
            ->leftJoin('sp.photos', 'p')
            ->where('p.id IN (:ids)')
            ->setParameter('ids', $photoIds)
            ->getQuery();

        $results = $qb->getResult();
        
        // Organiser les résultats par suivi
        $organizedResults = [];
        foreach ($results as $suivi) {
            foreach ($suivi->getPhotos() as $photo) {
                if (in_array($photo->getId(), $photoIds)) {
                    if (!isset($organizedResults[$suivi->getId()])) {
                        $organizedResults[$suivi->getId()] = [
                            'suivi' => $suivi,
                            'photos' => []
                        ];
                    }
                    $organizedResults[$suivi->getId()]['photos'][] = $photo;
                }
            }
        }

        return $organizedResults;
    }
}
