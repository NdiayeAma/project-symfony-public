<?php

namespace App\Controller;

use App\Controller\Admin\SuiviPhotoCrudController;
use App\Entity\SuiviPhoto;
use App\Entity\Photosarchives;
use App\Entity\Enum\TypeLocalisation;
use App\Repository\ClientRepository;
use App\Repository\EvenementRepository;
use App\Repository\SuiviPhotoRepository;
use App\Repository\PhotosarchivesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Dompdf\Dompdf;
use Dompdf\Options;

class SuiviPhotoController extends AbstractController
{
    #[Route('/suivi/photo/new', name: 'app_suivi_photo_new')]
    public function new(ClientRepository $clientRepository): Response
    {
        $clients = $clientRepository->findAll();
        return $this->render('suivi_photo/new.html.twig', [
            'clients' => $clients
        ]);
    }

    #[Route('/check-auth', name: 'check_auth')]
    public function checkAuth(): Response
    {
        if (!$this->getUser()) {
            return $this->json(['authenticated' => false], Response::HTTP_UNAUTHORIZED);
        }
        return $this->json(['authenticated' => true]);
    }

    #[Route('/get_evenements_by_client/{clientId}', name: 'get_evenements_by_client')]
    public function getEvenementsByClient(ClientRepository $clientRepository, int $clientId): Response
    {
        $client = $clientRepository->find($clientId);
        if (!$client) {
            return $this->json(['error' => 'Client non trouvé'], 404);
        }

        $evenements = $client->getEvenements();
        
        $data = [];
        foreach ($evenements as $evenement) {
            $data[] = [
                'id' => $evenement->getId(),
                'nom' => $evenement->getNom()
            ];
        }

        return $this->json($data);
    }

