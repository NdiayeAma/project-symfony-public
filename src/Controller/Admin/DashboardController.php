<?php

namespace App\Controller\Admin;


use App\Controller\ClientController;
use App\Entity\Client;
use App\Entity\Donation;
use App\Entity\Filiere;
use App\Repository\ReservationRepository;
use App\Entity\SuiviPhoto;
use App\Service\QrCodeService;
use Endroid\QrCode\QrCode;
use App\Entity\Evenement;
use App\Entity\Hall;
use App\Entity\InfosStand;
use App\Entity\Photosarchives;
use App\Entity\Site;
use App\Entity\Inventaire;
use App\Entity\Suivijournalierstand;
use DateTimeZone;
use App\Entity\Formulairemillenium;
use App\Entity\Reservation;
use App\Entity\User;
use App\Repository\ClientRepository;
use App\Repository\EvenementRepository;
use App\Repository\HallRepository;
use App\Repository\PhotosarchivesRepository;
use App\Repository\SiteRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Constraints\DateTime;
use Symfony\Config\KnpSnappyConfig;
use Twig\Environment;
use Pontedilana\PhpWeasyPrint\Pdf;
use Pontedilana\WeasyprintBundle\WeasyPrint\Response\PdfResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Entity\InventaireCatalogue;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;



#[IsGranted('IS_AUTHENTICATED_FULLY')]
class DashboardController extends AbstractDashboardController
{

    private $domPdf;
    public function __construct(Dompdf $domPdf)
    {
        $this->domPdf = $domPdf;
    }
    #[Route('/accueil-donnees-millenium', name: 'donnees_formulaire_millenium')]
    public function index19(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(FormulairemilleniumCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //

    }
     #[Route('/accueil-suivi-photo', name: 'accueil_suivi_photo')]
    public function redirectionsuiviphoto(): Response
    {


        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(SuiviPhotoCrudController::class)->generateUrl());

   
    }
    #[Route('/rechercheexportmillenium', name: 'app_recherche_export_millenium')]
    public function rechercheexportmillenium(ClientRepository $clientRepository,HallRepository $hallRepository): Response
    {

        return $this->render('accueil/exportformulairemillenium.html.twig');
    }


    #[Route('/visuevenement', name: 'app_visu_evenement')]
    public function redirectvisuevenement(Request $request, EvenementRepository $evenementRepository): Response
    {
        $evenements = $evenementRepository->findAll();

        // Recherche par nom (accent-insensible, pas à la lettre près)
        $search = trim((string) $request->query->get('q', ''));
        if ($search !== '') {
            $normalizedSearch = $this->normalizeString($search);

            $evenements = array_filter($evenements, function (Evenement $evenement) use ($normalizedSearch) {
                $nom = $evenement->getNom() ?? '';
                $normalizedNom = $this->normalizeString($nom);

                return str_contains($normalizedNom, $normalizedSearch);
            });
        }

        // Trier les événements par statut
        $evenementsEnCours = [];
        $evenementsAVenir = [];
        $evenementsPasses = [];
        
        $dateActuelle = new \DateTime();
        
        foreach ($evenements as $evenement) {
            if ($evenement->getDatedebut() <= $dateActuelle && $evenement->getDatefin() >= $dateActuelle) {
                $evenementsEnCours[] = $evenement;
            } elseif ($evenement->getDatedebut() > $dateActuelle) {
                $evenementsAVenir[] = $evenement;
            } else {
                $evenementsPasses[] = $evenement;
            }
        }
        
        return $this->render('accueil/liste_evenements.html.twig', [
            'evenementsEnCours' => $evenementsEnCours,
            'evenementsAVenir' => $evenementsAVenir,
            'evenementsPasses' => $evenementsPasses,
            'search' => $search,
        ]);
    }

