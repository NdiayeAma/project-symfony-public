<?php

namespace App\Controller;

use App\Entity\Filiere;
use App\Entity\Reservation;
use App\Entity\Panier;
use App\Repository\InventaireRepository;
use App\Repository\PanierRepository;
use App\Service\CreneauService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\RequestStack;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
class FiliereController extends AbstractController
{
    public function __construct(
        private RequestStack $requestStack,
        private CreneauService $creneauService
    ) {}

    /*#[Route('/filiere', name: 'app_filiere')]
    public function index(): Response
    {
        return $this->render('filiere/index.html.twig', [
            'controller_name' => 'FiliereController',
        ]);
    }
    */
 
    
    #[Route('/recherche_inventaire_filiere', name: 'app_recherche_inventaire_filiere')]
    public function testindex(): Response
    {
        return $this->render('inventaire/test.html.twig');
    }
   /* #[Route('/filiere/create-fake', name: 'create_filiere_fake')]
    public function createFakeFiliere(EntityManagerInterface $em): Response
    {
        // Récupère l'utilisateur connecté
        $user = $this->getUser();

        // Vérifie que c’est bien un User
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Crée une nouvelle Filiere avec des données factices
        $filiere = new Filiere();
        $filiere->setNomStructure('Atelier Recycle Tout')
            ->setTypeStructure('Association')
            ->setTypesProjet('Réemploi, Collecte, Formation')
            ->setVolumeVehicule(15)
            ->setManutention(true)
            ->setAdresse('123 rue des Artisans, 75010 Paris')
            ->setNomContact('Sophie Dupont')
            ->setEmailContact('sophie.dupont@example.com')
            ->setTelephoneContact('0612345678')
            ->setSiteWeb('https://www.recycletout.fr')
            ->setLinkedin('https://linkedin.com/in/sophie-dupont')
            ->setRessources(['bois', 'textile', 'plastique'])
            ->setDetails('Filière active dans la réutilisation de matériaux récupérés en chantier.')
            ->setValidation('en_attente')
            ->setUser($user);
        $user->setFiliere($filiere);

        // Enregistre dans la base de données
        $em->persist($filiere);
        $em->flush();

        return new Response('<html><body><h1>Filière créée avec succès !</h1><p>Nom : '.$filiere->getNomStructure().'</p></body></html>');
    }
   */
    #[Route('/mes-reservations', name: 'app_mes_reservations')]
    public function testres(): Response
    {
       $user=  $this->getUser();
       $filiere = $user->getFiliere();
       $reservations = null;
       if($filiere){
           $reservations = $filiere->getReservations();
       }

        return $this->render('filiere/reservation.html.twig',[
            'reservations'=>$reservations,
        ]);
    }
    #[Route('/panier/reserver', name: 'panier_reserver')]
    public function reserver(
        EntityManagerInterface $em,
        PanierRepository $panierRepository,
        MailerInterface $mailer

    ): Response {
        $user = $this->getUser();

        if (!$user || !$user->getFiliere()) {
            $this->addFlash('error', 'Impossible de réserver : utilisateur ou filière manquants.');
            return $this->redirectToRoute('app_filiere_panier');
        }

        $filiere = $user->getFiliere();
        $panier = $user->getPanier();

        if (!$panier || $panier->getElements()->isEmpty()) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('app_filiere_panier');
        }

        $quantites = $panier->getQuantites() ?? [];
        $dateDebut = new \DateTime();
        $dateFin = (clone $dateDebut)->modify('+20 days');
        
        $reservations = [];

        // Créer les réservations comme avant
        foreach ($panier->getElements() as $element) {
            $quantite = $quantites[$element->getId()] ?? 1;

            $reservation = new Reservation();
            $reservation->setFiliere($filiere);
            $reservation->setInventaire($element);
            $reservation->setQuantiteReservee($quantite);
            $reservation->setDateDebut($dateDebut);
            $reservation->setDateFin($dateFin);
            $reservation->setStatut('En cours');
            
            $element->setQuantiteReservee($element->getQuantiteReservee() + $quantite);
            $element->setQuantite($element->getQuantite() - $quantite);
            
            if ($element->getQuantite() == 0) {
                $element->setActions('Réservé');
            }
            
            $em->persist($reservation);
            $filiere->addReservation($reservation);
            $reservations[] = $reservation;
        }

