<?php

namespace App\Controller\Admin;

use App\Entity\Filiere;
use App\Entity\User;
use App\Repository\FiliereRepository;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class FiliereCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Filiere::class;
    }

    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */
    public function configureActions(Actions $actions):Actions
    {

        $validation = Action::new('Approuver')
            ->linkToCrudAction('Validerfiliere')
            ->setCssClass('btn btn-success');
         $sendMail = Action::new('Mail', '✉️ Notifier les filieres')
            ->linkToCrudAction('sendMail')
            ->createAsGlobalAction();

        return $actions
            ->add(Crud::PAGE_INDEX, $validation)
            ->add(Crud::PAGE_INDEX, $sendMail);


    }
     function generateSecurePassword($length = 7): string {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_-+=<>?';
    $password = '';

    $charactersLength = strlen($characters);

    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $password;
     }
     
         public function Validerfiliere(AdminContext $adminContext,FiliereRepository $filiereRepository,EntityManagerInterface $entityManager,UserPasswordHasherInterface $userPasswordHasher,MailerInterface $mailer): \Symfony\Component\HttpFoundation\RedirectResponse
    {
        $instance = $adminContext->getEntity()->getInstance();
        $filiere = $filiereRepository->findOneBy(['id'=>$instance->getId()]);
        $filiere->setValidation('Approuvé');
        if ($filiere->getUser() == null){
        $user = new User();
        $password = $this->generateSecurePassword(7);
        $user->setRoles(['ROLE_FILIERE'])
            ->setPassword(
            $userPasswordHasher->hashPassword(
                $user,
                $password
            ))
        ->setLogin($filiere->getEmailContact())
        ->setPrenom($filiere->getNomStructure())
        ->setNom($filiere->getNomStructure());
        $filiere->setUser($user);
        $entityManager->persist($filiere);
        $entityManager->flush();

        $email = (new Email())
            ->from('reup@bereup.online')
            ->to($filiere->getEmailContact())
            ->subject('identifiants de connexion')
            ->html(
                '<p>Bonjour ' . $filiere->getNomContact() . ',</p>
         <p>Nous avons le plaisir de vous informer que l\'inscription de votre filière <strong>' . $filiere->getNomStructure() . '</strong> a été approuvée avec succès !</p>
         <p>Voici vos identifiants pour vous connecter et consulter l\'inventaire :</p>
         <ul>
             <li><strong>Nom d\'utilisateur :</strong> ' . $filiere->getEmailContact(). '</li>
             <li><strong>Mot de passe :</strong> ' . $password . '</li>
         </ul>
         <p>Vous pouvez maintenant accéder à votre compte et consulter l\'inventaire via notre plateforme : https://bereup.online/</p>
         <p>Nous vous remercions pour votre inscription  !</p>
         <p>Cordialement,</p>
         <p>L\'équipe RE\'UP</p>'
            );

        $mailer->send($email);
        }

        return $this->redirectToRoute('admin_filiere');

    }


 /**
     * @throws TransportExceptionInterface
     */
    public function sendMail(AdminContext $context, FiliereRepository $filiereRepository, MailerInterface $mailer): Response
    {
        $entity = $context->getEntity()->getInstance();
        $user= $this->getUser();
        $filieres = $filiereRepository->findBy(['validation'=>'Approuvé']);
        foreach ($filieres as $filiere){
            if($filiere->getUser()){
                $email = (new Email())
                    ->from('reup@bereup.online')
                    ->to($filiere->getEmailContact())
                    ->subject('Nouveaux articles disponibles')
                    ->html(
                        '<p>Bonjour ' . $filiere->getNomContact() . ',</p>
     <p>Nous vous informons que de nouveaux articles ont été ajoutés récemment à notre inventaire.</p>
     <p>Nous vous invitons à vous connecter à votre espace sur la plateforme Bereup afin de découvrir ces nouveautés.</p>
     <p>Nous restons à votre disposition pour toute information complémentaire.</p>
     <p>Envoyé par '.$user->getPrenom().'</p>
     <p>Cordialement,</p>
     <p><em>L\'équipe RE\'UP</em></p>'
                    );


                $mailer->send($email);
            }
        }

        return $this->render('filiere/mail_sent.html.twig');
    }


        public function configureFields(string $pageName): iterable
        {
            return [
                TextField::new('validation', 'Validation')->setTemplatePath('admin/fields/statut_filiere.html.twig')->hideOnDetail()->hideOnForm(),
                TextField::new('nomStructure', 'Nom'),
                TextField::new('typeStructure', 'Type de structure'),
                TextField::new('typesProjet', 'Types de projet'),
                IntegerField::new('volumeVehicule', 'Volume du véhicule'),
                BooleanField::new('manutention', 'Manutention'),
                TextField::new('adresse', 'Adresse'),
                TextField::new('nomContact', 'Nom du contact'),
                TextField::new('emailContact', 'Email du contact'),
                TextField::new('telephoneContact', 'Téléphone du contact'),
                TextField::new('siteWeb', 'Site Web')->hideOnIndex(),
                TextField::new('linkedin', 'LinkedIn')->hideOnIndex(),
                ArrayField::new('ressources', 'Ressources'),
                TextareaField::new('details', 'Détails')->hideOnIndex(),
            ];
        }
}
