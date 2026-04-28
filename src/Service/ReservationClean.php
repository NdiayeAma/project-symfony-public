<?php

namespace App\Service;

use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;

class ReservationClean
{
    private $reservationRepository;
    private $entityManager;

    public function __construct(
        ReservationRepository $reservationRepository,
        EntityManagerInterface $entityManager
    ) {
        $this->reservationRepository = $reservationRepository;
        $this->entityManager = $entityManager;
    }

    public function SuppReservation(): void
    {
        $currentDate = new \DateTime();
        $expiredReservations = $this->reservationRepository->findByExpiredDate($currentDate);

        foreach ($expiredReservations as $reservation) {
            $inventaire = $reservation->getInventaire();
            $quantiteReservee = $reservation->getQuantiteReservee();

            $inventaire->setQuantiteReservee($inventaire->getQuantiteReservee() - $quantiteReservee);
            $inventaire->setQuantite($inventaire->getQuantite() + $quantiteReservee);
            $inventaire->setActions('Disponible');

            $this->entityManager->persist($inventaire);
            $this->entityManager->remove($reservation);
        }

        $count = count($expiredReservations);
        if ($count > 0) {
            $this->entityManager->flush();
        }


    }
}