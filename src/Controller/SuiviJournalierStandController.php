<?php

namespace App\Controller;

use App\Entity\InfosStand;
use App\Entity\Suivijournalierstand;
use App\Form\SuiviJournalierType;
use App\Repository\ClientRepository;
use App\Repository\EvenementRepository;
use App\Repository\HallRepository;
use App\Repository\InfosStandRepository;
use App\Repository\SiteRepository;
use App\Repository\SuivijournalierstandRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SuiviJournalierStandController extends AbstractController
{
    #[Route('/suivi/journalier/stand', name: 'app_suivi_journalier_stand')]
    public function newsuivi(
        ClientRepository $clientRepository,
        Request $request,
        EntityManagerInterface $entityManager,
        EvenementRepository $evenementRepository,
        SiteRepository $siteRepository,
        HallRepository $hallRepository,
        InfosStandRepository $standRepository
    ): Response {
        // Récupération des clients
        $clients = $clientRepository->findAll();
        
        // Récupération des paramètres de l'URL
        $evenementId = $request->query->get('evenement');
        $hallId = $request->query->get('hall');
        $standId = $request->query->get('stand');
        $date = $request->query->get('date');
        $clientId = $request->query->get('client');

        // Récupération des entités correspondantes
        $evenement = $evenementId ? $evenementRepository->find($evenementId) : null;
        $hall = $hallId ? $hallRepository->find($hallId) : null;
        $stand = $standId ? $standRepository->find($standId) : null;
        $client = $clientId ? $clientRepository->find($clientId) : null;
        $site = $evenement && !$evenement->getSites()->isEmpty() ? $evenement->getSites()->first() : null;

        // Création du formulaire
        $suivi = new Suivijournalierstand();
        if ($evenement) {
            $suivi->setEvenement($evenement);
        }
        if ($hall) {
            $suivi->setHall($hall);
        }
        if ($stand) {
            $suivi->setStand($stand);
        }
        if ($site) {
            $suivi->setSite($site);
        }
        if ($date) {
            $suivi->setDate(new \DateTime($date));
        }

        $form = $this->createForm(SuiviJournalierType::class, $suivi);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($suivi);
            $entityManager->flush();

            $this->addFlash('success', 'Suivi journalier enregistré avec succès!');
            return $this->redirectToRoute('app_suivi_journalier');
        }

        return $this->render('Suivi_journalier_stand/newsuivi.html.twig', [
            'form' => $form->createView(),
            'clients' => $clients,
            'selectedClient' => $client,
            'selectedEvenement' => $evenement,
            'selectedHall' => $hall,
            'selectedStand' => $stand,
            'selectedDate' => $date,
            'selectedSite' => $site
        ]);
    }

    #[Route('/suivijournalier/graphe', name: 'app_graphe_journalier_stand')]
    public function graphesuivi(SiteRepository $siteRepository,HallRepository $hallRepository,InfosStandRepository $infosStandRepository): Response
    {
     $sites = $siteRepository->findAll();
     $halls = $hallRepository->findAll();
     $stands=$infosStandRepository->findAll();

        return $this->render('Suivi_journalier_stand/graph.html.twig',[
            'sites'=>$sites,
            'halls'=>$halls,
            'stands'=>$stands
        ]);
    }


    #[Route('/api/suivi/tous-par-jour', name: 'api_suivi_tous_par_jour')]
    public function suivisParJour(Request $request, SuivijournalierstandRepository $repo): JsonResponse
    {
        $startDate = $request->query->get('startDate');
        $endDate = $request->query->get('endDate');
        $site = $request->query->get('site');
        $hall = $request->query->get('hall');
        $stand = $request->query->get('stand');

        $qb = $repo->createQueryBuilder('s')
            ->select('s.date as date')
            ->addSelect('SUM(COALESCE(s.sacsDistribues, 0)) as sacs')
            ->addSelect('SUM(COALESCE(s.plansDistribues, 0)) as plans')
            ->addSelect('SUM(COALESCE(s.bidonDonne, 0)) as bidons')
            ->addSelect('SUM(COALESCE(s.bacDonne, 0)) as bacs')
            ->groupBy('s.date')
            ->orderBy('s.date', 'ASC');

        // Ajout des conditions de filtre
        if ($startDate) {
            $qb->andWhere('s.date >= :startDate')->setParameter('startDate', $startDate);
        }

        if ($endDate) {
            $qb->andWhere('s.date <= :endDate')->setParameter('endDate', $endDate);
        }

        if ($site) {
            $qb->andWhere('s.site = :site')->setParameter('site', $site);
        }

        if ($hall) {
            $qb->andWhere('s.hall = :hall')->setParameter('hall', $hall);
        }

        if ($stand) {
            $qb->andWhere('s.stand = :stand')->setParameter('stand', $stand);
        }

        // Exécution de la requête
        $results = $qb->getQuery()->getResult();

        $labels = [];
        $sacs = [];
        $plans = [];
        $bidons = [];
        $bacs = [];

        // Traitement des résultats
        foreach ($results as $row) {
            $labels[] = $row['date']->format('Y-m-d');
            $sacs[] = (int) $row['sacs'];
            $plans[] = (int) $row['plans'];
            $bidons[] = (int) $row['bidons'];
            $bacs[] = (int) $row['bacs'];
        }

        // Retour des données au format JSON pour le graphique
        return $this->json([
            'labels' => $labels,
            'sacs' => $sacs,
            'plans' => $plans,
            'bidons' => $bidons,
            'bacs' => $bacs,
        ]);
    }
    #[Route('/suivijournalier/synthese', name: 'app_synthese_suivi_journalier')]
    public function synthesesuivijournalier(Request $request, SuivijournalierstandRepository $repo, EvenementRepository $evenementRepo): Response
    {
        $evenementId = $request->request->get('evenement');
        $date = $request->request->get('date');
        // S'assurer que la date est un objet DateTime
        if ($date && is_string($date)) {
            $dateObj = \DateTime::createFromFormat('Y-m-d', $date);
        } else {
            $dateObj = $date;
        }

        $suivis = $repo->findByEventAndDate($evenementId, $date);

        // Suivis cumulés jusqu'à la date sélectionnée (pour le total global)
        $suivisCumul = $repo->findCumulByEventAndDate($evenementId, $dateObj);
        $totalCumul = [
            'sacs' => 0,
            'plans' => 0,
            'bidons' => 0,
            'bacs' => 0,
            'bidonsRecuperes' => 0,
            'bacsRecuperes' => 0,
        ];
        foreach ($suivisCumul as $s) {
            $totalCumul['sacs'] += $s->getSacsDistribues() ?? 0;
            $totalCumul['plans'] += $s->getPlansDistribues() ?? 0;
            $totalCumul['bidons'] += $s->getBidonDonne() ?? 0;
            $totalCumul['bacs'] += $s->getBacDonne() ?? 0;
            $totalCumul['bidonsRecuperes'] += $s->getBidonsrecuperes() ?? 0;
            $totalCumul['bacsRecuperes'] += $s->getBacsrecuperes() ?? 0;
        }
        
        $grouped = [];

        foreach ($suivis as $suivi) {
            $dateSuivi = $suivi->getDate()->format('Y-m-d');
            $hall = $suivi->getHall()?->getNom() ?? 'Sans hall';
            $stand = $suivi->getStand()?->getNom() ?? 'Sans stand';

            $grouped[$dateSuivi][$hall][$stand][] = $suivi;
        }
        
        // Tri des dates et tri naturel des halls
        ksort($grouped);
        foreach ($grouped as &$halls) {
            uksort($halls, 'strnatcmp'); // tri naturel sur les halls
            foreach ($halls as &$stands) {
                ksort($stands);
            }
        }
        unset($halls, $stands);

        $evenements = $evenementRepo->findAll();

        return $this->render('Suivi_journalier_stand/synthese.html.twig', [
            'grouped' => $grouped,
            'totalCumul' => $totalCumul,
            'evenements' => $evenements,
        ]);
    }
    #[Route('/synthese/suivi/export', name: 'app_synthese_suivi_journalier_export')]
    public function export(Request $request,SuivijournalierstandRepository $repo, EvenementRepository $evenementRepo): Response
    {
        $evenementId = $request->query->get('evenement');
        $evenement = $evenementRepo->find($evenementId);

        $date = $request->query->get('date');
        // S'assurer que la date est un objet DateTime
        if ($date && is_string($date)) {
            $dateObj = \DateTime::createFromFormat('Y-m-d', $date);
        } else {
            $dateObj = $date;
        }

        $suivis = $repo->findByEventAndDate($evenementId, $date);

        // Suivis cumulés jusqu'à la date sélectionnée (pour le total global)
        $suivisCumul = $repo->findCumulByEventAndDate($evenementId, $dateObj);
        $totalCumul = [
            'sacs' => 0,
            'plans' => 0,
            'bidons' => 0,
            'bacs' => 0,
            'bidonsRecuperes' => 0,
            'bacsRecuperes' => 0,
        ];
        foreach ($suivisCumul as $s) {
            $totalCumul['sacs'] += $s->getSacsDistribues() ?? 0;
            $totalCumul['plans'] += $s->getPlansDistribues() ?? 0;
            $totalCumul['bidons'] += $s->getBidonDonne() ?? 0;
            $totalCumul['bacs'] += $s->getBacDonne() ?? 0;
            $totalCumul['bidonsRecuperes'] += $s->getBidonsrecuperes() ?? 0;
            $totalCumul['bacsRecuperes'] += $s->getBacsrecuperes() ?? 0;
        }
        
        $grouped = [];
        $base64Image2 = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png');

        foreach ($suivis as $suivi) {
            $dateSuivi = $suivi->getDate()->format('Y-m-d');
            $hall = $suivi->getHall()?->getNom() ?? 'Sans hall';
            $stand = $suivi->getStand()?->getNom() ?? 'Sans stand';

            $grouped[$dateSuivi][$hall][$stand][] = $suivi;
        }
        
        // Tri des dates et tri naturel des halls
        ksort($grouped);
        foreach ($grouped as &$halls) {
            uksort($halls, 'strnatcmp'); // tri naturel sur les halls
            foreach ($halls as &$stands) {
                ksort($stands);
            }
        }
        unset($halls, $stands);
        $html = $this->renderView('Suivi_journalier_stand/rendusynthesepdf.html.twig', [
            'grouped' => $grouped,
            'evenementselectionne'=>$evenement,
            'totalCumul' => $totalCumul,
            'base64Image2' => $base64Image2
        ]);

        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        return new Response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="synthese.pdf"',
        ]);


    }


    #[Route('/suivijournalier/recherchesynthese', name: 'app_recherche_synthese_suivi_journalier')]
    public function recherchesynthee(ClientRepository $clientRepository): Response
    {
        $clients = $clientRepository->findAll();


        return $this->render('Suivi_journalier_stand/recherchesynthese.html.twig', [
            'clients' => $clients,
        ]);
    }

    #[Route('/get_halls_by_evenement/{id}', name: 'get_halls_by_evenement')]
    public function getHallsByEvenement(int $id, EvenementRepository $evenementRepository): JsonResponse
    {
        $evenement = $evenementRepository->find($id);
        if (!$evenement) {
            return new JsonResponse([]);
        }

        $halls = $evenement->getLeshalls();
        $hallsArray = [];
        foreach ($halls as $hall) {
            $hallsArray[] = [
                'id' => $hall->getId(),
                'nom' => $hall->getNom()
            ];
        }

        return new JsonResponse($hallsArray);
    }

    #[Route('/suivi-journalier/suivis/{evenementId}/{hallId}', name: 'get_suivis_by_evenement_hall')]
    public function getSuivisByEvenementAndHall(
        int $evenementId,
        int $hallId,
        SuivijournalierstandRepository $suiviRepository
    ): JsonResponse {
        $suivis = $suiviRepository->findBy(['evenement' => $evenementId, 'hall' => $hallId]);
        
        $suivisArray = [];
        foreach ($suivis as $suivi) {
            $suivisArray[] = [
                'id' => $suivi->getId(),
                'standId' => $suivi->getStand()->getId(),
                'date' => $suivi->getDate()->format('Y-m-d')
            ];
        }

        return new JsonResponse($suivisArray);
    }

    private function base64EncodeImage($imagePath): string
    {
        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        return 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
    }

}