        // Vider le panier
        foreach ($panier->getElements() as $element) {
            $panier->removeElement($element);
            $panier->removeQuantiteForElement($element->getId());
        }

        $em->persist($panier);
        $em->flush();

        // Stocker les IDs des réservations en session pour l'étape suivante
        $reservationIds = array_map(fn($r) => $r->getId(), $reservations);
        $session = $this->requestStack->getSession();
        $session->set('reservations_ids', $reservationIds);

        // Rediriger vers la page des prestations logistiques
        return $this->redirectToRoute('app_prestations_logistiques');
    }

    #[Route('/prestations-logistiques', name: 'app_prestations_logistiques')]
    public function prestationsLogistiques(Request $request, EntityManagerInterface $em, MailerInterface $mailer): Response
    {
        $user = $this->getUser();
        if (!$user || !$user->getFiliere()) {
            return $this->redirectToRoute('app_filiere_panier');
        }

        $session = $this->requestStack->getSession();
        $reservationIds = $session->get('reservations_ids', []);

        if (empty($reservationIds)) {
            $this->addFlash('warning', 'Aucune réservation trouvée.');
            return $this->redirectToRoute('app_filiere_panier');
        }

        // Récupérer les réservations existantes
        $reservations = $em->getRepository(Reservation::class)->findBy(['id' => $reservationIds]);
        
        if (empty($reservations)) {
            $this->addFlash('error', 'Réservations introuvables.');
            return $this->redirectToRoute('app_filiere_panier');
        }

        if ($request->isMethod('POST')) {
            $prestationsSelectionnees = $request->request->all('prestations') ?? [];
            
            // Validation : les aides ne peuvent pas être combinées avec la livraison
            $hasAides = in_array('chariot_elevateur', $prestationsSelectionnees) || in_array('manutention', $prestationsSelectionnees);
            $hasLivraison = in_array('livraison_idf', $prestationsSelectionnees);
            
            if ($hasAides && $hasLivraison) {
                $this->addFlash('error', 'Les prestations d\'aide au chargement ne peuvent pas être combinées avec la livraison.');
                
                // Préparer les données pour l'affichage en cas d'erreur
                $elements = [];
                foreach ($reservations as $reservation) {
                    $inventaire = $reservation->getInventaire();
                    $elements[] = [
                        'id' => $inventaire->getId(),
                        'designation' => $inventaire->getDesignation(),
                        'materiaux' => $inventaire->getMateriaux(),
                        'quantite' => $reservation->getQuantiteReservee()
                    ];
                }
                
                return $this->render('filiere/prestations_logistiques.html.twig', [
                    'elements' => $elements,
                    'error' => 'Combinaison invalide'
                ]);
            }
            
            // Modifier les réservations existantes avec les prestations
            foreach ($reservations as $reservation) {
                // Vider les prestations existantes
                $reservation->setPrestationsLogistiques([]);
                
                // Ajouter les prestations sélectionnées (nouveau format simple)
                if (in_array('chariot_elevateur', $prestationsSelectionnees)) {
                    $reservation->addPrestationLogistique('chariot_elevateur', '');
                }
                if (in_array('manutention', $prestationsSelectionnees)) {
                    $reservation->addPrestationLogistique('manutention', '');
                }
                if (in_array('livraison_idf', $prestationsSelectionnees)) {
                    $reservation->addPrestationLogistique('livraison_idf', '');
                }
                
                $em->persist($reservation);
            }

            $em->flush();

            // Vérifier si la livraison est sélectionnée
            $livraisonSelectionnee = in_array('livraison_idf', $prestationsSelectionnees);
            
            if ($livraisonSelectionnee) {
                // Si livraison : finaliser directement la commande
                $filiere = $user->getFiliere();
                $ctaUrl = $this->generateUrl('app_mes_reservations', [], UrlGeneratorInterface::ABSOLUTE_URL);
                $labels = $this->mapPrestationsLabels($prestationsSelectionnees);
                
                // Envoyer l'email de confirmation
                $htmlBody = $this->renderView('emails/prestations_confirmation.html.twig', [
                    'contactName'  => $filiere->getNomContact() ?: $user->getUserIdentifier(),
                    'prestations'  => $labels,
                    'reservations' => $reservations,
                    'ctaUrl'       => $ctaUrl,
                ]);
                
                $textBody = $this->renderView('emails/prestations_confirmation.txt.twig', [
                    'contactName'  => $filiere->getNomContact() ?: $user->getUserIdentifier(),
                    'prestations'  => $labels,
                    'reservations' => $reservations,
                    'ctaUrl'       => $ctaUrl,
                ]);
                
                $email = (new Email())
                    ->from(new Address('reup@bereup.online', 'RE\'UP'))
                    ->to($filiere->getEmailContact())
                    ->subject('✅ Réservation confirmée – Livraison programmée')
                    ->html($htmlBody)
                    ->text($textBody);
                
                $mailer->send($email);
                
                // Nettoyer la session
                $session->remove('reservations_ids');
                $session->remove('prestations_selectionnees');
                
                $this->addFlash('success', 'Réservation(s) finalisée(s) avec succès ! Votre livraison a été programmée.');
                
                return $this->redirectToRoute('app_mes_reservations');
            } else {
                // Si pas de livraison : stocker en session et rediriger vers la sélection du créneau
                $session->set('prestations_selectionnees', $prestationsSelectionnees);
                return $this->redirectToRoute('app_selection_creneau');
            }
        }

        // Préparer les données pour l'affichage
        $elements = [];
        foreach ($reservations as $reservation) {
            $inventaire = $reservation->getInventaire();
            $elements[] = [
                'id' => $inventaire->getId(),
                'designation' => $inventaire->getDesignation(),
                'materiaux' => $inventaire->getMateriaux(),
                'quantite' => $reservation->getQuantiteReservee()
            ];
        }

        return $this->render('filiere/prestations_logistiques.html.twig', [
            'elements' => $elements
        ]);
    }

    #[Route('/selection-creneau', name: 'app_selection_creneau')]
    public function selectionCreneau(Request $request, EntityManagerInterface $em, MailerInterface $mailer): Response
    {
        $user = $this->getUser();
        if (!$user || !$user->getFiliere()) {
            return $this->redirectToRoute('app_filiere_panier');
        }

        $session = $this->requestStack->getSession();
        $reservationIds = $session->get('reservations_ids', []);
        $prestationsSelectionnees = $session->get('prestations_selectionnees', []);

        if (empty($reservationIds)) {
            $this->addFlash('warning', 'Aucune réservation trouvée.');
            return $this->redirectToRoute('app_filiere_panier');
        }

        // Récupérer les réservations existantes
        $reservations = $em->getRepository(Reservation::class)->findBy(['id' => $reservationIds]);
        
        if (empty($reservations)) {
            $this->addFlash('error', 'Réservations introuvables.');
            return $this->redirectToRoute('app_filiere_panier');
        }

        if ($request->isMethod('POST')) {
            $dateRetrait = $request->request->get('date_retrait');
            $heureRetrait = $request->request->get('heure_retrait');
            $lieuRetrait = $request->request->get('lieu_retrait');

            if (!$dateRetrait || !$heureRetrait) {
                $this->addFlash('error', 'Veuillez sélectionner une date et une heure de retrait.');
                
                // Préparer les données pour l'affichage en cas d'erreur
                $elements = [];
                foreach ($reservations as $reservation) {
                    $inventaire = $reservation->getInventaire();
                    $elements[] = [
                        'id' => $inventaire->getId(),
                        'designation' => $inventaire->getDesignation(),
                        'materiaux' => $inventaire->getMateriaux(),
                        'quantite' => $reservation->getQuantiteReservee()
                    ];
                }

                $prestations = $this->mapPrestationsLabels($prestationsSelectionnees);
                
                return $this->render('filiere/selection_creneau.html.twig', [
                    'elements' => $elements,
                    'prestations' => $prestations,
                    'error' => 'Créneau manquant'
                ]);
            }

            // Validation de la date et de l'heure avec le service
            $dateRetraitObj = new \DateTime($dateRetrait);
            if (!$this->creneauService->isDateAutorisee($dateRetraitObj)) {
                $this->addFlash('error', 'La date sélectionnée n\'est pas autorisée.');
                return $this->redirectToRoute('app_selection_creneau');
            }

            if (!$this->creneauService->isHeureAutorisee($heureRetrait)) {
                $this->addFlash('error', 'L\'heure sélectionnée n\'est pas autorisée.');
                return $this->redirectToRoute('app_selection_creneau');
            }

            // Vérifier la disponibilité du créneau
            if (!$this->creneauService->isCreneauDisponible($dateRetraitObj, $heureRetrait)) {
                $this->addFlash('error', 'Ce créneau n\'est plus disponible. Veuillez en sélectionner un autre.');
                return $this->redirectToRoute('app_selection_creneau');
            }

            // Vérifier si la livraison est sélectionnée
            $livraisonSelectionnee = in_array('livraison_idf', $prestationsSelectionnees);
            
            if ($livraisonSelectionnee) {
                // Si livraison : pas de créneau de retrait
                foreach ($reservations as $reservation) {
                    $reservation->setDateRetrait(null);
                    $reservation->setHeureRetrait(null);
                    $reservation->setLieuRetrait(null);
                    $reservation->setStatutRetrait(null);
                    
                    $em->persist($reservation);
                }
            } else {
                // Si pas de livraison : créer le créneau de retrait
                foreach ($reservations as $reservation) {
                    $reservation->setDateRetrait(new \DateTime($dateRetrait));
                    $reservation->setHeureRetrait($heureRetrait);
                    $reservation->setLieuRetrait($lieuRetrait);
                    $reservation->setStatutRetrait('En attente');
                    
                    $em->persist($reservation);
                }
            }

            $em->flush();

            // Nettoyer la session
            $session->remove('reservations_ids');
            $session->remove('prestations_selectionnees');
            
            // Préparer données pour l'email
            $filiere = $user->getFiliere();
            $ctaUrl = $this->generateUrl('app_mes_reservations', [], UrlGeneratorInterface::ABSOLUTE_URL);
            $labels = $this->mapPrestationsLabels($prestationsSelectionnees);
            
            // HTML + texte (fallback) via Twig
            $htmlBody = $this->renderView('emails/prestations_confirmation.html.twig', [
                'contactName'  => $filiere->getNomContact() ?: $user->getUserIdentifier(),
                'prestations'  => $labels,
                'reservations' => $reservations,
                'ctaUrl'       => $ctaUrl,
            ]);
            
            $textBody = $this->renderView('emails/prestations_confirmation.txt.twig', [
                'contactName'  => $filiere->getNomContact() ?: $user->getUserIdentifier(),
                'prestations'  => $labels,
                'reservations' => $reservations,
                'ctaUrl'       => $ctaUrl,
            ]);
            
            $email = (new Email())
                ->from(new Address('reup@bereup.online', 'RE\'UP'))
                ->to($filiere->getEmailContact())
                ->subject($livraisonSelectionnee ? 
                    '✅ Réservation confirmée – Livraison programmée' : 
                    '✅ Réservation confirmée – Créneau de retrait réservé')
                ->html($htmlBody)
                ->text($textBody);
            
            $mailer->send($email);

            $this->addFlash('success', $livraisonSelectionnee ? 
                'Réservation(s) finalisée(s) avec succès ! Votre livraison a été programmée.' : 
                'Réservation(s) finalisée(s) avec succès ! Votre créneau de retrait a été réservé.');

            return $this->redirectToRoute('app_mes_reservations');
        }

        // Préparer les données pour l'affichage
        $elements = [];
        foreach ($reservations as $reservation) {
            $inventaire = $reservation->getInventaire();
            $elements[] = [
                'id' => $inventaire->getId(),
                'designation' => $inventaire->getDesignation(),
                'materiaux' => $inventaire->getMateriaux(),
                'quantite' => $reservation->getQuantiteReservee()
            ];
        }

        $prestations = $this->mapPrestationsLabels($prestationsSelectionnees);
        
        // Vérifier si la livraison est sélectionnée
        $livraisonSelectionnee = in_array('livraison_idf', $prestationsSelectionnees);
        
        if ($livraisonSelectionnee) {
            // Si livraison : pas besoin de dates et créneaux
            return $this->render('filiere/selection_creneau.html.twig', [
                'elements' => $elements,
                'prestations' => $prestations,
                'livraisonSelectionnee' => true
            ]);
        } else {
            // Si pas de livraison : récupérer les dates et créneaux disponibles
            $datesDisponibles = $this->creneauService->generateDatesDisponibles();
            $creneauxParDate = [];
            
            foreach ($datesDisponibles as $date) {
                $creneauxParDate[$date->format('Y-m-d')] = [
                    'date' => $date,
                    'jour' => $date->format('N') == '2' ? 'Mardi' : 'Jeudi',
                    'creneaux' => $this->creneauService->getCreneauxDisponibles($date)
                ];
            }
            
            return $this->render('filiere/selection_creneau.html.twig', [
                'elements' => $elements,
                'prestations' => $prestations,
                'datesDisponibles' => $creneauxParDate,
                'livraisonSelectionnee' => false
            ]);
        }
    }

