<?php

namespace App\Controller\Admin;

use App\Entity\Donation;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;

class DonationCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Donation::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm()->hideOnIndex(),
            AssociationField::new('stand', 'Stand')
                ->formatValue(function ($value, $entity) {
                    $stand = $entity->getStand();
                    if ($stand) {
                        $evenement = $stand->getEvenement();
                        if ($evenement) {
                            return sprintf(
                                '%s (Stand: %s) - <a href="%s">%s</a>',
                                $stand->getNom(),
                                $stand->getNumero() ?? 'N/A',
                                $this->generateUrl('app_evenement_detail', ['id' => $evenement->getId()]),
                                $evenement->getNom()
                            );
                        }
                        return $stand->getNom() . ' (Stand: ' . ($stand->getNumero() ?? 'N/A') . ')';
                    }
                    return 'Stand non assigné';
                }),
            AssociationField::new('stand.hallstand', 'Hall')
                ->setLabel('Hall'),
            TextField::new('contactBuilder', 'Contact'),
            BooleanField::new('csrFormDownloaded', 'Guide téléchargé')->hideOnIndex(),
            DateTimeField::new('dateupload', 'Date')->setFormat('d/M/Y'),
            BooleanField::new('reemploi', 'Réemploi'),
            TextareaField::new('comments', 'Commentaires')->hideOnIndex(),
            BooleanField::new('confirmation', 'Confirmation'),
            BooleanField::new('reception', 'Réception'),
            BooleanField::new('sensibilisation', 'Sensibilisation')->hideOnIndex(),
            
        ];
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('stand.evenement', null, ['label' => 'Événement'])
            ->add('stand.nom', null, ['label' => 'Nom du stand'])
            ->add('stand.numero', null, ['label' => 'Numéro du stand'])
            ->add('stand.hallstand', null, ['label' => 'Hall'])
            ->add('contactBuilder')
            ->add('csrFormDownloaded')
            ->add('dateupload')
            ->add('reemploi')
            ->add('confirmation')
            ->add('reception')
            ->add('sensibilisation');
    }

    public function configureActions(Actions $actions): Actions
    {

        $exporterExcel = Action::new('Exporter excel')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes(['style' => 'background-color: #3565AE;'])
            ->linkToCrudAction('batchProcessActionexcel')
            ->createAsBatchAction();

        return $actions
            ->disable(Action::NEW)
            ->add(Crud::PAGE_INDEX, $exporterExcel);
    }

    public function batchProcessActionexcel(AdminContext $adminContext, EntityManagerInterface $entityManager): Response
    {
        $entityIds = $adminContext->getRequest()->request->all('batchActionEntityIds');
        $donations = $entityManager->getRepository(Donation::class)->findBy(['id' => $entityIds]);

        return $this->render('donation_search/export_donations.html.twig', [
            'donations' => $donations,
        ]);
    }
}
