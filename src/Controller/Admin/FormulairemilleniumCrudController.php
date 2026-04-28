<?php

namespace App\Controller\Admin;

use App\Entity\Formulairemillenium;
use App\Repository\FormulairemilleniumRepository;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;

class FormulairemilleniumCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Formulairemillenium::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        $creerclient = Action::new('Remplir le formulaire')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
            ->linkToRoute('app_show_formulaire_millenium')
            ->createAsGlobalAction();

        $exporter = Action::new('Exporter')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
            ->linkToCrudAction('batchProcessAction')
            ->createAsBatchAction();

        $exporterExcel = Action::new('Exporter excel')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
            ->linkToCrudAction('batchProcessActionexcel')
            ->createAsBatchAction();

        return $actions
            ->disable(Action::NEW)
            ->add(Crud::PAGE_INDEX, $creerclient)
            ->add(Crud::PAGE_INDEX, $exporter)
            ->add(Crud::PAGE_INDEX, $exporterExcel);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('auteur', 'Auteur'),
            DateField::new('date', 'Date'),
            TextField::new('site', 'Site'),
            TextField::new('salon', 'Salon'),
            TextField::new('hall', 'Hall'),
            AssociationField::new('image')
                ->setTemplatePath('admin/fields/photo_carousel_sans_modif.html.twig'),

            // DR
            TextField::new('dr', 'DR')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('drNombre', 'Nombre DR'),
            NumberField::new('drPoids', 'Poids DR (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('drTypeContenant', 'Type de Contenant DR')->hideOnIndex(),

            // Bois
            TextField::new('bois', 'Bois')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('boisNombre', 'Nombre Bois'),
            NumberField::new('boisPoids', 'Poids Bois (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('boisTypeContenant', 'Type de Contenant Bois')->hideOnIndex(),

            // Moquette
            TextField::new('moquette', 'Moquette')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('moquetteNombre', 'Nombre Moquette'),
            NumberField::new('moquettePoids', 'Poids Moquette (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('moquetteTypeContenant', 'Type de Contenant Moquette')->hideOnIndex(),

            // Carton
            TextField::new('carton', 'Carton')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('cartonNombre', 'Nombre Carton'),
            NumberField::new('cartonPoids', 'Poids Carton (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('cartonTypeContenant', 'Type de Contenant Carton')->hideOnIndex(),

            // Papier/Catalogues
            TextField::new('papierCatalogues', 'Papier/Catalogues')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('papierCataloguesNombre', 'Nombre Papiers/Catalogues'),
            NumberField::new('papierCataloguesPoids', 'Poids Papiers/Catalogues (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('papierCataloguesTypeContenant', 'Type de Contenant Papiers/Catalogues')->hideOnIndex(),

            // Verre
            TextField::new('verre', 'Verre')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('verreNombre', 'Nombre Verre'),
            NumberField::new('verrePoids', 'Poids Verre (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('verreTypeContenant', 'Type de Contenant Verre')->hideOnIndex(),

            // Plastique Souple
            TextField::new('plastiqueSouple', 'Plastique Souple')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('plastiqueSoupleNombre', 'Nombre Plastique Souple'),
            NumberField::new('plastiqueSouplePoids', 'Poids Plastique Souple (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('plastiqueSoupleTypeContenant', 'Type de Contenant Plastique Souple')->hideOnIndex(),

            // Bouteille Plastique
            TextField::new('bouteillePlastique', 'Bouteille Plastique')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('bouteillePlastiqueNombre', 'Nombre Bouteille Plastique'),
            NumberField::new('bouteillePlastiquePoids', 'Poids Bouteille Plastique (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('bouteillePlastiqueTypeContenant', 'Type de Contenant Bouteille Plastique')->hideOnIndex(),

            // Canettes
            TextField::new('canettes', 'Canettes')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('canettesNombre', 'Nombre Canettes'),
            NumberField::new('canettesPoids', 'Poids Canettes (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('canettesTypeContenant', 'Type de Contenant Canettes')->hideOnIndex(),

            // Métal
            TextField::new('metal', 'Métal')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('metalNombre', 'Nombre Métal'),
            NumberField::new('metalPoids', 'Poids Métal (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('metalTypeContenant', 'Type de Contenant Métal')->hideOnIndex(),

            // Coton Gratté
            TextField::new('cotonGratte', 'Coton Gratté')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('cotonGratteNombre', 'Nombre Coton Gratté'),
            NumberField::new('cotonGrattePoids', 'Poids Coton Gratté (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('cotonGratteTypeContenant', 'Type de Contenant Coton Gratté')->hideOnIndex(),

            // Gravats
            TextField::new('gravats', 'Gravats')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('gravatsNombre', 'Nombre Gravats'),
            NumberField::new('gravatsPoids', 'Poids Gravats (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('gravatsTypeContenant', 'Type de Contenant Gravats')->hideOnIndex(),

            // Biodéchets
            TextField::new('biodechets', 'Biodéchets')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('biodechetsNombre', 'Nombre Biodéchets'),
            NumberField::new('biodechetsPoids', 'Poids Biodéchets (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('biodechetsTypeContenant', 'Type de Contenant Biodéchets')->hideOnIndex(),

            // 3F
            TextField::new('troisF', '3F')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('troisFNombre', 'Nombre 3F'),
            NumberField::new('troisFPoids', 'Poids 3F (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('troisFTypeContenant', 'Type de Contenant 3F')->hideOnIndex(),

            // Autres
            TextField::new('autres', 'Autres')->hideOnIndex()->hideOnDetail(),
            IntegerField::new('autresNombre', 'Nombre Autres'),
            NumberField::new('autresPoids', 'Poids Autres (kg)')->setNumDecimals(2)->hideOnIndex(),
            TextField::new('autresTypeContenant', 'Type de Contenant Autres')->hideOnIndex(),
        ];
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('site')
            ->add('date')
            ->add('salon');
    }

    public function batchProcessAction(AdminContext $adminContext, FormulairemilleniumRepository $formulairemilleniumRepository): Response
    {
        $entityIds = $adminContext->getRequest()->request->all('batchActionEntityIds');

        if (!empty($entityIds)) {
            $entities = $formulairemilleniumRepository->findBy(['id' => $entityIds]);
            $photosBySalonAndMatiere = [];

            foreach ($entities as $formulaire) {
                $photos = $formulaire->getImage();
                foreach ($photos as $photo) {
                    $path = $this->getParameter('kernel.project_dir') . '/public/uploads/' . $photo->getNom();
                    if (file_exists($path)) {
                        $compressedPath = $this->compressImage($path);
                        $type = pathinfo($compressedPath, PATHINFO_EXTENSION);
                        $data = file_get_contents($compressedPath);
                        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

                        $salon = $formulaire->getSalon();
                        $matiere = $photo->getTitre();

                        if (!isset($photosBySalonAndMatiere[$salon])) {
                            $photosBySalonAndMatiere[$salon] = [];
                        }
                        if (!isset($photosBySalonAndMatiere[$salon][$matiere])) {
                            $photosBySalonAndMatiere[$salon][$matiere] = [];
                        }

                        $photosBySalonAndMatiere[$salon][$matiere][] = [
                            'objetPhoto' => $photo,
                            'base64String' => $base64,
                        ];
                    }
                }
            }

            $base64Image = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/logomillenium.png');
            $base64Image2 = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png');
            $base64Image3 = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/LogoJO.png');

            $html = $this->renderView('accueil/exportmilleniumpdf.html.twig', [
                'formulaires' => $entities,
                'photosBySalonAndMatiere' => $photosBySalonAndMatiere,
                'base64Image' => $base64Image,
                'base64Image2' => $base64Image2,
                'base64Image3' => $base64Image3,
                'is_pdf' => true,
            ]);

            $options = new Options();
            $options->set('defaultFont', 'Arial');
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->render();

            return new Response(
                $dompdf->output(),
                Response::HTTP_OK,
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => HeaderUtils::makeDisposition(
                        HeaderUtils::DISPOSITION_INLINE,
                        'suivi-des-flux.pdf'
                    ),
                ]
            );
        } else {
            $this->addFlash('warning', 'Aucune entité sélectionnée pour le traitement.');
        }

        return $this->redirect($adminContext->getReferrer());
    }

    public function batchProcessActionexcel(AdminContext $adminContext, FormulairemilleniumRepository $formulairemilleniumRepository): Response
    {
        $entityIds = $adminContext->getRequest()->request->all('batchActionEntityIds');
        $entities = $formulairemilleniumRepository->findBy(['id' => $entityIds]);

        $base64Image = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/logomillenium.png');
        $base64Image2 = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png');
        $base64Image3 = $this->base64EncodeImage($this->getParameter('kernel.project_dir') . '/public/images/LogoJO.png');

        return $this->render('accueil/exportmilleniumexcel.html.twig', [
            'formulaires' => $entities,
            'base64Image' => $base64Image,
            'base64Image2' => $base64Image2,
            'base64Image3' => $base64Image3,
            'is_pdf' => true,
        ]);
    }

    private function base64EncodeImage($imagePath): string
    {
        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        return 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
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
}