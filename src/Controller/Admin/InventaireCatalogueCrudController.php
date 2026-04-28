<?php

namespace App\Controller\Admin;

use App\Entity\InventaireCatalogue;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;

class InventaireCatalogueCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return InventaireCatalogue::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            AssociationField::new('evenement', 'Événement'),
            AssociationField::new('hall', 'Hall'),
            TextField::new('localisation'),
            TextField::new('titre'),
            IntegerField::new('quantite'),
        ];
    }
    
    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->disable(Action::DELETE);
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Inventaire Catalogue')
            ->setEntityLabelInPlural('Inventaires Catalogue')
            ->setSearchFields(['titre', 'localisation'])
            ->setPaginatorPageSize(10);
    }
}