    #[Route('/handle_suivi_photo', name: 'handle_suivi_photo', methods: ['POST'])]
    public function handleSuiviPhoto(Request $request, EntityManagerInterface $entityManager, EvenementRepository $evenementRepository): Response
    {
        try {
            // Validation des données requises
            $clientId = $request->request->get('client');
            $evenementId = $request->request->get('evenement');
            $createdBy = $this->getUser();
            
            if (!$clientId || !$evenementId) {
                return $this->json([
                    'success' => false,
                    'message' => 'Veuillez sélectionner un client et un événement'
                ], Response::HTTP_BAD_REQUEST);
            }

            $evenement = $evenementRepository->find($evenementId);
            if (!$evenement) {
                return $this->json([
                    'success' => false,
                    'message' => 'Événement non trouvé'
                ], Response::HTTP_NOT_FOUND);
            }

            // Vérifier si le dossier d'upload existe
            $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Récupérer tous les champs dynamiques
            $i = 1;
            $suiviCount = 0;
            while ($request->request->has('typeLocalisation' . $i)) {
                $typeLocalisationString = $request->request->get('typeLocalisation' . $i);
                $localisation = $request->request->get('localisation' . $i);
                $flux = $request->request->get('flux' . $i);
                $commentaire = $request->request->get('commentaire' . $i);
                $photos = $request->files->get('photos' . $i);

                // Validation des champs requis
                if (!$typeLocalisationString || !$localisation) {
                    $i++;
                    continue;
                }

                try {
                    // Convertir la chaîne en enum TypeLocalisation
                    $typeLocalisation = TypeLocalisation::from($typeLocalisationString);

                    $suiviPhoto = new SuiviPhoto();
                    $suiviPhoto->setCreatedBy($createdBy);
                    $suiviPhoto->setEvenement($evenement);
                    $suiviPhoto->setTypeLocalisation($typeLocalisation);
                    
                    // Concaténer la localisation et le flux : [localisation] - [flux]
                    $localisationFinale = $localisation;
                    if ($flux) {
                        $localisationFinale .= ' - ' . $flux;
                    }
                    $suiviPhoto->setLocalisation($localisationFinale);
                    
                    $suiviPhoto->setCommentaire($commentaire);
                    $suiviPhoto->setDateCreation(new \DateTime());

                    $entityManager->persist($suiviPhoto);

                    // Gérer les photos
                    if ($photos) {
                        foreach ($photos as $photo) {
                            if ($photo->getError() === UPLOAD_ERR_OK) {
                                $fileName = uniqid() . '.' . $photo->guessExtension();
                                try {
                                    $photo->move($uploadDir, $fileName);
                                    
                                    $photoArchive = new Photosarchives();
                                    $photoArchive->setNom($fileName);
                                    $photoArchive->setDateupload(new \DateTime());
                                    $photoArchive->setSuiviPhoto($suiviPhoto);
                                    $entityManager->persist($photoArchive);
                                } catch (FileException $e) {
                                    return $this->json([
                                        'success' => false,
                                        'message' => 'Erreur lors de l\'upload d\'une photo : ' . $e->getMessage()
                                    ], Response::HTTP_INTERNAL_SERVER_ERROR);
                                }
                            }
                        }
                    }

                    $suiviCount++;
                } catch (\ValueError $e) {
                    return $this->json([
                        'success' => false,
                        'message' => 'Type de localisation invalide pour le suivi ' . $i
                    ], Response::HTTP_BAD_REQUEST);
                }

                $i++;
            }

            if ($suiviCount === 0) {
                return $this->json([
                    'success' => false,
                    'message' => 'Aucun suivi valide n\'a été soumis'
                ], Response::HTTP_BAD_REQUEST);
            }

            $entityManager->flush();

            return $this->json([
                'success' => true,
                'message' => $suiviCount . ' suivi(s) photo(s) créé(s) avec succès',
                'redirect' => $this->generateUrl('admin', [
                    'crudAction' => 'index',
                    'crudControllerFqcn' => SuiviPhotoCrudController::class
                ])
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Une erreur est survenue : ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/selection-photos', name: 'app_select_photos')]
    public function selectPhotos(Request $request, SuiviPhotoRepository $suiviPhotoRepository): Response
    {
        $suiviIds = $request->query->get('suiviIds', []);
        
        if (empty($suiviIds)) {
            $this->addFlash('warning', 'Aucun suivi sélectionné.');
            return $this->redirectToRoute('admin');
        }

        $suivis = $suiviPhotoRepository->findBy(['id' => $suiviIds]);

        return $this->render('accueil/selection_photos.html.twig', [
            'suivis' => $suivis,
        ]);
    }

    #[Route('/export-selected-photos', name: 'app_export_selected_photos', methods: ['POST'])]
    public function exportSelectedPhotos(Request $request, PhotosarchivesRepository $photosarchivesRepository): Response
    {
        $selectedPhotoIds = $request->request->all('selected_photos');
        
        if (empty($selectedPhotoIds)) {
            $this->addFlash('warning', 'Aucune photo sélectionnée pour l\'export.');
            return $this->redirectToRoute('admin');
        }

        // Récupérer les photos sélectionnées
        $photos = $photosarchivesRepository->findBy(['id' => $selectedPhotoIds]);
        
        // Organiser les photos par suivi
        $photosBySuivi = [];
        $exportDate = null; // date commune basée sur la création du suivi photo
        $eventName = null;
        foreach ($photos as $photo) {
            $suivi = $photo->getSuiviPhoto();
            if (!isset($photosBySuivi[$suivi->getId()])) {
                $photosBySuivi[$suivi->getId()] = [
                    'suivi' => $suivi,
                    'photos' => []
                ];
            }
            if ($eventName === null && method_exists($suivi, 'getEvenement') && $suivi->getEvenement()) {
                $eventName = $suivi->getEvenement()->getNom();
            }
            
            // Convertir la photo en base64
            $path = $this->getParameter('kernel.project_dir') . '/public/uploads/' . $photo->getNom();
            if (file_exists($path)) {
                $compressedPath = $this->compressImage($path);
                $type = pathinfo($compressedPath, PATHINFO_EXTENSION);
                $data = file_get_contents($compressedPath);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

                $photosBySuivi[$suivi->getId()]['photos'][] = [
                    'id' => $photo->getId(),
                    'base64String' => $base64,
                    'titre' => $photo->getTitre(),
                    'commentaire' => $photo->getCommentaire()
                ];
            }

            // Déterminer la date d'export à partir de la date de création du suivi photo
            if (method_exists($suivi, 'getDateCreation') && $suivi->getDateCreation() instanceof \DateTimeInterface) {
                $currentDate = $suivi->getDateCreation();
                if ($exportDate === null || $currentDate < $exportDate) {
                    $exportDate = $currentDate;
                }
            }
        }

        // Préparer les logos en base64
        $base64Image = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/logomillenium.png');
        $base64Image2 = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png');
        $base64Image3 = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/LogoJO.png');

        // Générer le PDF
        $html = $this->renderView('accueil/export_photos_pdf.html.twig', [
            'photosBySuivi' => $photosBySuivi,
            'base64Image' => $base64Image,
            'base64Image2' => $base64Image2,
            'base64Image3' => $base64Image3,
            'datedujour' => ($exportDate ?? new \DateTime())->format('d/m/Y')
        ]);

        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->render();

        // Construire un nom de fichier lisible: Suivi Photo_"Nom de l'événement"_RJ_"export date".pdf
        $safeEvent = $eventName ? preg_replace('/[^A-Za-z0-9 _-]/', '', $eventName) : 'Evenement';
        $safeEvent = trim(preg_replace('/\s+/', ' ', $safeEvent));
        $datePart = ($exportDate ? $exportDate->format('Ymd') : (new \DateTime())->format('Ymd'));
        $fileName = 'Suivi Photo_' . $safeEvent . '_RJ_' . $datePart . '.pdf';

        return new Response(
            $dompdf->output(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
            ]
        );
    }
    private function compressImage(string $source): string
    {
        $info = getimagesize($source);
        $maxWidth = 1024;
        $maxHeight = 1024;
        list($width, $height) = $info;
        $ratio = min($maxWidth / $width, $maxHeight / $height);

        if ($ratio < 1) {
            $newWidth = (int)($width * $ratio);
            $newHeight = (int)($height * $ratio);
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }

        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        if ($info['mime'] === 'image/jpeg') {
            $sourceImage = imagecreatefromjpeg($source);
        } elseif ($info['mime'] === 'image/png') {
            $sourceImage = imagecreatefrompng($source);
        } else {
            return '';
        }

        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($sourceImage);

        $destination = tempnam(sys_get_temp_dir(), 'compressed_') . image_type_to_extension($info[2]);
        if ($info['mime'] === 'image/jpeg') {
            imagejpeg($newImage, $destination, 35);
        } elseif ($info['mime'] === 'image/png') {
            imagepng($newImage, $destination, 6);
        }

        imagedestroy($newImage);
        return $destination;
    }
private function nouveaucompressImage(string $source): string
{
    $info = getimagesize($source);

    $maxWidth = 1024;
    $maxHeight = 1024;

    list($width, $height) = $info;
    $ratio = min($maxWidth / $width, $maxHeight / $height);

    if ($ratio < 1) {
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);
    } else {
        $newWidth = $width;
        $newHeight = $height;
    }

    $newImage = imagecreatetruecolor($newWidth, $newHeight);

    if ($info['mime'] === 'image/jpeg') {
        $sourceImage = imagecreatefromjpeg($source);
    } elseif ($info['mime'] === 'image/png') {
        $sourceImage = imagecreatefrompng($source);
    } else {
        return '';
    }

    imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    imagedestroy($sourceImage);

    $destination = tempnam(sys_get_temp_dir(), 'compressed_') . image_type_to_extension($info[2]);

    if ($info['mime'] === 'image/jpeg') {
        imagejpeg($newImage, $destination, 50); 
    } elseif ($info['mime'] === 'image/png') {
        imagepng($newImage, $destination, 6); 
    }

    imagedestroy($newImage); 

    return $destination;
}

    private function base64EncodeImage($imagePath): string
    {
        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        return 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
    }

    #[Route('/suivi-photo/{id}/update', name: 'app_suivi_photo_update', methods: ['POST'])]
    public function update(Request $request, SuiviPhoto $suiviPhoto, EntityManagerInterface $entityManager): Response
    {
        $typeLocalisation = TypeLocalisation::from($request->request->get('typeLocalisation'));
        $localisation = $request->request->get('localisation');
        $commentaire = $request->request->get('commentaire');

        $suiviPhoto->setTypeLocalisation($typeLocalisation);
        $suiviPhoto->setLocalisation($localisation);
        $suiviPhoto->setCommentaire($commentaire);

        $entityManager->flush();

        $this->addFlash('success', 'Le suivi photo a été modifié avec succès');

        return $this->redirectToRoute('admin', [
            'crudAction' => 'detail',
            'crudControllerFqcn' => SuiviPhotoCrudController::class,
            'entityId' => $suiviPhoto->getId()
        ]);
    }

    #[Route('/suivi-photo/{id}/add-photos', name: 'app_suivi_photo_add_photos', methods: ['POST'])]
    public function addPhotos(Request $request, SuiviPhoto $suiviPhoto, EntityManagerInterface $entityManager): Response
    {
        $photos = $request->files->get('photos');
        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads';

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach ($photos as $photo) {
            if ($photo->getError() === UPLOAD_ERR_OK) {
                $fileName = uniqid() . '.' . $photo->guessExtension();
                try {
                    $photo->move($uploadDir, $fileName);
                    
                    $photoArchive = new Photosarchives();
                    $photoArchive->setNom($fileName);
                    $photoArchive->setDateupload(new \DateTime());
                    $photoArchive->setSuiviPhoto($suiviPhoto);
                    $entityManager->persist($photoArchive);
                } catch (FileException $e) {
                    $this->addFlash('warning', 'Erreur lors de l\'upload d\'une photo : ' . $e->getMessage());
                }
            }
        }

        $entityManager->flush();
        $this->addFlash('success', 'Les photos ont été ajoutées avec succès');

        return $this->redirectToRoute('admin', [
            'crudAction' => 'detail',
            'crudControllerFqcn' => SuiviPhotoCrudController::class,
            'entityId' => $suiviPhoto->getId()
        ]);
    }

    #[Route('/suivi-photo/photo/{id}/delete', name: 'app_suivi_photo_delete_photo', methods: ['POST'])]
    public function deletePhoto(Photosarchives $photo, EntityManagerInterface $entityManager): Response
    {
        $suiviPhoto = $photo->getSuiviPhoto();
        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads';
        $filePath = $uploadDir . '/' . $photo->getNom();

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $entityManager->remove($photo);
        $entityManager->flush();

        $this->addFlash('success', 'La photo a été supprimée avec succès');

        return $this->redirectToRoute('admin', [
            'crudAction' => 'detail',
            'crudControllerFqcn' => SuiviPhotoCrudController::class,
            'entityId' => $suiviPhoto->getId()
        ]);
    }
}