    /**
     * Normalise une chaîne pour la recherche : minuscules, suppression approximative des accents.
     */
    private function normalizeString(string $value): string
    {
        $value = mb_strtolower($value, 'UTF-8');

        // Tentative de translittération (réno => reno, etc.)
        if (function_exists('iconv')) {
            $transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
            if ($transliterated !== false) {
                $value = $transliterated;
            }
        }

        // Nettoyage basique
        return preg_replace('/[^a-z0-9]+/', ' ', $value) ?? $value;
    }

    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        //  $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        //  return $this->redirect($adminUrlGenerator->setController(UserCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        return $this->redirectToRoute('app_rediriger_admin');

    }

    #[Route('/admin_acceuil', name: 'admin_acceuil')]
    public function admin_acceuil(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        //  $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        //  return $this->redirect($adminUrlGenerator->setController(UserCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        return $this->render('accueil/choixsuivi.html.twig');

    }
     #[Route('/admin/reservation_crud', name: 'admin_reservation')]
    public function admin_reservation(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(ReservationCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //

    }

    #[Route('/admin/photoarchives', name: 'admin_photoarchives')]
    public function index16(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(PhotosarchivesCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //

    }
    
      #[Route('/admin/filiere', name: 'admin_filiere')]
    public function filiere(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(FiliereCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //

    }

    #[Route('/creerclient', name: 'app_formulaire_client')]
    public function creerclient(SiteRepository $siteRepository): Response
    {
        $site = $siteRepository->findAll();
        return $this->render('client/new.html.twig', [
            'sites' => $site

        ]);
    }
    #[Route('/creerevenement', name: 'app_formulaire_evenement')]
    public function creerevenement(SiteRepository $siteRepository,ClientRepository $clientRepository): Response
    {
        $site = $siteRepository->findAll();
        $clients = $clientRepository->findAll();
        return $this->render('evenement/new.html.twig', [
            'sites' => $site,
            'clients'=>$clients
        ]);
    }
    #[Route('/admin/site', name: 'admin_site')]
    public function index3(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(SiteCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }
    #[Route('/admin/client', name: 'admin_client')]
    public function index2(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(ClientCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }
    #[Route('/admin/evenement', name: 'admin_evenement')]
    public function index9(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(EvenementCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }
    #[\Symfony\Component\Routing\Attribute\Route('/profile-agent', name: 'app_gerer_profill_agent', methods: ['GET'])]
    public function profilegant(Request $request,UserRepository $userRepository,PaginatorInterface $paginator): Response
    {
        $userlocal = $this->getUser()->getUserIdentifier();
        $user= $userRepository->findOneBy(['login'=>$userlocal]);
        $nomautres = $user->getAutres();
        if($nomautres != null){
            $fileNames = $this->getFileNamesArray($nomautres);

        }else{
            $fileNames = null;
        }

        return $this->render('agent/profile.html.twig',[
            'autres' => $fileNames
        ]);
    }
     #[Route('/profile-millenium', name: 'app_infos_millenium', methods: ['GET','POST'])]
    public function profilemillenium(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $password = $request->request->get('password');
            $confirmPassword = $request->request->get('confirm_password');

            if (!$password || !$confirmPassword) {
                $this->addFlash('error', 'Veuillez remplir les deux champs de mot de passe.');
            } elseif ($password !== $confirmPassword) {
                $this->addFlash('error', 'Les mots de passe ne correspondent pas.');
            } else {
                // Hash du mot de passe et mise à jour
                $hashedPassword = $passwordHasher->hashPassword($user, $password);
                $user->setPassword($hashedPassword);
                $entityManager->flush();

                $this->addFlash('success', 'Le mot de passe a été modifié avec succès.');
                return $this->redirectToRoute('app_infos_millenium');
            }
        }

        return $this->render('agent/profilemillenium.html.twig');
    }
    function arrayToFileNames(array $fileNamesArray): string
    {
        // Utiliser implode pour joindre les éléments du tableau en une chaîne de caractères, séparés par des espaces
        $fileNames = implode(' ', $fileNamesArray);

        return $fileNames;
    }
    function getFileNamesArray(string $fileNames): array
    {
        // Utiliser explode pour séparer la chaîne en un tableau de noms de fichiers
        $fileNamesArray = explode(' ', trim($fileNames));

        // Enlever les éléments vides éventuels (au cas où il y a des espaces en trop)
        $fileNamesArray = array_filter($fileNamesArray, fn($value) => !is_null($value) && $value !== '');

        return $fileNamesArray;
    }
    #[Route('/supprimer-document-agent', name: 'app_supprimer_document')]
    public function suppressiondonneesagent(Request $request,UserRepository $userRepository,EntityManagerInterface $entityManager): Response
    {

        $userlogin = $request->request->get('id');
        $user = $userRepository->findOneBy(['id'=>$userlogin]);
        $document = $request->request->get('document');
        $nomsautres = $user->getAutres();
        if($nomsautres != null){
            $tableaudesnoms = $this->getFileNamesArray($nomsautres);
        }
        else{
            $tableaudesnoms = [];
        }



        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';

        if ( $document == 'rib'){

            $ancienRib = $user->getRib();
            if ($ancienRib) {
                $ancienRibPath = $uploadDirectory . '/' . $ancienRib;
                if (file_exists($ancienRibPath)) {
                    unlink($ancienRibPath);
                }
            }

            $user->setRib(null);
        }


        if ($document == 'photo') {

            $anciennephoto = $user->getPhoto();
            if ($anciennephoto) {
                $ancienRibPath = $uploadDirectory . '/' . $anciennephoto;
                if (file_exists($ancienRibPath)) {
                    unlink($ancienRibPath);
                }
            }

            $user->setPhoto(null);
        }
        if ($document == 'permis') {
            $anciennepermis = $user->getPhoto();
            if ($anciennepermis) {
                $ancienRibPath = $uploadDirectory . '/' . $anciennepermis;
                if (file_exists($ancienRibPath)) {
                    unlink($ancienRibPath);
                }
            }

            $user->setPermis(null);
        }else{
            foreach ($tableaudesnoms as $cle => $tableaudesnom ){
                if($tableaudesnom == $document){
                    unset($tableaudesnoms[$cle]);
                    $ancienRibPath = $uploadDirectory . '/' . $document;
                    if (file_exists($ancienRibPath)) {
                        unlink($ancienRibPath);
                    }
                    $user->setAutres($this->arrayToFileNames($tableaudesnoms));
                    break;
                }
            }

        }


        $entityManager->persist($user);
        $entityManager->flush();
        return $this->redirectToRoute('app_gerer_profill_agent');
    }
    #[\Symfony\Component\Routing\Attribute\Route('/submit-donneesagent', name: 'app_submit_donnees_agent')]
    public function formulairedonneesagent(Request $request,UserRepository $userRepository,EntityManagerInterface $entityManager): Response
    {

        $userlogin = $request->request->get('id');
        $user = $userRepository->findOneBy(['id'=>$userlogin]);

        // Récupérer les données du formulaire
        $nom = $request->request->get('nom');
        $prenom = $request->request->get('prenom');

        $user->setNom($nom);
        $user->setPrenom($prenom);

        $datedenaissance1 = $request->request->get('datedenaissance');
        $datedenaissance = \DateTime::createFromFormat('Y-m-d', $datedenaissance1);

        $user->setDatedenaissance($datedenaissance);

        $lieudenaissance = $request->request->get('lieudenaissance');
        $adresse = $request->request->get('adresse');
        $contact = $request->request->get('contact');
        $rib = $request->files->get('rib');

        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';

        if ($rib != null){


            $nomrib = uniqid() . '.' . $rib->guessExtension();
            // Déplacer le fichier téléchargé vers le dossier de destination
            $rib->move(
                $uploadDirectory,
                $nomrib
            );
            $user->setRib($nomrib);
            $user->setRib($nomrib);
        }
        $siret = $request->request->get('siret');

        $user->setSiret($siret);
        $securiteSociale = $request->request->get('securite_sociale');
        $user->setSecuritesociale($securiteSociale);
        $email = $request->request->get('email');
        $user->setEmail($email);
        $contactUrgence = $request->request->get('contact_urgence');
        $user->setContacturgence($contactUrgence);
        $contactUrgenceTel = $request->request->get('contact_urgence_tel');
        $user->setContacturgencetel($contactUrgenceTel);
        $photo = $request->files->get('photo');

        if ($photo != null) {
            $nomphoto = uniqid() . '.' . $photo->guessExtension();
            // Déplacer le fichier téléchargé vers le dossier de destination
            $photo->move(
                $uploadDirectory,
                $nomphoto
            );
            $user->setPhoto($nomphoto);
        }
        $permis = $request->files->get('permis');
        if ($permis != null) {

            $nompermis = uniqid() . '.' . $permis->guessExtension();
            // Déplacer le fichier téléchargé vers le dossier de destination
            $permis->move(
                $uploadDirectory,
                $nompermis
            );
            $user->setPermis($nompermis);
        }
        $autres = $request->files->get('autres');
        $nomautres='';
        if($autres != null){
            foreach ($autres as $uploadedFile) {
                // Vérifier si le fichier a bien été téléchargé

                // Générer un nom unique pour le fichier
                $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();

                $uploadedFile->move(
                    $uploadDirectory,
                    $newFilename
                );
                $nomautres .= $newFilename . ' ';
            }
            $user->setAutres($nomautres);
        }




        $user->setLieudenaissance($lieudenaissance);
        $user->setAdresse($adresse);
        $user->setContact($contact);
        $entityManager->persist($user);
        $entityManager->flush();

        return $this->redirectToRoute('app_gerer_profill_agent');

    }

    #[Route('/modification-donneesagent', name: 'app_modification_donnees_agent')]
    public function modificationdonneesagent(Request $request,UserRepository $userRepository,EntityManagerInterface $entityManager): Response
    {

        $userlogin = $request->request->get('id');
        $user = $userRepository->findOneBy(['id' => $userlogin]);

        $rib = $request->files->get('rib');


        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';

        if ($rib != null) {

            $ancienRib = $user->getRib();
            if ($ancienRib) {
                $ancienRibPath = $uploadDirectory . '/' . $ancienRib;
                if (file_exists($ancienRibPath)) {
                    unlink($ancienRibPath);
                }
            }
            $nomrib = uniqid() . '.' . $rib->guessExtension();
            // Déplacer le fichier téléchargé vers le dossier de destination
            $rib->move(
                $uploadDirectory,
                $nomrib
            );
            $user->setRib($nomrib);
        }

        $photo = $request->files->get('photo');

        if ($photo != null) {

            $anciennephoto = $user->getPhoto();
            if ($anciennephoto) {
                $ancienRibPath = $uploadDirectory . '/' . $anciennephoto;
                if (file_exists($ancienRibPath)) {
                    unlink($ancienRibPath);
                }
            }
            $nomphoto = uniqid() . '.' . $photo->guessExtension();
            // Déplacer le fichier téléchargé vers le dossier de destination
            $photo->move(
                $uploadDirectory,
                $nomphoto
            );
            $user->setPhoto($nomphoto);
        }
        $permis = $request->files->get('permis');
        if ($permis != null) {
            $anciennepermis = $user->getPhoto();
            if ($anciennepermis) {
                $ancienRibPath = $uploadDirectory . '/' . $anciennepermis;
                if (file_exists($ancienRibPath)) {
                    unlink($ancienRibPath);
                }
            }
            $nompermis = uniqid() . '.' . $permis->guessExtension();
            // Déplacer le fichier téléchargé vers le dossier de destination
            $permis->move(
                $uploadDirectory,
                $nompermis
            );
            $user->setPermis($nompermis);
        }

        $autredoc = $request->files->get('autredoc');
        $ancienautre =  $request->request->get('nomautre');

        if ($autredoc != null) {

            $nomsautres = $user->getAutres();
            $tableaudesnoms = $this->getFileNamesArray($nomsautres);
            $nouveaunomautre = uniqid() . '.' . $autredoc->guessExtension();
            // Déplacer le fichier téléchargé vers le dossier de destination
            $autredoc->move(
                $uploadDirectory,
                $nouveaunomautre
            );

            foreach ($tableaudesnoms as $cle => $tableaudesnom) {

                if ($tableaudesnom == $ancienautre) {
                    $tableaudesnoms[$cle]= $nouveaunomautre;
                    $ancienRibPath = $uploadDirectory . '/' . $ancienautre;
                    if (file_exists($ancienRibPath)) {
                        unlink($ancienRibPath);
                    }
                    $user->setAutres($this->arrayToFileNames($tableaudesnoms));
                    break;
                }
            }

        }




        $entityManager->persist($user);
        $entityManager->flush();
        return $this->redirectToRoute('app_gerer_profill_agent');

    }
    private function base64EncodeImage($imagePath)
    {
        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
        $imageData = file_get_contents($imagePath);
        return 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
    }


    #[\Symfony\Component\Routing\Attribute\Route('/pageFichierPersonnel', name: 'pageFichierPersonnel')]
    public function Pagefichierpersonnel(Request $request,UserRepository $userRepository,PaginatorInterface $paginator): Response
    {
        return $this->render('agent/pageFichierPersonnel.html.twig');
    }
    #[\Symfony\Component\Routing\Attribute\Route('/pageagentspourdoc', name: 'pageagentspourdoc')]
    public function listeagentsavecdocs(Request $request,UserRepository $userRepository,PaginatorInterface $paginator): Response
    {

        $listeusers = $userRepository->findUsers('ROLE_AGENT');


        return $this->render('agent/listeagents.html.twig',[
            'agents' => $listeusers,
        ]);
    }

    #[\Symfony\Component\Routing\Attribute\Route('/formulairesite', name: 'app_site_form_site', methods: ['GET', 'POST'])]
    public function nouvform(Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->render('site/new.html.twig', [

        ]);
    }



    #[Route('/supprimer-evenement/{id}', name: 'app_evenement_delete_custom', methods: ['GET','POST'])]
    public function deleteevenement(Request $request, Evenement $evenement, EntityManagerInterface $entityManager): Response
    {
        $client= $evenement->getLeclient();
        $leshalls =$evenement->getLeshalls();
        $lessites =  $evenement->getSites();


        $client->removeEvenement($evenement);
        if(!$lessites->isEmpty()){

            foreach ($lessites as $site){
                $evenement->removeSite($site);
            }

        }

        if(!$leshalls->isEmpty()){

            foreach ($leshalls as $hall){
                $evenement->removeLeshall($hall);
            }

        }
        $entityManager->remove($evenement);
        $entityManager->flush();


        return $this->redirectToRoute('admin_evenement', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/admin/inventaire', name: 'admin_inventaire')]
    public function inventaire(): Response
    {

        // Option 1. You can make your dashboard redirect to some common page of your backend

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(InventaireCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirect('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //

    }

    #[Route('/admin/inventaire-catalogue', name: 'admin_inventaire_catalogue')]
    public function inventaireCatalogue(): Response
    {
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(InventaireCatalogueCrudController::class)->generateUrl());
    }



     public function configureDashboard(): Dashboard
    {
        $imageUrl = '/images/logoreuptrans.png';
        $imageUrl2 = '/images/logoreuptransblanc.png';
        $imageTag = <<<HTML
<style>
.logo-light, .logo-dark {
    height: 65px;
}
.logo-dark {
    display: none;
}
body.ea-dark .logo-dark {
    display: inline-block;
}
body.ea-dark .logo-light {
    display: none;
}
</style>
<img src="{$imageUrl}" class="logo-light" alt="Logo clair">
<img src="{$imageUrl2}" class="logo-dark" alt="Logo sombre">
HTML;
        return Dashboard::new()
            ->setTitle($imageTag);
    }

    #[Route('/modification-photo', name: 'app_modification_photo_inventaire')]
    public function modificationphotoinventaire(Request $request,PhotosarchivesRepository $photosarchivesRepository,EntityManagerInterface $entityManager): Response
    {

        $idphotoarchive = $request->request->get('id');
        $photoarchive = $photosarchivesRepository->findOneBy(['id' => $idphotoarchive]);
        $nouvellephoto = $request->files->get('photoproduit');


        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';

        if ($photoarchive) {
            $ancienphotoPath = $uploadDirectory . '/' . $photoarchive->getNom();
            if (file_exists($ancienphotoPath)) {
                unlink($ancienphotoPath);
            }
        }
        $nouveaunomphoto = uniqid() . '.' . $nouvellephoto->guessExtension();
        // Déplacer le fichier téléchargé vers le dossier de destination
        $nouvellephoto->move(
            $uploadDirectory,
            $nouveaunomphoto
        );
        $photoarchive->setNom($nouveaunomphoto);
        $entityManager->persist($photoarchive);
        $entityManager->flush();
        return $this->redirectToRoute('admin_inventaire');


    }
    #[Route('/ajouter-inventaire', name: 'app_ajouter_inventaire')]
    public function submitForm(Request $request, EntityManagerInterface $em, SiteRepository $siteRepository, EvenementRepository $evenementRepository): Response
    {
        $longueur = $request->request->get('longueur');
        $largeur = $request->request->get('largeur');
        $hauteur = $request->request->get('hauteur');
        $diametre = $request->request->get('diametre');
        $designation = $request->request->get('designation');
        $photoproduit = $request->files->all('photoproduit');
        $uniteDiametre = $request->request->get('unite-diametre');
        $materiaux = $request->request->get('materiaux');
        $color1 = $request->request->get('color1');
        $marque = $request->request->get('marque');
        $poids = $request->request->get('poids');
        $etat = $request->request->get('etat');
        $description = $request->request->get('description');
        

        // Données du diagnostic
        $conditionnement = $request->request->get('conditionnement');
        $risquesPrecautions = $request->request->get('risquesPrecautions');

        // Données des actions
        $etape = $request->request->get('etape');
        $quantite = $request->request->get('quantite');
        $uniteQuantite = $request->request->get('unite-quantite');
        $actions = $request->request->get('actions');
        $localisation = $request->request->get('localisation');
        $evenement = $request->request->get('evenement');
        $categorie = $request->request->get('categorie');
        $dateTime = new \DateTime('now', new DateTimeZone('Europe/Paris'));
        $dateTime->setTime(0,0,0);


        // Traitement des données
        $product = new Inventaire();
        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';
        foreach ($photoproduit as $uploadedFile) {
            // Générer un nom unique pour le fichier
            $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();
            $photo = new Photosarchives();
            $photo->setNom($newFilename);
            $photo->setDateupload($dateTime);
            $photo->setInventaire($product);
            $product->addImage($photo);

            // Déplacer le fichier téléchargé vers le dossier de destination
            $uploadedFile->move(
                $uploadDirectory,
                $newFilename
            );

            $em->persist($photo);

        }
        $product->setLongueur($longueur);
        $product->setLargeur($largeur);
        $product->setHauteur($hauteur);
        $product->setDiametre($diametre);
       
        $product->setUniteDiametre($uniteDiametre);
        $product->setMateriaux($materiaux);
        $product->setColor1($color1);
        $product->setMarque($marque);
        $product->setDesignation($designation);
        $product->setEtat($etat);
        if ( $poids == null) 
        {
            $product->setPoids(0);
        }else 
        {
            $product->setPoids($poids);
        }
        
        $product->setDescription($description);

        $product->setConditionnement($conditionnement);
        $product->setRisquesPrecautions($risquesPrecautions);

        $product->setEtape($etape);
        $product->setQuantite($quantite);
        $product->setUniteQuantite($uniteQuantite);
        $product->setActions($actions);
        $product->setLocalisation($localisation);
        if ($categorie !== null) {
            $product->setCategorie($categorie);
        }
        $site = $siteRepository->find($localisation);
        $evenement = $evenementRepository->find($evenement);
        $product = $product->setProvenance($evenement);
        $product->setSite($site);

        // Sauvegarde du produit dans la base de données
        $em->persist($product);
        $em->flush();


        return $this->redirectToRoute('admin_inventaire');

    }

 #[Route('/modifier_reservation/{id}', name: 'app_reservation_update', methods: ['GET', 'POST'])]
    public function modifierreservation(Reservation $reservation,Request $request,QrCodeService $qrCodeService,MailerInterface $mailer, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            if ($reservation->getStatut()=='Approuvé') {
                $inventaire = $reservation->getInventaire();
                $quantiteReservee = (int)$request->request->get('quantiteReservee');
                $quantiteReserveeavant = (int)$request->request->get('quantiteReserveeavant');
                $diff = $quantiteReservee - $quantiteReserveeavant;
                if ($diff > 0 &&  $diff <= $inventaire->getQuantite() || $diff<0) {
                    $reservation->setQuantiteReservee($quantiteReservee);
                    $reservation->setDateDebut(new \DateTime($request->request->get('dateDebut')));
                    $reservation->setDateFin(new \DateTime($request->request->get('dateFin')));
                    $reservation->setStatut($request->request->get('statut'));
                    $inventaire->setQuantite($inventaire->getQuantite() - ($quantiteReservee - $quantiteReserveeavant));
                    $reservation->setToken(uniqid());
                    $reservation->setDatecollecte(new \DateTime('now'));
                    $em->flush();
                    $imagePath2 = $this->getParameter('kernel.project_dir') . '/public/images/logoreuptrans.png';
                    $base64Image2 = $this->base64EncodeImage($imagePath2);
                    $qrCode = $qrCodeService->createQrCode("https://bereup.online/attestation/" . $reservation->getToken());
                    $html = $this->renderView('attestation/index.html.twig', [
                        'reservation' => $reservation,
                        'qr_code'=>$qrCode,
                        'base64Image2'=>$base64Image2
                    ]);
                    $options = new Options();
                    $options->set('defaultFont', 'Arial');
                    $options->set('isHtml5ParserEnabled', true);
                    $options->set('isRemoteEnabled', true);

                    $dompdf = new Dompdf($options);
                    $dompdf->loadHtml($html);
                    $dompdf->render();

                    $pdfOutput = $dompdf->output();
                    $filename = 'Attestation_' . $reservation->getFiliere()->getNomStructure() . '.pdf';
                    $tempPath = sys_get_temp_dir() . '/' . $filename;
                    file_put_contents($tempPath, $pdfOutput);

                    if (!file_exists($tempPath)) {
                        throw new \Exception("Le fichier PDF n’a pas été généré correctement : $tempPath");
                    }

                    $email = (new Email())
                        ->from('reup@bereup.online')
                        ->to($reservation->getFiliere()->getEmailContact())
                        ->subject('Confirmation de collecte – Attestation ci-jointe')
                        ->html('
    <p>Bonjour ' . $reservation->getFiliere()->getNomContact() . ',</p>
    <p>Nous vous informons que votre réservation a été <strong>collectée avec succès</strong>.</p>
    <p>Vous trouverez en pièce jointe l’attestation officielle de cette collecte.</p>
    <p>Cordialement,<br><em>L’équipe RE\'UP</em></p>
')

                        ->attachFromPath($tempPath, 'Attestation.pdf', 'application/pdf');
                    try {
                        $mailer->send($email);
                    } catch (\Throwable $e) {
                    }

                    return $this->render('filiere/modification_acceptee.html.twig');
                }
                return $this->render('filiere/modification_refusee.html.twig');

            }
            return $this->render('filiere/warning_modification.html.twig');

        }

        return $this->render('filiere/modifier_reservation.html.twig', [
            'reservation' => $reservation
        ]);
    }
    #[Route('/maintenir_reservation/{id}', name: 'app_reservation_maintien', methods: ['GET', 'POST'])]
    public function maintenirreservation(Reservation $reservation,QrCodeService $qrCodeService,Request $request, EntityManagerInterface $em,MailerInterface $mailer): Response
    {
        if ($reservation->getStatut()=='Approuvé') {
            // Récupérer la signature si elle existe
            $signature = $request->request->get('signature');
            $commentaires = $request->request->get('commentaires');
            
            // Stocker la signature dans la réservation (si vous avez un champ pour cela)
            // $reservation->setSignature($signature);
            // $reservation->setCommentaires($commentaires);
            
            $reservation->setStatut('Collecté');
            $em->flush();
                    $imagePath = $this->getParameter('kernel.project_dir') . '/public/images/reuplogo.png';
                    $base64Image = $this->base64EncodeImage($imagePath);
                    $imagePath2 = $this->getParameter('kernel.project_dir') . '/public/images/logoreup.png';
                    $base64Image2 = $this->base64EncodeImage($imagePath2);
                    $qrCode = $qrCodeService->createQrCode("https://bereup.online/attestation/" . $reservation->getToken());
                    $html = $this->renderView('attestation/index.html.twig', [
                        'reservation' => $reservation,
                        'qr_code'=>$qrCode,
                        'base64Image'=>$base64Image,
                        'base64Image2'=>$base64Image2,
                        'signature' => $signature
                    ]);
                    $options = new Options();
                    $options->set('defaultFont', 'Arial');
                    $options->set('isHtml5ParserEnabled', true);
                    $options->set('isRemoteEnabled', true);

                    $dompdf = new Dompdf($options);
                    $dompdf->loadHtml($html);
                    $dompdf->render();

                    $pdfOutput = $dompdf->output();
                    $filename = 'Attestation_' . $reservation->getFiliere()->getNomStructure() . '.pdf';
                    $tempPath = sys_get_temp_dir() . '/' . $filename;
                    file_put_contents($tempPath, $pdfOutput);

                    if (!file_exists($tempPath)) {
                        throw new \Exception("Le fichier PDF n’a pas été généré correctement : $tempPath");
                    }

                    $email = (new Email())
                        ->from('reup@bereup.online')
                        ->to($reservation->getFiliere()->getEmailContact())
                        ->subject('Confirmation de collecte – Attestation ci-jointe')
                        ->html('
    <p>Bonjour ' . $reservation->getFiliere()->getNomContact() . ',</p>
    <p>Nous vous informons que votre réservation a été <strong>collectée avec succès</strong>.</p>
    <p>Vous trouverez en pièce jointe l’attestation officielle de cette collecte.</p>
    <p>Cordialement,<br><em>L’équipe RE\'UP</em></p>
')

                        ->attachFromPath($tempPath, 'Attestation.pdf', 'application/pdf');
                    try {
                        $mailer->send($email);
                    } catch (\Throwable $e) {
                    }
            return $this->render('filiere/modification_acceptee.html.twig');

        }
        return $this->render('filiere/warning_modification.html.twig');

    }
      
       #[Route('/attestation/{token}', name: 'app_attestation')]
    public function attestation(ReservationRepository $reservationRepository,string $token): Response
    {
        $reservation = $reservationRepository->findOneBy(['token' => $token]);

        if (!$reservation) {
            return $this->render('filiere/attestation_invalide.html.twig');
        }

        return $this->render('filiere/attestation_valide.html.twig');
        /*
        return $this->render('attestation/index.html.twig', [
            'controller_name' => 'AttestationController',
        ]);
        */
    }
    public function configureMenuItems(): iterable
    {
        $user = $this->getUser();
        if($user) {

        $roles = $user->getRoles();

        foreach($roles as $role){
            if($role==='ROLE_ADMIN'){

                yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

                //yield MenuItem::linkToRoute('Suivi-photo', 'fa fa-pencil-square-o','app_suiviphotocentredetri');
                //yield MenuItem::linkToRoute('Reporting photos', 'fa fa-picture-o','app_recherche_photosuivi');

                yield MenuItem::linkToCrud('Suivis Photos', 'fa fa-camera', SuiviPhoto::class);

                //  yield MenuItem::linkToRoute('Agent', 'fa fa-address-card','pageagentspourdoc');
                //               yield MenuItem::linkToRoute('Inventaire', 'fa fa-shopping-basket','app_show_inventaire');
                yield MenuItem::linkToCrud('Inventaire', 'fa fa-shopping-basket',Inventaire::class);
                //yield MenuItem::linkToCrud('Inventaire Catalogue', 'fa fa-list-alt', InventaireCatalogue::class);
                yield MenuItem::linkToCrud('reservation', 'fa fa-shopping-basket',Reservation::class);

                yield MenuItem::linkToCrud('Client', 'fa fa-user',Client::class);
                yield MenuItem::linkToCrud('Evenement', 'fa fa-calendar',Evenement::class);
                yield MenuItem::linkToCrud('Donation', 'fa fa-gift',Donation::class);

                //yield MenuItem::linkToCrud('Suivi', 'fa fa-pencil-square-o',Suivi::class);
                yield MenuItem::linkToCrud('Site', 'fa fa-map-marker',Site::class);
                yield MenuItem::linkToCrud('Photo', 'fa fa-picture-o',Photosarchives::class);
                // yield MenuItem::linkToCrud('Materiels', 'fa fa-archive',Materiels::class);
                yield MenuItem::linkToCrud('Filière', 'fa fa-address-card',Filiere::class);
                yield MenuItem::linkToCrud('Stand', 'fa fa-store',InfosStand::class);
                yield MenuItem::linkToCrud('Suivi journalier stand', 'fa-solid fa-clipboard-check',Suivijournalierstand::class);
                yield MenuItem::linkToRoute('Retour accueil','fa fa-arrow-left','app_accueil');
                break;

            }
            elseif ($role==='ROLE_MILLENIUM'){
                //yield MenuItem::linkToRoute('Export','fa fa-pencil-square-o','app_recherche_export_millenium');
                yield MenuItem::linkToCrud('Données', 'fa fa-recycle',Formulairemillenium::class);
                yield MenuItem::linkToRoute('Utilisateur', 'fa fa-user', 'app_infos_millenium');

            }elseif ($role==='ROLE_AGENT'){
                yield MenuItem::linkToCrud('Suivis Photos', 'fa fa-camera', SuiviPhoto::class);
                yield MenuItem::linkToCrud('Suivi journalier stand', 'fa-solid fa-clipboard-check',Suivijournalierstand::class);
                yield MenuItem::linkToRoute('Retour accueil','fa fa-arrow-left','app_accueil');
                

            }
             elseif ($role == 'ROLE_FILIERE'){
                yield MenuItem::linkToCrud('Inventaire', 'fa fa-shopping-basket',Inventaire::class);

            }
        }
                }
                 else{}

        //yield MenuItem::linkToRoute('Retour accueil','fa fa-arrow-left','app_accueil');




        // yield MenuItem::linkToCrud('The Label', 'fas fa-list', EntityClass::class);
    }
}

