<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use Doctrine\ORM\QueryBuilder;
use App\Entity\Inventaire;
use App\Entity\Reservation;
use App\Repository\FiliereRepository;
use App\Repository\InventaireRepository;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;

class InventaireCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Inventaire::class;
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $queryBuilder = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        // Filtrer pour n'afficher que les inventaires disponibles
        if ($this->isGranted('ROLE_FILIERE')) {
            // Filter to display only available inventories for ROLE_FILIERE
            $queryBuilder->andWhere('entity.actions = :action')
                         ->setParameter('action', 'Disponible');
        }

        return $queryBuilder;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('image')
                ->setTemplatePath('admin/fields/photo_carousel.html.twig'),
            NumberField::new('longueur', 'Longueur'),
            NumberField::new('largeur', 'Largeur'),
            NumberField::new('hauteur', 'Hauteur'),
            NumberField::new('diametre', 'Diamètre')->setRequired(false)->hideOnIndex(),
            TextField::new('uniteDiametre', 'Unité Diamètre')->setRequired(false)->hideOnIndex(),
            ChoiceField::new('categorie', 'Catégorie')
                ->setChoices([
                    'Bois' => 'Bois',
                    'Métal' => 'Métal',
                    'Mobilier' => 'Mobilier',
                    'Textile' => 'Textile',
                    'Plastiques/polymères' => 'Plastiques/polymères',
                    'Minéral/Roche' => 'Minéral/Roche',
                    'Mixte/composite' => 'Mixte/composite',
                    'Divers' => 'Divers',
                ])
                ->renderAsNativeWidget(),
            NumberField::new('poids', 'Poids'),
            TextField::new('marque', 'Don à')->setRequired(false),
            ChoiceField::new('etat', 'État')
                ->setChoices([
                    'Neuf' => 'Neuf',
                    'Très bon état' => 'Très bon état',
                    'Bon état' => 'Bon état',
                    'Etat correct' => 'Etat correct',
                    'Mauvais état' => 'Mauvais état',
                    'Trés Mauvais état' => 'Trés Mauvais état',
                    'Occasion' => 'Occasion',
                    'Reconditionné' => 'Reconditionné',
                ])
                ->renderAsNativeWidget(),
            TextareaField::new('description', 'Description')->setRequired(false)->hideOnIndex(),
            TextareaField::new('conditionnement', 'Conditionnement')->hideOnIndex(),
            TextareaField::new('risquesPrecautions', 'Risques & Précautions')->hideOnIndex(),
            ChoiceField::new('etape', 'Étape')
                ->setChoices([
                    'diagnostic' => 'diagnostic',
                    'traitement' => 'traitement',
                    'en_vente' => 'en_vente',
                    'sortie' => 'sortie',
                ])
                ->renderAsNativeWidget()->hideOnIndex(),
            NumberField::new('quantite', 'Quantité')
                ->setVirtual(true)
                ->formatValue(function ($value, $entity) {
                    return $entity->getQuantite();
                }),
            TextField::new('uniteQuantite', 'Unité Quantité')->hideOnIndex(),
            ChoiceField::new('actions', 'Actions')
                ->setChoices([
                    'Disponible' => 'Disponible',
                    'Réservé' => 'Réservé',
                    'Pas disponible' => 'Pas disponible',
                    'Reconditionné' => 'Reconditionné',
                    'Réparé' => '>Réparé',
                    'Utilisé' => 'Utilisé',
                    'Vendu' => 'Vendu',
                    'Donné' => 'Donné',
                    'Jeté' => 'Jeté',
                    'Fusionné' => 'Fusionné',
                ])
                ->renderAsNativeWidget(),
            AssociationField::new('Provenance', 'Provenance')
                ->setRequired(false)
                ->setCrudController(EvenementCrudController::class),
        ];
    }

    public function configureActions(Actions $actions): Actions
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            $searchDonation = Action::new('searchDonation', 'Créer inventaire')
                ->setCssClass('btn btn-primary')
                ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
                ->linkToRoute('app_show_inventaire')
                ->createAsGlobalAction();
            $searchInventaire = Action::new('searchInventaire', 'Export')
                ->setCssClass('btn btn-primary')
                ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
                ->linkToRoute('inventaire_recherche')
                ->createAsGlobalAction();
           /* $gererReservation = Action::new('gererReservation', 'Réservations')
                ->setCssClass('btn btn-warning')
                ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
                ->linkToRoute('app_gerer_reservation')
                ->createAsGlobalAction();
                */
            $exporterPdf = Action::new('Exporter PDF')
                ->setCssClass('btn btn-primary action-foo')
                ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
                ->linkToCrudAction('batchProcessAction')
                ->createAsBatchAction();

            $manageImages = Action::new('manageImages', 'Gérer les images')
                ->linkToCrudAction('manageImages');

            return $actions
                ->disable(Action::NEW)
                ->add(Crud::PAGE_INDEX, Action::DETAIL)
                ->add(Crud::PAGE_INDEX, $manageImages)
              /*  ->add(Crud::PAGE_INDEX, $gererReservation)*/
                ->add(Crud::PAGE_INDEX, $searchDonation)
                ->add(Crud::PAGE_INDEX, $searchInventaire)
                ->add(Crud::PAGE_INDEX, $exporterPdf);
        }
        if ($this->isGranted('ROLE_FILIERE')) {
            $reserveButton = Action::new('reserve', 'Réserver')
                ->setCssClass('btn btn-success')
                ->setHtmlAttributes(['style' => 'background-color: #28a745;'])
                ->linkToCrudAction('inventaire_reserve');

            return $actions
                ->add(Crud::PAGE_INDEX, Action::DETAIL)
                ->add(Crud::PAGE_INDEX, $reserveButton)
                ->disable(Action::NEW)
                ->disable(Action::DELETE)
                ->disable(Action::EDIT);
        }
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->disable(Action::NEW)
            ->disable(Action::DELETE)
            ->disable(Action::EDIT);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(ChoiceFilter::new('categorie')
                ->setChoices([
                    'Bois' => 'Bois',
                    'Métal' => 'Métal',
                    'Mobilier' => 'Mobilier',
                    'Textile' => 'Textile',
                    'Plastiques/polymères' => 'Plastiques/polymères',
                    'Minéral/Roche' => 'Minéral/Roche',
                    'Mixte/composite' => 'Mixte/composite',
                    'Divers' => 'Divers',
                ]))
            ->add('marque')
            ->add('etat')
            ->add('actions')
            ->add('Provenance')
            ->add('longueur')
            ->add('largeur')
            ->add('hauteur')
            ->add('poids');
    }

    public function inventaire_reserve(
        AdminContext $adminContext,
        Request $request,
        InventaireRepository $inventaireRepository,
        EntityManagerInterface $entityManager,
        FiliereRepository $filiereRepository
    ): Response {
        $instance = $adminContext->getEntity()->getInstance();
        $inventaire = $inventaireRepository->findOneBy(['id' => $instance->getId()]);
        $user = $this->getUser();
    
        if (!$user) {
            $this->addFlash('error', 'Vous devez être connecté pour effectuer une réservation.');
            return $this->redirectToRoute('admin_inventaire');
        }
    
        $filiere = $filiereRepository->findOneBy(['user' => $user]);
    
        if (!$filiere) {
            $this->addFlash('error', 'Aucune filière associée à l\'utilisateur actuel.');
            return $this->redirectToRoute('admin_inventaire');
        }
    
        $quantiteDisponible = $inventaire->getQuantite() ;
    
        $form = $this->createFormBuilder()
            ->add('quantite', IntegerType::class, [
                'label' => 'Quantité à réserver',
                'required' => true,
                'attr' => [
                    'min' => 1,
                    'max' => $quantiteDisponible,
                ],
            ])
            ->getForm();
    
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $quantiteDemandee = $form->get('quantite')->getData();
    
            if ($quantiteDemandee <= 0 || $quantiteDemandee > $quantiteDisponible) {
                $this->addFlash('error', 'Quantité invalide ou insuffisante.');
                return $this->redirectToRoute('admin_inventaire');
            }
    
            $reservation = new Reservation();
            $reservation->setInventaire($inventaire);
            $reservation->setFiliere($filiere);
            $reservation->setQuantiteReservee($quantiteDemandee);
            $inventaire->setQuantiteReservee($inventaire->getQuantiteReservee() + $quantiteDemandee);
            $inventaire->setQuantite($inventaire->getQuantite() - $quantiteDemandee);
            $reservation->setDateDebut(new \DateTime());
            $reservation->setDateFin((clone $reservation->getDateDebut())->modify('+20 days'));

            if ($inventaire->getQuantite() == 0) {
                $inventaire->setActions('Réservé');
            }
    
            $entityManager->persist($reservation);
            $entityManager->flush();
    
            $this->addFlash('success', 'La réservation a été effectuée avec succès.');
    
            return $this->redirectToRoute('admin_inventaire');
        }
    
        return $this->render('inventaire/inventaire_reserve.html.twig', [
            'form' => $form->createView(),
            'inventaire' => $inventaire,
            'quantiteDisponible' => $quantiteDisponible,
        ]);
    }

    public function manageImages(AdminContext $adminContext): Response
    {
        // Récupération de l'ID de l'inventaire
        $inventaireId = $adminContext->getEntity()->getPrimaryKeyValue();
        
        // Récupérer l'inventaire
        $inventaire = $adminContext->getEntity()->getInstance();
        
        return $this->render('admin/inventaire/manage_images.html.twig', [
            'inventaire' => $inventaire,
            'inventaireId' => $inventaireId,
        ]);
    }

    public function batchProcessAction(AdminContext $adminContext, EntityManagerInterface $entityManager): Response
    {
        $request = $adminContext->getRequest();
        $entityIds = $request->request->all('batchActionEntityIds');
        
        if (empty($entityIds)) {
            $this->addFlash('warning', 'Aucun inventaire sélectionné pour l\'export.');
            return $this->redirect($adminContext->getReferrer());
        }

        $inventaires = $entityManager->getRepository(Inventaire::class)->findBy(['id' => $entityIds]);

        // Convertir les images en base64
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

    private function fixImageOrientation(string $imagePath): string
    {
        if (!extension_loaded('exif')) {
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

    private function base64EncodeImage($imagePath)
    {
        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        return 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
    }
}