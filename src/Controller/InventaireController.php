<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Inventaire;
use App\Repository\EvenementRepository;
use App\Repository\InventaireRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

class InventaireController extends AbstractController
{
    // src/Controller/InventaireController.php

    #[Route('/inventaire/index', name: 'inventaire_index')]
public function index(Request $request, InventaireRepository $inventaireRepository, EvenementRepository $evenementRepository): Response
{
    // Retrieve filters from the request
    $filtre = $request->request->get('filtre', 'Tous'); // Default to 'Tous'
    $material = $request->request->get('materiaux', 'Tous'); // Default to 'Tous'
    $eventid= $request->request->get('event', 'Tous'); // Def ault to 'Tous'

    $event = null;
    if ($eventid !== 'Tous') {
        $event = $evenementRepository->find($eventid);
    }     

    // Call the repository method to filter inventories
    $inventaires = $inventaireRepository->findByFilter($filtre, $material, $event);

    return $this->render('inventaire/index.html.twig', [
        'inventaires' => $inventaires,
        'filtre' => $filtre,
        'event' => $event,
        'material' => $material,
    ]);
}

    #[Route('/gerer-reservation', name: 'app_gerer_reservation')]
    public function gererReservation(EntityManagerInterface $entityManager): Response
    {
        $connection = $entityManager->getConnection();
        $sql = '
            SELECT inf.filiere_id, inf.inventaire_id, inf.date_debut, inf.date_fin, inf.quantite_reservee, f.nom_structure AS filiere_nom, i.materiaux AS inventaire_nom
            FROM reservation inf
            JOIN filiere f ON inf.filiere_id = f.id
            JOIN inventaire i ON inf.inventaire_id = i.id
            
        ';
        $stmt = $connection->executeQuery($sql);

        // Fetch all results
        $reservations = $stmt->fetchAllAssociative();

        return $this->render('inventaire/reservation.html.twig', [
            'reservations' => $reservations,
        ]);
    }





    #[Route('/inventaire/recherche', name: 'inventaire_recherche')]
    public function recherche(EvenementRepository $event): Response
    {

        return $this->render('inventaire/recherche.html.twig', [
            'events' => $event->findAll(),
        ]);
    }

  #[Route('/inventaire/export-pdf', name: 'inventaire_export_pdf', methods: ['GET'])]
    public function exportPdf(Request $request, InventaireRepository $inventaireRepository, EvenementRepository $evenementRepository): Response
    {
        // Retrieve the filter from the query parameters
        $filtre = $request->query->get('filtre', 'Tous'); // Default to 'Tous'
        $material = $request->query->get('material', 'Tous'); // Default to 'Tous'
        $eventid = $request->query->get('event', 'Tous'); // Default to 'Tous'
        
        $event = null;
        if ($eventid !== 'Tous') {
            $event = $evenementRepository->find($eventid);
        }

        // Call the repository method to filter inventories
        $inventaires = $inventaireRepository->findByFilter($filtre, $material, $event);

        $imagesBase64ByInventaire = [];
        $imagePath2 = $this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png';
        $base64Image2 = $this->base64EncodeImage($imagePath2);

        foreach ($inventaires as $inventaire) {
            $imagesBase64 = [];
            if (!empty($inventaire->getImage())) {
                foreach ($inventaire->getImage() as $image) {
                    $imagePath = $this->getParameter('kernel.project_dir') . '/public/uploads/' . $image->getNom();
                    if (file_exists($imagePath)) {
                        // Corriger l'orientation de l'image
                        $rotatedImagePath = $this->fixImageOrientation($imagePath);

                        // Lire le fichier corrigé et convertir en base64
                        $compressedPath = $this->compressImage($rotatedImagePath);
                        // Déterminer le type de l'image
                        $type = pathinfo($compressedPath, PATHINFO_EXTENSION);
                        // Lire le fichier et convertir en base64
                        $data = file_get_contents($compressedPath);

                        $imagesBase64[] = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    }
                }
            }
            $imagesBase64ByInventaire[$inventaire->getId()] = $imagesBase64;
        }

        // Générer le contenu HTML pour le PDF
        $html = $this->renderView('inventaire/export_pdf.html.twig', [
            'inventaires' => $inventaires,
            'imagesBase64ByInventaire' => $imagesBase64ByInventaire,
            'filtre' => $filtre,
            'material' => $material,
            'base64Image2' => $base64Image2,
        ]);

        // Configurer Dompdf
        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);

