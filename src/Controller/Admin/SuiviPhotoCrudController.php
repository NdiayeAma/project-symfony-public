<?php

namespace App\Controller\Admin;

use App\Entity\SuiviPhoto;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filter;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\DateTimeFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use App\Repository\SuiviPhotoRepository;
use App\Entity\Enum\TypeLocalisation;

class SuiviPhotoCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return SuiviPhoto::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        $exporter = Action::new('Exporter')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
            ->linkToCrudAction('batchProcessAction')
            ->createAsBatchAction()
            ->displayIf(fn () => true);

        $modifierSuivi = Action::new('Modifier')
            ->setCssClass('btn btn-warning')
            ->linkToCrudAction('modifierSuivi')
            ->displayIf(fn () => true);

        return $actions
            ->update(Crud::PAGE_INDEX, Action::NEW, function (Action $action) {
                return $action
                    ->linkToRoute('app_suivi_photo_new')
                    ->setIcon('fa fa-plus')
                    ->setLabel('Créer un suivi photo');
            })
            ->disable(Action::EDIT)
            ->add(Crud::PAGE_INDEX, $exporter)
            ->add(Crud::PAGE_INDEX, $modifierSuivi);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id', 'ID')
                ->onlyOnIndex(),
            AssociationField::new('createdBy', 'Créé par')
                ->onlyOnIndex(),
            AssociationField::new('evenement', 'Événement'),
            ChoiceField::new('typeLocalisation', 'Type de Localisation')
            ->setChoices([
                'SALON' => TypeLocalisation::SALON,
                'HALL' => TypeLocalisation::HALL,
                'STAND' => TypeLocalisation::STAND,
            ]),
            TextField::new('localisation', 'Localisation'),
            DateTimeField::new('dateCreation', 'Date de Création')
                ->setFormat('dd/MM/yyyy HH:mm')
                ->hideOnForm(),
            TextareaField::new('commentaire', 'Commentaire'),
        ];
    }

    public function createEntity(string $entityFqcn)
    {
        $entity = new SuiviPhoto();
        $entity->setDateCreation(new \DateTime());
        return $entity;
    }

    public function batchProcessAction(AdminContext $adminContext, SuiviPhotoRepository $suiviPhotoRepository): Response
    {
        $request = $adminContext->getRequest();
        $entityIds = $request->request->all('batchActionEntityIds');
        
        if (empty($entityIds)) {
            $this->addFlash('warning', 'Aucun suivi sélectionné pour l\'export.');
            return $this->redirect($adminContext->getReferrer());
        }

        // Convertir les IDs en entiers et récupérer les suivis avec leurs photos
        $entityIds = array_map('intval', $entityIds);
        $suivis = $suiviPhotoRepository->findBy(['id' => $entityIds]);
        
        // Rediriger vers la page de sélection des photos avec les données
        return $this->render('accueil/selection_photos.html.twig', [
            'suivis' => $suivis
        ]);
    }

    public function modifierSuivi(AdminContext $adminContext): Response
    {
        $suivi = $adminContext->getEntity()->getInstance();
        
        return $this->render('admin/suivi_photo/modifier.html.twig', [
            'suivi' => $suivi,
            'mode' => 'modifier'
        ]);
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(100);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('evenement', 'Événement'))
            ->add(ChoiceFilter::new('typeLocalisation', 'Type de Localisation')
                ->setChoices([
                    'SALON' => TypeLocalisation::SALON,
                    'HALL' => TypeLocalisation::HALL,
                    'STAND' => TypeLocalisation::STAND,
                ]))
            ->add(TextFilter::new('localisation', 'Localisation'))
            ->add(DateTimeFilter::new('dateCreation', 'Date de Création'));
    }
}
