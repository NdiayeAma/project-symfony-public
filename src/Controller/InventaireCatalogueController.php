<?php

namespace App\Controller;

use App\Entity\InventaireCatalogue;
use App\Entity\Evenement;
use App\Entity\Hall;
use App\Repository\InventaireCatalogueRepository;
use App\Repository\EvenementRepository;
use App\Repository\HallRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

final class InventaireCatalogueController extends AbstractController
{
    #[Route('/inventaire/catalogue', name: 'app_inventaire_catalogue')]
    public function index(Request $request, InventaireCatalogueRepository $repository, EvenementRepository $evenementRepository): Response
    {
        $evenementId = $request->query->get('evenement');
        $evenement = null;
        
        if ($evenementId) {
            $evenement = $evenementRepository->find($evenementId);
        }
        
        $inventaires = $evenement 
            ? $repository->findBy(['evenement' => $evenement]) 
            : $repository->findAll();
        
        $evenements = $evenementRepository->findAll();
        
        return $this->render('inventaire_catalogue/index.html.twig', [
            'inventaires' => $inventaires,
            'evenements' => $evenements,
            'evenement_selected' => $evenement,
        ]);
    }
    
    #[Route('/inventaire/catalogue/new', name: 'app_inventaire_catalogue_new')]
    public function new(Request $request, EntityManagerInterface $entityManager, EvenementRepository $evenementRepository, HallRepository $hallRepository): Response
    {
        $evenementId = $request->query->get('evenement');
        $evenementPreselectionne = null;
        
        if ($evenementId) {
            $evenementPreselectionne = $evenementRepository->find($evenementId);
        }
        
        if ($request->isMethod('POST')) {
            $evenementId = $request->request->get('evenement');
            $hallId = $request->request->get('hall');
            $localisation = $request->request->get('localisation');
            $titre = $request->request->get('titre');
            $quantiteDebut = (int)$request->request->get('quantiteDebut');
            $quantiteFin = (int)$request->request->get('quantiteFin');
            
            $evenement = $evenementRepository->find($evenementId);
            $hall = $hallRepository->find($hallId);
            
            $inventaire = new InventaireCatalogue();
            $inventaire->setEvenement($evenement);
            $inventaire->setHall($hall);
            $inventaire->setLocalisation($localisation);
            $inventaire->setTitre($titre);
            $inventaire->setQuantiteDebut($quantiteDebut);
            $inventaire->setQuantiteFin($quantiteFin);
            
            $entityManager->persist($inventaire);
            $entityManager->flush();
            
            $this->addFlash('success', 'L\'inventaire a été créé avec succès');
            
            if ($evenement) {
                return $this->redirectToRoute('app_inventaire_catalogue_evenement', ['id' => $evenement->getId()]);
            }
            
            return $this->redirectToRoute('app_inventaire_catalogue');
        }
        
        $evenements = $evenementRepository->findAll();
        $halls = $evenementPreselectionne 
            ? $evenementPreselectionne->getLeshalls()->toArray()
            : $hallRepository->findAll();
        
        return $this->render('inventaire_catalogue/new.html.twig', [
            'evenements' => $evenements,
            'halls' => $halls,
            'evenement_preselectionne' => $evenementPreselectionne
        ]);
    }
    
    #[Route('/inventaire/catalogue/{id}', name: 'app_inventaire_catalogue_show')]
    public function show(InventaireCatalogue $inventaire): Response
    {
        return $this->render('inventaire_catalogue/show.html.twig', [
            'inventaire' => $inventaire,
        ]);
    }
    
    #[Route('/inventaire/catalogue/{id}/edit', name: 'app_inventaire_catalogue_edit')]
    public function edit(Request $request, InventaireCatalogue $inventaire, EntityManagerInterface $entityManager, EvenementRepository $evenementRepository, HallRepository $hallRepository): Response
    {
        if ($request->isMethod('POST')) {
            $evenementId = $request->request->get('evenement');
            $hallId = $request->request->get('hall');
            $localisation = $request->request->get('localisation');
            $titre = $request->request->get('titre');
            $quantiteDebut = (int)$request->request->get('quantiteDebut');
            $quantiteFin = (int)$request->request->get('quantiteFin');
            
            $evenement = $evenementRepository->find($evenementId);
            $hall = $hallRepository->find($hallId);
            
            $inventaire->setEvenement($evenement);
            $inventaire->setHall($hall);
            $inventaire->setLocalisation($localisation);
            $inventaire->setTitre($titre);
            $inventaire->setQuantiteDebut($quantiteDebut);
            $inventaire->setQuantiteFin($quantiteFin);
            
            $entityManager->flush();
            
            $this->addFlash('success', 'L\'inventaire a été modifié avec succès');
            
            return $this->redirectToRoute('app_inventaire_catalogue_show', ['id' => $inventaire->getId()]);
        }
        
        $evenements = $evenementRepository->findAll();
        $evenementPreselectionne = $inventaire->getEvenement();
        $halls = $evenementPreselectionne 
            ? $evenementPreselectionne->getLeshalls()->toArray()
            : $hallRepository->findAll();
        
        return $this->render('inventaire_catalogue/edit.html.twig', [
            'inventaire' => $inventaire,
            'evenements' => $evenements,
            'halls' => $halls,
        ]);
    }
    
    #[Route('/inventaire/catalogue/{id}/delete', name: 'app_inventaire_catalogue_delete', methods: ['POST'])]
    public function delete(Request $request, InventaireCatalogue $inventaire, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$inventaire->getId(), $request->request->get('_token'))) {
            $entityManager->remove($inventaire);
            $entityManager->flush();
            
            $this->addFlash('success', 'L\'inventaire a été supprimé avec succès');
        }
        
        return $this->redirectToRoute('app_inventaire_catalogue');
    }

    #[Route('/inventaire/catalogue/evenement/{id}', name: 'app_inventaire_catalogue_evenement')]
    public function listByEvenement(Evenement $evenement, InventaireCatalogueRepository $repository, EvenementRepository $evenementRepository): Response
    {
        $inventaires = $repository->findBy(['evenement' => $evenement]);
        $evenements = $evenementRepository->findAll();
        
        return $this->render('inventaire_catalogue/index.html.twig', [
            'inventaires' => $inventaires,
            'evenements' => $evenements,
            'evenement_selected' => $evenement,
            'titre_page' => sprintf('Inventaire catalogue - %s', $evenement->getNom())
        ]);
    }

    #[Route('/api/evenement/{id}/halls', name: 'api_evenement_halls', methods: ['GET'])]
    public function getHalls(Evenement $evenement): JsonResponse
    {
        $halls = $evenement->getLeshalls();
        
        $hallsData = [];
        foreach ($halls as $hall) {
            $hallsData[] = [
                'id' => $hall->getId(),
                'nom' => $hall->getNom(),
            ];
        }
        
        return $this->json($hallsData);
    }
}