        // Définir le format du papier
        $dompdf->setPaper('A4', 'portrait');

        // Générer le PDF
        $dompdf->render();

        // Retourner le PDF
        return new Response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="inventaires.pdf"',
        ]);
    }

/**
 * Corrige l'orientation d'une image basée sur les métadonnées EXIF.
 * Retourne le chemin du fichier corrigé.
 */
private function fixImageOrientation(string $imagePath): string
{
    // Vérifie si le fichier est une image JPEG ou TIFF avec des métadonnées EXIF
    $exifData = exif_read_data($imagePath);
    if ($exifData && isset($exifData['Orientation'])) {
        $orientation = $exifData['Orientation'];
        $imageResource = imagecreatefromjpeg($imagePath);

        // Applique la rotation basée sur l'orientation EXIF
        switch ($orientation) {
            case 3: // Rotation de 180°
                $rotatedResource = imagerotate($imageResource, 180, 0);
                break;
            case 6: // Rotation de 90° dans le sens horaire
                $rotatedResource = imagerotate($imageResource, -90, 0);
                break;
            case 8: // Rotation de 90° dans le sens antihoraire
                $rotatedResource = imagerotate($imageResource, 90, 0);
                break;
            default:
                $rotatedResource = $imageResource; // Pas de rotation nécessaire
        }

        // Sauvegarde l'image corrigée
        $rotatedPath = sys_get_temp_dir() . '/' . uniqid('rotated_', true) . '.jpg';
        imagejpeg($rotatedResource, $rotatedPath);

        // Libération des ressources
        imagedestroy($rotatedResource);
        imagedestroy($imageResource);

        return $rotatedPath;
    }

    // Retourne l'image originale si aucune orientation EXIF n'est trouvée
    return $imagePath;
}


 private function compressImage(string $source): string
{
    // Obtenez les informations sur l'image
    $info = getimagesize($source);
    
    // Si l'image est trop grande (par exemple, plus de 1024px de large ou de haut), on la redimensionne
    $maxWidth = 1024;
    $maxHeight = 1024;

    list($width, $height) = $info;
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    
    // Si l'image est déjà petite, pas besoin de redimensionner
    if ($ratio < 1) {
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);
    } else {
        $newWidth = $width;
        $newHeight = $height;
    }

    // Créez une image redimensionnée si nécessaire
    $newImage = imagecreatetruecolor($newWidth, $newHeight);
    
    // Créez l'image source en fonction du type
    if ($info['mime'] === 'image/jpeg') {
        $sourceImage = imagecreatefromjpeg($source);
    } elseif ($info['mime'] === 'image/png') {
        $sourceImage = imagecreatefrompng($source);
    } else {
        // Si le format est incompatible, on retourne une chaîne vide
        return '';
    }

    // Redimensionnement de l'image source à la nouvelle taille
    imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    imagedestroy($sourceImage); // Libérer la mémoire

    // Générer un chemin temporaire pour l'image compressée
    $destination = tempnam(sys_get_temp_dir(), 'compressed_') . image_type_to_extension($info[2]);

    // Sauvegarder l'image en JPEG avec une qualité réduite (pour la rapidité)
    if ($info['mime'] === 'image/jpeg') {
        imagejpeg($newImage, $destination, 35);  // Qualité 50 pour un bon compromis entre rapidité et taille
    } elseif ($info['mime'] === 'image/png') {
        imagepng($newImage, $destination, 6);  // Compression PNG à 6 pour un bon compromis
    }

    imagedestroy($newImage); // Libérer la mémoire

    return $destination;
}
    private function base64EncodeImage($imagePath)
    {
        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        return 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
    }


}
