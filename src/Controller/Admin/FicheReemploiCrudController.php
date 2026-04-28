<?php

namespace App\Controller\Admin;

use App\Entity\FicheReemploi;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;

class FicheReemploiCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return FicheReemploi::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            AssociationField::new('donation', 'Exposant')
                ->setRequired(true)
                ->formatValue(function ($value, $entity) {
                    if ($entity->getDonation()) {
                        $donation = $entity->getDonation();
                        $stand = $donation->getStand();
                        if ($stand) {
                            return sprintf(
                                '%s (Stand: %s)',
                                $stand->getNom(),
                                $stand->getNumero() ?? 'N/A'
                            );
                        }
                        return 'Stand non assigné';
                    }
                    return $value;
                })->onlyOnIndex(),
            TextField::new('phase', 'Phase'),
            DateField::new('dateRdv', 'Date RDV'),
            BooleanField::new('donBois', 'Don Bois'),
            ArrayField::new('typeBois', 'Types de Bois'),
            ArrayField::new('formatBois', 'Formats de Bois'),
            ArrayField::new('volumeBois', 'Volumes de Bois'),
            ArrayField::new('typeMateriaux', 'Types de Matériaux'),
            ArrayField::new('formatMateriaux', 'Formats de Matériaux'),
            ArrayField::new('volumeMateriaux', 'Volumes de Matériaux'),
            BooleanField::new('confirmation', 'Confirmation'),
            BooleanField::new('reception', 'Réception'),
        ];
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Fiche Réemploi')
            ->setEntityLabelInPlural('Fiches Réemploi')
            ->setSearchFields(['donation.stand.nom', 'donation.stand.numero', 'phase'])
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        $exporterExcel = Action::new('Exporter excel')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
            ->linkToCrudAction('batchProcessActionexcel')
            ->createAsBatchAction();

        return $actions
            ->add(Crud::PAGE_INDEX, $exporterExcel);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('phase')
            ->add('dateRdv')
            ->add('donBois')
            ->add('confirmation')
            ->add('reception');
    }

    public function batchProcessActionexcel(AdminContext $adminContext, EntityManagerInterface $entityManager): Response
    {
        $entityIds = $adminContext->getRequest()->request->all('batchActionEntityIds');
        $fiches = $entityManager->getRepository(FicheReemploi::class)->findBy(['id' => $entityIds]);

        return $this->render('fiche_reemploi/export_excel.html.twig', [
            'fiches' => $fiches,
        ]);
    }
}
