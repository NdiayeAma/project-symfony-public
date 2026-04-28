<?php

namespace App\Controller;

use App\Entity\FicheCycleVieStand;
use App\Entity\InfosStand;
use App\Entity\Donation;
use App\Repository\FicheCycleVieStandRepository;
use App\Repository\InfosStandRepository;
use App\Repository\DonationRepository;
use App\Repository\EvenementRepository;
use App\Repository\HallRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FicheCycleVieStandController extends AbstractController
{
    #[Route('/save-fiche-cycle-vie', name: 'app_save_fiche_cycle_vie', methods: ['POST'])]
    public function saveFicheCycleVie(
        Request $request,
        EntityManagerInterface $em,
        InfosStandRepository $infosStandRepository,
        FicheCycleVieStandRepository $ficheCycleVieStandRepository,
        DonationRepository $donationRepository,
        EvenementRepository $evenementRepository,
        HallRepository $hallRepository
    ): Response {
        try {
            $data = $request->request->all();
            
            // Récupérer l'ID du stand
            $standId = $data['standId'] ?? null;
            $stand = null;
            
            // Si on a un standId, chercher le stand
            if ($standId) {
                $stand = $infosStandRepository->find($standId);
            }
            
            // Si pas de stand trouvé, essayer de le récupérer depuis la donation
            if (!$stand && isset($data['donationId'])) {
                $donation = $donationRepository->find($data['donationId']);
                if ($donation && $donation->getStand()) {
                    $stand = $donation->getStand();
                }
            }
            
            // Si toujours pas de stand, essayer de le créer ou le trouver par nom/événement
            if (!$stand && isset($data['companyName']) && isset($data['evenementId'])) {
                $evenement = $evenementRepository->find($data['evenementId']);
                if ($evenement) {
                    // Chercher un stand existant par nom et événement
                    $stand = $em->getRepository(InfosStand::class)
                        ->createQueryBuilder('s')
                        ->where('s.nom = :nom')
                        ->andWhere('s.evenement = :evenement')
                        ->setParameter('nom', $data['companyName'])
                        ->setParameter('evenement', $evenement)
                        ->getQuery()
                        ->getOneOrNullResult();
                    
                    // Si pas trouvé, créer un nouveau stand
                    if (!$stand) {
                        $stand = new InfosStand();
                        $stand->setNom($data['companyName']);
                        $stand->setNumero($data['standNumber'] ?? '');
                        $stand->setEvenement($evenement);
                        
                        // Définir le hall si fourni
                        if (isset($data['hallId'])) {
                            $hall = $hallRepository->find($data['hallId']);
                            if ($hall) {
                                $stand->setHallstand($hall);
                            }
                        }
                        
                        $em->persist($stand);
                        $em->flush();
                    }
                }
            }
            
            if (!$stand) {
                return $this->json(['success' => false, 'message' => 'Impossible de trouver ou créer le stand. Veuillez d\'abord enregistrer les informations de base de l\'exposant.'], 400);
            }
            
            // Vérifier si une fiche existe déjà pour ce stand
            $fiche = $ficheCycleVieStandRepository->findOneBy(['stand' => $stand]);
            
            if (!$fiche) {
                $fiche = new FicheCycleVieStand();
                $fiche->setStand($stand);
            }
            
            // Remplir les champs
            $fiche->setContactBuilderEntreprise($data['contactBuilderEntreprise'] ?? null);
            $fiche->setAnneePremiereUtilisation(!empty($data['anneePremiereUtilisation']) ? (int)$data['anneePremiereUtilisation'] : null);
            $fiche->setNombreMontages(!empty($data['nombreMontages']) ? (int)$data['nombreMontages'] : null);
            $fiche->setUtilisationsPrevueRestantes(!empty($data['utilisationsPrevueRestantes']) ? (int)$data['utilisationsPrevueRestantes'] : null);
            $fiche->setFinDeViePrevue($data['finDeViePrevue'] ?? null);
            $fiche->setUtilisationsMoyennesStandsFabriques(!empty($data['utilisationsMoyennesStandsFabriques']) ? (int)$data['utilisationsMoyennesStandsFabriques'] : null);
            $fiche->setExigencesExposantsFinDeVie($data['exigencesExposantsFinDeVie'] ?? null);
            
            $em->persist($fiche);
            $em->flush();
            
            return $this->json([
                'success' => true,
                'message' => 'Fiche cycle de vie enregistrée avec succès'
            ]);
            
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()
            ], 500);
        }
    }
    
    #[Route('/get-fiche-cycle-vie/{standId}', name: 'app_get_fiche_cycle_vie', methods: ['GET'])]
    public function getFicheCycleVie(
        int $standId,
        FicheCycleVieStandRepository $ficheCycleVieStandRepository,
        InfosStandRepository $infosStandRepository
    ): Response {
        $stand = $infosStandRepository->find($standId);
        if (!$stand) {
            return $this->json(['success' => false, 'message' => 'Stand introuvable'], 404);
        }
        
        $fiche = $ficheCycleVieStandRepository->findOneBy(['stand' => $stand]);
        
        if (!$fiche) {
            return $this->json(['success' => false, 'data' => null]);
        }
        
        return $this->json([
            'success' => true,
            'data' => [
                'contactBuilderEntreprise' => $fiche->getContactBuilderEntreprise(),
                'anneePremiereUtilisation' => $fiche->getAnneePremiereUtilisation(),
                'nombreMontages' => $fiche->getNombreMontages(),
                'utilisationsPrevueRestantes' => $fiche->getUtilisationsPrevueRestantes(),
                'finDeViePrevue' => $fiche->getFinDeViePrevue(),
                'utilisationsMoyennesStandsFabriques' => $fiche->getUtilisationsMoyennesStandsFabriques(),
                'exigencesExposantsFinDeVie' => $fiche->getExigencesExposantsFinDeVie(),
            ]
        ]);
    }
    
    #[Route('/get-stand-id-from-donation/{donationId}', name: 'app_get_stand_id_from_donation', methods: ['GET'])]
    public function getStandIdFromDonation(
        int $donationId,
        DonationRepository $donationRepository
    ): Response {
        $donation = $donationRepository->find($donationId);
        if (!$donation) {
            return $this->json(['success' => false, 'message' => 'Donation introuvable'], 404);
        }
        
        $stand = $donation->getStand();
        if (!$stand) {
            return $this->json(['success' => false, 'message' => 'Stand introuvable'], 404);
        }
        
        return $this->json([
            'success' => true,
            'standId' => $stand->getId()
        ]);
    }
}

