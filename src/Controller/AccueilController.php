<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Evenement;
use App\Entity\Hall;
use App\Entity\Photosarchives;
use App\Entity\Site;
use App\Entity\Documents;
use App\Entity\User;
use App\Entity\Formulairemillenium;
use App\Repository\UserRepository;
use Cassandra\Time;
use DateTimeZone;

use App\Form\SiteType;
use App\Repository\ClientRepository;
use App\Repository\EvenementRepository;
use App\Repository\DonationRepository;
use App\Repository\HallRepository;
use App\Repository\SiteRepository;
use App\Service\PdfService;
use Container6xLJ7iO\getPdfServiceService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Validator\Constraints\DateTime;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use function PHPUnit\Framework\equalTo;
use App\Entity\Donation;
use App\Form\DonationType;


#[IsGranted('IS_AUTHENTICATED_FULLY')]
class AccueilController extends AbstractController
{
  
    #[Route('/accueil', name: 'app_accueil')]
    public function index(EvenementRepository $evenementRepository): Response
    {
        $salutation = $this->getSalutation();

        $now = new \DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
        $evenementsDuJour = $evenementRepository->findEventsForHome($now);

        return $this->render('accueil/accueil.html.twig', [
            'salutation' => $salutation,
            'evenementsDuJour' => $evenementsDuJour,
        ]);
    }
       #[Route('/formulaire-millenium', name: 'forumulaire_millenium')]
       public function ajouterformulairemillenium(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
       {
           if ($request->isMethod('POST')) {
               // Récupérer les données du formulaire
               $user = $this->getUser();
               $date = $request->request->get('date');
               $site = $request->request->get('site');
               $salon = $request->request->get('salon');
               $hall = $request->request->get('hall');
               $photos = $request->files->get('photo');
               $dateTime = new \DateTime('now', new DateTimeZone('Europe/Paris'));
               $dateTime->setTime(0, 0, 0);
   
               if ($site == null) {
                   $site = $request->request->get('other_site'); // Prendre la valeur saisie
               }
   
               $formulaire = new FormulaireMillenium();
               $formulaire->setDate(new \DateTime($date));
               $formulaire->setSite($site);
               $formulaire->setSalon($salon);
               $formulaire->setAuteur($user);
               $formulaire->setHall($hall);
   
               if ($photos) {
                   foreach ($photos as $matiere => $photoparmatiere) {
                       foreach ($photoparmatiere as $photo) {
                           $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';
                           $newFilename = uniqid() . '.' . $photo->guessExtension();
   
                           // Créer une nouvelle entité Photosarchives
                           $photoArchive = new Photosarchives();
                           $photoArchive->setNom($newFilename);
                           $photoArchive->setTitre($matiere);
                           $photoArchive->setDateupload($dateTime);
                           $photoArchive->setFormulaireMillenium($formulaire);
   
                           // Ajouter la photo à la collection du formulaire
                           $formulaire->addImage($photoArchive);
                           $photo->move($uploadDirectory, $newFilename);
   
                           // Persister la photo
                           $entityManager->persist($photoArchive);
                       }
                   }
               }
   
               $matieres = [
                   'dr' => [
                       'nombre' => 'drNombre',
                       'typeContenant' => 'drTypeContenant',
                       'poids' => 'drPoids'
                   ],
                   'bois' => [
                       'nombre' => 'boisNombre',
                       'typeContenant' => 'boisTypeContenant',
                       'poids' => 'boisPoids'
                   ],
                   'moquette' => [
                       'nombre' => 'moquetteNombre',
                       'typeContenant' => 'moquetteTypeContenant',
                       'poids' => 'moquettePoids'
                   ],
                   'carton' => [
                       'nombre' => 'cartonNombre',
                       'typeContenant' => 'cartonTypeContenant',
                       'poids' => 'cartonPoids'
                   ],
                   'papierCatalogues' => [
                       'nombre' => 'papierCataloguesNombre',
                       'typeContenant' => 'papierCataloguesTypeContenant',
                       'poids' => 'papierCataloguesPoids'
                   ],
                   'verre' => [
                       'nombre' => 'verreNombre',
                       'typeContenant' => 'verreTypeContenant',
                       'poids' => 'verrePoids'
                   ],
                   'plastiqueSouple' => [
                       'nombre' => 'plastiqueSoupleNombre',
                       'typeContenant' => 'plastiqueSoupleTypeContenant',
                       'poids' => 'plastiqueSouplePoids'
                   ],
                   'bouteillePlastique' => [
                       'nombre' => 'bouteillePlastiqueNombre',
                       'typeContenant' => 'bouteillePlastiqueTypeContenant',
                       'poids' => 'bouteillePlastiquePoids'
                   ],
                   'canettes' => [
                       'nombre' => 'canettesNombre',
                       'typeContenant' => 'canettesTypeContenant',
                       'poids' => 'canettesPoids'
                   ],
                   'metal' => [
                       'nombre' => 'metalNombre',
                       'typeContenant' => 'metalTypeContenant',
                       'poids' => 'metalPoids'
                   ],
                   'cotonGratte' => [
                       'nombre' => 'cotonGratteNombre',
                       'typeContenant' => 'cotonGratteTypeContenant',
                       'poids' => 'cotonGrattePoids'
                   ],
                   'gravats' => [
                       'nombre' => 'gravatsNombre',
                       'typeContenant' => 'gravatsTypeContenant',
                       'poids' => 'gravatsPoids'
                   ],
                   'biodechets' => [
                       'nombre' => 'biodechetsNombre',
                       'typeContenant' => 'biodechetsTypeContenant',
                       'poids' => 'biodechetsPoids'
                   ],
                   'troisF' => [
                       'nombre' => 'troisFNombre',
                       'typeContenant' => 'troisFTypeContenant',
                       'poids' => 'troisFPoids'
                   ],
                   'autres' => [
                       'nombre' => 'autresNombre',
                       'typeContenant' => 'autresTypeContenant',
                       'poids' => 'autresPoids'
                   ],
               ];
   
               // Boucle sur chaque matière pour appeler les setters dynamiquement
               foreach ($matieres as $matiere => $props) {
                   $matierechoisieounon = $request->request->get($matiere);
                   if ($matiere === 'autres'){
                    $matiereautres = $request->request->get('autres');
                    $formulaire->{'set' . ucfirst($matiere)}($matiereautres);
                   }
                   else{
                    $formulaire->{'set' . ucfirst($matiere)}($matiere);
                   }
                   $formulaire->{'set' . ucfirst($props['nombre'])}((int)$request->request->get($props['nombre']));
                   $typeContenant = $request->request->get($props['typeContenant']);
                   if ($typeContenant === 'autres') {
                       $typeContenant = $request->request->get($matiere . 'TypeContenantAutre');
                   }
                   $formulaire->{'set' . ucfirst($props['typeContenant'])}($typeContenant);
                   $formulaire->{'set' . ucfirst($props['poids'])}($request->request->get($props['poids']) !== null ? (float)$request->request->get($props['poids']) : null);
               }
   
               $entityManager->persist($formulaire);
               $entityManager->flush();
   
               $this->addFlash('success', 'Formulaire millenium ajouté avec succès');
               return $this->redirectToRoute('app_show_formulaire_millenium');
           }
   
           return $this->render('accueil/formulairemillenium.html.twig');
       }
    #[Route('/formulaire-millenium', name: 'app_show_formulaire_millenium')]
    public function formulairemillenium(SiteRepository $siteRepository): Response
    {
        $sites = $siteRepository->findAll();
        return $this->render('accueil/formulairemillenium.html.twig', ['sites'=>$sites
        ]);
    }
    
 #[Route('/email')]
public function sendEmail(MailerInterface $mailer): Response
{
    $email = (new Email())
        ->from('reup@bereup.online')
        ->to('elmaestro230@hotmail.com')
        //->cc('amadousakhirndiaye@gmail.com')
        //->bcc('bcc@example.com')
        //->replyTo('fabien@example.com')
        //->priority(Email::PRIORITY_HIGH)
        ->subject('Test de reservation')
        ->text('Confirmation de reservation')
        ->html('<p>Vous avez reservé blablbla hehe</p>');

    $mailer->send($email);

    // Retourner une réponse après l'envoi du mail
    return new Response('Email envoyé avec succès');
}
 
  #[Route('/handlesuiviphotocentredetri', name: 'handlesuiviphotocentredetri', methods: ['GET', 'POST'])]
public function handleForm(EntityManagerInterface $entityManager, Request $request, SluggerInterface $slugger): Response
{
    if ($request->isMethod('POST')) {
    $formData = $request->request->all();
    $files = $request->files->all();
    $dateTime = new \DateTime('now', new \DateTimeZone('Europe/Paris'));
    $dateTime->setTime(0, 0, 0);

    $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';

    foreach ($files as $key => $fileArray) {
        if (is_array($fileArray)) {
            foreach ($fileArray as $file) {
                if ($file) {
                    $commentKey = 'commentaire' . $key;
                    $titreKey = 'titre' . $key;
                    $titre = $formData[$titreKey] ?? '';

                    if ($titre === 'other') {
                        $otherTitreKey = 'otherTitre' . $key;
                        $titre = $formData[$otherTitreKey] ?? '';
                    }
                    $commentaire = $formData[$commentKey] ?? '';
                    $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename . '-' . uniqid() . '.' . $file->guessExtension();

                    $photo = new Photosarchives();
                    $photo->setNom($newFilename);
                    $photo->setTitre($titre);
                    $photo->setDateupload($dateTime);
                    $photo->setCommentaire($commentaire);

                    // Déplacer le fichier téléchargé vers le dossier de destination
                    $file->move(
                        $uploadDirectory,
                        $newFilename
                    );

                    $entityManager->persist($photo);
                }
            }
        }
    }
    $entityManager->flush();
}

    return $this->redirectToRoute('app_suiviphotocentredetri'); // Redirect to avoid form resubmission
}
#[Route('/show-inventaire', name: 'app_show_inventaire')]
    public function inventaire(SiteRepository $siteRepository, EvenementRepository $evenementRepository): Response
    {
        $sites = $siteRepository->findAll();
        $evenement = $evenementRepository->findAll();
        return $this->render('accueil/showinventaire.html.twig', [
            'sites'=>$sites,
            'evenements'=>$evenement

        ]);
    }

       #[Route('/graphe', name: 'app_graphecentre')]
    public function testgraphe(ChartBuilderInterface $chartBuilder,SuiviRepository $suiviRepository): Response
    {
        // Fonction désactivée - Centre de tri supprimé
        return $this->render('accueil/graphecentre.html.twig', [
            'chart' => null,
        ]);
        
        // Récupérer les données depuis le repository
        $data = [];

        // Initialisation des tableaux pour les labels et les datasets
        $labels = [];
        $datasets = [];
        foreach ($data as $item) {
            $centreNom = $item['centre_nom'];
            if (!in_array($centreNom, $labels)) {
                $labels[] = $centreNom;
            }
        }

        // Parcourir les données récupérées
        foreach ($data as $item) {
            $centreNom = $item['centre_nom'];
            $flux = $item['flux'];
            $nbDeContenants = $item['nb_de_contenants'];

            // Si le centre de tri n'est pas encore dans les labels, l'ajouter


            // Vérifier si le dataset pour ce flux existe déjà, sinon le créer
            if (!isset($datasets[$flux])) {
                // Initialiser les données du dataset avec des zéros pour tous les centres de tri connus
                $datasets[$flux] = [
                    'label' => $flux,
                    'backgroundColor' => $this->getColorForFlux($flux),
                    'data' => array_fill(0, count($labels), 0)
                ];
            }

            // Trouver l'index du centre de tri dans le tableau des labels
            $index = array_search($centreNom, $labels);

            // Ajouter le nombre de contenants à l'index correspondant dans le dataset du flux
            $datasets[$flux]['data'][$index] += $nbDeContenants;
        }

        // Convertir les datasets en un tableau indexé pour Chart.js
        $datasets = array_values($datasets);

        // Créer le graphique
        $chart = $chartBuilder->createChart(Chart::TYPE_BAR);
        $chart->setData([
            'labels' => $labels,
            'datasets' => $datasets,
        ]);
        $chart->setOptions([
            'scales' => [
                'x' => ['stacked' => true],
                'y' => [
                    'stacked' => true,
                    'beginAtZero' => true,
                    'min' => 0,
                    'suggestedMax' => 50,
                ],
            ],
        ]);

        // Rendre la vue Twig avec les données du graphique
        return $this->render('accueil/testgraphe.html.twig', [
            'chart' => $chart,
            'chartData' => [
                'labels' => $labels,
                'datasets' => $datasets
            ]
        ]);

    }

    private function getSalutation(): string
    {
        $now = new \DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
        $hour = (int) $now->format('H');

        if ($hour >= 5 && $hour < 12) {
            return 'Bonjour';
        }

        if ($hour >= 12 && $hour < 18) {
            return 'Bon après-midi';
        }

        return 'Bonsoir';
    }

    private function getColorForFlux($flux)
    {
        // Tableau associatif avec les flux et leurs couleurs correspondantes
        $colors = [
            'DR' => '#808080',           // Rouge
            'Recyclable' => 'rgba(54, 162, 235, 0.2)',   // Bleu
            'BOIS' => '#664d03',         // Jaune
            'CARTON' => '#F4A460',       // Turquoise
            'PLASTIQUE SOUPLE' => '#ADD8E6',  // Violet
            'PET' => 'rgba(255, 159, 64, 0.2)',          // Orange
            'Verre' => 'rgba(255, 99, 132, 0.2)',        // Rouge (répété)
            'METAL' => '#708090',     // Bleu (répété)
            'Biodechet' => 'rgba(255, 206, 86, 0.2)',    // Jaune (répété)
            'D3EDEEE' => 'rgba(75, 192, 192, 0.2)',      // Turquoise (répété)
            'Déchets dangereux' => 'rgba(153, 102, 255, 0.2)',  // Violet (répété)
            'Catalogues et journaux' => 'rgba(255, 159, 64, 0.2)',  // Orange (répété)
            'Déchets médicaux' => 'pink',     // Orchidée
            'Huiles usagées' => 'rgba(255, 165, 0, 0.2)',  // Orange rougeâtre
            'Bâche' => 'rgba(173, 255, 47, 0.2)',        // Vert chartreuse
            'COTON GRATTE' => '#FFFDD0',      // Violet foncé
            'Emballages en mélange' => '#ffc107',
            'Emballages Vides Souillés' => '#fff3cd'
        ];

        // Retourne la couleur correspondante au flux, ou une couleur par défaut si non trouvée
        return $colors[$flux] ?? 'rgba(0, 0, 0, 0.2)'; // Couleur par défaut (noir transparent)
    }

    #[Route('/accueilredirection', name: 'app_rediriger_admin')]
    public function redirectadmin(): Response
    {
        $user = $this->getUser();
        // Redirection par ID utilisateur : l'utilisateur ID 7 va vers la page documents
        if ($user->getId() === 7) {
            return $this->redirectToRoute('app_mes_documents');
        }
        $roles = $user->getRoles();
        foreach($roles as $role){
            if($role==='ROLE_ADMIN'){
                return $this->redirectToRoute('admin_acceuil');
            }
            elseif($role==='ROLE_MILLENIUM'){
              return $this->redirectToRoute('donnees_formulaire_millenium');

            }
            elseif ($role == 'ROLE_FILIERE'){
                
                return $this->redirectToRoute('app_recherche_inventaire_filiere');

            }
            elseif ($role === 'ROLE_AGENT'){
                return $this->redirectToRoute('app_accueil');
            }
        }

        return $this->redirectToRoute('app_accueil');
    }

    #[Route('/mes-documents', name: 'app_mes_documents', methods: ['GET'])]
    public function mesDocuments(): Response
    {
        $documents = [
            ['nom' => 'Rapport janvier', 'date' => '15/01/2025', 'url' => 'https://docs.google.com/spreadsheets/d/150dbrXX9WCWBh_j-mA4zFF3yvgsbfczLt3ZdGVuqIkE/edit?usp=sharinghttps://example.com/fichier1.csv'],
            ['nom' => 'Export février', 'date' => '20/02/2025', 'url' => 'https://example.com/fichier2.xlsx'],
        ];
        return $this->render('documents/tableau.html.twig', ['documents' => $documents]);
    }

    #[Route('/submit-suivi-form', name: 'submit_suivi_form')]
    public function submitSuiviForm(UserRepository $userRepository ,Request $request,EvenementRepository $evenementRepository, EntityManagerInterface $entityManager,HallRepository $hallRepository,ClientRepository $clientRepository): Response
    {
        $suiviData = $request->request->all('suivi');
        $login = $this->getUser()->getUserIdentifier();
        $user = $userRepository->findOneBy(['login'=>$login]);
        $idevenement = $request->request->get('evenement');
        $evenement = $evenementRepository->findOneBy(['id'=>$idevenement]);
        $idclient = $request->request->get('client');
        $client = $clientRepository->findOneBy(['id'=>$idclient]);
        $textecommentaire=$request->request->get('commentaire');
        $photos = $request->files->all('photo');
        $dateTime = new \DateTime('now', new DateTimeZone('Europe/Paris'));
        $dateTimepourheure = new \DateTime('now', new DateTimeZone('Europe/Paris'));
        $dateTime->setTime(0,0,0);


        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';
        $suivi = new Suivi();


        // Parcourir chaque fichier téléchargé
        foreach ($photos as $uploadedFile) {
            // Vérifier si le fichier a bien été téléchargé

            // Générer un nom unique pour le fichier
            $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();
            $photo = new Photosarchives();
            $photo->setNom($newFilename);
            $photo->setDateupload($dateTime);
            $suivi->addPhotosarchive($photo);
            // Déplacer le fichier téléchargé vers le dossier de destination
            $uploadedFile->move(
                $uploadDirectory,
                $newFilename
            );

            $entityManager->persist($photo);
            // Vous pouvez maintenant enregistrer le nom du fichier dans la base de données
            // ou faire d'autres traitements nécessaires

        }

        foreach ($suiviData as $data) {

            $suivi->setFlux($data['flux']);
            if($data['typedecontenant']=='autre') {

                $suivi->setTypecontenant($request->request->get('autrenomcontenant'));

            }
            else{
                $suivi->setTypecontenant($data['typedecontenant']);

            }
            if($data['volumecontenant']=='autre') {
                $suivi->setVolumecontenant($request->request->get('autrechoixvolume'));

            }
            else{
                $suivi->setVolumecontenant($data['volumecontenant']);

            }
            if($data['poids']!=null){

                $suivi->setPoids($data['poids']);

            }else{

                $suivi->setPoids(0);
            }

            $suivi->setTauxderemplissage($data['tauxderemplissage']);
            $suivi->setCollecte($data['collecte']);
            $suivi->setCumulflux(0);
            $suivi->setQualitedetribennes($data['qualitedutribennes']);
            $suivi->setEstimatifbennes($data['estimatifbennes']);
            $suivi->setCollectebennes($data['collectebennes']);
            $suivi->setCumulbennes(0);
            $suivi->setDatedesoumission($dateTime);
            $suivi->setLeclient($client);
            $suivi->setAuteur($user);
            $suivi->setHeure($dateTimepourheure);
            if($textecommentaire!=null){
                $suivi->setCommentaire($textecommentaire);
            }else{
                $suivi->setCommentaire("Aucun commentaire");
            }


            $evenement->addSuivi($suivi);

            $entityManager->persist($suivi);
        }

        $entityManager->flush();
        $this->addFlash('success', 'Suivi  ajouté  avec succès !');

        $user = $this->getUser();
        $roles = $user->getRoles();
        foreach($roles as $role){
            if($role==='ROLE_ADMIN'){
                return $this->redirectToRoute('admin_gerer_suivi');
            }

        }
        return $this->redirectToRoute('app_suivi');
      
    }
    
    #[Route('/submit-photo-multiple-form', name: 'submit-photo-multiple-form')]
    public function submitphotomultipleForm(Request $request,SuiviRepository $suiviRepository,EvenementRepository $evenementRepository, EntityManagerInterface $entityManager,HallRepository $hallRepository,ClientRepository $clientRepository): Response
    {
        $photos = $request->files->all('photo');
        $dateTime = new \DateTime();

        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';


        // Parcourir chaque fichier téléchargé
        foreach ($photos as $uploadedFile) {
            // Vérifier si le fichier a bien été téléchargé

            // Générer un nom unique pour le fichier
            $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();
            $photo = new Photosarchives();
            $photo->setNom($newFilename);
            $photo->setDateupload($dateTime);
            // Déplacer le fichier téléchargé vers le dossier de destination
            $uploadedFile->move(
                $uploadDirectory,
                $newFilename
            );

            $entityManager->persist($photo);
            // Vous pouvez maintenant enregistrer le nom du fichier dans la base de données
            // ou faire d'autres traitements nécessaires

        }


        $entityManager->flush();

        // Rediriger vers une autre page ou afficher un message de succès
        return $this->redirectToRoute('admin_photoarchives');
    }
    
    #[Route('/submit-photo-suivi-form', name: 'submit_photo_suivi_form')]
    public function submitphotoSuiviForm(Request $request,SuiviRepository $suiviRepository,EvenementRepository $evenementRepository, EntityManagerInterface $entityManager,HallRepository $hallRepository,ClientRepository $clientRepository): Response
    {
        $idsuivi = $request->request->get('idsuivi');
        $suivi = $suiviRepository->findOneBy(['id'=>$idsuivi]);
        $photos = $request->files->all('photo');
        $dateTime = new \DateTime();

        $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';


        // Parcourir chaque fichier téléchargé
        foreach ($photos as $uploadedFile) {
            // Vérifier si le fichier a bien été téléchargé

            // Générer un nom unique pour le fichier
            $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();
            $photo = new Photosarchives();
            $photo->setNom($newFilename);
            $photo->setDateupload($dateTime);
            $suivi->addPhotosarchive($photo);
            // Déplacer le fichier téléchargé vers le dossier de destination
            $uploadedFile->move(
                $uploadDirectory,
                $newFilename
            );

            $entityManager->persist($photo);
            // Vous pouvez maintenant enregistrer le nom du fichier dans la base de données
            // ou faire d'autres traitements nécessaires

        }


        $entityManager->flush();

        // Rediriger vers une autre page ou afficher un message de succès
        return $this->redirectToRoute('admin_suivi');
    }
    #[Route('/creersite', name: 'app_site_creer')]
    public function newsite(Request $request, EntityManagerInterface $entityManager,SiteRepository $siteRepository): Response
    {
        $site = new Site();
        $nomsite = $request->request->get('nomsite');

        $site->setNom($nomsite);
        $halls = $request->request->all('halls');

        foreach ($halls as $data){
            $hall = new Hall();
            $hall->setNom($data['nomhall']);
            $site->addLeshall($hall);
            $entityManager->persist($hall);
        }

        $entityManager->persist($site);


        $entityManager->flush();

        return $this->redirectToRoute('admin_site');

    }

    #[Route('/submit-client-form', name: 'app_formulaire')]
    public function clientformulairesubmit(ClientRepository $clientRepository,HallRepository $hallRepository,Request $request,EntityManagerInterface $entityManager,SiteRepository $siteRepository): Response
    {
        $client = new Client();
        $nomclient = $request->request->get('nomclient');
        $client->setNom($nomclient);
        $idsite = $request->request->get('site');
        $site=$siteRepository->findOneBy(['id'=>$idsite]);
        $client->addSite($site);
        $datedebut = $request->request->get('datedebut');
        $datefin = $request->request->get('datefin');
        $datedebut2 = \DateTime::createFromFormat('Y-m-d', $datedebut);
        $datefin2 = \DateTime::createFromFormat('Y-m-d', $datefin);

        $halls = $request->request->all('halls');
        foreach ($halls as $hall){
            $entitehall = $hallRepository->findOneBy(['id'=>$hall]);
            $client->addLeshall($entitehall);
        }
        $client->setDatedebut($datedebut2);
        $client->setDatefin($datefin2);
        $entityManager->persist($client);
        $entityManager->flush();

        return $this->redirectToRoute('admin_client');

    }

    #[Route('/submitclient', name: 'app_creer_client')]
    public function submitformclient(Request $request, EntityManagerInterface $entityManager,SiteRepository $siteRepository): Response
    {
        // Récupérer les données du formulaire
        $client = new Client();
        $nomClient = $request->request->get('nomclient');
        $datedebut = $request->request->get('datedebut');
        $datefin = $request->request->get('datefin');

        // Tableau pour stocker les sites et leurs halls
        $sites = [];

        // Parcourir les données du formulaire pour récupérer les sites et les halls
        foreach ($request->request->all() as $key => $value) {
            // Vérifier si la clé correspond à un site
            if (strpos($key, 'site_') === 0) {
                // Extraire l'index du site
                $siteIndex = substr($key, strlen('site_'));

                // Récupérer le nom du site
                $siteName = $value;
                $site = new Site();
                $site->setNom($siteName);
                // Récupérer le nombre de halls pour ce site
                $hallNumber = $request->request->get('hallNumber_' . $siteIndex);

                // Tableau pour stocker les halls
                $halls = [];

                // Parcourir les données pour récupérer les noms des halls
                for ($i = 1; $i <= $hallNumber; $i++) {
                    $hallKey = 'sitehall_' . $siteIndex . '_hall_' . $i;
                    if ($request->request->has($hallKey)) {
                        $hallName = $request->request->get($hallKey);
                        $hall = new Hall();
                        $hall->setNom($hallName);
                        $site->addLeshall($hall);
                        $client->addLeshall($hall);
                        $entityManager->persist($hall);
                    }
                }
                $client->addSite($site);
                $entityManager->persist($site);


            }

        }
        $datedebut2 = \DateTime::createFromFormat('Y-m-d', $datedebut);
        $datefin2 = \DateTime::createFromFormat('Y-m-d', $datefin);
        $client->setNom($nomClient);
        $client->setDatedebut($datedebut2);
        $client->setDatefin($datefin2);
        $entityManager->persist($client);
        $entityManager->flush();

        // Faire quelque chose avec les données récupérées
        // Par exemple, enregistrer dans la base de données

        // Redirection ou rendu de la réponse
        return $this->redirectToRoute('admin_client');
    }
    #[Route('/creationclient', name: 'app_creer_client_final')]
    public function submitformclientfinal(HallRepository $hallRepository,Request $request, EntityManagerInterface $entityManager,SiteRepository $siteRepository): Response
    {
        $client = new Client();
        $evenement = new Evenement();
        $nomevenement = $request->request->get('nomevenement');
        $evenement->setNom($nomevenement);
        $nomClient = $request->request->get('nomclient');
        $datedebut = $request->request->get('datedebut');
        $datefin = $request->request->get('datefin');
        $idsite = $request->request->get('site');
        if($idsite!=null){
            $site=$siteRepository->findOneBy(['id'=>$idsite]);
            $halls = $request->request->all('halls');
            if($halls!=null){
                $evenement->addSite($site);
            }
            foreach ($halls as $hall){
                $entitehall = $hallRepository->findOneBy(['id'=>$hall]);
                $evenement->addLeshall($entitehall);
            }


        }
        // Parcourir les données du formulaire pour récupérer les sites et les halls
        foreach ($request->request->all() as $key => $value) {
            // Vérifier si la clé correspond à un site
            if (strpos($key, 'site_') === 0) {
                // Extraire l'index du site
                $siteIndex = substr($key, strlen('site_'));

                // Récupérer le nom du site
                $siteName = $value;
                $site = new Site();
                $site->setNom($siteName);
                // Récupérer le nombre de halls pour ce site
                $hallNumber = $request->request->get('hallNumber_' . $siteIndex);

                // Tableau pour stocker les halls
                $halls = [];

                // Parcourir les données pour récupérer les noms des halls
                for ($i = 1; $i <= $hallNumber; $i++) {
                    $hallKey = 'sitehall_' . $siteIndex . '_hall_' . $i;
                    if ($request->request->has($hallKey)) {
                        $hallName = $request->request->get($hallKey);
                        $hall = new Hall();
                        $hall->setNom($hallName);
                        $site->addLeshall($hall);
                        $evenement->addLeshall($hall);
                        $entityManager->persist($hall);
                    }
                }
                $evenement->addSite($site);
                $entityManager->persist($site);


            }

        }
        $datedebut2 = \DateTime::createFromFormat('Y-m-d', $datedebut);
        $datefin2 = \DateTime::createFromFormat('Y-m-d', $datefin);
        $client->setNom($nomClient);
        $evenement->setDatedebut($datedebut2);
        $evenement->setDatefin($datefin2);
        $evenement->setGuideQrCode($request->request->get('guideQrCode'));
        $client->addEvenement($evenement);
        $entityManager->persist($client);
        $entityManager->persist($evenement);
        $entityManager->flush();





        return $this->redirectToRoute('admin_client');
    }
    #[Route('/creationevenement', name: 'app_creer_evenement_final')]
public function submitFormEvenement(
    HallRepository $hallRepository,
    Request $request,
    EntityManagerInterface $entityManager,
    SiteRepository $siteRepository,
    ClientRepository $clientRepository
): Response {
    $idclient = $request->request->get('client');
    $client = $clientRepository->findOneBy(['id' => $idclient]);
    // Récupérer les valeurs des cases à cocher
    $formulaires = $request->request->all('formulaire') ?? [];
    $evenement = new Evenement();
    $evenement->setNom($request->request->get('nomevenement'));
    $evenement->setDatedebut(\DateTime::createFromFormat('Y-m-d', $request->request->get('datedebut')));
    $evenement->setDatefin(\DateTime::createFromFormat('Y-m-d', $request->request->get('datefin')));
    $evenement->setLeClient($client);
    $evenement->setGuideQrCode($request->request->get('guideQrCode'));

    // Gestion du site existant
    $idsite = $request->request->get('site');
    if ($idsite) {
        $site = $siteRepository->findOneBy(['id' => $idsite]);
        if ($site) {
            $evenement->addSite($site);
            $halls = $request->request->all('halls');
            foreach ($halls as $hallId) {
                $hall = $hallRepository->findOneBy(['id' => $hallId]);
                if ($hall) {
                    $evenement->addLeshall($hall);
                }
            }
        }
    }

    // Gestion des nouveaux sites
    foreach ($request->request->all() as $key => $value) {
        if (strpos($key, 'site_') === 0 && !$idsite) {
            $siteIndex = substr($key, strlen('site_'));
            $siteName = $value;
            $site = new Site();
            $site->setNom($siteName);

            $hallNumber = $request->request->get('hallNumber_' . $siteIndex) ?? 0;
            for ($i = 1; $i <= $hallNumber; $i++) {
                $hallName = $request->request->get('sitehall_' . $siteIndex . '_hall_' . $i);
                if ($hallName) {
                    $hall = new Hall();
                    $hall->setNom($hallName);
                    $site->addLeshall($hall);
                    $evenement->addLeshall($hall);
                    $entityManager->persist($hall);
                }
            }
            $evenement->addSite($site);
            $entityManager->persist($site);
        }
    }

    // Gestion du logo
    $logo = $request->files->get('logo');
    if ($logo) {
        $newFilename = uniqid() . '.' . $logo->guessExtension();
        $photo = new Photosarchives();
        $photo->setNom($newFilename);
        $photo->setDateupload(new \DateTime('now', new DateTimeZone('Europe/Paris')));
        $evenement->setLogo($photo);
        $logo->move(
            $this->getParameter('kernel.project_dir') . '/public/uploads',
            $newFilename
        );
        $entityManager->persist($photo);
    }

    $evenement->setReemploi(false);
    $evenement->setSuiviBiodechet(false);
    $evenement->setInventaireCtalogue(false);
    
    if (in_array('Reemploi', $formulaires)) {
        $evenement->setReemploi(true);
    }
    if (in_array('SuiviBiodéchet', $formulaires)) {
        $evenement->setSuiviBiodechet(true);
    }
    if (in_array('InventaireCtalogue', $formulaires)) {
        $evenement->setInventaireCtalogue(true);
    }

    $entityManager->persist($evenement);
    $client->addEvenement($evenement);
    $entityManager->persist($client);
    $entityManager->flush();

    // Gestion des documents
    $documents = $request->files->all('documents');
    $documentData = [];
    if ($documents) {
        foreach ($documents as $uploadedFile) {
            $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
            $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();

            // Sauvegarder temporairement le fichier
            $uploadedFile->move(
                $this->getParameter('kernel.project_dir') . '/public/documents/temp',
                $newFilename
            );

            $documentData[] = [
                'filename' => $newFilename,
                'originalName' => $originalFilename,
                'path' => 'temp/' . $newFilename
            ];
        }
    }

    // Si des documents ont été uploadés, rediriger vers la page de validation
    if (!empty($documentData)) {
        return $this->render('evenement/valider_documents.html.twig', [
            'documents' => $documentData,
            'evenement' => $evenement,
        ]);
    }

    return $this->redirectToRoute('admin_evenement');
}

#[Route('/valider-documents', name: 'app_valider_documents')]
public function validerDocuments(Request $request, EntityManagerInterface $entityManager, EvenementRepository $evenementRepository): Response
{
    if ($request->isMethod('POST')) {
        $evenementId = $request->request->get('evenement_id');
        $evenement = $evenementRepository->find($evenementId);
        
        if (!$evenement) {
            throw $this->createNotFoundException('Événement non trouvé');
        }

        $documents = $request->request->all('documents');
        foreach ($documents as $docData) {
            $tempPath = $this->getParameter('kernel.project_dir') . '/public/documents/' . $docData['path'];
            $finalPath = $this->getParameter('kernel.project_dir') . '/public/documents/' . $docData['filename'];

            // Déplacer le fichier du dossier temp vers le dossier final
            rename($tempPath, $finalPath);

            $doc = new Documents();
            $doc->setNom($docData['filename']);
            $doc->setTitre($docData['originalName']);
            $doc->setDateUpload(new \DateTime('now', new DateTimeZone('Europe/Paris')));
            $evenement->addDocument($doc);
            $entityManager->persist($doc);
        }

        $entityManager->flush();
        return $this->redirectToRoute('admin_evenement');
    }

    return $this->redirectToRoute('admin_evenement');
}
    #[Route('/evenement/{id}', name: 'app_evenement_detail')]
    public function detail(
        Evenement $evenement,
        EvenementRepository $evenementRepository,
        DonationRepository $donationRepository,
        Request $request
    ): Response {
        $projectDir = $this->getParameter('kernel.project_dir');
        $imageUrl = null;
        
        // Vérifier si l'événement a un logo
        $eventlogo = $evenement->getLogo();
        if ($eventlogo) {
            $nomlogo = $eventlogo->getNom();
            $imageUrl = $this->base64EncodeImage($projectDir . '/public/uploads/' . $nomlogo);
        }
        
        // Halls pour l'événement
        $halls = $evenementRepository->getHallsForEvent($evenement->getId());

        // Transformer les halls en array simple pour JSON (drawer)
        $hallsArray = [];
        foreach ($halls as $hall) {
            $hallsArray[] = [
                'id' => $hall->getId(),
                'nom' => $hall->getNom(),
            ];
        }

        // Paramètres de sélection d'exposants (reprise de ExposantSelectionController)
        $selectedHall = $request->query->get('hall');
        if (!$selectedHall && !empty($halls)) {
            $selectedHall = $halls[0]->getId();
        }

        $searchTerm = $request->query->get('search', '');
        $page = (int) $request->query->get('page', 1);
        $limit = 15;
        $offset = ($page - 1) * $limit;

        // Construire la requête pour récupérer les donations / exposants via stand
        $qb = $donationRepository->createQueryBuilder('donation')
            ->leftJoin('donation.stand', 'stand')
            ->where('stand.evenement = :evenement')
            ->setParameter('evenement', $evenement);

        if ($selectedHall) {
            $qb->andWhere('stand.hallstand = :hall')
               ->setParameter('hall', $selectedHall);
        }

        if (!empty($searchTerm)) {
            $qb->leftJoin('donation.stand', 'stand')
               ->andWhere('(LOWER(stand.nom) LIKE LOWER(:search) OR LOWER(stand.numero) LIKE LOWER(:search))')
               ->setParameter('search', '%' . $searchTerm . '%');
        }

        $qb->leftJoin('donation.stand', 'stand_order')
           ->orderBy('stand_order.nom', 'ASC')
           ->setMaxResults($limit)
           ->setFirstResult($offset);

        $donations = $qb->getQuery()->getResult();

        // Transformer les données pour le template - utiliser uniquement stand
        $exposants = [];
        foreach ($donations as $donation) {
            $stand = $donation->getStand();
            // Le hall est maintenant accessible via stand->getHallstand()
            $hall = $stand?->getHallstand();

            // Déterminer si une fiche "cycle de vie" est remplie pour ce stand
            $cycleVieRempli = false;
            if ($stand && !$stand->getFichesCycleVie()->isEmpty()) {
                $ficheCycleVie = $stand->getFichesCycleVie()->first();
                if ($ficheCycleVie) {
                    // Considérer la fiche remplie dès qu'au moins un champ principal est non vide
                    $cycleVieRempli = !empty($ficheCycleVie->getContactBuilderEntreprise())
                        || !empty($ficheCycleVie->getAnneePremiereUtilisation())
                        || !empty($ficheCycleVie->getNombreMontages())
                        || !empty($ficheCycleVie->getUtilisationsPrevueRestantes())
                        || !empty($ficheCycleVie->getFinDeViePrevue())
                        || !empty($ficheCycleVie->getUtilisationsMoyennesStandsFabriques())
                        || !empty($ficheCycleVie->getExigencesExposantsFinDeVie());
                }
            }
            
            $exposants[] = [
                'id' => $donation->getId(),
                'nom' => $stand?->getNom() ?? 'Non assigné',
                'hall' => $hall?->getNom() ?? ($stand?->getHallstand()?->getNom() ?? 'Non assigné'),
                'stand' => $stand?->getNumero() ?? 'N/A',
                'hallId' => $hall?->getId() ?? ($stand?->getHallstand()?->getId() ?? null),
                'sensibilisation' => $donation->isSensibilisation(),
                'cycleVie' => $cycleVieRempli,
                'contactBuilder' => $donation->getContactBuilder(),
                'csrFormDownloaded' => $donation->getCsrFormDownloaded(),
                'reemploi' => $donation->isReemploi(),
                'comments' => $donation->getComments(),
            ];
        }

        // Total pour la pagination via stand
        $countQb = $donationRepository->createQueryBuilder('donation')
            ->select('COUNT(donation.id)')
            ->leftJoin('donation.stand', 'stand')
            ->where('stand.evenement = :evenement')
            ->setParameter('evenement', $evenement);

        if ($selectedHall) {
            $countQb->andWhere('stand.hallstand = :hall')
                    ->setParameter('hall', $selectedHall);
        }

        if (!empty($searchTerm)) {
            $countQb->leftJoin('donation.stand', 'stand')
                    ->andWhere('(LOWER(stand.nom) LIKE LOWER(:search) OR LOWER(stand.numero) LIKE LOWER(:search))')
                    ->setParameter('search', '%' . $searchTerm . '%');
        }

        $totalCount = (int) $countQb->getQuery()->getSingleScalarResult();
        $totalPages = (int) ceil($totalCount / $limit);

        // Progression globale de sensibilisation sur tous les halls de l'événement (indépendant du filtre)
        $allDonations = $donationRepository->createQueryBuilder('d')
            ->leftJoin('d.stand', 's')
            ->where('s.evenement = :evenement')
            ->setParameter('evenement', $evenement)
            ->getQuery()
            ->getResult();

        $totalStands = count($allDonations);
        $sensibilisesTotal = 0;
        foreach ($allDonations as $donation) {
            if ($donation->isSensibilisation()) {
                $sensibilisesTotal++;
            }
        }

        $progressionPourcentage = $totalStands > 0 ? round(($sensibilisesTotal / $totalStands) * 100) : 0;

        return $this->render('evenement/detail.html.twig', [
            'evenement' => $evenement,
            'imageUrl' => $imageUrl,
            'halls' => $halls,
            'hallsJson' => $hallsArray,
            'exposants' => $exposants,
            'selectedHall' => $selectedHall,
            'searchTerm' => $searchTerm,
            'count' => count($exposants),
            'totalCount' => $totalCount,
            'totalStands' => $totalStands,
            'guideQrCode' => $evenement->getGuideQrCode() ?? 'beifF7',
            'sensibilisesTotal' => $sensibilisesTotal,
            'progressionPourcentage' => $progressionPourcentage,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'hasNextPage' => $page < $totalPages,
            'hasPrevPage' => $page > 1,
        ]);
    }

    private function base64EncodeImage($imagePath)
    {
        if (!file_exists($imagePath)) {
            return null;
        }

        $type = pathinfo($imagePath, PATHINFO_EXTENSION);
        $data = file_get_contents($imagePath);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        return $base64;
    }

    #[Route('/document/download/{id}', name: 'app_document_download')]
    public function downloadDocument(Documents $document): Response
    {
        $filePath = $this->getParameter('kernel.project_dir') . '/public/documents/' . $document->getNom();
        
        if (!file_exists($filePath)) {
            throw $this->createNotFoundException('Le fichier n\'existe pas.');
        }

        return $this->file($filePath, $document->getTitre() . '.' . pathinfo($document->getNom(), PATHINFO_EXTENSION));
    }

    #[Route('/donation', name: 'app_donation')]
    public function donation(Request $request, EntityManagerInterface $entityManager): Response
    {
        $donation = new Donation();
        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($donation);
            $entityManager->flush();

            $this->addFlash('success', 'Votre don a été enregistré avec succès !');
            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('accueil/accueil2.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/lien-donation', name: 'app_lien_donation')]
    public function lienDonation(Request $request, EntityManagerInterface $entityManager): Response
    {
        $donation = new Donation();
        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($donation);
            $entityManager->flush();

            $this->addFlash('success', 'Votre don a été enregistré avec succès !');
            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('accueil/accueil2.html.twig', [
            'form' => $form->createView(),
        ]);
    }

}
