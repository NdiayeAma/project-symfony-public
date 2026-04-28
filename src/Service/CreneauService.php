<?php

namespace App\Service;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;

class CreneauService
{
    private $entityManager;
    private $reservationRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        ReservationRepository $reservationRepository
    ) {
        $this->entityManager = $entityManager;
        $this->reservationRepository = $reservationRepository;
    }

    /**
     * Génère les dates disponibles pour les 3 prochaines semaines
     * Retourne exactement 3 mardis et 3 jeudis
     */
    public function generateDatesDisponibles(): array
    {
        $dates = [];
        $today = new \DateTime();
        $currentDate = new \DateTime();
        
        // Trouver le prochain mardi ou jeudi
        while ($currentDate->format('N') != '2' && $currentDate->format('N') != '4') {
            $currentDate->modify('+1 day');
        }
        
        $mardiCount = 0;
        $jeudiCount = 0;
        $weekCount = 0;
        
        // Générer exactement 3 mardis et 3 jeudis sur 3 semaines
        while (($mardiCount < 3 || $jeudiCount < 3) && $weekCount < 4) {
            if ($currentDate->format('N') == '2' && $mardiCount < 3) { // Mardi
                $dates[] = clone $currentDate;
                $mardiCount++;
            } elseif ($currentDate->format('N') == '4' && $jeudiCount < 3) { // Jeudi
                $dates[] = clone $currentDate;
                $jeudiCount++;
            }
            
            $currentDate->modify('+1 day');
            
            // Compter les semaines
            if ($currentDate->format('N') == '1') { // Lundi
                $weekCount++;
            }
        }
        
        // Trier les dates chronologiquement
        usort($dates, function($a, $b) {
            return $a <=> $b;
        });
        
        return $dates;
    }

    /**
     * Vérifie la disponibilité d'un créneau spécifique
     */
    public function isCreneauDisponible(\DateTime $date, string $heure): bool
    {
        try {
            // Normaliser la date pour éviter les problèmes de comparaison
            $dateNormalisee = clone $date;
            $dateNormalisee->setTime(0, 0, 0);
            
            // Vérifier si le créneau n'est pas déjà complet
            $reservationsExistant = $this->reservationRepository->findBy([
                'dateRetrait' => $dateNormalisee,
                'heureRetrait' => $heure,
                'statutRetrait' => ['En attente', 'Confirmé']
            ]);
            
            // Limite de 1 personne par créneau
            $limiteParCreneau = 1;
            $disponible = count($reservationsExistant) < $limiteParCreneau;
            
            return $disponible;
        } catch (\Exception $e) {
            error_log("Erreur lors de la vérification du créneau: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupère tous les créneaux disponibles pour une date donnée
     */
    public function getCreneauxDisponibles(\DateTime $date): array
    {
        $heures = ['9h-10h', '10h-11h', '11h-12h', '12h-13h', '13h-14h', '14h-15h', '15h-16h'];
        $creneauxDisponibles = [];
        
        foreach ($heures as $heure) {
            if ($this->isCreneauDisponible($date, $heure)) {
                $creneauxDisponibles[] = $heure;
            }
        }
        
        return $creneauxDisponibles;
    }



    /**
     * Récupère le nombre de places restantes pour un créneau
     */
    public function getPlacesRestantes(\DateTime $date, string $heure): int
    {
        $reservationsExistant = $this->reservationRepository->findBy([
            'dateRetrait' => $date,
            'heureRetrait' => $heure,
            'statutRetrait' => ['En attente', 'Confirmé']
        ]);
        
        $limiteParCreneau = 1;
        return max(0, $limiteParCreneau - count($reservationsExistant));
    }



    /**
     * Vérifie si une date est dans la période autorisée (3 prochaines semaines)
     */
    public function isDateAutorisee(\DateTime $date): bool
    {
        $datesAutorisees = $this->generateDatesDisponibles();
        
        foreach ($datesAutorisees as $dateAutorisee) {
            if ($date->format('Y-m-d') === $dateAutorisee->format('Y-m-d')) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Vérifie si une heure est dans la plage autorisée
     */
    public function isHeureAutorisee(string $heure): bool
    {
        $heuresAutorisees = ['9h-10h', '10h-11h', '11h-12h', '12h-13h', '13h-14h', '14h-15h', '15h-16h'];
        return in_array($heure, $heuresAutorisees);
    }


}
