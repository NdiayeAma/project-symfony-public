<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Evenement;
use App\Entity\Hall;
use App\Entity\InfosStand;
use App\Entity\Suivijournalierstand;
use App\Form\SuiviJournalierType;
use App\Repository\ClientRepository;
use App\Repository\EvenementRepository;
use App\Repository\HallRepository;
use App\Repository\InfosStandRepository;
use App\Repository\SuivijournalierstandRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SuiviJournalierController extends AbstractController
{
    #[Route('/suivi-journalier', name: 'app_suivi_journalier')]
    public function index(
        Request $request,
        ClientRepository $clientRepository,
        EvenementRepository $evenementRepository,
        HallRepository $hallRepository
    ): Response {
        $clients = $clientRepository->findAll();
        $selectedClient = $request->query->get('client');
        $selectedEvenement = $request->query->get('evenement');
        $selectedHall = $request->query->get('hall');

        return $this->render('suivi_journalier/index.html.twig', [
            'clients' => $clients,
            'selectedClient' => $selectedClient,
            'selectedEvenement' => $selectedEvenement,
            'selectedHall' => $selectedHall
        ]);
    }

    #[Route('/suivi-journalier/evenements/{id}', name: 'app_suivi_journalier_evenements')]
    public function getEvenements(Client $client): JsonResponse
    {
        $evenements = $client->getEvenements();
        $data = [];
        
        foreach ($evenements as $evenement) {
            $data[] = [
                'id' => $evenement->getId(),
                'nom' => $evenement->getNom(),
                'dateDebut' => $evenement->getDateDebut()->format('Y-m-d'),
                'dateFin' => $evenement->getDateFin()->format('Y-m-d')
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/suivi-journalier/halls/{id}', name: 'app_suivi_journalier_halls')]
    public function getHalls(Evenement $evenement): JsonResponse
    {
        $halls = $evenement->getLesHalls();
        $data = [];
        
        foreach ($halls as $hall) {
            $data[] = [
                'id' => $hall->getId(),
                'nom' => $hall->getNom()
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/suivi-journalier/stands/{id}', name: 'app_suivi_journalier_stands')]
    public function getStands(
        Hall $hall,
        InfosStandRepository $infosStandRepository,
        Request $request
    ): JsonResponse {
        $evenementId = $request->query->get('evenement');
        $stands = $infosStandRepository->findBy([
            'hallstand' => $hall,
            'evenement' => $evenementId
        ]);
        $data = [];
        
        foreach ($stands as $stand) {
            // Ne conserver que les stands qui produisent biodéchet, graisse ou huile
            if (!($stand->isProducteurBiodechet() || $stand->isProducteurGraisse() || $stand->isProducteurHuile())) {
                continue;
            }

            $infos = [];
            if ($stand->isRestaurateurSensibilise()) {
                $infos[] = "Sensibilisé";
            }
            if ($stand->isProducteurBiodechet()) {
                $infos[] = "Producteur biodéchet";
            }
            if ($stand->isProducteurGraisse()) {
                $infos[] = "Producteur graisse";
            }
            if ($stand->isProducteurHuile()) {
                $infos[] = "Producteur huile";
            }

            $data[] = [
                'id' => $stand->getId(),
                'nom' => $stand->getNom(),
                'numero' => $stand->getNumero(),
                'infos' => $infos
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/suivi-journalier/suivis', name: 'app_suivi_journalier_suivis')]
    public function getSuivis(
        Request $request,
        SuivijournalierstandRepository $suiviRepository
    ): JsonResponse {
        $evenementId = $request->query->get('evenement');
        $hallId = $request->query->get('hall');

        $suivis = $suiviRepository->findBy([
            'evenement' => $evenementId,
            'hall' => $hallId
        ]);

        $data = [];
        foreach ($suivis as $suivi) {
            $data[] = [
                'id' => $suivi->getId(),
                'standId' => $suivi->getStand()->getId(),
                'date' => $suivi->getDate()->format('Y-m-d'),
                'sacsDistribues' => $suivi->getSacsDistribues(),
                'flyersSensibilisation' => $suivi->getFlyersSensibilisation(),
                'bacs240L' => $suivi->getBacs240L(),
                'bacs400L' => $suivi->getBacs400L(),
                'bidons50L' => $suivi->getBidons50L(),
                'bidons100L' => $suivi->getBidons100L(),
                'sacsRecuperes' => $suivi->getSacsRecuperes(),
                'commentaire' => $suivi->getCommentaire()
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/suivi/journalier/new', name: 'app_suivi_new')]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        EvenementRepository $evenementRepository,
        HallRepository $hallRepository,
        InfosStandRepository $infosStandRepository
    ): Response {
        $evenement = $evenementRepository->find($request->query->get('evenement'));
        $hall = $hallRepository->find($request->query->get('hall'));
        $stand = $infosStandRepository->find($request->query->get('stand'));
        $date = new \DateTime($request->query->get('date'));
        $clientId = $request->query->get('client');

        $suivi = new Suivijournalierstand();
        $suivi->setEvenement($evenement);
        $suivi->setHall($hall);
        $suivi->setStand($stand);
        $suivi->setDate($date);

        $form = $this->createForm(SuiviJournalierType::class, $suivi);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($suivi);
            $entityManager->flush();

            $this->addFlash('success', 'Le suivi a été créé avec succès.');
            return $this->redirectToRoute('app_suivi_journalier', [
                'client' => $clientId,
                'evenement' => $evenement->getId(),
                'hall' => $hall->getId()
            ]);
        }

        return $this->render('suivi_journalier/new.html.twig', [
            'form' => $form->createView(),
            'evenement' => $evenement,
            'hall' => $hall,
            'stand' => $stand,
            'date' => $date
        ]);
    }

    #[Route('/suivi/journalier/{id}/edit', name: 'app_suivi_edit')]
    public function edit(
        Request $request,
        Suivijournalierstand $suivi,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(SuiviJournalierType::class, $suivi);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le suivi a été modifié avec succès.');
            return $this->redirectToRoute('app_suivi_journalier', [
                'evenement' => $suivi->getEvenement()->getId(),
                'hall' => $suivi->getHall()->getId()
            ]);
        }

        return $this->render('suivi_journalier/edit.html.twig', [
            'form' => $form->createView(),
            'suivi' => $suivi
        ]);
    }
}
