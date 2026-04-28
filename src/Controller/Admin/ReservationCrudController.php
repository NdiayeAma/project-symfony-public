<?php

namespace App\Controller\Admin;

use App\Entity\Reservation;
use App\Repository\InventaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ReservationRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;

use Symfony\Component\HttpFoundation\Request;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use Symfony\Component\Routing\Annotation\Route;

class ReservationCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Reservation::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        $supprimer = Action::new('Supprimer reservation')
            ->linkToCrudAction('supprimerres');
        $valider = Action::new('Valider reservation')
            ->linkToCrudAction('validerres');
        $collecter = Action::new('Collecter reservation')
            ->linkToCrudAction('collecterres');
        return $actions
            ->add(Crud::PAGE_INDEX,$supprimer)
            ->add(Crud::PAGE_INDEX,$valider)
            ->add(Crud::PAGE_INDEX,$collecter)
            ->disable(Action::DELETE)
            ->disable(Action::NEW)
            ->disable(Action::EDIT);
    }
  
    public function collecterres(
        Request $request,
        InventaireRepository $inventaireRepository,
        EntityManagerInterface $entityManager,
        AdminContext $adminContext
    ): \Symfony\Component\HttpFoundation\Response {
        $reservation = $adminContext->getEntity()->getInstance();

        if (!$reservation instanceof Reservation) {
            throw $this->createNotFoundException('Reservation not found');
        }

        // Marquer le retrait comme terminé si un créneau existe
        if ($reservation->getDateRetrait() && $reservation->getStatutRetrait() !== 'Terminé') {
            $reservation->setStatutRetrait('Terminé');
            $entityManager->persist($reservation);
            $entityManager->flush();
            
            $this->addFlash('success', 'Retrait marqué comme terminé. Le créneau est maintenant libéré.');
        }

        return $this->render('filiere/choixcollecte.html.twig',['reservation'=>$reservation]);
    }
    
    public function supprimerres(
        Request $request,
        InventaireRepository $inventaireRepository,
        EntityManagerInterface $entityManager,
        AdminContext $adminContext,
        MailerInterface $mailer
    ): \Symfony\Component\HttpFoundation\Response {
        $reservation = $adminContext->getEntity()->getInstance();
    
        if (!$reservation instanceof Reservation) {
            throw $this->createNotFoundException('Reservation not found');
        }
           if($reservation->getStatut()=='En cours') {

        $inventaire = $reservation->getInventaire();
        $quantiteReservee = $reservation->getQuantiteReservee();
    
        // Restore the reserved quantity back to the inventory
        $inventaire->setQuantiteReservee($inventaire->getQuantiteReservee() - $quantiteReservee);
        $inventaire->setQuantite($inventaire->getQuantite() + $quantiteReservee);
        $inventaire->setActions('Disponible');
        $entityManager->persist($inventaire);
    
        $reservation->setStatut('Refusé');
        
        // Libérer le créneau de retrait si il existe
        if ($reservation->getDateRetrait()) {
            $reservation->setStatutRetrait('Annulé');
        }
        
        $entityManager->flush();
         $imagesBase64ByInventaire = [];
        $imagePath2 = $this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png';
        $base64Image2 = $this->base64EncodeImage($imagePath2);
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
            $html = $this->renderView('inventaire/export_pdf2.html.twig', [
                'inventaire' => $inventaire,
                'reservation'=>$reservation,
                'imagesBase64ByInventaire' => $imagesBase64ByInventaire,
                'base64Image2' => $base64Image2,
            ]);
           $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->render();

        $pdfOutput = $dompdf->output();
        $filename = 'inventaires_' . uniqid() . '.pdf';
        $tempPath = sys_get_temp_dir() . '/' . $filename;
        file_put_contents($tempPath, $pdfOutput);

        if (!file_exists($tempPath)) {
            throw new \Exception("Le fichier PDF n’a pas été généré correctement : $tempPath");
        }

        $context = [
                    'name'      => $reservation->getFiliere()->getNomContact(),
                    'portalUrl' => 'https://bereup.online/',
                    'preheader' => "Votre demande n’a pas pu être acceptée. Récapitulatif en PJ.",
                    ];

        $htmlBody = $this->renderView('emails/reservation_refusee.html.twig', $context);
        $textBody = $this->renderView('emails/reservation_refusee.txt.twig',  $context);
        
        $email = (new Email())
            ->from(new Address('reup@bereup.online', "RE'UP"))
            ->to($reservation->getFiliere()->getEmailContact())
            ->subject("Votre réservation a été refusée — récapitulatif en pièce jointe")
            ->html($htmlBody)
            ->text($textBody)
            ->attachFromPath($tempPath, 'reservation_refusee.pdf', 'application/pdf');
        
try {
    $mailer->send($email);
} catch (\Throwable $e) {
}
}
            return $this->render('filiere/refuse.html.twig');

    }



    public function validerres(
        Request $request,
        InventaireRepository $inventaireRepository,
        EntityManagerInterface $entityManager,
        AdminContext $adminContext,
        MailerInterface $mailer

    ): \Symfony\Component\HttpFoundation\Response {
        $reservation = $adminContext->getEntity()->getInstance();
    
        if (!$reservation instanceof Reservation) {
            throw $this->createNotFoundException('Reservation not found');
        }
           if($reservation->getStatut()=='En cours') {

        $inventaire = $reservation->getInventaire();
        $quantiteReservee = $reservation->getQuantiteReservee();
    
        // Restore the reserved quantity back to the inventory
        $inventaire->setQuantiteReservee($inventaire->getQuantiteReservee() - $quantiteReservee);
        $don = $inventaire->getMarque();
        $nom= $reservation->getFiliere();
        $inventaire->setMarque($don . ', ' . $nom->getNomStructure() );
        $entityManager->persist($inventaire);
    
        $reservation->setStatut('Approuvé');
        
        // Confirmer le créneau de retrait si il existe
        if ($reservation->getDateRetrait()) {
            $reservation->setStatutRetrait('Confirmé');
        }
        
        $entityManager->flush();
        $imagesBase64ByInventaire = [];
        $imagePath2 = $this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png';
        $base64Image2 = $this->base64EncodeImage($imagePath2);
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
            $html = $this->renderView('inventaire/export_pdf2.html.twig', [
                'inventaire' => $inventaire,
                'reservation'=>$reservation,
                'imagesBase64ByInventaire' => $imagesBase64ByInventaire,
                'base64Image2' => $base64Image2,
            ]);
           $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->render();

        $pdfOutput = $dompdf->output();
        $filename = 'inventaires_' . uniqid() . '.pdf';
        $tempPath = sys_get_temp_dir() . '/' . $filename;
        file_put_contents($tempPath, $pdfOutput);

        if (!file_exists($tempPath)) {
            throw new \Exception("Le fichier PDF n’a pas été généré correctement : $tempPath");
        }

       $email = (new TemplatedEmail())
                ->from(new Address('reup@bereup.online', "RE'UP"))
                ->to($reservation->getFiliere()->getEmailContact())
                ->replyTo(new Address('contact@bereup.online', "Support RE'UP"))
                ->subject('✅ Réservation acceptée — récapitulatif en pièce jointe')
                ->htmlTemplate('emails/reservation_acceptee.html.twig')
                ->textTemplate('emails/reservation_acceptee.txt.twig')
                ->context([
                    'name'        => $reservation->getFiliere()->getNomContact(),
                    'structure'   => $reservation->getFiliere()->getNomStructure(),
                    'portalUrl'   => 'https://bereup.online/',
                    'reservation' => $reservation,
                    'inventaire'  => $inventaire,
                    'preheader'   => "Votre réservation a été acceptée. Récapitulatif en pièce jointe et lien vers votre espace.",
                ])
                ->attachFromPath(
                    $tempPath,
                    sprintf('reservation_%s.pdf', method_exists($reservation, 'getId') && $reservation->getId() ? $reservation->getId() : 'details'),
                    'application/pdf'
                );
try {
    $mailer->send($email);
} catch (\Throwable $e) {
}
            
        }    return $this->render('filiere/approuve.html.twig');


    }
    
