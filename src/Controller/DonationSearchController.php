<?php
namespace App\Controller;

use App\Controller\ClientController;
use App\Controller\SuiviController;
use App\Entity\Client;
use App\Entity\Donation;
use App\Entity\Commentaire;
use App\Entity\Evenement;
use App\Entity\Hall;
use App\Entity\Photosarchives;
use App\Entity\Site;
use App\Entity\Suivi;
use App\Entity\Inventaire;
use App\Entity\User;
use App\Repository\ClientRepository;
use App\Repository\EvenementRepository;
use App\Repository\DonationRepository;

use App\Repository\HallRepository;
use App\Repository\PhotosarchivesRepository;
use App\Repository\SiteRepository;
use App\Repository\SuiviRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Dompdf\Dompdf;
use Dompdf\Options;

class DonationSearchController extends AbstractController
{
    /**
     * Route principale pour charger la page avec les clients
     */
    #[Route('/donation/search', name: 'donation_search_synthesis')]
    public function donationSearchSynthesis(ClientRepository $clientRepository): Response
    {
        // Charger uniquement les clients
        $clients = $clientRepository->findAll();

        // Rendre la vue avec uniquement la liste des clients
        return $this->render('donation_search/donation_search_synthesis.html.twig', [
            'clients' => $clients,
        ]);
    }

#[Route('/exportdonations', name: 'export_donations')]
public function exportDonations(
    ClientRepository $clientRepository,
    EvenementRepository $eventRepository,
    SiteRepository $siteRepository,
    HallRepository $hallRepository,
    DonationRepository $donationRepository,
    Request $request
): Response {
    // Récupérer les paramètres depuis la requête
    $clientId = $request->request->get('client');
    $evenementid = $request->request->get('evenement');
    $siteId = $request->request->get('site');
    $typeContenant = $request->request->get('contenant');
    $startDate = $request->request->get('start_date');
    $reemploi = $request->request->get('reemploi');

    $evenement = $eventRepository->findOneBy(['id' => $evenementid]);
    
    $woodType = $request->request->get('woodType');
    if($woodType != null){
        $donations = $donationRepository->findByEvenementAndWoodType($evenement, $woodType);
    }
    else{
           $donations =$evenement->getDonations();
    }

    // Filtrer les donations par date si une date est choisie
    if ($startDate) {
        $startDate = new \DateTime($startDate);
        $donations = array_filter($donations->toArray(), function ($donation) use ($startDate) {
            return $donation->getDateupload() && $donation->getDateupload()->format('Y-m-d') === $startDate->format('Y-m-d');
        });
    }
    
    
    // Filtrer les donations par réemploi (reusable materials) si une option est sélectionnée
   if ($reemploi === 'oui') {
    // Check if donations is not an array, convert it to an array if it's not
    if (!is_array($donations)) {
        $donations = $donations->toArray();
    }

    // Apply the filtering logic
    $donations = array_filter($donations, function ($donation) {
        return $donation->getDonateWood() || $donation->getDonateMaterials();
    });
}

    // Regrouper les donations par hall
    $donationsByHall = [];
    foreach ($donations as $donation) {
        // Utiliser Hallentity (relation) au lieu de hall (string deprecated)
        $hall = $donation->getHallentity();

        if ($hall) { // S'assurer que l'entité Hall existe
            $hallName = $hall->getNom(); // Récupérer le nom du hall

            if (!isset($donationsByHall[$hallName])) {
                $donationsByHall[$hallName] = [];
            }

            $donationsByHall[$hallName][] = $donation;
        }
    }
    
    ksort($donationsByHall);

    // Récupérer les entités correspondantes
    $client = $clientRepository->findOneBy(['id' => $clientId]);
    $site = $siteRepository->findOneBy(['id' => $siteId]);
    $nomsite = $site ? $site->getNom() : '';

    // Passer les variables à la vue
    return $this->render('donation_search/export_donations.html.twig', [
        'client' => $client,
        'evenement' => $evenement,
        'site' => $site,
        'reemploi' => $reemploi,
        'type_contenant' => $typeContenant,
        'start_date' => $startDate,
        'donationsByHall' => $donationsByHall,
    ]);
}


#[Route('/generate-pdf2', name: 'app_generate_pdf2', methods: ['POST'])]
public function generatePdf(
    Request $request,
    ClientRepository $clientRepository,
    EvenementRepository $eventRepository,
    HallRepository $hallRepository,
    DonationRepository $donationRepository,
    SiteRepository $siteRepository
): Response {
    // Récupérer les paramètres depuis la requête
    $clientId = $request->request->get('client');
    $evenementid = $request->request->get('evenementid');
    $siteId = $request->request->get('site');
    $typeContenant = $request->request->get('contenant');
    $startDate = $request->request->get('startDate');
    $reemploi = $request->request->get('reemploi');

    
    $imagePath = $this->getParameter('kernel.project_dir') . '/assets/images/MDA.png';
   // $imagePath2 = $this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png';
    $base64Image = $this->base64EncodeImage($imagePath);
   // $base64Image2 = $this->base64EncodeImage($imagePath2);
    // Récupérer les colonnes sélectionnées
    $selectedColumns = $request->request->get('selectedColumns');
    $selectedColumnsArray = explode(',', $selectedColumns); // Convertir en tableau

    $evenement = $eventRepository->findOneBy(['id' => $evenementid]);
    $woodType = $request->request->get('woodType');
    if($woodType != null){
        $donations = $donationRepository->findByEvenementAndWoodType($evenement, $woodType);
    }
    else{
           $donations =$evenement->getDonations();
    }

    // Initialiser les variables pour compter les donations
    $totalDonationsByHall = [];
    $donationsByHallOnDate = [];
    $donationsByHall = [];
    $totalGeneralDonations = 0; // Pour stocker le total de toutes les donations
    $totalDonationsOnDate = 0; // Pour stocker le total des donations pour la date choisie

if ($reemploi === 'oui') {
    // Ensure $donations is an array or convert to array
    if (!is_array($donations)) {
        $donations = $donations->toArray();
    }

    // Apply the filter to include only donations that donate wood or materials
    $donations = array_filter($donations, function ($donation) {
        return $donation->getDonateWood() || $donation->getDonateMaterials();
    });
}

    // Si une date est choisie, la convertir en DateTime
    if ($startDate) {
        $startDate = new \DateTime($startDate);

        // Filtrer et regrouper les donations par hall pour la date spécifique
        foreach ($donations as $donation) {
            if ($donation->getDateupload() && $donation->getDateupload()->format('Y-m-d') === $startDate->format('Y-m-d')) {
                // Utiliser Hallentity (relation) au lieu de hall (string deprecated)
                $hall = $donation->getHallentity();

                if ($hall) {
                    $hallName = $hall->getNom();

                    // Initialiser les tableaux si le hall n'a pas encore de donations
                    if (!isset($totalDonationsByHall[$hallName])) {
                        $totalDonationsByHall[$hallName] = 0;
                        $donationsByHallOnDate[$hallName] = 0;
                        $donationsByHall[$hallName] = [];
                    }

                    // Ajouter la donation au tableau
                    $totalDonationsByHall[$hallName]++;
                    $donationsByHall[$hallName][] = $donation;
                    $donationsByHallOnDate[$hallName]++;
                    $totalDonationsOnDate++; // Incrémenter le total des donations pour la date choisie
                }
            }
        }
    } else {
        // Si aucune date n'est choisie, regrouper toutes les donations par hall
        foreach ($donations as $donation) {
            // Utiliser Hallentity (relation) au lieu de hall (string deprecated)
            $hall = $donation->getHallentity();

            if ($hall) {
                $hallName = $hall->getNom();

                if (!isset($totalDonationsByHall[$hallName])) {
                    $totalDonationsByHall[$hallName] = 0;
                    $donationsByHall[$hallName] = [];
                }

                $totalDonationsByHall[$hallName]++;
                $donationsByHall[$hallName][] = $donation;
                $totalGeneralDonations++; // Incrémenter le total général
            }
        }
    }
    
        ksort($donationsByHall);
         uksort($totalDonationsByHall, function($a, $b) {
        return strcasecmp($a, $b); // Comparaison insensible à la casse
    });


    // Récupérer les entités correspondantes
    $client = $clientRepository->findOneBy(['id' => $clientId]);
    $site = $siteRepository->findOneBy(['id' => $siteId]);
    $nomsite = $site ? $site->getNom() : '';
    
    // Passer les variables à la vue, y compris les colonnes sélectionnées
    $html = $this->renderView('donation_search/export_donations2.html.twig', [
        'client' => $client,
        'evenement' => $evenement,
        'site' => $site,
        'base64Image' => $base64Image,
      //  'base64Image2' => $base64Image2,
        'type_contenant' => $typeContenant,
        'datedujour' => $startDate,
        'donationsByHall' => $donationsByHall, // Ajouter les donations filtrées par hall
        'totalDonationsByHall' => $totalDonationsByHall, // Nombre total de donations par hall
        'donationsByHallOnDate' => $donationsByHallOnDate, // Donations filtrées par date
        'totalGeneralDonations' => $totalGeneralDonations, // Total général des donations
        'totalDonationsOnDate' => $totalDonationsOnDate, // Total des donations pour la date choisie
        'selectedColumns' => $selectedColumnsArray,
    ]);

    // Configurer DOMPDF
    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    // Initialiser DOMPDF avec les options
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Créer la réponse PDF
    $response = new Response($dompdf->output(), Response::HTTP_OK, [
        'Content-Type' => 'application/pdf',
    ]);

    // Définir le nom du fichier pour le téléchargement
    $response->headers->set('Content-Disposition', 'attachment;filename="donations_export.pdf"');

    return $response;
}
 private function base64EncodeImage($imagePath)
    {
        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        return 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
    }

