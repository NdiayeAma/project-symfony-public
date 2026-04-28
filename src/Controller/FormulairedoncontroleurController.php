<?php

namespace App\Controller;

use App\Entity\Donation;
use App\Entity\InfosStand;
use App\Repository\EvenementRepository;
use App\Repository\DonationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Repository\HallRepository;

use Symfony\Component\Routing\Attribute\Route;
use DateTimeZone;


class FormulairedoncontroleurController extends AbstractController
{
  
       #[Route('/formulairedon', name: 'app_formulaire2')]
    public function index2(): Response
    {

        return $this->render('accueil/accueil2.html.twig', [
        ]);
    }
    
     #[Route('/formulairedon/{id}/{name}', name: 'app_lien_donation')]
    public function formulairededonperso(int $id, string $name, EvenementRepository $evenementRepository, DonationRepository $donationRepository, Request $request): Response
    {
        $halls = $evenementRepository->getHallsForEvent($id);
        $projectDir = $this->getParameter('kernel.project_dir');
        $event = $evenementRepository->findOneBy(['id'=>$id]);
        $eventlogo = $event->getLogo();
        $nomlogo = $eventlogo->getNom();
        $imageUrl = $this->base64EncodeImage($projectDir . '/public/uploads/' . $nomlogo);
        
        // Récupérer les paramètres pré-remplis depuis l'URL
        $prefilledExposant = $request->query->get('exposant', '');
        $prefilledHall = $request->query->get('hall', '');
        $prefilledStand = $request->query->get('stand', '');
        
        // Vérifier si une donation existe déjà pour cet exposant via InfosStand
        $existingDonation = null;
        if (!empty($prefilledExposant)) {
            $existingDonation = $donationRepository->createQueryBuilder('d')
                ->leftJoin('d.stand', 'stand')
                ->where('stand.evenement = :evenement')
                ->andWhere('stand.nom = :nom')
                ->setParameter('evenement', $event)
                ->setParameter('nom', $prefilledExposant)
                ->getQuery()
                ->getOneOrNullResult();
        }
        
        // Pré-remplir tous les champs si une donation existe déjà
        $prefilledData = [
            'exposant' => $prefilledExposant,
            'hall' => $prefilledHall,
            'stand' => $prefilledStand,
            'contactBuilder' => '',
            'sensibilisation' => '',
            'csrFormDownloaded' => '',
            'reemploi' => '',
            'comments' => ''
        ];
        
        if ($existingDonation) {
            $stand = $existingDonation->getStand();
            // Le hall est maintenant accessible via stand->getHallstand()
            $hall = $stand?->getHallstand();
            
            $prefilledData = [
                'exposant' => $stand?->getNom() ?? '',
                'hall' => $hall?->getNom() ?? '',
                'stand' => $stand?->getNumero() ?? '',
                'contactBuilder' => $existingDonation->getContactBuilder(),
                'sensibilisation' => $existingDonation->isSensibilisation() ? 'yes' : 'no',
                'csrFormDownloaded' => $existingDonation->getCsrFormDownloaded() ? 'yes' : 'no',
                'reemploi' => $existingDonation->isReemploi() ? 'yes' : 'no',
                'comments' => $existingDonation->getComments()
            ];
        }
        
        return $this->render('accueil/accueil2.html.twig', [
            'halls' => $halls,
            'imageUrl' => $imageUrl,
            'idevenement' => $id,
            'nomevenement' => $name,
            'prefilledData' => $prefilledData,
            'isEditMode' => $existingDonation !== null,
            'existingDonationId' => $existingDonation ? $existingDonation->getId() : null,
            'guideQrCode' => $event->getGuideQrCode() ?? 'beifF7'
        ]);
    }
    
    private function base64EncodeImage($imagePath)
    {
        if (!file_exists($imagePath)) {
            throw new \RuntimeException("Le fichier image n'existe pas : " . $imagePath);
        }

        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        
        if ($imageData === false) {
            throw new \RuntimeException("Impossible de lire le fichier image : " . $imagePath);
        }

        $mimeType = mime_content_type($imagePath);
        if ($mimeType === false) {
            $mimeType = 'image/' . strtolower($imageType);
        }

        return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
    }
#[Route('/submitformulaire', name: 'app_submit_formulaire')]
    public function submitForm(HallRepository $hallRepository, EvenementRepository $evenementRepository, DonationRepository $donationRepository, Request $request, EntityManagerInterface $entityManager): Response
    {
        $idevenement = $request->request->get('idevenement');
        $evenement = $evenementRepository->findOneBy(['id'=>$idevenement]);
        $idhall = $request->request->get('hall');
        $dateTime = new \DateTime('now', new DateTimeZone('Europe/Paris'));
        $dateTime->setTime(0,0,0);
        
        // Vérifier si on modifie une donation existante
        $existingDonationId = $request->request->get('existingDonationId');
        
        if ($existingDonationId) {
            // Mode modification : récupérer la donation existante
            $donation = $donationRepository->find($existingDonationId);
            if (!$donation) {
                throw $this->createNotFoundException('Donation non trouvée');
            }
            $this->addFlash('success', 'Votre formulaire a été modifié avec succès !');
        } else {
            // Mode création : créer une nouvelle donation
            $donation = new Donation();
            $donation->setConfirmation(0);
            $donation->setReception(0);
            $this->addFlash('success', 'Votre formulaire a été enregistré avec succès !');
        }
        
        // Trouver ou créer un InfosStand pour ce stand/événement
        $companyName = $request->request->get('companyName');
        $aisleBoothNumber = $request->request->get('aisleBoothNumber');
        
        $stand = null;
        if ($companyName && $evenement) {
            // Chercher un stand existant par nom et événement
            $stand = $entityManager->getRepository(InfosStand::class)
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
                if ($idhall) {
                    $hall = $hallRepository->findOneBy(['id' => $idhall]);
                    if ($hall) {
                        $stand->setHallstand($hall);
                    }
                }
                
                $entityManager->persist($stand);
            } else {
                // Mettre à jour le numéro si différent
                if ($aisleBoothNumber && $stand->getNumero() !== $aisleBoothNumber) {
                    $stand->setNumero($aisleBoothNumber);
                }
                // Mettre à jour le hall si différent
                if ($idhall) {
                    $hall = $hallRepository->findOneBy(['id' => $idhall]);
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
        
        $donation->setSensibilisation($request->request->get('sensiblisation') === 'yes');
        $donation->setReemploi($request->request->get('reemploi') === 'yes');
        
        $donation->setContactBuilder($request->request->get('contactBuilder'));
        $donation->setDateupload($dateTime);
        $donation->setCsrFormDownloaded($request->request->get('csrFormDownloaded') === 'yes');
        $donation->setComments($request->request->get('comments'));

        // Enregistrer les données dans la base de données
        $entityManager->persist($donation);
        $entityManager->flush();

        return $this->redirectToRoute('app_lien_donation', [
            'id' => $idevenement,
            'name' => $evenement->getNom()
        ]);
    }
    

        
    #[Route('/remerciements', name: 'app_remerciement_formulaire')]
    public function thankYou(): Response
    {
        return $this->render('accueil/pageremerciement.html.twig');
    }
}
