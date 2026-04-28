<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use App\Entity\Filiere;




class SecurityController extends AbstractController
{
    #[Route(path: '/', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
        // }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }
    
     #[Route(path: '/millenium', name: 'app_login_millenium')]
    public function loginmillenium(AuthenticationUtils $authenticationUtils): Response
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
        // }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.millenium.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }
      

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
    
    #[Route('/profil', name: 'app_profil')]
    public function profil(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/profil.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/inscriptionclient', name: 'app_registration')]
    public function registration(): Response
    {
        return $this->render('registration/registration.html.twig'); // Remplacez par le chemin réel de votre fichier Twig
    }
     #[Route('/inscription_filiere', name: 'app_enregistrement', methods: ['GET', 'POST'])]
    public function register(Request $request, EntityManagerInterface $entityManager,MailerInterface $mailer): Response
    {
        if ($request->isMethod('POST')) {

            $structureName = $request->get('structureName');
            $structureType = $request->get('structureType');
            $projectTypes = $request->get('projectTypes');
            $vehicleVolume = $request->get('vehicleVolume');
            $handling = $request->get('handling');
            $address = $request->get('address');
            $contactName = $request->get('contactName');
            $contactEmail = $request->get('contactEmail');
            $contactPhone = $request->get('contactPhone');
            $website = $request->get('website');
            $linkedin = $request->get('linkedin');
            $resources = $request->get('resources');
            $details = $request->get('details');

            $filiere = new Filiere();
            $filiere->setNomStructure($structureName)
                ->setTypeStructure($structureType)
                ->setTypesProjet($projectTypes)
                ->setVolumeVehicule((int) $vehicleVolume)
                ->setManutention((bool) $handling)
                ->setAdresse($address)
                ->setValidation('En cours')
                ->setNomContact($contactName)
                ->setEmailContact($contactEmail)
                ->setTelephoneContact($contactPhone)
                ->setSiteWeb($website)
                ->setLinkedin($linkedin)
                ->setRessources($resources)
                ->setDetails($details);

            $entityManager->persist($filiere);
            $entityManager->flush();
            $email = (new Email())
            ->from('reup@bereup.online')
            ->to('elmaestro230@hotmail.com')
            ->cc('amadousakhirndiaye@gmail.com')
            //->addCc('anais.kagny@bereup.com')
            //->addCc('lamine.kagny@bereup.com')
            ->subject('Nouvelle inscription de filière à valider')
            ->html(
                '<p>Bonjour,</p>
                 <p>Une nouvelle inscription pour la filière <strong>' . $structureName . '</strong> a été reçue. Voici les détails :</p>
                 <ul>
                     <li><strong>Nom de la structure :</strong> ' . $structureName . '</li>
                     <li><strong>Type de structure :</strong> ' . $structureType . '</li>
                     <li><strong>Types de projet :</strong> ' . $projectTypes . '</li>
                     <li><strong>Volume de véhicules :</strong> ' . $vehicleVolume . '</li>
                     <li><strong>Manutention :</strong> ' . ($handling ? 'Oui' : 'Non') . '</li>
                     <li><strong>Adresse :</strong> ' . $address . '</li>
                     <li><strong>Nom du contact :</strong> ' . $contactName . '</li>
                     <li><strong>Email du contact :</strong> ' . $contactEmail . '</li>
                     <li><strong>Téléphone du contact :</strong> ' . $contactPhone . '</li>
                     <li><strong>Détails :</strong> ' . $details . '</li>
                 </ul>
                 <p>Merci de valider cette inscription dès que possible.</p>
                 <p>Cordialement,</p>
                 <p>L\'équipe RE\'UP</p>'
            );

            $mailer->send($email);

            $this->addFlash('success', 'Inscription réussie !');

            return $this->redirectToRoute('app_registration');
        }

        // Display the form (GET request)
        return $this->render('registration/registration.html.twig');
    }
}
