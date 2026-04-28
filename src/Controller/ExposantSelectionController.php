<?php

namespace App\Controller;

use App\Entity\Donation;
use App\Entity\Evenement;
use App\Entity\FicheReemploi;
use App\Entity\InfosStand;
use App\Repository\EvenementRepository;
use App\Repository\HallRepository;
use App\Repository\DonationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExposantSelectionController extends AbstractController
{
    /**
     * Page de sélection des exposants avec formulaire drawer
     */
    #[Route('/evenement/{id}', name: 'app_selection_exposant')]
    public function selectionExposant(
        int $id,
        EvenementRepository $evenementRepository,
        HallRepository $hallRepository,
        DonationRepository $donationRepository,
        Request $request
    ): Response {
        $evenement = $evenementRepository->find($id);
        
        if (!$evenement) {
            throw $this->createNotFoundException('Événement non trouvé');
        }

        $halls = $evenementRepository->getHallsForEvent($id);
        
        // Transformer les halls en array simple pour JSON
        $hallsArray = [];
        foreach ($halls as $hall) {
            $hallsArray[] = [
                'id' => $hall->getId(),
                'nom' => $hall->getNom()
            ];
        }
        
        $selectedHall = $request->query->get('hall');
        if (!$selectedHall && !empty($halls)) {
            $selectedHall = $halls[0]->getId();
        }
        
        $searchTerm = $request->query->get('search', '');
        $page = (int) $request->query->get('page', 1);
        $limit = 15;
        $offset = ($page - 1) * $limit;
        
        $exposantsData = $this->getExposantsData($donationRepository, $evenement, $selectedHall, $searchTerm, $limit, $offset);
        $totalCount = $this->getTotalExposantsCount($donationRepository, $evenement, $selectedHall, $searchTerm);
        $totalPages = ceil($totalCount / $limit);
        
        return $this->render('exposant/selection.html.twig', [
            'evenement' => $evenement,
            'halls' => $halls,
            'hallsJson' => $hallsArray,
            'exposants' => $exposantsData['exposants'],
            'selectedHall' => $selectedHall,
            'searchTerm' => $searchTerm,
            'count' => count($exposantsData['exposants']),
            'totalCount' => $totalCount,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'hasNextPage' => $page < $totalPages,
            'hasPrevPage' => $page > 1,
            'guideQrCode' => $evenement->getGuideQrCode() ?? 'beifF7'
        ]);
    }
    
    private function getExposantsData(DonationRepository $donationRepository, $evenement, $selectedHall, $searchTerm, $limit, $offset)
    {
        // Construire la requête pour récupérer les donations de l'événement via stand
        $qb = $donationRepository->createQueryBuilder('donation')
            ->leftJoin('donation.stand', 'stand')
            ->where('stand.evenement = :evenement')
            ->setParameter('evenement', $evenement);
        
        // Filtrer par hall si spécifié (via stand.hallstand)
        if ($selectedHall) {
            $qb->andWhere('stand.hallstand = :hall')
               ->setParameter('hall', $selectedHall);
        }
        
        // Filtrer par terme de recherche (insensible à la casse) via InfosStand
        if (!empty($searchTerm)) {
            $qb->leftJoin('donation.stand', 'stand')
               ->andWhere('(LOWER(stand.nom) LIKE LOWER(:search) OR LOWER(stand.numero) LIKE LOWER(:search))')
               ->setParameter('search', '%' . $searchTerm . '%');
        }
        
        // Ordonner par nom du stand
        $qb->leftJoin('donation.stand', 'stand_order')
           ->orderBy('stand_order.nom', 'ASC');
        
        // Appliquer la pagination
        $qb->setMaxResults($limit)
           ->setFirstResult($offset);
        
        $donations = $qb->getQuery()->getResult();
        
        // Transformer les données pour le template - utiliser uniquement stand
        $exposants = [];
        foreach ($donations as $donation) {
            $stand = $donation->getStand();
            // Le hall est maintenant accessible via stand->getHallstand()
            $hall = $stand?->getHallstand();

            // Déterminer si une fiche "cycle de vie" est remplie pour ce stand
            $cycleVieRempli = false;
            if ($stand && !$stand->getFichesCycleVie()->isEmpty()) {
                $ficheCycleVie = $stand->getFichesCycleVie()->first();
                if ($ficheCycleVie) {
                    // Pour le moment, on considère que la fiche est "remplie"
                    // dès qu'au moins un des champs principaux n'est pas nul / vide
                    $cycleVieRempli = !empty($ficheCycleVie->getContactBuilderEntreprise())
                        || !empty($ficheCycleVie->getAnneePremiereUtilisation())
                        || !empty($ficheCycleVie->getNombreMontages())
                        || !empty($ficheCycleVie->getUtilisationsPrevueRestantes())
                        || !empty($ficheCycleVie->getFinDeViePrevue())
                        || !empty($ficheCycleVie->getUtilisationsMoyennesStandsFabriques())
                        || !empty($ficheCycleVie->getExigencesExposantsFinDeVie());
                }
            }
            
            $exposantData = [
                'id' => $donation->getId(),
                'standId' => $stand?->getId() ?? null,
                'nom' => $stand?->getNom() ?? 'Non assigné',
                'hall' => $hall?->getNom() ?? ($stand?->getHallstand()?->getNom() ?? 'Non assigné'),
                'stand' => $stand?->getNumero() ?? 'N/A',
                'hallId' => $hall?->getId() ?? ($stand?->getHallstand()?->getId() ?? null),
                'sensibilisation' => $donation->isSensibilisation(),
                'cycleVie' => $cycleVieRempli,
                'contactBuilder' => $donation->getContactBuilder(),
                'csrFormDownloaded' => $donation->getCsrFormDownloaded(),
                'reemploi' => $donation->isReemploi(),
                'comments' => $donation->getComments()
            ];
            
            // Ajouter les données de FicheReemploi si disponibles
            $ficheReemplois = $donation->getFicheReemplois();
            if (!$ficheReemplois->isEmpty()) {
                $ficheReemploi = $ficheReemplois->first();
                $exposantData['ficheReemploi'] = [
                    'typeBois' => $ficheReemploi->getTypeBois(),
                    'formatBois' => $ficheReemploi->getFormatBois(),
                    'volumeBois' => $ficheReemploi->getVolumeBois(),
                    'poidsBois' => $ficheReemploi->getPoidsBois(),
                    'nombrePanneauxBois' => $ficheReemploi->getNombrePanneauxBois(),
                    'nombrePaletteBois' => $ficheReemploi->getNombrePaletteBois(),
                    'ficheTechniqueBois' => $ficheReemploi->getFicheTechniqueBois(),
                    'typeMateriaux' => $ficheReemploi->getTypeMateriaux(),
                    'formatMateriaux' => $ficheReemploi->getFormatMateriaux(),
                    'volumeMateriaux' => $ficheReemploi->getVolumeMateriaux(),
                    'poidsMateriaux' => $ficheReemploi->getPoidsMateriaux(),
                    'nombrePanneauxMateriaux' => $ficheReemploi->getNombrePanneauxMateriaux(),
                    'nombrePaletteMateriaux' => $ficheReemploi->getNombrePaletteMateriaux(),
                    'ficheTechniqueMateriaux' => $ficheReemploi->getFicheTechniqueMateriaux(),
                    'confirmation' => $ficheReemploi->isConfirmation(),
                    'reception' => $ficheReemploi->isReception()
                ];
            }
            
            $exposants[] = $exposantData;
        }
        
        return ['exposants' => $exposants];
    }
    
    private function getTotalExposantsCount(DonationRepository $donationRepository, $evenement, $selectedHall, $searchTerm)
    {
        // Construire la requête pour compter le total via stand
        $qb = $donationRepository->createQueryBuilder('donation')
            ->select('COUNT(donation.id)')
            ->leftJoin('donation.stand', 'stand')
            ->where('stand.evenement = :evenement')
            ->setParameter('evenement', $evenement);
        
        // Filtrer par hall si spécifié (via stand.hallstand)
        if ($selectedHall) {
            $qb->andWhere('stand.hallstand = :hall')
               ->setParameter('hall', $selectedHall);
        }
        
        // Filtrer par terme de recherche (insensible à la casse) via InfosStand
        if (!empty($searchTerm)) {
            $qb->leftJoin('donation.stand', 'stand')
               ->andWhere('(LOWER(stand.nom) LIKE LOWER(:search) OR LOWER(stand.numero) LIKE LOWER(:search))')
               ->setParameter('search', '%' . $searchTerm . '%');
        }
        
        return $qb->getQuery()->getSingleScalarResult();
    }
    
    /**
     * Sauvegarde le formulaire drawer (création/édition d'exposant + fiche réemploi)
     */
    #[Route('/save-formulaire-drawer', name: 'app_save_formulaire_drawer', methods: ['POST'])]
    public function saveFormulaireDrawer(
        Request $request,
        EntityManagerInterface $em,
        DonationRepository $donationRepository,
        EvenementRepository $evenementRepository,
        HallRepository $hallRepository
    ): Response {
        try {
            $data = $request->request->all();
            
            // Récupérer l'événement
            $evenementId = $data['idevenement'] ?? null;
            $evenement = $evenementId ? $evenementRepository->find($evenementId) : null;
            
            if (!$evenement) {
                $this->addFlash('error', 'Événement introuvable');
                return $this->redirectToRoute('app_dashboard');
            }
            
            // Créer ou mettre à jour Donation
            $donationId = $data['donationId'] ?? null;
            $donation = $donationId ? $donationRepository->find($donationId) : new Donation();
            $isEdit = $donationId !== null;
            
            

        // Trouver ou créer un InfosStand pour ce stand/événement
        $companyName = $data['companyName'] ?? '';
        $aisleBoothNumber = $data['aisleBoothNumber'] ?? '';
        $hallId = $data['hall'] ?? null;
        
        $stand = null;
        if ($companyName && $evenement) {
            // Chercher un stand existant par nom et événement
            $stand = $em->getRepository(InfosStand::class)
                ->createQueryBuilder('s')
                ->where('s.nom = :nom')
                ->andWhere('s.evenement = :evenement')
                ->setParameter('nom', $companyName)
                ->setParameter('evenement', $evenement)
                ->getQuery()
                ->getOneOrNullResult();
            
            // Si pas trouvé, créer un nouveau InfosStand
            if (!$stand) {
                $stand = new InfosStand();
                $stand->setNom($companyName);
                $stand->setNumero($aisleBoothNumber);
                $stand->setEvenement($evenement);
                
                // Définir le hall si fourni
                if ($hallId) {
                    $hall = $hallRepository->find($hallId);
                    if ($hall) {
                        $stand->setHallstand($hall);
                    }
                }
                
                $em->persist($stand);
            } else {
                // Mettre à jour le numéro si différent
                if ($aisleBoothNumber && $stand->getNumero() !== $aisleBoothNumber) {
                    $stand->setNumero($aisleBoothNumber);
                }
                // Mettre à jour le hall si différent
                if ($hallId) {
                    $hall = $hallRepository->find($hallId);
                    if ($hall && $stand->getHallstand() !== $hall) {
                        $stand->setHallstand($hall);
                    }
                }
            }
        }
        
        // Définir le stand sur la donation (l'événement et le hall sont dans le stand)
        if ($stand) {
            $donation->setStand($stand);
        }
        
        $donation->setContactBuilder($data['contactBuilder'] ?? '');
        $donation->setCsrFormDownloaded(($data['csrFormDownloaded'] ?? 'no') === 'yes');
        $donation->setSensibilisation(($data['sensiblisation'] ?? 'no') === 'yes');
        $donation->setReemploi(($data['reemploi'] ?? 'no') === 'yes');
        $donation->setComments($data['comments'] ?? '');
        $donation->setDateupload(new \DateTime());
        
        
        
        $em->persist($donation);
        
        // Si réemploi = oui ET données matériaux, créer ou mettre à jour FicheReemploi
        if ($donation->isReemploi() && isset($data['materiaux']) && is_array($data['materiaux'])) {
            // Si édition, récupérer la FicheReemploi existante
            $ficheReemploi = null;
            if ($isEdit) {
                $existingFiches = $donation->getFicheReemplois();
                $ficheReemploi = $existingFiches->isEmpty() ? new FicheReemploi() : $existingFiches->first();
            } else {
                $ficheReemploi = new FicheReemploi();
            }
            
            $ficheReemploi->setDonation($donation);
            
            // Traiter les données Bois
            if (isset($data['materiaux']['bois']) && is_array($data['materiaux']['bois'])) {
                $typeBois = [];
                $formatBois = [];
                $volumeBois = [];
                $poidsBois = [];
                $nombrePanneauxBois = [];
                $nombrePaletteBois = [];
                $ficheTechniqueBois = [];
                
                foreach ($data['materiaux']['bois'] as $type => $values) {
                    if (isset($values['selected']) && $values['selected'] == '1') {
                        $typeBois[] = $values['type'] ?? $type;
                        $formatBois[] = $values['format'] ?? '';
                        $volumeBois[] = $values['volume'] ?? '';
                        $poidsBois[] = $values['poids'] ?? 0;
                        $nombrePanneauxBois[] = $values['nombrePanneaux'] ?? 0;
                        $nombrePaletteBois[] = $values['nombrePalette'] ?? 0;
                        $ficheTechniqueBois[] = isset($values['ficheTechnique']) ? 1 : 0;
                    }
                }
                
                $ficheReemploi->setTypeBois($typeBois);
                $ficheReemploi->setFormatBois($formatBois);
                $ficheReemploi->setVolumeBois($volumeBois);
                $ficheReemploi->setPoidsBois($poidsBois);
                $ficheReemploi->setNombrePanneauxBois($nombrePanneauxBois);
                $ficheReemploi->setNombrePaletteBois($nombrePaletteBois);
                $ficheReemploi->setFicheTechniqueBois($ficheTechniqueBois);
            }
            
            // Traiter les données Matériaux
            if (isset($data['materiaux']['materiaux']) && is_array($data['materiaux']['materiaux'])) {
                $typeMateriaux = [];
                $formatMateriaux = [];
                $volumeMateriaux = [];
                $poidsMateriaux = [];
                $nombrePanneauxMateriaux = [];
                $nombrePaletteMateriaux = [];
                $ficheTechniqueMateriaux = [];
                
                foreach ($data['materiaux']['materiaux'] as $type => $values) {
                    if (isset($values['selected']) && $values['selected'] == '1') {
                        $typeMateriaux[] = $values['type'] ?? $type;
                        $formatMateriaux[] = $values['format'] ?? '';
                        $volumeMateriaux[] = $values['volume'] ?? '';
                        $poidsMateriaux[] = $values['poids'] ?? 0;
                        $nombrePanneauxMateriaux[] = $values['nombrePanneaux'] ?? 0;
                        $nombrePaletteMateriaux[] = $values['nombrePalette'] ?? 0;
                        $ficheTechniqueMateriaux[] = isset($values['ficheTechnique']) ? 1 : 0;
                    }
                }
                
                $ficheReemploi->setTypeMateriaux($typeMateriaux);
                $ficheReemploi->setFormatMateriaux($formatMateriaux);
                $ficheReemploi->setVolumeMateriaux($volumeMateriaux);
                $ficheReemploi->setPoidsMateriaux($poidsMateriaux);
                $ficheReemploi->setNombrePanneauxMateriaux($nombrePanneauxMateriaux);
                $ficheReemploi->setNombrePaletteMateriaux($nombrePaletteMateriaux);
                $ficheReemploi->setFicheTechniqueMateriaux($ficheTechniqueMateriaux);
            }
            
            // Statut
            $ficheReemploi->setConfirmation(isset($data['confirmation']) && $data['confirmation'] == '1');
            $ficheReemploi->setReception(isset($data['reception']) && $data['reception'] == '1');
            
            $em->persist($ficheReemploi);
        }
        
        $em->flush();
        
        return $this->redirectToRoute('app_selection_exposant', ['id' => $evenement->getId()]);
        
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
            return $this->redirectToRoute('app_selection_exposant', ['id' => $evenementId ?? 1]);
        }
    }
}
