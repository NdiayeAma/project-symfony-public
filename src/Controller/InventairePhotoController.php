<?php

namespace App\Controller;

use App\Entity\Inventaire;
use App\Entity\Photosarchives;
use App\Repository\InventaireRepository;
use App\Repository\PhotosarchivesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/inventaire-photo')]
class InventairePhotoController extends AbstractController
{
    #[Route('/{id}/add-photos', name: 'app_inventaire_photo_add', methods: ['POST'])]
    public function addPhotos(
        Request $request, 
        Inventaire $inventaire, 
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger
    ): JsonResponse {
        $photos = $request->files->get('images');
        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads';
        $errors = [];
        $addedPhotos = [];

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (!$photos) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Aucune image sélectionnée'
            ]);
        }

        foreach ($photos as $photo) {
            if ($photo->getError() === UPLOAD_ERR_OK) {
                try {
                    $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $fileName = $safeFilename . '-' . uniqid() . '.' . $photo->guessExtension();
                    
                    $photo->move($uploadDir, $fileName);
                    
                    $photoArchive = new Photosarchives();
                    $photoArchive->setNom($fileName);
                    $photoArchive->setDateupload(new \DateTime());
                    $photoArchive->setInventaire($inventaire);
                    
                    $entityManager->persist($photoArchive);
                    $addedPhotos[] = [
                        'id' => $photoArchive->getId(),
                        'url' => '/uploads/' . $fileName,
                        'nom' => $fileName
                    ];
                } catch (\Exception $e) {
                    $errors[] = 'Erreur lors de l\'upload de ' . $photo->getClientOriginalName() . ': ' . $e->getMessage();
                }
            } else {
                $errors[] = 'Erreur lors de l\'upload de ' . $photo->getClientOriginalName();
            }
        }

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => count($addedPhotos) . ' photo(s) ajoutée(s) avec succès',
            'photos' => $addedPhotos,
            'errors' => $errors
        ]);
    }

    #[Route('/photo/{id}/delete', name: 'app_inventaire_photo_delete', methods: ['POST'])]
    public function deletePhoto(
        Photosarchives $photo, 
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads';
        $filePath = $uploadDir . '/' . $photo->getNom();

        // Supprimer le fichier physique
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Supprimer l'entité de la base de données
        $entityManager->remove($photo);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Photo supprimée avec succès'
        ]);
    }
}
