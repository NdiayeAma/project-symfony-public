<?php

namespace App\Controller\Admin;

use App\Entity\InfosStand;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class InfosStandCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return InfosStand::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom', 'Nom du stand'),
            TextField::new('numero', 'Numéro'),
            BooleanField::new('qrCodeScanne', 'QR Code Scanné'),
            BooleanField::new('restaurateurSensibilise', 'Restaurateur Sensibilisé'),
            BooleanField::new('producteurBiodechet', 'Producteur Biodéchet'),
            BooleanField::new('producteurGraisse', 'Producteur Graisse'),
            AssociationField::new('hallstand', 'Hall associé'),
        ];
    }
}
