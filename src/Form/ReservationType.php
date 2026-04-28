<?php

namespace App\Form;

use App\Entity\Filiere;
use App\Entity\Inventaire;
use App\Entity\Reservation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('quantiteReservee')
            ->add('dateDebut', null, [
                'widget' => 'single_text',
            ])
            ->add('dateFin', null, [
                'widget' => 'single_text',
            ])
            ->add('filiere', EntityType::class, [
                'class' => Filiere::class,
                'choice_label' => 'id',
            ])
            ->add('inventaire', EntityType::class, [
                'class' => Inventaire::class,
                'choice_label' => 'id',
            ])
            ->add('dateRetrait', null, [
                'widget' => 'single_text',
                'required' => false,
                'label' => 'Date de retrait',
                'help' => 'Date du créneau de retrait (mardi ou jeudi)'
            ])
            ->add('heureRetrait', null, [
                'required' => false,
                'label' => 'Heure de retrait',
                'help' => 'Créneau horaire (ex: 9h-10h)',
                'choices' => [
                    '9h-10h' => '9h-10h',
                    '10h-11h' => '10h-11h',
                    '11h-12h' => '11h-12h',
                    '12h-13h' => '12h-13h',
                    '13h-14h' => '13h-14h',
                    '14h-15h' => '14h-15h',
                    '15h-16h' => '15h-16h'
                ]
            ])
            ->add('lieuRetrait', null, [
                'required' => false,
                'label' => 'Lieu de retrait',
                'help' => 'Point de retrait des matériaux'
            ])
            ->add('statutRetrait', null, [
                'required' => false,
                'label' => 'Statut du retrait',
                'choices' => [
                    'En attente' => 'En attente',
                    'Confirmé' => 'Confirmé',
                    'Annulé' => 'Annulé',
                    'Terminé' => 'Terminé'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}