  #[Route('/donations/graph', name: 'app_donations_graph')]
    public function donationsGraph(
        EvenementRepository $eventRepository,
        HallRepository $hallRepository,
        DonationRepository $donationRepository,
        Request $request
    ): Response {
        $evenementId = $request->query->get('evenementid');
        $evenement = $eventRepository->findOneBy(['id' => $evenementId]);
        $woodType = $request->request->get('woodType');

        // Récupérer les donations en fonction du type de bois s'il est spécifié
        if ($woodType != null) {
            $donations = $donationRepository->findByEvenementAndWoodType($evenement, $woodType);
        } else {
            $donations = $evenement->getDonations();
        }

        // Objectifs pour chaque hall
        $objectives = [
            //'HALL 1' => 572,
           // 'HALL 2.2' => 138,
           // 'HALL 2.3' => 9,
           // 'HALL 3' => 337,
            'HALL 4' => 0,
            'HALL 5.1' => 0,
            'HALL 5.2' => 0,
            'HALL 5.3' => 0,
            'HALL 6' => 0,
            'HALL 7.1' => 0,
        ];

        // Initialiser les donations et donations acceptées pour chaque hall à 0
        $donationsByHall = array_fill_keys(array_keys($objectives), 0);
        $acceptedDonationsByHall = array_fill_keys(array_keys($objectives), 0); // Nouvelle colonne pour les donations acceptées

        // Compter les donations par hall et les donations acceptées
        foreach ($donations as $donation) {
            // Utiliser Hallentity (relation) au lieu de hall (string deprecated)
            $hall = $donation->getHallentity();

            if ($hall) {
                $hallName = $hall->getNom();

                if (!isset($totalDonationsByHall[$hallName])) {
                    $totalDonationsByHall[$hallName] = 0;
                    $donationsByHall[$hallName] = [];
                    $acceptedDonationsByHall[$hallName] = 0;  // Initialise le compteur de donations acceptées
                }

                // Ajouter la donation au tableau
                $totalDonationsByHall[$hallName]++;
                $donationsByHall[$hallName][] = $donation;

                // Si le don est accepté, incrémenter le compteur des donations acceptées
                if ($donation->getDonateMaterials() == 1 || $donation->getDonateWood() == 1) {  
                    $acceptedDonationsByHall[$hallName]++;
                }
            }
        }

        // Préparer les données pour le graphique
        $labels = array_keys($objectives);
        $donationsData = [];
        $objectivesData = [];
        $acceptedDonationsData = []; // Nouvelle colonne pour les donations acceptées

        // Remplir les tableaux de données pour le graphique
        foreach ($labels as $hall) {
            // Vérifie si le hall existe dans les donations avant de l'ajouter au tableau
            $donationsData[] = isset($totalDonationsByHall[$hall]) ? $totalDonationsByHall[$hall] : 0; // Si le hall n'existe pas, on met 0
            $objectivesData[] = $objectives[$hall]; // Objectif pour ce hall
            $acceptedDonationsData[] = isset($acceptedDonationsByHall[$hall]) ? $acceptedDonationsByHall[$hall] : 0; // Donations acceptées
        }

        // Préparer les données à passer à la vue
        $chartData = [
            'labels' => $labels,
            'donations' => $donationsData,  // Les donations par hall
            'objectives' => $objectivesData, // Les objectifs par hall
            'acceptedDonations' => $acceptedDonationsData  // Les donations acceptées par hall
        ];

        // Rendre la vue avec les données du graphique
        return $this->render('donation_search/donations_graph.html.twig', [
            'chartData' => $chartData,
        ]);
    }






}