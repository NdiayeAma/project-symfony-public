<?php

namespace App\Repository;

use App\Entity\Inventaire;
use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use phpDocumentor\Reflection\Types\Integer;

class InventaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Inventaire::class);
    }

    // src/Repository/InventaireRepository.php

    public function findByFilter(?string $actionType = null, ?string $material = null,?Evenement $event = null ): array
    {
        $qb = $this->createQueryBuilder('i');
    
        // Filter by action type if provided
        if ($actionType !== null && $actionType !== 'Tous') {
            $qb->andWhere('i.actions = :actions')
                ->setParameter('actions', $actionType);
        }
    
        // Filter by category if provided
        if ($material !== null && $material !== 'Tous') {
            $qb->andWhere('i.categorie = :categorie')
                ->setParameter('categorie', $material);
        }

        if ($event !== null) {
            $qb->andWhere('i.Provenance = :provenance')
               ->setParameter('provenance', $event);
        }

        return $qb->getQuery()->getResult();
    
    }
        public function findByMateriauxQueryBuilder(?string $materiau)
    {
        $qb = $this->createQueryBuilder('p');
        if ($materiau && $materiau !== 'tous') {
            $qb->andWhere('p.categorie = :mat')
                ->setParameter('mat', $materiau);
        }
        $qb->andWhere('p.actions= :statut')
            ->setParameter('statut','Disponible');
        
        // Forcer un événement spécifique
        $qb->andWhere('p.Provenance = :provenance')
           ->setParameter('provenance', $this->getEntityManager()->getRepository(Evenement::class)->find(1));
        
        return $qb;
    }



}
