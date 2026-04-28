<?php

namespace App\Form;

use App\Entity\Suivijournalierstand;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class SuiviJournalierType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sacsDistribues', IntegerType::class, [
                'label' => 'Nombre de sacs distribués',
                'required' => false,
                'attr' => ['min' => 0, 'value' => 0],
            ])
            ->add('flyersSensibilisation', IntegerType::class, [
                'label' => 'Nombre de flyers distribués',
                'required' => false,
                'attr' => ['min' => 0, 'value' => 0],
            ])
            ->add('bacsDonnes', IntegerType::class, [
                'label' => 'Bacs donnés',
                'required' => false,
                'attr' => ['min' => 0, 'value' => 0],
            ])
            ->add('tailleBac', ChoiceType::class, [
                'label' => 'Taille bac',
                'required' => false,
                'choices' => [
                    '240L' => '240L',
                    '400L' => '400L',
                ],
                'placeholder' => 'Choisir taille',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('bidonsDonnes', IntegerType::class, [
                'label' => 'Bidons donnés',
                'required' => false,
                'attr' => ['min' => 0, 'value' => 0],
            ])
            ->add('tailleBidon', ChoiceType::class, [
                'label' => 'Taille bidon',
                'required' => false,
                'choices' => [
                    '50L' => '50L',
                    '100L' => '100L',
                ],
                'placeholder' => 'Choisir taille',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('sacsRecuperes', IntegerType::class, [
                'label' => 'Sacs récupérés',
                'required' => false,
                'attr' => ['min' => 0, 'value' => 0],
            ])
            ->add('commentaire', TextareaType::class, [
                'label' => 'Commentaire',
                'required' => false,
                'attr' => ['rows' => 3],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Suivijournalierstand::class,
        ]);
    }

    private function getQuantityChoices(): array
    {
        $choices = [];
        for ($i = 0; $i <= 50; $i++) {
            $choices[$i] = $i;
        }
        return $choices;
    }
}