private function mapPrestationsLabels(array $codes): array
{
    $map = [
        'chariot_elevateur' => 'Aide au chargement (chariot élévateur)',
        'manutention'       => 'Aide au chargement (manutention)',
        'livraison_idf'     => 'Livraison en Île-de-France',
    ];
    // garde l'ordre de sélection et filtre les inconnus
    return array_values(array_filter(array_map(fn($c) => $map[$c] ?? null, $codes)));
}

    private function renderEmailConfirmation($filiere, $prestations): string
    {
        $prestationsNoms = [];
        if (in_array('chariot_elevateur', $prestations)) {
            $prestationsNoms[] = 'Aide au chargement avec chariot élévateur';
        }
        if (in_array('manutention', $prestations)) {
            $prestationsNoms[] = 'Aide au chargement manutention';
        }
        if (in_array('livraison_idf', $prestations)) {
            $prestationsNoms[] = 'Livraison Île de France';
        }

        $prestationsText = !empty($prestationsNoms) ? 
            '<p><strong>Prestations logistiques sélectionnées :</strong></p><ul><li>' . implode('</li><li>', $prestationsNoms) . '</li></ul>' : 
            '<p>Aucune prestation logistique sélectionnée.</p>';

        return '<p>Bonjour ' . $filiere->getNomContact() . ',</p>
         <p>Nous vous confirmons que votre réservation a bien été prise en compte.</p>
         ' . $prestationsText . '
         <p>Elle sera traitée dans les plus brefs délais par notre équipe.</p>
         <p>Vous pouvez suivre l\'état de vos réservations à tout moment en vous connectant à votre espace personnel sur la plateforme : https://bereup.online/.</p>
         <p>Nous restons à votre disposition pour toute question complémentaire.</p>
         <p>Cordialement,</p>
         <p><em>L\'équipe RE\'UP</em></p>';
    }
    #[Route('/test-email-join', name: 'test_email')]
    public function sendTestEmail(MailerInterface $mailer): Response
    {
        // Générer un faux PDF simple
        $pdfContent = '%PDF-1.4 example simple PDF';
        $tempPath = sys_get_temp_dir() . '/test_mail.pdf';
        file_put_contents($tempPath, $pdfContent);

        if (!file_exists($tempPath)) {
            return new Response("Erreur : le fichier PDF n’a pas été créé", 500);
        }

        $email = (new Email())
            ->from('reup@bereup.online')
            ->to('rassouloulahi.lo@hotmail.com') // Remplace par ton adresse perso
            ->subject('Test envoi pièce jointe')
            ->text('Voici un email test avec une pièce jointe.')
            ->attachFromPath($tempPath, 'test_mail.pdf');

        $mailer->send($email);

        return new Response('Email de test envoyé avec pièce jointe.');
    }
    #[Route('/delete_panier', name: 'app_delete_panier')]
    public function deletepanier(PanierRepository $panierRepository,EntityManagerInterface $em): void
    {
        $user = $this->getUser();
        $user->setPanier(null);
        $panierRepository->removeAll();
        $em->flush();
        return;
    }
    #[Route('/panier', name: 'app_filiere_panier')]
    public function panier(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $panier = $user->getPanier(); // méthode à ajouter dans User si pas déjà fait
        if (!$panier) {

            $panier = new Panier();
            $panier->setProprietaire($user);
            $em->persist($panier);
        }
        $elements = $panier?->getElements() ?? [];

        return $this->render('filiere/panier.html.twig',[
            'panier' => $panier,
            'produits' => $elements,
        ]);
    }
    #[Route('/inventaire_liste', name: 'inventaire_liste')]
    public function liste(Request $request, InventaireRepository $repo,PaginatorInterface $paginator): Response
    {
        $materiau = $request->query->get('materiau');

        $qb = $repo->findByMateriauxQueryBuilder($materiau);

        $pageproduits = $paginator->paginate(
            $qb,
            $request->query->getInt('page', 1),
            15
        );

        return $this->render('filiere/produits.html.twig', [
            'produits' => $pageproduits,
            'materiau_filtre' => $materiau,
        ]);
    }

    #[Route('/produit/{id}', name: 'app_produit_detail')]
    public function detailProduit(int $id, InventaireRepository $inventaireRepository): Response
    {
        $produit = $inventaireRepository->find($id);

        if (!$produit) {
            throw $this->createNotFoundException('Produit non trouvé');
        }

        return $this->render('filiere/detail_produit.html.twig', [
            'produit' => $produit,
        ]);
    }
    #[Route('/panier/ajouter/{id}', name: 'app_panier_ajouter', methods: ['POST'])]
    public function ajouter(
        int $id,
        InventaireRepository $inventaireRepository,
        PanierRepository $panierRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $user = $this->getUser();
        $count = 0;

        if (!$user) {
            return new JsonResponse(['success' => false, 'message' => 'Utilisateur non connecté.'], 401);
        }

        $produit = $inventaireRepository->find($id);

        if (!$produit) {
            return new JsonResponse(['success' => false, 'message' => 'Produit introuvable.'], 404);
        }

        // Vérifie si le user a déjà un panier
        $panier = $panierRepository->findOneBy(['proprietaire' => $user]);

        if (!$panier) {
            $panier = new Panier();
            $panier->setProprietaire($user);
            $em->persist($panier);
        }

        if (!$panier->getElements()->contains($produit)) {
            $panier->addElement($produit);
            $panier->setQuantiteForElement($produit->getId(),1);
            $em->persist($panier);
            $em->flush();
        }

        $panierajour = $panierRepository->findOneBy(['proprietaire' => $user]);

        if($panierajour){
            $count = count($panierajour->getElements());
        }

        return new JsonResponse(['success' => true,'count'=>$count]);
    }
    #[Route('/panier/supprimer/{id}', name: 'app_panier_supprimer', methods: ['POST'])]
    public function supprimer(
        int $id,
        InventaireRepository $inventaireRepository,
        PanierRepository $panierRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $user = $this->getUser();

        if (!$user) {
            return new JsonResponse(['success' => false, 'message' => 'Utilisateur non connecté.'], 401);
        }

        $produit = $inventaireRepository->find($id);

        if (!$produit) {
            return new JsonResponse(['success' => false, 'message' => 'Produit introuvable.'], 404);
        }

        $panier = $panierRepository->findOneBy(['proprietaire' => $user]);

        if (!$panier || !$panier->getElements()->contains($produit)) {
            return new JsonResponse(['success' => false, 'message' => 'Produit non présent dans le panier.'], 400);
        }

        $panier->removeElement($produit);
        $panier->removeQuantiteForElement($produit->getId());
        $em->persist($panier);
        $em->flush();

        return new JsonResponse(['success' => true]);
    }

    #[Route('/panier/update-quantite/{id}', name: 'panier_update_quantite', methods: ['POST'])]
    public function updateQuantity(Request $request,EntityManagerInterface $entityManager, PanierRepository $repoPanier, InventaireRepository $repoInventaire, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $quantite = $data['quantite'] ?? 1;
        $quantite = max(1, (int)$quantite);

        $panier = $this->getUser()->getPanier();

        if (!$panier) {
            return $this->json(['error' => 'Panier introuvable'], 404);
        }

        $inventaire = $repoInventaire->find($id);
        if (!$inventaire || !$panier->getElements()->contains($inventaire)) {
            return $this->json(['error' => 'Produit non trouvé dans le panier'], 404);
        }

        $quantites = $panier->getQuantites() ?? [];
        $quantites[$id] = $quantite;
        $panier->setQuantites($quantites);


        $entityManager->persist($panier);
        $entityManager->flush();

        return $this->json(['success' => true]);
    }
           
    

    

}