private function fixImageOrientation(string $imagePath): string
{
    $mime = mime_content_type($imagePath);

    // On ne tente rien sauf si c’est un JPEG
    if ($mime !== 'image/jpeg') {
        return $imagePath;
    }

    $exifData = @exif_read_data($imagePath);
    if ($exifData && isset($exifData['Orientation'])) {
        $orientation = $exifData['Orientation'];
        $imageResource = imagecreatefromjpeg($imagePath);

        switch ($orientation) {
            case 3:
                $rotatedResource = imagerotate($imageResource, 180, 0);
                break;
            case 6:
                $rotatedResource = imagerotate($imageResource, -90, 0);
                break;
            case 8:
                $rotatedResource = imagerotate($imageResource, 90, 0);
                break;
            default:
                $rotatedResource = $imageResource;
        }

        $rotatedPath = sys_get_temp_dir() . '/' . uniqid('rotated_', true) . '.jpg';
        imagejpeg($rotatedResource, $rotatedPath);

        imagedestroy($rotatedResource);
        imagedestroy($imageResource);

        return $rotatedPath;
    }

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
       public function configureFilters(Filters $filters): Filters
    {
        return $filters
             ->add(ChoiceFilter::new('statut')->setChoices([
                 'Approuvé' => 'Approuvé',
                 'Refusé' => 'Refusé',
                 'Collecté' => 'Collecté',
                 'En cours' => 'En cours',
             ]))
             ->add(ChoiceFilter::new('statutRetrait')->setChoices([
                 'En attente' => 'En attente',
                 'Confirmé' => 'Confirmé',
                 'Annulé' => 'Annulé',
                 'Terminé' => 'Terminé'
             ]))
            ->add(ChoiceFilter::new('heureRetrait')->setChoices([
                '9h-10h' => '9h-10h',
                '10h-11h' => '10h-11h',
                '11h-12h' => '11h-12h',
                '12h-13h' => '12h-13h',
                '13h-14h' => '13h-14h',
                '14h-15h' => '14h-15h',
                '15h-16h' => '15h-16h'
            ]));


    }
     public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields(['filiere.nomStructure', 'inventaire.materiaux']);
    }
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            AssociationField::new('inventaire')
                ->setCrudController(InventaireCrudController::class)
                ->setLabel('Inventaire')
                ->formatValue(function ($value, $entity) {
                    return $entity->getInventaire() ? $entity->getInventaire()->getMateriaux() : 'Aucun matériel';
                }),
                AssociationField::new('filiere')
                ->setCrudController(FiliereCrudController::class)
                ->setLabel('Filiere')
                ->formatValue(function ($value, $entity) {
                    return $entity->getFiliere() ? $entity->getFiliere()->getNomStructure() : 'Aucun nom';
                }),
            IntegerField::new('quantiteReservee', 'Quantité Réservée'),
            DateField::new('dateDebut', 'Date de Début'),
            DateField::new('dateFin', 'Date de Fin'),
            TextField::new('statut')->setTemplatePath('admin/fields/statut_reservation.html.twig'),
            ArrayField::new('prestationsLogistiques', 'Prestations Logistiques')
                ->formatValue(function ($value, $entity) {
                    $prestations = $entity->getPrestationsLogistiques();
                    if (empty($prestations)) {
                        return 'Aucune prestation';
                    }
                    
                    $noms = $entity->getPrestationsNoms();
                    return implode(', ', $noms);
                })
                ->setHelp('Prestations logistiques sélectionnées pour cette réservation'),
            DateField::new('dateRetrait', 'Date de retrait')
                ->setHelp('Date du créneau de retrait'),
            ChoiceField::new('heureRetrait', 'Heure de retrait')
                ->setChoices([
                    '9h-10h' => '9h-10h',
                    '10h-11h' => '10h-11h',
                    '11h-12h' => '11h-12h',
                    '12h-13h' => '12h-13h',
                    '13h-14h' => '13h-14h',
                    '14h-15h' => '14h-15h',
                    '15h-16h' => '15h-16h'
                ])
                ->setHelp('Créneau horaire réservé'),
            TextField::new('lieuRetrait', 'Lieu de retrait')
                ->setHelp('Point de retrait des matériaux'),
            ChoiceField::new('statutRetrait', 'Statut du retrait')
                ->setChoices([
                    'En attente' => 'En attente',
                    'Confirmé' => 'Confirmé',
                    'Annulé' => 'Annulé',
                    'Terminé' => 'Terminé'
                ])
                ->setHelp('Statut de la réservation de créneau')

        ];
    }
}