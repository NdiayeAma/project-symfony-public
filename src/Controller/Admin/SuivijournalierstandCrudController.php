<?php

namespace App\Controller\Admin;

use App\Entity\Suivijournalierstand;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SuivijournalierstandCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Suivijournalierstand::class;
    }
    public function configureActions(Actions $actions):Actions
    {

        $creersuivi = Action::new('Creer un suivi')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes([
                'style' => 'background-color: #3565AE;'
            ])
            ->linkToRoute('app_suivi_journalier_stand')
            ->createAsGlobalAction();
        $synthese = Action::new('synthèse')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes([
                'style' => 'background-color: #3565AE;'
            ])
            ->linkToRoute('app_recherche_synthese_suivi_journalier')
            ->createAsGlobalAction();
        $graphe = Action::new('graphe')
            ->setCssClass('btn btn-primary action-foo')
            ->setHtmlAttributes([
                'style' => 'background-color: #3565AE;'
            ])
            ->linkToRoute('app_graphe_journalier_stand')
            ->createAsGlobalAction();

        return $actions
            ->disable(Action::NEW)
            ->add(Crud::PAGE_INDEX, $creersuivi)
            ->add(Crud::PAGE_INDEX, $synthese)
            ->add(Crud::PAGE_INDEX, $graphe);



    }
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            DateField::new('date')->setLabel('Date du suivi'),
            AssociationField::new('evenement')->setLabel('Événement'),
            AssociationField::new('site')->setLabel('Site'),
            AssociationField::new('hall')->setLabel('Hall'),
            AssociationField::new('stand')->setLabel('Stand'),

            IntegerField::new('sacsDistribues')->setLabel('Sacs distribués'),
            IntegerField::new('plansDistribues')->setLabel('Plans distribués'),

            IntegerField::new('bidonDonne')->setLabel('Bidon donné'),
            IntegerField::new('bacDonne')->setLabel('Bac donné'),
            IntegerField::new('bacsRecuperes')->setLabel('Bacs récupérés'),
            IntegerField::new('bidonsRecuperes')->setLabel('Bidons récupérés'),

            TextareaField::new('commentaire')->setLabel('Commentaire')->hideOnIndex(),
        ];
    }
    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('evenement')
            ->add('site')
            ->add('hall')
            ->add('stand');
    }
    public function configureCrud(Crud $crud): Crud
    {

        return $crud
            ->setEntityLabelInSingular('Suivi')
            ->setEntityLabelInPlural('Suivi des stands');
    }
}
